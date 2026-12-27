import { GiphyFetch } from '@giphy/js-fetch-api';
import { renderGrid } from '@giphy/js-components';

const forms = document.querySelectorAll('[data-giphy-form]');

if (forms.length) {
    const firstForm = forms[0];
    const modal = document.createElement('dialog');
    modal.className = 'giphy-picker-modal';
    modal.innerHTML = `
        <div class="giphy-picker-dialog" role="document">
            <div class="giphy-picker-header">
                <div><p class="giphy-picker-eyebrow">GIF KÜTÜPHANESİ</p><h2>Bir tepki seç</h2></div>
                <button type="button" class="giphy-picker-close" data-giphy-close aria-label="Giphy penceresini kapat"><svg class="fb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
            </div>
            <form class="giphy-picker-search" data-giphy-search-form>
                <input type="search" placeholder="GIF ara..." aria-label="Giphy GIF ara" data-giphy-search>
                <button type="submit">Ara</button>
            </form>
            <div class="giphy-picker-status" data-giphy-status>Trend GIF'ler yükleniyor...</div>
            <div class="giphy-picker-grid" data-giphy-grid></div>
            <p class="giphy-picker-attribution">GIPHY altyapısıyla</p>
        </div>
    `;
    document.body.appendChild(modal);

    const gridElement = modal.querySelector('[data-giphy-grid]');
    const statusElement = modal.querySelector('[data-giphy-status]');
    const searchInput = modal.querySelector('[data-giphy-search]');
    let activeForm = null;
    let gridCleanup = null;
    let giphyFetch = null;
    let searchTerm = '';

    const setStatus = (message, visible = true) => {
        statusElement.textContent = message;
        statusElement.hidden = !visible;
    };

    const removeGrid = () => {
        gridCleanup?.();
        gridCleanup = null;
        gridElement.replaceChildren();
    };

    const renderGifGrid = () => {
        removeGrid();
        setStatus('', false);
        const fetchGifs = (offset) => searchTerm
            ? giphyFetch.search(searchTerm, { offset, limit: 18, rating: 'pg-13' })
            : giphyFetch.trending({ offset, limit: 18, rating: 'pg-13' });

        try {
            gridCleanup = renderGrid({
                width: Math.min(window.innerWidth - 48, 720),
                columns: window.innerWidth < 560 ? 2 : 3,
                gutter: 8,
                fetchGifs,
                noLink: true,
                onGifClick: (gif) => selectGif(gif),
                noResultsMessage: 'GIF bulunamadı.',
            }, gridElement);
        } catch (error) {
            setStatus('Giphy şu anda açılamadı. Lütfen tekrar dene.');
        }
    };

    const selectGif = (gif) => {
        if (!activeForm || !gif?.id) return;
        const idInput = activeForm.querySelector('[data-giphy-id]');
        const preview = activeForm.querySelector('[data-giphy-preview]');
        const error = activeForm.querySelector('[data-giphy-error]');
        const imageUrl = gif.images?.fixed_width?.url || gif.images?.original?.url;

        idInput.value = gif.id;
        preview.innerHTML = `<img src="${imageUrl}" alt="Seçilen GIF" class="max-h-28 rounded-xl"><span class="text-xs font-medium">GIF seçildi</span><button type="button" data-giphy-clear class="ml-auto rounded-full px-2 text-lg leading-none" aria-label="Seçilen GIF'i kaldır"><svg class="fb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>`;
        preview.classList.remove('hidden');
        preview.classList.add('flex');
        error.classList.add('hidden');
        preview.querySelector('[data-giphy-clear]').addEventListener('click', () => {
            idInput.value = '';
            preview.replaceChildren();
            preview.classList.add('hidden');
            preview.classList.remove('flex');
        });
        modal.close();
    };

    forms.forEach((form) => {
        form.querySelector('[data-giphy-open]')?.addEventListener('click', () => {
            const apiKey = form.querySelector('[data-giphy-open]')?.dataset.giphyApiKey;

            if (!apiKey) {
                form.querySelector('[data-giphy-error]').textContent = 'GIF arama şu anda kapalı: Giphy API anahtarı tanımlı değil. Yorumunu metin olarak gönderebilirsin.';
                form.querySelector('[data-giphy-error]').classList.remove('hidden');
                return;
            }

            activeForm = form;
            giphyFetch = new GiphyFetch(apiKey);
            searchTerm = '';
            searchInput.value = '';
            modal.showModal();
            renderGifGrid();
            searchInput.focus();
        });
    });

    modal.querySelector('[data-giphy-close]').addEventListener('click', () => modal.close());
    modal.addEventListener('click', (event) => {
        if (event.target === modal) modal.close();
    });
    modal.addEventListener('close', removeGrid);
    modal.querySelector('[data-giphy-search-form]').addEventListener('submit', (event) => {
        event.preventDefault();
        searchTerm = searchInput.value.trim();
        renderGifGrid();
    });
}
