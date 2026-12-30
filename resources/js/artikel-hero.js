(() => {
    const page = document.getElementById('ahPage');
    if (!page) return;

    const form = document.getElementById('ahForm');
    const editor = document.getElementById('ahTitleEditor');
    const titleInput = document.getElementById('ahTitleInput');
    const subtitleInput = document.getElementById('ahSubtitle');
    const placeholderInput = document.getElementById('ahEmailPlaceholder');
    const cancelBtn = document.getElementById('ahCancel');

    const preview = {
        viewport: document.getElementById('ahPreviewViewport'),
        canvas: document.getElementById('ahPreviewCanvas'),
        title: document.getElementById('ahPreviewTitle'),
        sub: document.getElementById('ahPreviewSub'),
        placeholder: document.getElementById('ahPreviewPlaceholder'),
    };

    const normalizeHtml = (html) => {
        let out = String(html || '');
        out = out.replace(/\r\n|\r|\n/g, '<br>');
        out = out.replace(/<\/(?:div|p)>/gi, '<br>');
        out = out.replace(/<(?:div|p)(?:\s[^>]*)?>/gi, '');
        out = out.replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>');
        out = out.replace(/^(?:\s*<br\s*\/?>)+|(?:<br\s*\/?>\s*)+$/gi, '');
        return out.trim();
    };

    const syncTitle = () => {
        if (editor && titleInput) titleInput.value = normalizeHtml(editor.innerHTML);
    };

    const fitPreview = () => {
        const { viewport, canvas } = preview;
        if (!viewport || !canvas) return;
        const width = viewport.clientWidth;
        const height = viewport.clientHeight;
        if (width > 0 && height > 0) {
            const scale = Math.min(width / 760, height / 360);
            canvas.style.left = `${(width - 760 * scale) / 2}px`;
            canvas.style.top = `${(height - 360 * scale) / 2}px`;
            canvas.style.transform = `scale(${scale})`;
        }
    };

    const updatePreview = () => {
        if (preview.title && editor) preview.title.innerHTML = normalizeHtml(editor.innerHTML);
        if (preview.sub && subtitleInput) preview.sub.textContent = subtitleInput.value.trim();
        if (preview.placeholder && placeholderInput) preview.placeholder.textContent = placeholderInput.value.trim();
        requestAnimationFrame(fitPreview);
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

    document.querySelectorAll('.hb-tool[data-ah-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!editor) return;
            editor.focus();
            const cmd = tool.dataset.ahCmd;
            if (cmd === 'insertImage') {
                if (typeof window.admShowToast === 'function') window.admShowToast('Sisipkan gambar tidak tersedia untuk judul hero banner.');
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

    subtitleInput?.addEventListener('input', updatePreview);
    placeholderInput?.addEventListener('input', updatePreview);

    form?.addEventListener('submit', (e) => {
        syncTitle();
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading();
        }
    });

    cancelBtn?.addEventListener('click', () => window.location.reload());

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && preview.viewport) new ResizeObserver(fitPreview).observe(preview.viewport);

    fitPreview();
    updatePreview();
})();
