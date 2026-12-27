import { Passkeys } from '@laravel/passkeys';

import { passkeyErrorMessage } from './passkey-errors';

const form = document.querySelector('#passkey-register-form');
const showFormButton = document.querySelector('#passkey-show-form');
const supportMessage = document.querySelector('#passkey-support');
const errorMessage = document.querySelector('#passkey-error');

if (form && showFormButton && supportMessage && errorMessage) {
    if (!Passkeys.isSupported()) {
        showFormButton.classList.add('hidden');
        supportMessage.classList.remove('hidden');
    } else {
        showFormButton.addEventListener('click', () => {
            form.classList.remove('hidden');
            showFormButton.classList.add('hidden');
            form.querySelector('input')?.focus();
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            errorMessage.textContent = '';

            const nameInput = form.querySelector('input');
            const submitButton = form.querySelector('button');

            if (!nameInput?.value.trim()) {
                errorMessage.textContent = 'Passkey adı zorunludur.';
                return;
            }

            submitButton.disabled = true;
            submitButton.textContent = 'Ekleniyor...';

            try {
                await Passkeys.register({ name: nameInput.value.trim() });
                window.location.reload();
            } catch (error) {
                errorMessage.textContent = passkeyErrorMessage(error);
                submitButton.disabled = false;
                submitButton.textContent = 'Passkey ekle';
            }
        });
    }
}
