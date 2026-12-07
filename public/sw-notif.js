self.addEventListener('install', function () {
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('message', function (event) {
    if (!event.data || event.data.type !== 'SHOW_NOTIFICATION') {
        return;
    }

    var payload = event.data.payload || {};
    var title = payload.title || 'Portal Kecamatan Mallusetasi';
    var options = payload.options || {};

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    var targetUrl = (event.notification.data && event.notification.data.url) ? event.notification.data.url : '/';

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            for (var i = 0; i < clientList.length; i++) {
                var client = clientList[i];
                if ('focus' in client) {
                    return client.focus().then(function (focusedClient) {
                        if (focusedClient && 'navigate' in focusedClient && targetUrl) {
                            return focusedClient.navigate(targetUrl);
                        }
                        return focusedClient;
                    }).catch(function () {
                        if (self.clients.openWindow) {
                            return self.clients.openWindow(targetUrl);
                        }
                    });
                }
            }
            if (self.clients.openWindow) {
                return self.clients.openWindow(targetUrl);
            }
        })
    );
});
