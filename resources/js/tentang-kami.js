(() => {
    const page = document.getElementById('aboutCmsPage');
    if (!page) return;

    const form = document.getElementById('aboutForm');
    const editor = document.getElementById('aboutTitleEditor');
    const titleInput = document.getElementById('aboutTitleInput');
    const subtitleInput = document.getElementById('aboutSubtitle');
    const cancelBtn = document.getElementById('aboutCancel');
    const imageError = document.getElementById('aboutImageError');

    const previewStage = document.getElementById('aboutPreviewStage');
    const previewViewport = document.getElementById('aboutPreviewViewport');
    const previewCanvas = document.getElementById('aboutPreviewCanvas');
    const previewLabel = document.getElementById('aboutPreviewLabel');
    const previewLines = document.getElementById('aboutPreviewLines');

    const slotSrc = {
        1: page.getAttribute('data-image-1') || '',
        2: page.getAttribute('data-image-2') || '',
        3: page.getAttribute('data-image-3') || '',
    };
    const objectUrls = { 1: null, 2: null, 3: null };

    const escapeAttr = (value) => String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escapeText = (value) => String(value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

    /* ---------- gambar 1-3 ---------- */
    const showImageError = (message) => {
        if (!imageError) return;
        imageError.textContent = message || '';
        imageError.hidden = !message;
    };

    const validateFile = (file) => {
        if (!file) return 'Pilih gambar terlebih dahulu.';
        if (!['image/jpeg', 'image/png'].includes(file.type)) return 'Gambar harus berformat JPG atau PNG.';
        if (file.size > 5 * 1024 * 1024) return 'Ukuran gambar maksimal 5 MB.';
        return '';
    };

    document.querySelectorAll('.about-upload').forEach((box) => {
        const slot = box.dataset.slot;
        const input = box.querySelector('input[type="file"]');
        const img = box.querySelector('.about-upload-img');
        const plus = box.querySelector('.about-upload-plus');
        const cap = box.querySelector('.about-upload-cap');
        const uploadBtn = box.querySelector('.about-upload-btn');
        if (!input) return;

        if (uploadBtn) uploadBtn.addEventListener('click', () => input.click());

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file) return;
            const error = validateFile(file);
            if (error) {
                showImageError(error);
                input.value = '';
                return;
            }
            showImageError('');

            if (objectUrls[slot]) URL.revokeObjectURL(objectUrls[slot]);
            const objectUrl = URL.createObjectURL(file);
            objectUrls[slot] = objectUrl;
            slotSrc[slot] = objectUrl;

            box.classList.add('is-filled');
            if (img) { img.src = objectUrl; img.hidden = false; }
            if (plus) plus.hidden = true;
            if (cap) cap.textContent = `Gambar ${slot}`;
            if (uploadBtn) uploadBtn.textContent = 'Ganti Gambar';

            if (editor) {
                editor.querySelectorAll(`img.about-token[data-slot="${slot}"]`).forEach((tokenImg) => {
                    tokenImg.src = objectUrl;
                });
            }

            syncTitle();
            updatePreview();
        });
    });

    /* ---------- editor judul ---------- */
    const normalizeHtml = (html) => {
        let out = String(html || '');
        out = out.replace(/\r\n|\r|\n/g, '<br>');
        out = out.replace(/<\/(?:div|p)>/gi, '<br>');
        out = out.replace(/<(?:div|p)(?:\s[^>]*)?>/gi, '');
        out = out.replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>');
        out = out.replace(/^(?:\s*<br\s*\/?>)+|(?:<br\s*\/?>\s*)+$/gi, '');
        return out.trim();
    };

    function serializeTitle() {
        if (!editor) return '';
        const clone = editor.cloneNode(true);
        clone.querySelectorAll('img.about-token').forEach((img) => {
            const slot = img.getAttribute('data-slot') || '1';
            img.replaceWith(document.createTextNode(`{gambar${slot}}`));
        });
        return normalizeHtml(clone.innerHTML);
    }

    const syncTitle = () => {
        if (titleInput) titleInput.value = serializeTitle();
    };

    if (editor) {
        editor.addEventListener('input', () => {
            syncTitle();
            updatePreview();
        });
        editor.addEventListener('keyup', syncTitle);
        editor.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
        });
    }

    document.querySelectorAll('.hb-tool[data-about-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!editor) return;
            editor.focus();
            const cmd = tool.dataset.aboutCmd;
            if (cmd === 'insertImage') {
                if (typeof window.admShowToast === 'function') {
                    window.admShowToast('Gunakan kotak Gambar di atas untuk mengganti gambar.');
                }
                return;
            }
            if (cmd === 'createLink') {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (url) document.execCommand('createLink', false, url);
            } else {
                document.execCommand(cmd, false, null);
            }
            syncTitle();
            updatePreview();
        });
    });

    /* ---------- preview ---------- */
    function fitPreview() {
        if (!previewViewport || !previewCanvas) return;
        const width = previewViewport.clientWidth;
        const height = previewViewport.clientHeight;
        if (width > 0 && height > 0) {
            const scale = Math.min(width / 760, height / 360);
            previewCanvas.style.left = `${(width - 760 * scale) / 2}px`;
            previewCanvas.style.top = `${(height - 360 * scale) / 2}px`;
            previewCanvas.style.transform = `scale(${scale})`;
            previewCanvas.style.setProperty('--pv-scale', String(scale));
        }
    }

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewViewport) {
        new ResizeObserver(fitPreview).observe(previewViewport);
    }

    function buildPreviewHtml(html) {
        return html.replace(/\{\s*gambar\s*([123])\s*\}/gi, (match, slot) => {
            const src = slotSrc[slot];
            if (!src) return '';
            return `<img class="pill p${slot}" src="${escapeAttr(src)}" alt="">`;
        });
    }

    function updatePreview() {
        if (!previewStage || !previewLines || !previewLabel) return;

        const titleHtml = serializeTitle();
        const label = subtitleInput ? subtitleInput.value.trim() : '';

        previewLabel.textContent = label;

        const withImages = buildPreviewHtml(titleHtml);
        const lines = withImages.split(/<br\s*\/?>/i).map((line) => line.trim()).filter((line) => line !== '');
        previewLines.innerHTML = lines.map((line) => `<div class="ap-line">${line}</div>`).join('');

        const filled = label !== '' || lines.length > 0;
        previewStage.classList.toggle('is-filled', filled);
        if (filled) requestAnimationFrame(fitPreview);
    }

    if (subtitleInput) subtitleInput.addEventListener('input', updatePreview);

    if (form) {
        form.addEventListener('submit', () => {
            syncTitle();
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            window.location.href = window.location.pathname;
        });
    }

    // Inisialisasi.
    syncTitle();
    updatePreview();
})();
