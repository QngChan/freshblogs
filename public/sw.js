self.addEventListener('push', (event) => {
    const data = event.data ? event.data.json() : {};
    event.waitUntil(self.registration.showNotification(data.title || 'Fresh Blogs', {
        body: data.body || 'Yeni bir Fresh Blogs bildirimin var.',
        data: { url: data.url || '/notifications' },
        icon: '/favicon.ico',
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = event.notification.data?.url || '/notifications';
    event.waitUntil(clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
        const client = windowClients.find((item) => 'focus' in item);
        if (client) {
            client.navigate(url);
            return client.focus();
        }
        return clients.openWindow(url);
    }));
});
