// Yeni sürüm beklemeden devreye girer; böylece açık sekmeler bildirime tıklanınca yönlendirilebilir.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

self.addEventListener('push', (event) => {
    const data = event.data ? event.data.json() : {};

    event.waitUntil(self.registration.showNotification(data.title || 'Fresh Blogs', {
        body: data.body || 'Yeni bir Fresh Blogs bildirimin var.',
        data: { url: data.url || '/notifications' },
        icon: '/images/icons/icon-192.png',
        lang: 'tr',
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = new URL(event.notification.data?.url || '/notifications', self.location.origin).href;

    event.waitUntil((async () => {
        const [client] = await self.clients.matchAll({ type: 'window' });

        // Açık sekme varsa ve adres bu sitedeyse o sekmede, değilse yeni sekmede açılır.
        if (client && url.startsWith(self.location.origin)) {
            await client.focus();
            return client.navigate(url);
        }

        return self.clients.openWindow(url);
    })());
});
