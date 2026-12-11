<script>
(function () {
    function isMobileDevice() {
        if (typeof navigator === 'undefined') return false;
        const uaMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        const coarsePointer = typeof window !== 'undefined' && window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
        return uaMobile || coarsePointer || window.innerWidth < 768;
    }

    function getDeviceType() {
        return isMobileDevice() ? 'mobile' : 'desktop';
    }

    const DEVICE_TYPE = getDeviceType();
    const CURRENT_USER_ID = @json((string) (auth()->check() ? (auth()->user()->id_user ?? auth()->id()) : 'guest'));
    const STORAGE_KEY = 'mallusetasi_browser_notif_enabled_' + CURRENT_USER_ID + '_' + DEVICE_TYPE;
    const PROMPTED_KEY = 'mallusetasi_browser_notif_prompted_' + CURRENT_USER_ID + '_' + DEVICE_TYPE;
    const CATS_KEY = 'mallusetasi_notif_cats_' + CURRENT_USER_ID + '_' + DEVICE_TYPE;
    const PREFS_SAVE_URL = @json(auth()->check() ? route('account.notifications.save') : null);
    const CSRF_TOKEN = @json(csrf_token());
    const ICON_URL = @json(asset('images/logo-barru-notif.png'));
    const BADGE_URL = @json(asset('images/logo-barru-badge.png'));
    const DEFAULT_CATEGORIES = {
        status_surat: true,
        status_pengaduan: true,
        info_layanan: true,
        notif_email: true,
        notif_wa: true,
    };
    let swRegPromise = null;

    function isSecureContextSupported() {
        return typeof window !== 'undefined' && window.isSecureContext !== false;
    }

    function isSupported() {
        return typeof window !== 'undefined' && isSecureContextSupported() && 'Notification' in window;
    }

    function ensureServiceWorker(forceRefresh = false) {
        if (typeof navigator === 'undefined' || !('serviceWorker' in navigator) || !isSecureContextSupported()) {
            return Promise.resolve(null);
        }
        if (!swRegPromise || forceRefresh) {
            swRegPromise = navigator.serviceWorker.getRegistration('/')
                .then(function (existingReg) {
                    if (existingReg) {
                        return existingReg;
                    }
                    return navigator.serviceWorker.register('/sw-notif.js', { scope: '/' });
                })
                .then(function (reg) {
                    return navigator.serviceWorker.ready
                        .then(function (readyReg) { return readyReg || reg; })
                        .catch(function () { return reg; });
                })
                .catch(function () {
                    swRegPromise = null;
                    return null;
                });
        }
        return swRegPromise;
    }

    function getPermission() {
        return isSupported() ? Notification.permission : 'unsupported';
    }

    function isPreferenceEnabled() {
        return localStorage.getItem(STORAGE_KEY) === 'true';
    }

    function getCategories() {
        try {
            const raw = localStorage.getItem(CATS_KEY);
            if (!raw) return { ...DEFAULT_CATEGORIES };
            const parsed = JSON.parse(raw);
            return {
                status_surat: parsed.status_surat !== undefined ? Boolean(parsed.status_surat) : DEFAULT_CATEGORIES.status_surat,
                status_pengaduan: parsed.status_pengaduan !== undefined ? Boolean(parsed.status_pengaduan) : DEFAULT_CATEGORIES.status_pengaduan,
                info_layanan: parsed.info_layanan !== undefined ? Boolean(parsed.info_layanan) : DEFAULT_CATEGORIES.info_layanan,
                notif_email: parsed.notif_email !== undefined ? Boolean(parsed.notif_email) : DEFAULT_CATEGORIES.notif_email,
                notif_wa: parsed.notif_wa !== undefined ? Boolean(parsed.notif_wa) : DEFAULT_CATEGORIES.notif_wa,
            };
        } catch (e) {
            return { ...DEFAULT_CATEGORIES };
        }
    }

    function syncToServer(systemEnabledOverride = null, categoriesOverride = null) {
        if (!PREFS_SAVE_URL) return Promise.resolve(false);
        const payload = {
            device: DEVICE_TYPE,
            system_enabled: systemEnabledOverride !== null ? Boolean(systemEnabledOverride) : isPreferenceEnabled(),
            categories: categoriesOverride || getCategories(),
        };
        return fetch(PREFS_SAVE_URL, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify(payload),
        }).then((r) => r.ok).catch(() => false);
    }

    function setCategories(nextCats, syncServer = true) {
        const merged = {
            ...DEFAULT_CATEGORIES,
            ...(nextCats || {}),
        };
        localStorage.setItem(CATS_KEY, JSON.stringify(merged));
        window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
        if (syncServer) {
            return syncToServer(null, merged);
        }
        return Promise.resolve(true);
    }

    function isCategoryEnabled(key) {
        if (!isBrowserNotifActive()) return false;
        const cats = getCategories();
        return Boolean(cats[key]);
    }

    function hydrateFromServer(serverPrefsByDevice, serverWaEnabled = null) {
        if (serverPrefsByDevice && serverPrefsByDevice[DEVICE_TYPE]) {
            const serverPref = serverPrefsByDevice[DEVICE_TYPE];
            if (localStorage.getItem(STORAGE_KEY) === null && typeof serverPref.system_enabled === 'boolean') {
                localStorage.setItem(STORAGE_KEY, serverPref.system_enabled ? 'true' : 'false');
            }
            if (localStorage.getItem(CATS_KEY) === null && serverPref.categories) {
                localStorage.setItem(CATS_KEY, JSON.stringify({ ...DEFAULT_CATEGORIES, ...serverPref.categories }));
            }
        }
        if (typeof serverWaEnabled === 'boolean') {
            const current = getCategories();
            if (current.notif_wa !== serverWaEnabled) {
                localStorage.setItem(CATS_KEY, JSON.stringify({ ...current, notif_wa: serverWaEnabled }));
            }
        }
    }

    function isBrowserNotifActive() {
        return isSupported() && Notification.permission === 'granted' && isPreferenceEnabled();
    }

    function askNativePermission() {
        return new Promise((resolve) => {
            try {
                const maybePromise = Notification.requestPermission((cbPerm) => {
                    resolve(cbPerm);
                });
                if (maybePromise && typeof maybePromise.then === 'function') {
                    maybePromise.then(resolve).catch(() => resolve(Notification.permission));
                }
            } catch (e) {
                resolve(Notification.permission);
            }
        });
    }

    async function requestBrowserNotifPermission() {
        if (!isSupported()) {
            return 'unsupported';
        }
        if (Notification.permission === 'granted') {
            ensureServiceWorker();
            localStorage.setItem(STORAGE_KEY, 'true');
            syncToServer(true);
            window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
            return 'granted';
        }
        try {
            // Panggil Notification.requestPermission() langsung dalam user gesture click agar alert browser muncul otomatis
            const result = await askNativePermission();
            if (result === 'granted') {
                ensureServiceWorker();
                localStorage.setItem(STORAGE_KEY, 'true');
                syncToServer(true);
            } else {
                localStorage.setItem(STORAGE_KEY, 'false');
                syncToServer(false);
            }
            window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
            return result;
        } catch (e) {
            return getPermission();
        }
    }

    function setBrowserNotifEnabled(enabled) {
        localStorage.setItem(STORAGE_KEY, enabled ? 'true' : 'false');
        if (enabled && isSupported()) {
            ensureServiceWorker();
        }
        if (!enabled) {
            syncToServer(false);
            window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
            return Promise.resolve(getPermission());
        }
        if (isSupported() && Notification.permission !== 'granted') {
            return requestBrowserNotifPermission();
        }
        if (isSupported() && Notification.permission === 'granted') {
            ensureServiceWorker();
            syncToServer(true);
        }
        window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
        return Promise.resolve(getPermission());
    }

    function showViaServiceWorker(notifTitle, notifBody, targetUrl, notifTag) {
        const options = {
            body: notifBody,
            icon: ICON_URL,
            badge: BADGE_URL,
            tag: notifTag,
            timestamp: Date.now(),
            vibrate: [200, 100, 200],
            renotify: true,
            silent: false,
            data: { url: targetUrl || '/' },
        };

        return ensureServiceWorker().then(function (reg) {
            if (reg && typeof reg.showNotification === 'function') {
                return reg.showNotification(notifTitle, options).catch(function () {
                    return ensureServiceWorker(true).then(function (freshReg) {
                        if (freshReg && typeof freshReg.showNotification === 'function') {
                            return freshReg.showNotification(notifTitle, options);
                        }
                        return null;
                    });
                });
            }
            if (typeof navigator !== 'undefined' && navigator.serviceWorker && navigator.serviceWorker.controller) {
                navigator.serviceWorker.controller.postMessage({
                    type: 'SHOW_NOTIFICATION',
                    payload: { title: notifTitle, options: options },
                });
                return true;
            }
            return null;
        }).catch(function () {
            return ensureServiceWorker(true).then(function (freshReg) {
                if (freshReg && typeof freshReg.showNotification === 'function') {
                    return freshReg.showNotification(notifTitle, options);
                }
                return null;
            }).catch(function () { return null; });
        });
    }

    function sendBrowserNotification(title, body, targetUrl = null, tag = null) {
        if (!isBrowserNotifActive()) {
            return null;
        }

        const notifTitle = title || 'Portal Kecamatan Mallusetasi';
        const notifBody = body || '';
        const notifTag = tag || 'mallusetasi-' + Date.now();

        // Kirim event agar card notifikasi mobile/desktop di UI ikut muncul saat izin aktif di perangkat ini
        window.dispatchEvent(new CustomEvent('mallusetasi-toast-notif', {
            detail: {
                title: notifTitle,
                body: notifBody,
                url: targetUrl,
                device: DEVICE_TYPE,
                tag: notifTag,
            }
        }));

        if (isMobileDevice()) {
            return showViaServiceWorker(notifTitle, notifBody, targetUrl, notifTag);
        }

        try {
            const notif = new Notification(notifTitle, {
                body: notifBody,
                icon: ICON_URL,
                badge: ICON_URL,
                tag: notifTag,
            });
            notif.onclick = function () {
                window.focus();
                if (targetUrl) {
                    window.location.href = targetUrl;
                }
                notif.close();
            };
            return notif;
        } catch (e) {
            return showViaServiceWorker(notifTitle, notifBody, targetUrl, notifTag);
        }
    }

    window.mallusetasiBrowserNotif = {
        isSupported,
        isSecureContext: isSecureContextSupported,
        isMobileDevice,
        getDeviceType,
        getUserId: () => CURRENT_USER_ID,
        getPermission,
        isPreferenceEnabled,
        isActive: isBrowserNotifActive,
        getCategories,
        setCategories,
        isCategoryEnabled,
        syncToServer,
        hydrateFromServer,
        requestPermission: requestBrowserNotifPermission,
        setEnabled: setBrowserNotifEnabled,
        send: sendBrowserNotification,
    };

    document.addEventListener('DOMContentLoaded', function () {
        if (isSupported()) {
            ensureServiceWorker();
        }
    });
})();
</script>

