<script>
(function () {
    const STORAGE_KEY = 'mallusetasi_browser_notif_enabled';
    const PROMPTED_KEY = 'mallusetasi_browser_notif_prompted';
    const ICON_URL = @json(asset('images/logo-barru-notif.png'));

    function isSupported() {
        return typeof window !== 'undefined' && 'Notification' in window;
    }

    function isMobileDevice() {
        if (typeof navigator === 'undefined') return false;
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || window.innerWidth < 768;
    }

    function getDeviceType() {
        return isMobileDevice() ? 'mobile' : 'desktop';
    }

    function getPermission() {
        return isSupported() ? Notification.permission : 'unsupported';
    }

    function isPreferenceEnabled() {
        const val = localStorage.getItem(STORAGE_KEY);
        return val === null ? true : val === 'true';
    }

    function isBrowserNotifActive() {
        return isSupported() && Notification.permission === 'granted' && isPreferenceEnabled();
    }

    async function requestBrowserNotifPermission() {
        if (!isSupported()) {
            return 'unsupported';
        }
        if (Notification.permission === 'granted') {
            localStorage.setItem(STORAGE_KEY, 'true');
            window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
            return 'granted';
        }
        if (Notification.permission === 'denied') {
            window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
            return 'denied';
        }
        try {
            const result = await Notification.requestPermission();
            if (result === 'granted') {
                localStorage.setItem(STORAGE_KEY, 'true');
            }
            window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
            return result;
        } catch (e) {
            return getPermission();
        }
    }

    function setBrowserNotifEnabled(enabled) {
        localStorage.setItem(STORAGE_KEY, enabled ? 'true' : 'false');
        window.dispatchEvent(new CustomEvent('mallusetasi-notif-updated'));
        if (enabled && isSupported() && Notification.permission === 'default') {
            return requestBrowserNotifPermission();
        }
        return Promise.resolve(getPermission());
    }

    function sendBrowserNotification(title, body, targetUrl = null, tag = null) {
        if (!isBrowserNotifActive()) {
            return null;
        }

        // Kirim event agar card notifikasi mobile/desktop di UI ikut muncul saat izin aktif
        window.dispatchEvent(new CustomEvent('mallusetasi-toast-notif', {
            detail: {
                title: title || 'Portal Kecamatan Mallusetasi',
                body: body || '',
                url: targetUrl,
                device: getDeviceType(),
                tag: tag || 'mallusetasi-' + Date.now(),
            }
        }));

        try {
            const notif = new Notification(title || 'Portal Kecamatan Mallusetasi', {
                body: body || '',
                icon: ICON_URL,
                badge: ICON_URL,
                tag: tag || 'mallusetasi-' + Date.now(),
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
            return null;
        }
    }

    window.mallusetasiBrowserNotif = {
        isSupported,
        isMobileDevice,
        getDeviceType,
        getPermission,
        isPreferenceEnabled,
        isActive: isBrowserNotifActive,
        requestPermission: requestBrowserNotifPermission,
        setEnabled: setBrowserNotifEnabled,
        send: sendBrowserNotification,
    };

    document.addEventListener('DOMContentLoaded', function () {
        if (!isSupported()) return;
        if (Notification.permission === 'default' && isPreferenceEnabled() && localStorage.getItem(PROMPTED_KEY) !== 'true') {
            localStorage.setItem(PROMPTED_KEY, 'true');
            requestBrowserNotifPermission().then(function (perm) {
                if (perm === 'default') {
                    const askOnGesture = function () {
                        if (Notification.permission === 'default' && isPreferenceEnabled()) {
                            requestBrowserNotifPermission();
                        }
                        document.removeEventListener('click', askOnGesture);
                    };
                    document.addEventListener('click', askOnGesture, { once: true });
                }
            });
        }
    });
})();
</script>

@if(auth()->check() && !auth()->user()->isAdmin())
<script>
(function () {
    const USER_ID = @json((string) (auth()->user()->id_user ?? auth()->id()));
    const SNAP_KEY = 'mallusetasi_notif_snap_' + USER_ID;
    const FEED_KEY = 'mallusetasi_notif_feed_' + USER_ID;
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
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (!data || !data.authenticated) return;

            const currentSnap = {
                verification: data.verification?.status || 'perlu_validasi',
                letters: {},
                complaints: {},
            };
            (data.letters || []).forEach((l) => {
                currentSnap.letters[l.id] = l.status;
            });
            (data.complaints || []).forEach((c) => {
                currentSnap.complaints[c.id] = c.status;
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

            // 1. Cek perubahan validasi akun oleh admin
            if (prevSnap.verification && prevSnap.verification !== currentSnap.verification) {
                let vTitle = 'Pembaruan Status Validasi Akun';
                let vBody = 'Status validasi akun Anda diperbarui menjadi: ' + currentSnap.verification.replace(/_/g, ' ');
                if (currentSnap.verification === 'terverifikasi') {
                    vTitle = 'Akun Anda Terverifikasi';
                    vBody = 'Selamat! Akun kependudukan Anda telah diverifikasi resmi oleh Admin Kecamatan Mallusetasi.';
                } else if (currentSnap.verification === 'perlu_perbaikan') {
                    vTitle = 'Akun Perlu Perbaikan Data';
                    vBody = data.verification?.note
                        ? 'Catatan admin: ' + data.verification.note
                        : 'Admin meminta perbaikan data akun Anda. Silakan periksa halaman profil.';
                }
                const vKey = 'verify-' + USER_ID + '-' + currentSnap.verification + '-' + (data.verification?.updated_at || Date.now());
                pushFeedItem('account', vTitle, vBody, PROFILE_URL, vKey);
                window.mallusetasiBrowserNotif.send(vTitle, vBody, PROFILE_URL, vKey);
            }

            // 2. Cek perubahan status surat oleh admin
            (data.letters || []).forEach((l) => {
                const prevStatus = prevSnap.letters ? prevSnap.letters[l.id] : undefined;
                if (prevStatus !== undefined && prevStatus !== l.status) {
                    const lTitle = 'Pembaruan Status Surat';
                    const lBody = 'Permohonan ' + l.service_label + ' (' + l.tracking_code + ') kini berstatus: ' + l.status_label + '.';
                    const lKey = 'letter-' + l.id + '-' + l.status;
                    pushFeedItem('letter', lTitle, lBody, l.url, lKey);
                    window.mallusetasiBrowserNotif.send(lTitle, lBody, l.url, lKey);
                }
            });

            // 3. Cek perubahan status pengaduan oleh admin
            (data.complaints || []).forEach((c) => {
                const prevStatus = prevSnap.complaints ? prevSnap.complaints[c.id] : undefined;
                if (prevStatus !== undefined && prevStatus !== c.status) {
                    const cTitle = 'Pembaruan Status Pengaduan';
                    const cBody = 'Pengaduan ' + c.ticket_number + ' (' + c.category + ') kini berstatus: ' + c.status_label + '.';
                    const cKey = 'complaint-' + c.id + '-' + c.status;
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
            checkDatabaseStatusChanges();
        }
    });

    window.addEventListener('mallusetasi-notif-updated', function () {
        checkDatabaseStatusChanges();
    });
})();
</script>
@endif

{{-- Banner Izin Aktifkan Notifikasi Website & Card Notifikasi Mobile Floating --}}
@auth
<div
    x-data="{
        showPrompt: false,
        isMobile: false,
        toast: null,
        toastTimer: null,
        syncPrompt() {
            if (!window.mallusetasiBrowserNotif) return;
            this.isMobile = window.mallusetasiBrowserNotif.isMobileDevice();
            const perm = window.mallusetasiBrowserNotif.getPermission();
            const dismissed = sessionStorage.getItem('mallusetasi_notif_prompt_dismissed') === '1';
            this.showPrompt = window.mallusetasiBrowserNotif.isSupported() && perm === 'default' && !dismissed;
        },
        async allowNotif() {
            if (!window.mallusetasiBrowserNotif) return;
            const perm = await window.mallusetasiBrowserNotif.requestPermission();
            this.syncPrompt();
            if (perm === 'granted') {
                window.mallusetasiBrowserNotif.send(
                    'Notifikasi Aktif',
                    'Notifikasi pembaruan surat, pengaduan, dan validasi akun kini aktif di perangkat Anda.',
                    null,
                    'mallusetasi-welcome'
                );
            }
        },
        dismissPrompt() {
            sessionStorage.setItem('mallusetasi_notif_prompt_dismissed', '1');
            this.showPrompt = false;
        },
        showToast(detail) {
            if (!this.isMobile) return;
            this.toast = detail;
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => { this.toast = null; }, 6500);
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

    <!-- Card Notifikasi Mobile Floating (Hanya muncul di HP ketika izin aktif & ada update) -->
    <div
        x-show="toast && isMobile"
        x-cloak
        x-transition
        class="fixed top-4 left-3 right-3 z-50 md:hidden"
    >
        <div class="bg-white border border-blue-200 rounded-2xl p-3.5 shadow-2xl flex items-start gap-3">
            <img src="{{ asset('images/logo-barru-notif.png') }}" alt="Notifikasi" class="w-9 h-9 rounded-xl object-contain bg-blue-50 p-1 shrink-0">
            <a :href="toast?.url || '#'" @click="if(!toast?.url) $event.preventDefault(); toast = null;" class="min-w-0 flex-1">
                <div class="text-xs font-extrabold text-slate-900 truncate" x-text="toast?.title"></div>
                <div class="text-[11px] text-slate-600 leading-snug mt-0.5 line-clamp-2" x-text="toast?.body"></div>
            </a>
            <button type="button" @click="toast = null" class="text-slate-400 hover:text-slate-700 p-1 cursor-pointer" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
    </div>
</div>
@endauth
