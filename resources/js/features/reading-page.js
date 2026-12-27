// Yazı sayfası: okuma ilerlemesi, kaldığın yerden devam, yazı boyutu/genişliği, okuma modu, kopyala ve yazdır.
const page = document.querySelector('[data-reading-page]');
const content = document.querySelector('[data-reading-content]');

// Kopyalama yalnızca localhost/https'te çalışır; başarısız olursa kullanıcıya söylenir.
const copyText = async (button, text) => {
    const label = button.textContent;

    try {
        await navigator.clipboard.writeText(text);
        button.textContent = 'Kopyalandı';
    } catch {
        button.textContent = 'Kopyalanamadı';
    }

    setTimeout(() => {
        button.textContent = label;
    }, 1500);
};

if (page && content) {
    // --- İlerleme: ekranın alt kenarı gövdenin yüzde kaçına ulaştı? ---
    const contentTop = () =>
        content.getBoundingClientRect().top + window.scrollY;
    const currentProgress = () => {
        const seen = window.scrollY + window.innerHeight - contentTop();

        return Math.round(
            Math.min(1, Math.max(0, seen / content.offsetHeight)) * 100,
        );
    };

    const showProgress = () => {
        const progress = currentProgress();

        document.querySelectorAll('[data-reading-progress]').forEach((bar) => {
            bar.style.width = `${progress}%`;
        });
        document.querySelectorAll('[data-reading-percent]').forEach((label) => {
            label.textContent = `%${progress}`;
        });
    };

    // --- Kaldığın yer: ilerleme arttıkça sunucuya kaydedilir ---
    let savedProgress = Number(page.dataset.savedProgress);
    let saveTimer;

    const saveProgress = () => {
        const progress = currentProgress();

        if (!page.dataset.historyUrl || progress <= savedProgress) return;

        savedProgress = progress;
        void fetch(page.dataset.historyUrl, {
            method: 'POST',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify({ progress }),
        }).catch(() => {});
    };

    const resumeAt = Number(page.dataset.savedProgress);
    document
        .querySelector('[data-resume-button]')
        ?.addEventListener('click', () => {
            const top =
                contentTop() +
                (content.offsetHeight * resumeAt) / 100 -
                window.innerHeight;
            window.scrollTo({ top: Math.max(top, contentTop() - 80) });
            document.querySelector('[data-resume]').hidden = true;
        });

    window.addEventListener(
        'scroll',
        () => {
            showProgress();
            clearTimeout(saveTimer);
            saveTimer = setTimeout(saveProgress, 1000);
        },
        { passive: true },
    );
    window.addEventListener('resize', showProgress);
    window.addEventListener('pagehide', () => {
        if (window.scrollY > 0) saveProgress();
    });

    // --- Yazı boyutu ve satır genişliği (tarayıcıda hatırlanır) ---
    const sizes = [
        { label: 'Küçük', value: '1rem' },
        { label: 'Standart', value: '1.125rem' },
        { label: 'Büyük', value: '1.3rem' },
    ];
    let sizeIndex = Number(localStorage.getItem('freshblogs_font_size') ?? 1);
    if (!sizes[sizeIndex]) sizeIndex = 1;

    const applySize = () => {
        content.style.fontSize = sizes[sizeIndex].value;
        document.querySelector('[data-reading-size-label]').textContent =
            sizes[sizeIndex].label;
        document.querySelector('[data-font-size="smaller"]').disabled =
            sizeIndex === 0;
        document.querySelector('[data-font-size="larger"]').disabled =
            sizeIndex === sizes.length - 1;
        showProgress();
    };

    document.querySelectorAll('[data-font-size]').forEach((button) => {
        button.addEventListener('click', () => {
            sizeIndex += button.dataset.fontSize === 'smaller' ? -1 : 1;
            localStorage.setItem('freshblogs_font_size', String(sizeIndex));
            applySize();
        });
    });

    const applyWidth = (width) => {
        page.dataset.readingWidth = width;
        document
            .querySelectorAll('button[data-reading-width]')
            .forEach((button) => {
                button.setAttribute(
                    'aria-pressed',
                    String(button.dataset.readingWidth === width),
                );
            });
        showProgress();
    };

    document
        .querySelectorAll('button[data-reading-width]')
        .forEach((button) => {
            button.addEventListener('click', () => {
                localStorage.setItem(
                    'freshblogs_reading_width',
                    button.dataset.readingWidth,
                );
                applyWidth(button.dataset.readingWidth);
            });
        });

    // --- Okuma modu: menü, eylemler ve yorumlar gizlenir (CSS), Esc ile çıkılır ---
    const modeButton = document.querySelector('[data-reading-mode]');
    const setReadingMode = (active) => {
        document.body.classList.toggle('fb-reading-mode', active);
        modeButton.setAttribute('aria-pressed', String(active));
        modeButton.textContent = active ? 'Moddan çık' : 'Okuma modu';
        showProgress();
    };

    modeButton.addEventListener('click', () => {
        setReadingMode(!document.body.classList.contains('fb-reading-mode'));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setReadingMode(false);
    });

    const savedWidth = localStorage.getItem('freshblogs_reading_width');
    applyWidth(
        ['narrow', 'balanced', 'wide'].includes(savedWidth)
            ? savedWidth
            : 'balanced',
    );
    applySize();

    // --- Kod bloklarına kopyala düğmesi ---
    content.querySelectorAll('pre').forEach((block) => {
        const wrapper = document.createElement('div');
        const button = document.createElement('button');

        wrapper.className = 'fb-code-block';
        button.type = 'button';
        button.textContent = 'Kopyala';
        button.addEventListener('click', () =>
            copyText(button, block.textContent),
        );
        block.tabIndex = 0;
        block.replaceWith(wrapper);
        wrapper.append(block, button);
    });
}

document
    .querySelector('[data-print]')
    ?.addEventListener('click', () => window.print());
document
    .querySelector('[data-copy-link]')
    ?.addEventListener('click', (event) => {
        void copyText(
            event.currentTarget,
            event.currentTarget.dataset.copyLink,
        );
    });
