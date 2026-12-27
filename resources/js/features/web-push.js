const button = document.querySelector('#push-toggle');
const status = document.querySelector('#push-status');

const setStatus = (message) => {
    if (status) status.textContent = message;
};

const urlBase64ToUint8Array = (value) => {
    const padding = '='.repeat((4 - (value.length % 4)) % 4);
    const base64 = (value + padding).replace(/-/g, '+').replace(/_/g, '/');
    return Uint8Array.from(atob(base64), (character) =>
        character.charCodeAt(0),
    );
};

const showState = (isSubscribed) => {
    button.dataset.subscribed = isSubscribed ? '1' : '';
    button.textContent = isSubscribed
        ? 'Tarayıcı bildirimlerini kapat'
        : 'Tarayıcı bildirimlerini aç';
};

/** Aboneliği sunucuya kaydeder (POST) veya sunucudan siler (DELETE). */
const sendSubscription = async (method, body) => {
    const response = await fetch(button.dataset.url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                .content,
        },
        body: JSON.stringify(body),
    });
    if (!response.ok) throw new Error('Bildirim tercihin kaydedilemedi.');
};

const subscribe = async () => {
    setStatus('Bildirim izni bekleniyor…');
    if ((await Notification.requestPermission()) !== 'granted') {
        throw new Error(
            'Bildirim izni verilmedi. İzni tarayıcının adres çubuğundan değiştirebilirsin.',
        );
    }

    await navigator.serviceWorker.register('/sw.js');
    const registration = await navigator.serviceWorker.ready;
    // Sunucu anahtarı değişmiş olabilir; eski abonelik varsa yenisi için kaldırılır.
    await (await registration.pushManager.getSubscription())?.unsubscribe();
    const subscription = await registration.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: urlBase64ToUint8Array(button.dataset.publicKey),
    });
    const { endpoint, keys } = subscription.toJSON();
    await sendSubscription('POST', {
        endpoint,
        keys,
        content_encoding: 'aes128gcm',
    });
    showState(true);
    setStatus('Tarayıcı bildirimleri açıldı.');
};

const unsubscribe = async () => {
    const registration = await navigator.serviceWorker.getRegistration();
    const subscription = await registration?.pushManager.getSubscription();
    if (subscription) {
        await sendSubscription('DELETE', { endpoint: subscription.endpoint });
        await subscription.unsubscribe();
    }
    showState(false);
    setStatus('Tarayıcı bildirimleri kapatıldı.');
};

if (button) {
    if (
        !('serviceWorker' in navigator) ||
        !('PushManager' in window) ||
        !('Notification' in window)
    ) {
        button.hidden = true;
    } else {
        navigator.serviceWorker
            .getRegistration()
            .then((registration) => registration?.pushManager.getSubscription())
            .then((subscription) =>
                showState(
                    Boolean(subscription) &&
                        Notification.permission === 'granted',
                ),
            )
            .catch(() => showState(false));

        button.addEventListener('click', async () => {
            button.disabled = true;

            try {
                await (button.dataset.subscribed ? unsubscribe() : subscribe());
            } catch (error) {
                setStatus(
                    error.name === 'AbortError'
                        ? 'Tarayıcının bildirim servisine ulaşılamadı. Biraz sonra tekrar dene.'
                        : error.message || 'Bildirimler açılamadı.',
                );
            } finally {
                button.disabled = false;
            }
        });
    }
}
