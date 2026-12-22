const button = document.querySelector('#enable-push');
const status = document.querySelector('#push-status');

const setStatus = (message) => {
    if (status) status.textContent = message;
};

const urlBase64ToUint8Array = (value) => {
    const padding = '='.repeat((4 - (value.length % 4)) % 4);
    const base64 = (value + padding).replace(/-/g, '+').replace(/_/g, '/');
    return Uint8Array.from(atob(base64), (character) => character.charCodeAt(0));
};

if (button) {
    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
        button.hidden = true;
    } else {
        button.addEventListener('click', async () => {
            button.disabled = true;
            setStatus('Bildirim izni bekleniyor…');

            try {
                const permission = await Notification.requestPermission();
                if (permission !== 'granted') throw new Error('Bildirim izni verilmedi.');

                const registration = await navigator.serviceWorker.register('/sw.js');
                const subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(button.dataset.publicKey),
                });
                const json = subscription.toJSON();
                const response = await fetch(button.dataset.subscribeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        endpoint: json.endpoint,
                        keys: json.keys,
                        content_encoding: 'aes128gcm',
                    }),
                });
                if (!response.ok) throw new Error('Bildirim aboneliği kaydedilemedi.');

                button.textContent = 'Bildirimler açık';
                setStatus('Tarayıcı bildirimleri başarıyla açıldı.');
            } catch (error) {
                button.disabled = false;
                setStatus(error.message || 'Bildirimler açılamadı.');
            }
        });
    }
}