@if(auth()->check() && !auth()->user()->isAdmin())
<script>
(function () {
    const DEVICE_TYPE = window.mallusetasiBrowserNotif ? window.mallusetasiBrowserNotif.getDeviceType() : 'desktop';
    const USER_ID = @json((string) (auth()->user()->id_user ?? auth()->id()));
    const SNAP_KEY = 'mallusetasi_notif_snap_' + USER_ID + '_' + DEVICE_TYPE;
    const FEED_KEY = 'mallusetasi_notif_feed_' + USER_ID + '_' + DEVICE_TYPE;
    const CHECK_URL = @json(route('account.notifications.status-check'));
    const PROFILE_URL = @json(route('account.profile'));
    let isChecking = false;

    function getFeed() {
        try {
            const parsed = JSON.parse(localStorage.getItem(FEED_KEY) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function saveFeed(items) {
        localStorage.setItem(FEED_KEY, JSON.stringify(items.slice(0, 20)));
        window.dispatchEvent(new CustomEvent('mallusetasi-feed-updated'));
    }

    function pushFeedItem(type, title, body, url, key) {
        const feed = getFeed();
        const exists = feed.some((item) => item.key === key);
        if (exists) return;
        feed.unshift({
            key,
            type,
            title,
            body,
            url,
            time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WITA',
            read: false,
        });
        saveFeed(feed);
    }

    window.mallusetasiNotifFeed = {
        getItems: getFeed,
        getUnreadCount: function () {
            return getFeed().filter((i) => !i.read).length;
        },
        markRead: function (key) {
            const updated = getFeed().map((i) => i.key === key ? { ...i, read: true } : i);
            saveFeed(updated);
        },
        markAllRead: function () {
            const updated = getFeed().map((i) => ({ ...i, read: true }));
            saveFeed(updated);
        },
    };

    async function checkDatabaseStatusChanges() {
        if (isChecking) return;
        if (!window.mallusetasiBrowserNotif || !window.mallusetasiBrowserNotif.isActive()) {
            return;
        }

        isChecking = true;
        try {
            const res = await fetch(CHECK_URL, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Idle-Poll': '1',
                }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (!data || !data.authenticated) return;

            const currentSnap = {
                verification: data.verification?.status || 'perlu_validasi',
                verificationNote: data.verification?.note || '',
                letters: {},
                complaints: {},
            };
            (data.letters || []).forEach((l) => {
                currentSnap.letters[l.id] = {
                    status: l.status,
                    note: l.admin_note || '',
                };
            });
            (data.complaints || []).forEach((c) => {
                currentSnap.complaints[c.id] = {
                    status: c.status,
                    note: c.admin_note || '',
                };
            });

            const rawPrev = localStorage.getItem(SNAP_KEY);
            if (!rawPrev) {
                localStorage.setItem(SNAP_KEY, JSON.stringify(currentSnap));
                return;
            }

            let prevSnap = null;
            try {
                prevSnap = JSON.parse(rawPrev);
            } catch (e) {
                prevSnap = null;
            }

            if (!prevSnap) {
                localStorage.setItem(SNAP_KEY, JSON.stringify(currentSnap));
                return;
            }

            // 1. Cek perubahan validasi akun atau catatan yang dilakukan oleh ADMIN
            const verificationChanged = prevSnap.verification && prevSnap.verification !== currentSnap.verification;
            const verificationNoteChanged = prevSnap.verificationNote !== undefined
                && currentSnap.verificationNote
                && prevSnap.verificationNote !== currentSnap.verificationNote;

            const isAdminVerificationAction =
                (verificationChanged && (
                    currentSnap.verification === 'terverifikasi'
                    || currentSnap.verification === 'perlu_perbaikan'
                    || (prevSnap.verification === 'terverifikasi' && currentSnap.verification === 'perlu_validasi')
                ))
                || (verificationNoteChanged && currentSnap.verification === 'perlu_perbaikan');

            if (isAdminVerificationAction && window.mallusetasiBrowserNotif.isCategoryEnabled('info_layanan')) {
                let vTitle = 'Pembaruan Status Validasi Akun';
                let vBody = 'Status validasi akun Anda diperbarui oleh admin menjadi: ' + currentSnap.verification.replace(/_/g, ' ');
                if (currentSnap.verification === 'terverifikasi') {
                    vTitle = 'Akun Anda Terverifikasi';
                    vBody = 'Selamat! Akun kependudukan Anda telah diverifikasi resmi oleh Admin Kecamatan Mallusetasi.';
                } else if (currentSnap.verification === 'perlu_perbaikan') {
                    vTitle = 'Akun Perlu Perbaikan Data';
                    vBody = data.verification?.note
                        ? 'Catatan admin: ' + data.verification.note
                        : 'Admin meminta perbaikan data akun Anda. Silakan periksa halaman profil.';
                } else if (prevSnap.verification === 'terverifikasi' && currentSnap.verification === 'perlu_validasi') {
                    vTitle = 'Status Verifikasi Akun Diperbarui';
                    vBody = 'Admin mengembalikan status verifikasi akun Anda menjadi Perlu Validasi.';
                }
                const vKey = 'verify-' + USER_ID + '-' + currentSnap.verification + '-' + (data.verification?.updated_at || Date.now());
                pushFeedItem('account', vTitle, vBody, PROFILE_URL, vKey);
                window.mallusetasiBrowserNotif.send(vTitle, vBody, PROFILE_URL, vKey);
            }

            // 2. Cek perubahan status surat atau catatan yang dilakukan oleh ADMIN
            const ADMIN_LETTER_STATUSES = ['processing', 'diproses', 'completed', 'selesai', 'approved', 'rejected', 'ditolak', 'revision'];
            (data.letters || []).forEach((l) => {
                const prevEntry = prevSnap.letters ? prevSnap.letters[l.id] : undefined;
                const prevStatus = typeof prevEntry === 'object' && prevEntry !== null ? prevEntry.status : prevEntry;
                const prevNote = typeof prevEntry === 'object' && prevEntry !== null ? (prevEntry.note || '') : '';
                const curNote = l.admin_note || '';
                const isAdminStatus = ADMIN_LETTER_STATUSES.includes(l.status);
                const statusChanged = prevStatus !== undefined && prevStatus !== l.status && isAdminStatus;
                const noteChanged = prevEntry !== undefined && curNote && prevNote !== curNote && isAdminStatus;

                if ((statusChanged || noteChanged) && window.mallusetasiBrowserNotif.isCategoryEnabled('status_surat')) {
                    const lTitle = statusChanged ? 'Pembaruan Status Surat' : 'Catatan Admin pada Surat';
                    const lBody = statusChanged
                        ? ('Permohonan ' + l.service_label + ' (' + l.tracking_code + ') kini berstatus: ' + l.status_label + (curNote ? ' — ' + curNote : '.'))
                        : ('Catatan admin untuk ' + l.service_label + ' (' + l.tracking_code + '): ' + curNote);
                    const lKey = 'letter-' + l.id + '-' + l.status + '-' + curNote.length;
                    pushFeedItem('letter', lTitle, lBody, l.url, lKey);
                    window.mallusetasiBrowserNotif.send(lTitle, lBody, l.url, lKey);
                }
            });

            // 3. Cek perubahan status pengaduan atau tanggapan yang dilakukan oleh ADMIN
            (data.complaints || []).forEach((c) => {
                const prevEntry = prevSnap.complaints ? prevSnap.complaints[c.id] : undefined;
                const prevStatus = typeof prevEntry === 'object' && prevEntry !== null ? prevEntry.status : prevEntry;
                const prevNote = typeof prevEntry === 'object' && prevEntry !== null ? (prevEntry.note || '') : '';
                const curNote = c.admin_note || '';
                const isAdminComplaintStatus = c.status && c.status !== 'unread';
                const statusChanged = prevStatus !== undefined && prevStatus !== c.status && isAdminComplaintStatus;
                const noteChanged = prevEntry !== undefined && curNote && prevNote !== curNote;

                if ((statusChanged || noteChanged) && window.mallusetasiBrowserNotif.isCategoryEnabled('status_pengaduan')) {
                    const cTitle = statusChanged ? 'Pembaruan Status Pengaduan' : 'Tanggapan Admin Pengaduan';
                    const cBody = statusChanged
                        ? ('Pengaduan ' + c.ticket_number + ' (' + c.category + ') kini berstatus: ' + c.status_label + (curNote ? ' — ' + curNote : '.'))
                        : ('Tanggapan admin untuk ' + c.ticket_number + ': ' + curNote);
                    const cKey = 'complaint-' + c.id + '-' + c.status + '-' + curNote.length;
                    pushFeedItem('complaint', cTitle, cBody, c.url, cKey);
                    window.mallusetasiBrowserNotif.send(cTitle, cBody, c.url, cKey);
                }
            });

            localStorage.setItem(SNAP_KEY, JSON.stringify(currentSnap));
        } catch (e) {
        } finally {
            isChecking = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        checkDatabaseStatusChanges();
        setInterval(checkDatabaseStatusChanges, 15000);
    });

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            if (window.mallusetasiBrowserNotif && window.mallusetasiBrowserNotif.isSupported()) {
                // Segarkan cek saat layar HP dinyalakan kembali
                setTimeout(checkDatabaseStatusChanges, 350);
            }
        }
    });

    ['focus', 'pageshow', 'online'].forEach(function (evtName) {
        window.addEventListener(evtName, function () {
            setTimeout(checkDatabaseStatusChanges, 350);
        });
    });

    window.addEventListener('mallusetasi-notif-updated', function () {
        checkDatabaseStatusChanges();
    });
})();
</script>
@endif

