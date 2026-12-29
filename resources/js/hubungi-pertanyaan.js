(() => {
    const page = document.getElementById('hqPage');
    if (!page) return;

    const normalizeHtml = (html) => {
        let out = String(html || '');
        out = out.replace(/\r\n|\r|\n/g, '<br>');
        out = out.replace(/<\/(?:div|p)>/gi, '<br>');
        out = out.replace(/<(?:div|p)(?:\s[^>]*)?>/gi, '');
        out = out.replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>');
        out = out.replace(/^(?:\s*<br\s*\/?>)+|(?:<br\s*\/?>\s*)+$/gi, '');
        return out.trim();
    };
    const esc = (value) => String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const form = document.getElementById('hqForm');
    const headingEditor = document.getElementById('hqHeadingEditor');
    const headingInput = document.getElementById('hqHeadingInput');
    const subtitleInput = document.getElementById('hqSubtitle');
    const preview = {
        viewport: document.getElementById('hqPreviewViewport'),
        canvas: document.getElementById('hqPreviewCanvas'),
        title: document.getElementById('hqPreviewTitle'),
        desc: document.getElementById('hqPreviewDesc'),
    };

    const fitPreview = () => {
        const { viewport, canvas } = preview;
        if (!viewport || !canvas) return;
        const width = viewport.clientWidth;
        if (!width) return;
        const scale = width / 512;
        canvas.style.transform = `scale(${scale})`;
        viewport.style.height = `${Math.ceil(canvas.scrollHeight * scale)}px`;
    };

    const syncHeading = () => {
        if (headingEditor && headingInput) headingInput.value = normalizeHtml(headingEditor.innerHTML);
    };

    const updatePreview = () => {
        if (preview.title) {
            const html = normalizeHtml(headingEditor?.innerHTML || '');
            preview.title.innerHTML = html;
            preview.title.hidden = preview.title.textContent.trim() === '';
        }
        if (preview.desc) {
            const text = String(subtitleInput?.value || '').replace(/\r\n|\r/g, '\n').trim();
            preview.desc.innerHTML = text ? esc(text).replace(/\n/g, '<br>') : '';
            preview.desc.hidden = text === '';
        }
        fitPreview();
    };

    headingEditor?.addEventListener('input', () => { syncHeading(); updatePreview(); });
    headingEditor?.addEventListener('keyup', syncHeading);
    headingEditor?.addEventListener('blur', () => { syncHeading(); updatePreview(); });
    headingEditor?.addEventListener('paste', (e) => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
        document.execCommand('insertText', false, text);
    });

    document.querySelectorAll('.hb-tool[data-hq-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!headingEditor) return;
            headingEditor.focus();
            const cmd = tool.dataset.hqCmd;
            if (cmd === 'createLink') {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (!url) return;
                const safe = /^(https?:|\/|#|mailto:)/i.test(url) ? url : `https://${url}`;
                document.execCommand('createLink', false, safe);
            } else {
                document.execCommand(cmd, null, null);
            }
            syncHeading();
            updatePreview();
        });
    });

    subtitleInput?.addEventListener('input', updatePreview);

    form?.addEventListener('submit', (e) => {
        syncHeading();
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan kirim pertanyaan ke website utama...'
                : 'Menyimpan kirim pertanyaan sebagai draft...');
        }
    });

    window.addEventListener('resize', fitPreview);
    updatePreview();
    fitPreview();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => { updatePreview(); fitPreview(); });
})();
