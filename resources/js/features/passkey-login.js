import { Passkeys } from '@laravel/passkeys';

import { passkeyErrorMessage } from './passkey-errors';

const container = document.querySelector('#passkey-login');

if (container && Passkeys.isSupported()) {
    const button = container.querySelector('button');
    const errorMessage = container.querySelector('[role="alert"]');

    container.hidden = false;
    button.addEventListener('click', async () => {
        button.disabled = true;
        errorMessage.textContent = '';

        try {
            const { redirect } = await Passkeys.verify();
            window.location.assign(redirect || '/dashboard');
        } catch (error) {
            errorMessage.textContent = passkeyErrorMessage(error);
            button.disabled = false;
        }
    });
}
