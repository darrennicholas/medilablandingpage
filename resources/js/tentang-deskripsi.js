(() => {
    const page = document.getElementById('tdPage');
    if (!page) return;

    const form = document.getElementById('tdForm');
    const editor = document.getElementById('tdEditor');
    const input = document.getElementById('tdInput');
    const cancelBtn = document.getElementById('tdCancel');

    const previewStage = document.getElementById('tdPreviewStage');
    const previewViewport = document.getElementById('tdPreviewViewport');
    const previewCanvas = document.getElementById('tdPreviewCanvas');
    const previewDesc = document.getElementById('tdPreviewDesc');
    const previewStats = document.getElementById('tdPreviewStats');
    const statValueInputs = [...document.querySelectorAll('[data-td-stat-value]')];
    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

    const statValueHtml = (value) => {
        const raw = String(value ?? '').trim();
        const match = raw.match(/^(\d+)(\D*)$/);
        if (!match) return escText(raw);
        return escText(match[1]) + (match[2] ? `<span>${escText(match[2])}</span>` : '');
    };

    const renderStats = () => {
        if (!previewStats) return;
        previewStats.innerHTML = statValueInputs.map((el) => {
            const index = el.dataset.tdStatValue;
            const label = document.querySelector(`[data-td-stat-label="${index}"]`)?.value || '';
            return `<div><strong>${statValueHtml(el.value)}</strong><small>${escText(label)}</small></div>`;
        }).join('');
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

    const syncInput = () => {
        if (editor && input) input.value = normalizeHtml(editor.innerHTML);
    };

    function fitPreview() {
        if (!previewViewport || !previewCanvas) return;
        const width = previewViewport.clientWidth;
        const height = previewViewport.clientHeight;
        if (width > 0 && height > 0) {
            const scale = Math.min(width / 760, height / 360);
            previewCanvas.style.left = `${(width - 760 * scale) / 2}px`;
            previewCanvas.style.top = `${(height - 360 * scale) / 2}px`;
            previewCanvas.style.transform = `scale(${scale})`;
        }
    }

    function updatePreview() {
        if (!previewStage || !previewDesc) return;
        const html = editor ? normalizeHtml(editor.innerHTML) : '';
        const text = editor ? editor.textContent.trim() : '';
        const hasContent = text !== '' || Boolean(previewStats && previewStats.children.length);

        previewStage.classList.toggle('is-filled', text !== '');
        previewDesc.innerHTML = text !== '' ? html : '';
        renderStats();
        if (text !== '') requestAnimationFrame(fitPreview);
    }

    document.querySelectorAll('[data-td-stat-value], [data-td-stat-label]').forEach((el) => {
        el.addEventListener('input', () => {
            renderStats();
            if (previewStage) previewStage.classList.toggle('is-filled', Boolean(editor && editor.textContent.trim() !== ''));
            requestAnimationFrame(fitPreview);
        });
    });

    if (editor) {
        editor.addEventListener('input', () => {
            syncInput();
            updatePreview();
        });
        editor.addEventListener('keyup', syncInput);
        editor.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
        });
    }

    document.querySelectorAll('.hb-tool[data-td-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!editor) return;
            editor.focus();
            const cmd = tool.dataset.tdCmd;
            if (cmd === 'insertImage') {
                if (typeof window.admShowToast === 'function') {
                    window.admShowToast('Deskripsi singkat hanya menggunakan teks; gambar tidak diperlukan.');
                }
                return;
            }
            if (cmd === 'createLink') {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (url) document.execCommand('createLink', false, url);
            } else {
                document.execCommand(cmd, false, null);
            }
            syncInput();
            updatePreview();
        });
    });

    if (form) form.addEventListener('submit', syncInput);
    if (cancelBtn) cancelBtn.addEventListener('click', () => window.location.reload());

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewViewport) {
        new ResizeObserver(fitPreview).observe(previewViewport);
    }

    syncInput();
    updatePreview();
})();