{{-- Banner Izin Aktifkan Notifikasi Website & Card Notifikasi Mobile Floating (Khusus Warga) --}}
@if(auth()->check() && !auth()->user()->isAdmin())
<div
    x-data="{
        showPrompt: false,
        isMobile: false,
        toast: null,
        toastTimer: null,
        expanded: false,
        touchStartY: 0,
        dragOffsetY: 0,
        isDragging: false,
        syncPrompt() {
            if (!window.mallusetasiBrowserNotif) return;
            this.isMobile = window.mallusetasiBrowserNotif.isMobileDevice();
            const deviceKey = 'mallusetasi_notif_prompt_dismissed_' + window.mallusetasiBrowserNotif.getDeviceType();
            const perm = window.mallusetasiBrowserNotif.getPermission();
            const active = window.mallusetasiBrowserNotif.isActive();
            const dismissed = sessionStorage.getItem(deviceKey) === '1';
            this.showPrompt = window.mallusetasiBrowserNotif.isSupported() && !active && perm !== 'denied' && !dismissed;
        },
        async allowNotif() {
            if (!window.mallusetasiBrowserNotif) return;
            const perm = await window.mallusetasiBrowserNotif.requestPermission();
            this.syncPrompt();
            if (perm === 'granted') {
                window.mallusetasiBrowserNotif.send(
                    'Notifikasi Aktif',
                    this.isMobile
                        ? 'Notifikasi sistem HP aktif. Pembaruan surat, pengaduan, dan validasi akun akan muncul di panel notifikasi HP Anda.'
                        : 'Notifikasi desktop/laptop aktif. Pembaruan surat, pengaduan, dan validasi akun akan muncul otomatis.',
                    null,
                    'mallusetasi-welcome-' + (this.isMobile ? 'mobile' : 'desktop')
                );
            }
        },
        dismissPrompt() {
            const deviceType = window.mallusetasiBrowserNotif ? window.mallusetasiBrowserNotif.getDeviceType() : 'desktop';
            sessionStorage.setItem('mallusetasi_notif_prompt_dismissed_' + deviceType, '1');
            this.showPrompt = false;
        },
        showToast(detail) {
            if (!this.isMobile) return;
            this.toast = detail;
            this.expanded = false;
            this.dragOffsetY = 0;
            this.isDragging = false;
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => {
                if (!this.expanded) {
                    this.toast = null;
                }
            }, 6500);
        },
        closeToast() {
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toast = null;
            this.expanded = false;
            this.dragOffsetY = 0;
            this.isDragging = false;
        },
        toggleExpand() {
            this.expanded = !this.expanded;
            if (this.expanded && this.toastTimer) {
                clearTimeout(this.toastTimer);
            }
        },
        onToastTouchStart(e) {
            if (!e.touches || !e.touches[0]) return;
            this.touchStartY = e.touches[0].clientY;
            this.dragOffsetY = 0;
            this.isDragging = true;
        },
        onToastTouchMove(e) {
            if (!this.isDragging || !e.touches || !e.touches[0]) return;
            const deltaY = e.touches[0].clientY - this.touchStartY;
            // Hanya izinkan geser ke atas
            this.dragOffsetY = deltaY < 0 ? deltaY : 0;
        },
        onToastTouchEnd() {
            if (!this.isDragging) return;
            this.isDragging = false;
            if (this.dragOffsetY < -35) {
                this.closeToast();
            } else {
                this.dragOffsetY = 0;
            }
        }
    }"
    x-init="
        syncPrompt();
        window.addEventListener('mallusetasi-notif-updated', () => syncPrompt());
        window.addEventListener('mallusetasi-toast-notif', (e) => showToast(e.detail));
    "
