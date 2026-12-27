import { gsap } from 'gsap';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealItems = document.querySelectorAll('[data-reveal]');
const marketingPage = document.querySelector('.marketing-page');

if (!reducedMotion) {
    marketingPage?.classList.add('motion-enabled');
}

if (!reducedMotion && revealItems.length) {
    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            gsap.fromTo(entry.target, { autoAlpha: 0, y: 28 }, {
                autoAlpha: 1,
                y: 0,
                duration: 0.8,
                ease: 'power3.out',
                delay: Number(entry.target.dataset.revealDelay || 0),
            });
            currentObserver.unobserve(entry.target);
        });
    }, { threshold: 0.12 });

    revealItems.forEach((item) => observer.observe(item));
} else {
    revealItems.forEach((item) => {
        item.style.opacity = '1';
        item.style.visibility = 'visible';
    });
}

const mascot = document.querySelector('[data-mascot]');

if (mascot && !reducedMotion) {
    const eyes = mascot.querySelectorAll('.marketing-mascot-eye');
    const hero = mascot.closest('.marketing-hero');

    hero?.addEventListener('pointermove', (event) => {
        const bounds = hero.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width - 0.5;
        const y = (event.clientY - bounds.top) / bounds.height - 0.5;

        gsap.to(mascot, { x: x * 28, y: y * 22, duration: 0.7, ease: 'power3.out', overwrite: true });
        eyes.forEach((eye) => gsap.to(eye, { x: x * 8, y: y * 6, duration: 0.35, ease: 'power2.out', overwrite: true }));
    });
}

const heroVideo = document.querySelector('.marketing-hero-video');

heroVideo?.play().catch(() => {
    heroVideo.controls = false;
});

const searchForm = document.querySelector('[data-home-search]');
const searchInput = searchForm?.querySelector('[data-home-search-input], #home-search');
const searchResults = searchForm?.querySelector('#home-search-results');
const searchUrl = searchForm?.dataset.searchUrl;
let searchRequest;

const escapeHtml = (value) => String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

const renderSearchResults = (posts) => {
    if (!searchResults) return;

    searchResults.innerHTML = posts.length
        ? posts.map((post) => `<a class="marketing-search-result" href="${escapeHtml(post.url)}"><strong>${escapeHtml(post.title)}</strong><small>${escapeHtml(post.author)} · ${escapeHtml(post.excerpt || '')}</small></a>`).join('')
        : '<p class="marketing-search-result">Sonuç bulunamadı.</p>';
    searchResults.hidden = false;
};

searchInput?.addEventListener('input', async () => {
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
        const payload = await response.json();
        renderSearchResults(payload.data || []);
    } catch (error) {
        if (error.name !== 'AbortError' && searchResults) searchResults.hidden = true;
    }
});

document.addEventListener('pointerdown', (event) => {
    if (searchForm && !searchForm.contains(event.target) && searchResults) {
        searchResults.hidden = true;
    }
});

document.querySelectorAll('[data-drag-shell]').forEach((shell) => {
    const track = shell.querySelector('[data-drag-track]');
    let dragging = false;
    let startX = 0;
    let startScroll = 0;

    shell.addEventListener('pointerdown', (event) => {
        dragging = true;
        startX = event.clientX;
        startScroll = shell.scrollLeft;
        track.classList.add('is-dragging');
        shell.setPointerCapture(event.pointerId);
    });

    shell.addEventListener('pointermove', (event) => {
        if (!dragging) return;
        shell.scrollLeft = startScroll - (event.clientX - startX);
    });

    const stopDragging = () => {
        dragging = false;
        track.classList.remove('is-dragging');
    };

    shell.addEventListener('pointerup', stopDragging);
    shell.addEventListener('pointercancel', stopDragging);
});
