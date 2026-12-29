/**
 * Yazı editörü: Markdown araç çubuğu, canlı önizleme, görsel yükleme ve tarayıcıda taslak kaydı.
 */
const form = document.querySelector('#post-editor');

if (form) {
    const body = form.querySelector('#body');
    const status = form.querySelector('[data-editor-status]');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const maxBytes = Number(form.dataset.maxBytes);
    const maxMegabytes = (maxBytes / 1048576).toLocaleString('tr-TR', { maximumFractionDigits: 1 });

    const post = async (url, data) => {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json' },
            body: data,
        });
        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(response.status === 422 ? result.message : 'İşlem tamamlanamadı. Lütfen tekrar dene.');
        }

        return result;
    };

    /* --- Araç çubuğu --- */

    // execCommand, metni eklerken tarayıcının geri alma (Ctrl+Z) geçmişini korur.
    const insert = (text) => {
        body.focus();

        if (!document.execCommand('insertText', false, text)) {
            body.setRangeText(text, body.selectionStart, body.selectionEnd, 'end');
            body.dispatchEvent(new Event('input', { bubbles: true }));
        }
    };

    const wrap = (before, after, placeholder) => {
        const start = body.selectionStart;
        const text = body.value.slice(start, body.selectionEnd) || placeholder;
        insert(before + text + after);
        body.setSelectionRange(start + before.length, start + before.length + text.length);
    };

    const prefixLines = (prefix) => {
        const start = body.value.lastIndexOf('\n', body.selectionStart - 1) + 1;
        const lineEnd = body.value.indexOf('\n', body.selectionEnd);
        const end = lineEnd === -1 ? body.value.length : lineEnd;
        const lines = body.value.slice(start, end).split('\n');
        const needsBlankLine = start > 1 && body.value.slice(start - 2, start) !== '\n\n';
        body.setSelectionRange(start, end);
        insert((needsBlankLine ? '\n' : '') + lines.map((line, index) => prefix(index) + line).join('\n'));
    };

    const actions = {
        bold: () => wrap('**', '**', 'kalın metin'),
        italic: () => wrap('*', '*', 'eğik metin'),
        heading: () => prefixLines(() => '## '),
        subheading: () => prefixLines(() => '### '),
        list: () => prefixLines(() => '- '),
        ordered: () => prefixLines((index) => `${index + 1}. `),
        quote: () => prefixLines(() => '> '),
        code: () => {
            const isBlock = body.value.slice(body.selectionStart, body.selectionEnd).includes('\n');
            wrap(isBlock ? '```\n' : '`', isBlock ? '\n```' : '`', 'kod');
        },
        link: () => {
            const start = body.selectionStart;
            const text = body.value.slice(start, body.selectionEnd) || 'bağlantı metni';
            insert(`[${text}](https://)`);
            const urlEnd = start + text.length + 3 + 'https://'.length;
            body.setSelectionRange(urlEnd, urlEnd);
        },
        image: () => form.querySelector('[data-inline-image]').click(),
    };

    form.querySelectorAll('[data-md]').forEach((button) => {
        button.addEventListener('click', () => {
            // Geniş ekranda önizleme metnin yanında durur, dar ekranda metne dönmek gerekir.
            if (!isWide.matches) {
                showPreview(false);
            }

            actions[button.dataset.md]();
        });
    });

    body.addEventListener('keydown', (event) => {
        const shortcut = { b: 'bold', i: 'italic', k: 'link' }[event.key.toLowerCase()];

        if ((event.ctrlKey || event.metaKey) && !event.altKey && !event.shiftKey && shortcut) {
            event.preventDefault();
            actions[shortcut]();
        }
    });

    /* --- Metin içi görsel --- */

    const uploadInlineImage = async (file) => {
        if (file.size > maxBytes) {
            status.textContent = `Görsel en fazla ${maxMegabytes} MB olabilir.`;

            return;
        }

        const data = new FormData();
        data.append('image', file);
        status.textContent = 'Görsel yükleniyor…';

        try {
            const { url } = await post(form.dataset.uploadUrl, data);
            const alt = file.name.replace(/\.[^.]+$/, '').replace(/[[\]]/g, '');
            insert(`\n\n![${alt}](${url})\n\n`);
            status.textContent = 'Görsel metne eklendi.';
        } catch (error) {
            status.textContent = error.message;
        }
    };

    form.querySelector('[data-inline-image]').addEventListener('change', async ({ target }) => {
        if (target.files[0]) {
            await uploadInlineImage(target.files[0]);
        }

        target.value = '';
    });

    body.addEventListener('paste', (event) => {
        const image = [...event.clipboardData.files].find((file) => file.type.startsWith('image/'));

        if (image) {
            event.preventDefault();
            uploadInlineImage(image);
        }
    });

    /* --- Canlı önizleme: geniş ekranda metnin yanında, dar ekranda metnin yerinde açılır --- */

    const preview = form.querySelector('[data-preview]');
    const previewContent = form.querySelector('[data-preview-content]');
    const previewButton = form.querySelector('[data-preview-toggle]');
    const box = form.querySelector('.fb-editor-box');
    const isWide = window.matchMedia('(min-width: 1100px)');
    let previewTimer;
    let previewRequest = 0;

    const renderPreview = async () => {
        const request = ++previewRequest;
        const data = new FormData();
        data.append('body', body.value);

        try {
            const { html } = await post(form.dataset.previewUrl, data);

            if (request === previewRequest) {
                previewContent.innerHTML = html || '<p>Önizlenecek içerik yok.</p>';
            }
        } catch (error) {
            previewContent.textContent = error.message;
        }
    };

    const showPreview = (visible) => {
        preview.hidden = !visible;
        box.classList.toggle('is-previewing', visible);
        previewButton.setAttribute('aria-pressed', String(visible));
        previewButton.textContent = visible ? 'Önizlemeyi kapat' : 'Önizleme';

        if (visible) {
            renderPreview();
        }
    };

    previewButton.addEventListener('click', () => showPreview(preview.hidden));

    /* --- Sayaçlar --- */

    const stats = form.querySelector('[data-editor-stats]');
    const updateStats = () => {
        const words = body.value.split(/\s+/).filter(Boolean).length;
        stats.textContent = `${words} kelime · yaklaşık ${Math.max(1, Math.ceil(words / 200))} dk okuma`;
    };

    form.querySelectorAll('[data-count]').forEach((field) => {
        const counter = document.createElement('small');
        counter.className = 'fb-editor-count';
        field.after(counter);
        const update = () => {
            counter.textContent = `${field.value.length}/${field.maxLength}`;
        };
        field.addEventListener('input', update);
        update();
    });

    body.addEventListener('input', () => {
        updateStats();
        clearTimeout(previewTimer);

        if (!preview.hidden) {
            previewTimer = setTimeout(renderPreview, 500);
        }
    });
    updateStats();

    /* --- Yayın durumu, etiket önerileri ve dosya alanları --- */

    const statusSelect = form.querySelector('#status');
    const scheduleField = form.querySelector('[data-schedule-field]');
    const scheduleInput = form.querySelector('#published_at');
    const updateSchedule = () => {
        const scheduled = statusSelect.value === 'scheduled';
        scheduleField.hidden = !scheduled;
        scheduleInput.required = scheduled;
    };
    statusSelect.addEventListener('change', updateSchedule);
    updateSchedule();

    const tags = form.querySelector('#tags');
    form.querySelectorAll('[data-tag]').forEach((button) => {
        button.addEventListener('click', () => {
            const names = tags.value.split(',').map((name) => name.trim()).filter(Boolean);
            const tag = button.dataset.tag;
            tags.value = (names.includes(tag) ? names.filter((name) => name !== tag) : [...names, tag]).join(', ');
            tags.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });

    const cover = form.querySelector('[data-cover-preview]');
    const savedCover = cover.getAttribute('src');

    form.querySelectorAll('.fb-editor-file input').forEach((input) => {
        input.addEventListener('change', () => {
            const label = input.nextElementSibling;
            const files = [...input.files];
            const tooLarge = files.find((file) => file.size > maxBytes);

            if (tooLarge) {
                input.value = '';
                label.textContent = `“${tooLarge.name}” ${maxMegabytes} MB sınırını aşıyor.`;
            } else if (files.length === 0) {
                label.textContent = label.dataset.empty;
            } else {
                label.textContent = files.length === 1 ? files[0].name : `${files.length} görsel seçildi`;
            }

            if (input.id === 'cover_image') {
                cover.src = input.files[0] ? URL.createObjectURL(input.files[0]) : savedCover;
                cover.hidden = !input.files[0] && !savedCover;
            }
        });
    });

    /* --- Tarayıcıda taslak kaydı --- */

    const draftKey = form.dataset.draftKey;
    const draftFields = ['title', 'excerpt', 'body', 'tags'].map((id) => form.querySelector(`#${id}`));
    const notice = document.querySelector('[data-draft-notice]');
    const readDraft = () => {
        try {
            return JSON.parse(localStorage.getItem(draftKey));
        } catch {
            return null;
        }
    };
    const writeDraft = (extra = {}) => {
        const draft = { savedAt: Date.now(), ...extra };
        draftFields.forEach((field) => {
            draft[field.id] = field.value;
        });
        localStorage.setItem(draftKey, JSON.stringify(draft));
    };

    let draft = readDraft();

    // Sunucu bu taslaktan sonra bir kayıt yaptıysa taslağa artık gerek yoktur.
    if (draft?.submitted && !form.dataset.hasErrors && Number(form.dataset.lastSaved) + 1000 >= draft.savedAt) {
        localStorage.removeItem(draftKey);
        draft = null;
    }

    if (draft && !form.dataset.hasErrors && draftFields.some((field) => (draft[field.id] ?? '') !== field.value)) {
        notice.hidden = false;
        notice.querySelector('[data-draft-time]').textContent = new Date(draft.savedAt).toLocaleString('tr-TR', { dateStyle: 'medium', timeStyle: 'short' });
    }

    document.querySelector('[data-draft-restore]').addEventListener('click', () => {
        draftFields.forEach((field) => {
            field.value = draft[field.id] ?? '';
            field.dispatchEvent(new Event('input', { bubbles: true }));
        });
        notice.hidden = true;
    });
    document.querySelector('[data-draft-discard]').addEventListener('click', () => {
        localStorage.removeItem(draftKey);
        notice.hidden = true;
    });

    let draftTimer;
    draftFields.forEach((field) => {
        field.addEventListener('input', () => {
            clearTimeout(draftTimer);
            draftTimer = setTimeout(() => {
                writeDraft();
                status.textContent = `Taslak bu tarayıcıda saklandı · ${new Date().toLocaleTimeString('tr-TR', { timeStyle: 'short' })}`;
            }, 600);
        });
    });
    form.addEventListener('submit', (event) => {
        clearTimeout(draftTimer);

        // Toplam boyut sunucu sınırını aşarsa istek hiç işlenmez; kullanıcıyı göndermeden önce uyar.
        const totalBytes = [...form.querySelectorAll('.fb-editor-file input')].flatMap((input) => [...input.files]).reduce((total, file) => total + file.size, 0);

        if (totalBytes + 300000 > Number(form.dataset.maxPostBytes)) {
            event.preventDefault();
            const label = form.querySelector('#images').nextElementSibling;
            label.textContent = 'Seçilen görsellerin toplamı çok büyük. Daha az görsel seçip kaydet, kalanları düzenleyerek ekle.';
            label.scrollIntoView({ block: 'center' });

            return;
        }

        writeDraft({ submitted: true });
    });
}