>
    <!-- Prompt Izin Notifikasi Website (Mobile & Desktop/Laptop) -->
    <div
        x-show="showPrompt"
        x-cloak
        x-transition
        class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 sm:w-96 z-50 bg-[#0B2247] text-white border border-sky-400/30 rounded-2xl p-4 shadow-2xl"
    >
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-bell text-sky-300 text-sm"></i>
            </div>
            <div class="min-w-0 flex-1 space-y-2">
                <div>
                    <div class="text-xs font-extrabold text-white" x-text="isMobile ? 'Aktifkan Notifikasi HP' : 'Aktifkan Notifikasi Desktop/Laptop'"></div>
                    <p class="text-[11px] text-slate-300 leading-relaxed mt-0.5">
                        Izinkan notifikasi agar pembaruan validasi akun, status surat, dan pengaduan tampil otomatis di perangkat Anda.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="allowNotif()"
                        class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-bold transition-colors cursor-pointer"
                    >
                        Izinkan Notifikasi
                    </button>
                    <button
                        type="button"
                        @click="dismissPrompt()"
                        class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 text-[11px] font-semibold transition-colors cursor-pointer"
                    >
                        Nanti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Notifikasi Mobile Floating (Bergaya Panel Notifikasi Sistem HP Android/iOS) -->
    <div
        x-show="toast && isMobile"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
        @touchstart.passive="onToastTouchStart($event)"
        @touchmove.passive="onToastTouchMove($event)"
        @touchend.passive="onToastTouchEnd()"
        :style="dragOffsetY < 0 ? `transform: translateY(${dragOffsetY}px); opacity: ${Math.max(0.2, 1 + dragOffsetY / 120)};` : ''"
        class="fixed top-3 left-3 right-3 z-[996] md:hidden touch-pan-x"
    >
        <div
            @click="toggleExpand()"
            class="bg-[#1b1f27]/95 backdrop-blur-xl border border-white/15 rounded-[22px] px-3.5 py-3 shadow-[0_18px_40px_rgba(0,0,0,0.45)] text-white cursor-pointer transition-all"
        >
            <div class="flex items-start gap-3">
                <div class="relative shrink-0 mt-0.5">
                    <img src="{{ asset('images/logo-barru-notif.png') }}" alt="Portal Mallusetasi" class="w-10 h-10 rounded-full object-contain bg-[#0B2247] p-1 border border-white/15">
                    <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full bg-emerald-500 border-2 border-[#1b1f27] flex items-center justify-center">
                        <i class="fa-solid fa-bell text-[7px] text-white"></i>
                    </span>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5 text-[12.5px] font-bold text-white leading-tight">
                        <span :class="expanded ? 'whitespace-normal' : 'truncate'" x-text="toast?.title"></span>
                        <span class="text-slate-400 font-normal shrink-0">• sekarang</span>
                    </div>
                    <div class="text-[11.5px] text-slate-300 leading-snug mt-0.5 flex items-start gap-1.5">
                        <i class="fa-solid fa-landmark text-sky-400 text-[10px] shrink-0 mt-1"></i>
                        <span :class="expanded ? 'whitespace-normal leading-relaxed' : 'truncate'" x-text="toast?.body"></span>
                    </div>
                    <div x-show="!expanded" class="text-[10px] text-sky-300/80 mt-1 font-medium">
                        Ketuk untuk info lengkap • Geser ke atas untuk tutup
                    </div>
                </div>
                <button
                    type="button"
                    @click.stop="closeToast()"
                    class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 flex items-center justify-center shrink-0 cursor-pointer"
                    aria-label="Tutup Notifikasi"
                >
                    <i class="fa-solid fa-chevron-up text-[10px]"></i>
                </button>
            </div>

            <!-- Panel Info Lengkap Saat Diklik -->
            <div x-show="expanded" x-cloak class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between gap-2 text-[11px]">
                <span class="text-slate-400">
                    <i class="fa-solid fa-shield-halved text-emerald-400 mr-1"></i>Portal Kecamatan Mallusetasi
                </span>
                <div class="flex items-center gap-2 shrink-0">
                    <template x-if="toast?.url">
                        <a
                            :href="toast.url"
                            @click.stop="closeToast()"
                            class="px-3 py-1 rounded-full bg-blue-600 hover:bg-blue-500 text-white font-bold transition-colors"
                        >
                            Buka Detail &rarr;
                        </a>
                    </template>
                    <button
                        type="button"
                        @click.stop="closeToast()"
                        class="px-2.5 py-1 rounded-full bg-white/10 hover:bg-white/20 text-slate-200 font-semibold cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
