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
