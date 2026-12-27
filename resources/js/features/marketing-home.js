import { gsap } from 'gsap';

const { classList } = document.documentElement;
const motionIsOff = classList.contains('no-motion');
const distance = classList.contains('less-motion') ? 0 : 24;
const belowFold = [...document.querySelectorAll('[data-reveal]')].filter((item) => item.getBoundingClientRect().top > window.innerHeight);

// Yalnızca ekranın altında kalan yazılar gizlenir; betik çalışmazsa her şey görünür kalır.
if (!motionIsOff && belowFold.length) {
    gsap.set(belowFold, { autoAlpha: 0, y: distance });

    const observer = new IntersectionObserver((entries) => {
        const visible = entries.filter((entry) => entry.isIntersecting).map((entry) => entry.target);
        if (!visible.length) return;
        visible.forEach((item) => observer.unobserve(item));
        gsap.to(visible, { autoAlpha: 1, y: 0, duration: 0.7, ease: 'expo.out', stagger: 0.08, clearProps: 'all' });
    });
    belowFold.forEach((item) => observer.observe(item));
}

const searchForm = document.querySelector('[data-home-search]');
const searchInput = searchForm?.querySelector('#home-search');
const searchResults = searchForm?.querySelector('#home-search-results');
const searchUrl = searchForm?.dataset.searchUrl;
let searchRequest;
let searchTimer;

const escapeHtml = (value) => String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

const renderSearchResults = (posts) => {
    if (!searchResults) return;

    searchResults.innerHTML = posts.length
        ? posts.map((post) => `<a class="fb-search-result" href="${escapeHtml(post.url)}"><strong>${escapeHtml(post.title)}</strong><small>${escapeHtml(post.author)} · ${escapeHtml(post.excerpt || '')}</small></a>`).join('')
        : '<p class="fb-search-none">Sonuç bulunamadı.</p>';
    searchResults.hidden = false;
};

const runSearch = async () => {
    const query = searchInput.value.trim();

    if (query.length < 2 || !searchUrl) {
        if (searchResults) searchResults.hidden = true;
        return;
    }

    searchRequest?.abort();
    searchRequest = new AbortController();

    try {
        const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
            headers: { Accept: 'application/json' },
            signal: searchRequest.signal,
        });
        if (!response.ok) return;
        const payload = await response.json();
        renderSearchResults(payload.data || []);
    } catch (error) {
        if (error.name !== 'AbortError' && searchResults) searchResults.hidden = true;
    }
};

// Her tuşta değil, yazma 250 ms durduğunda ara.
searchInput?.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(runSearch, 250);
});

document.addEventListener('pointerdown', (event) => {
    if (searchForm && !searchForm.contains(event.target) && searchResults) {
        searchResults.hidden = true;
    }
});
