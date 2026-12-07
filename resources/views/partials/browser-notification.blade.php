<script>
(function () {
    const STORAGE_KEY = 'mallusetasi_browser_notif_enabled';
    const PROMPTED_KEY = 'mallusetasi_browser_notif_prompted';
    const ICON_URL = @json(asset('images/logo-barru-notif.png'));

    function isSupported() {
        return typeof window !== 'undefined' && 'Notification' in window;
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
        getPermission,
        isPreferenceEnabled,
        isActive: isBrowserNotifActive,
        requestPermission: requestBrowserNotifPermission,
        setEnabled: setBrowserNotifEnabled,
        send: sendBrowserNotification,
    };

    // Minta izin notifikasi langsung dari browser jika belum pernah diminta & belum dinonaktifkan
    document.addEventListener('DOMContentLoaded', function () {
        if (!isSupported()) return;
        if (Notification.permission === 'default' && isPreferenceEnabled() && localStorage.getItem(PROMPTED_KEY) !== 'true') {
            localStorage.setItem(PROMPTED_KEY, 'true');
            requestBrowserNotifPermission().then(function (perm) {
                if (perm === 'default') {
                    // Fallback jika browser mewajibkan interaksi pengguna (user gesture)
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
    const CHECK_URL = @json(route('account.notifications.status-check'));
    const PROFILE_URL = @json(route('account.profile'));
    let isChecking = false;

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
                if (currentSnap.verification === 'terverifikasi') {
                    window.mallusetasiBrowserNotif.send(
                        'Akun Anda Terverifikasi',
                        'Selamat! Akun kependudukan Anda telah diverifikasi resmi oleh Admin Kecamatan Mallusetasi.',
                        PROFILE_URL,
                        'mallusetasi-verify-' + USER_ID
                    );
                } else if (currentSnap.verification === 'perlu_perbaikan') {
                    const noteText = data.verification?.note
                        ? 'Catatan admin: ' + data.verification.note
                        : 'Admin meminta perbaikan data akun Anda. Silakan periksa halaman profil.';
                    window.mallusetasiBrowserNotif.send(
                        'Akun Perlu Perbaikan Data',
                        noteText,
                        PROFILE_URL,
                        'mallusetasi-verify-' + USER_ID
                    );
                } else {
                    window.mallusetasiBrowserNotif.send(
                        'Pembaruan Status Validasi Akun',
                        'Status validasi akun Anda diperbarui menjadi: ' + currentSnap.verification.replace(/_/g, ' '),
                        PROFILE_URL,
                        'mallusetasi-verify-' + USER_ID
                    );
                }
            }

            // 2. Cek perubahan status surat oleh admin
            (data.letters || []).forEach((l) => {
                const prevStatus = prevSnap.letters ? prevSnap.letters[l.id] : undefined;
                if (prevStatus !== undefined && prevStatus !== l.status) {
                    window.mallusetasiBrowserNotif.send(
                        'Pembaruan Status Surat',
                        'Permohonan ' + l.service_label + ' (' + l.tracking_code + ') kini berstatus: ' + l.status_label + '.',
                        l.url,
                        'mallusetasi-letter-' + l.id + '-' + l.status
                    );
                }
            });

            // 3. Cek perubahan status pengaduan oleh admin
            (data.complaints || []).forEach((c) => {
                const prevStatus = prevSnap.complaints ? prevSnap.complaints[c.id] : undefined;
                if (prevStatus !== undefined && prevStatus !== c.status) {
                    window.mallusetasiBrowserNotif.send(
                        'Pembaruan Status Pengaduan',
                        'Pengaduan ' + c.ticket_number + ' (' + c.category + ') kini berstatus: ' + c.status_label + '.',
                        c.url,
                        'mallusetasi-complaint-' + c.id + '-' + c.status
                    );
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
