(() => {
    const page = document.getElementById('dhPage');
    if (!page) return;

    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
    const toast = (msg) => {
        if (typeof window.admShowToast === 'function') window.admShowToast(msg);
    };
    const parseJsonScript = (id, fallback) => {
        const el = document.getElementById(id);
        if (!el) return fallback;
        try { return JSON.parse(el.textContent) ?? fallback; } catch (err) { return fallback; }
    };
    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
    const DOWN_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    const UP_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    const CHEV_SVG = '<svg class="ly-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    const normalizeHtml = (html) => {
        let out = String(html || '');
        out = out.replace(/\r\n|\r|\n/g, '<br>');
        out = out.replace(/<\/(?:div|p)>/gi, '<br>');
        out = out.replace(/<(?:div|p)(?:\s[^>]*)?>/gi, '');
        out = out.replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>');
        out = out.replace(/^(?:\s*<br\s*\/?>)+|(?:<br\s*\/?>\s*)+$/gi, '');
        return out.trim();
    };
    const plainText = (html) => {
        const tmp = document.createElement('div');
        tmp.innerHTML = String(html || '').replace(/<br\s*\/?>/gi, ' ');
        return (tmp.textContent || '').replace(/\u00a0/g, ' ').trim();
    };

    const form = document.getElementById('dhForm');
    const drop = document.getElementById('dhDrop');
    const dropImg = document.getElementById('dhDropImg');
    const fileInput = document.getElementById('dhImage');
    const imageError = document.getElementById('dhImageError');
    const titleEditor = document.getElementById('dhTitleEditor');
    const titleInput = document.getElementById('dhTitleInput');
    const subtitleInput = document.getElementById('dhSubtitle');
    const cancelBtn = document.getElementById('dhCancel');

    let existingImage = page.dataset.existingImage || '';
    let selectedImageUrl = existingImage;
    let previewObjectUrl = '';

    const previewEls = {
        stage: document.getElementById('dhPreviewStage'),
        viewport: document.getElementById('dhPreviewViewport'),
        canvas: document.getElementById('dhPreviewCanvas'),
        img: document.getElementById('dhPreviewImg'),
        title: document.getElementById('dhPreviewTitle'),
        sub: document.getElementById('dhPreviewSub'),
    };

    const fitPreview = () => {
        const { viewport, canvas } = previewEls;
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

    const getTitleHtml = () => (titleEditor ? normalizeHtml(titleEditor.innerHTML) : '');
    const syncTitle = () => { if (titleInput) titleInput.value = getTitleHtml(); };

    const updatePreview = () => {
        const { stage, img, title, sub } = previewEls;
        if (!stage || !img || !title || !sub) return;
        const titleHtml = getTitleHtml();
        const subtitle = (subtitleInput?.value || '').trim();
        const hasContent = Boolean(plainText(titleHtml) || subtitle || selectedImageUrl);
        stage.classList.toggle('is-filled', hasContent);
        if (!hasContent) {
            title.innerHTML = '';
            sub.textContent = '';
            img.removeAttribute('src');
            img.hidden = true;
            return;
        }
        title.innerHTML = titleHtml;
        sub.textContent = subtitle;
        sub.hidden = !subtitle;
        if (selectedImageUrl) {
            img.src = selectedImageUrl;
            img.hidden = false;
        } else {
            img.removeAttribute('src');
            img.hidden = true;
        }
        requestAnimationFrame(fitPreview);
    };

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewEls.viewport) new ResizeObserver(fitPreview).observe(previewEls.viewport);

    const checkImageFile = (file) => {
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            if (imageError) { imageError.textContent = 'Gambar harus berformat JPG, PNG, atau WEBP.'; imageError.hidden = false; }
            toast('Gambar harus berformat JPG, PNG, atau WEBP.');
            return false;
        }
        if (file.size > 5 * 1024 * 1024) {
            if (imageError) { imageError.textContent = 'Ukuran gambar maksimal 5 MB.'; imageError.hidden = false; }
            toast('Ukuran gambar maksimal 5 MB.');
            return false;
        }
        return true;
    };

    const applyImageFile = (file) => {
        if (!file || !checkImageFile(file)) return false;
        if (imageError) { imageError.textContent = ''; imageError.hidden = true; }
        if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
        previewObjectUrl = URL.createObjectURL(file);
        selectedImageUrl = previewObjectUrl;
        if (dropImg) { dropImg.src = previewObjectUrl; dropImg.hidden = false; }
        drop?.classList.add('is-filled');
        updatePreview();
        return true;
    };

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        if (!applyImageFile(file)) fileInput.value = '';
    });

    if (drop) {
        ['dragenter', 'dragover'].forEach((evt) => drop.addEventListener(evt, (e) => {
            e.preventDefault();
            drop.classList.add('is-dragover');
        }));
        ['dragleave', 'dragend'].forEach((evt) => drop.addEventListener(evt, () => drop.classList.remove('is-dragover')));
        drop.addEventListener('drop', (e) => {
            e.preventDefault();
            drop.classList.remove('is-dragover');
            const file = e.dataTransfer?.files?.[0];
            if (!file) return;
            if (!applyImageFile(file)) return;
            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                if (fileInput) fileInput.files = dt.files;
            } catch (err) { /* biarkan preview tetap tampil */ }
        });
    }

    titleEditor?.addEventListener('input', () => { syncTitle(); updatePreview(); });
    titleEditor?.addEventListener('keyup', syncTitle);
    titleEditor?.addEventListener('blur', () => { syncTitle(); updatePreview(); });
    titleEditor?.addEventListener('paste', (e) => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
        document.execCommand('insertText', false, text);
    });

    document.querySelectorAll('.hb-tool[data-dh-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!titleEditor) return;
            const cmd = tool.dataset.dhCmd;
            titleEditor.focus();
            if (cmd === 'createLink') {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (!url) return;
                const safeUrl = /^(https?:|\/|#|mailto:)/i.test(url) ? url : `https://${url}`;
                document.execCommand('createLink', false, safeUrl);
            } else {
                document.execCommand(cmd, null, null);
            }
            syncTitle();
            updatePreview();
        });
    });

    subtitleInput?.addEventListener('input', updatePreview);
    cancelBtn?.addEventListener('click', () => window.location.reload());

    /* ---------- Daftar dokter pada hero banner ---------- */
    const options = parseJsonScript('dhOptionsData', []);
    const rowData = parseJsonScript('dhRowData', []);
    const rowMap = new Map((Array.isArray(rowData) ? rowData : []).map((r) => [String(r.slug), r]));
    const rowsEl = document.getElementById('dhRows');
    const tableEl = document.getElementById('dhTable');
    const emptyEl = document.getElementById('dhEmpty');
    const noResult = document.getElementById('dhNoResult');
    const pagerBtns = document.getElementById('dhPagerBtns');
    const pagerInfo = document.getElementById('dhPagerInfo');
    const paginationEl = document.getElementById('dhPagination');
    const searchInput = document.getElementById('dhSearch');
    const statusBtn = document.getElementById('dhStatusBtn');
    const addRowBtn = document.getElementById('dhAddRow');
    let nextRow = Number(page.dataset.nextRow || 0);

    const optionsHtml = '<option value="">Pilih dokter yang ingin ditampilkan</option>'
        + (Array.isArray(options) ? options : []).map((o) => `<option value="${escAttr(o.slug)}">${escText(o.name)}</option>`).join('');

    const rowHtml = (idx) => `
        <div class="lh-row" data-dh-row data-slug="" data-search="" data-status="">
            <button type="button" class="lc-trash" data-dh-remove aria-label="Hapus dokter" title="Hapus">${TRASH_SVG}</button>
            <div class="lh-order ly-urutan">
                <button type="button" class="ly-move" data-dh-move="1" aria-label="Turunkan urutan" title="Turunkan">${DOWN_SVG}</button>
                <span class="ly-order-num"></span>
                <button type="button" class="ly-move" data-dh-move="-1" aria-label="Naikkan urutan" title="Naikkan">${UP_SVG}</button>
            </div>
            <span class="lc-doc-select lh-select">
                <select name="items[${idx}][slug]" class="ly-select" data-dh-select aria-label="Pilih dokter">${optionsHtml}</select>
                ${CHEV_SVG}
            </span>
            <span class="lh-badge"><span class="ly-badge is-draft" hidden>Draft</span></span>
            <span class="lh-meta is-empty"><small>Dibuat: —</small><small>Diperbarui: —</small></span>
        </div>`;

    const getRows = () => (rowsEl ? [...rowsEl.querySelectorAll('[data-dh-row]')] : []);
    const PAGE_SIZE = 10;
    let currentPage = 1;

    function renumber() {
        const all = getRows();
        all.forEach((row, i) => {
            const num = row.querySelector('.ly-order-num');
            if (num) num.textContent = String(i + 1);
            const up = row.querySelector('[data-dh-move="-1"]');
            const down = row.querySelector('[data-dh-move="1"]');
            if (up) up.disabled = i === 0;
            if (down) down.disabled = i === all.length - 1;
        });
    }

    function applyFilters() {
        const all = getRows();
        const q = (searchInput?.value || '').trim().toLowerCase();
        const onlyPublished = Boolean(statusBtn?.classList.contains('is-active'));
        const filtered = all.filter((row) => {
            const matchText = !q || (row.dataset.search || '').includes(q);
            const matchStatus = !onlyPublished || row.dataset.status === 'published';
            return matchText && matchStatus;
        });
        const total = filtered.length;
        const pageCount = Math.max(1, Math.ceil(total / PAGE_SIZE));
        currentPage = Math.min(Math.max(1, currentPage), pageCount);
        const start = total === 0 ? 0 : (currentPage - 1) * PAGE_SIZE;
        const end = Math.min(total, start + PAGE_SIZE);
        const visible = new Set(filtered.slice(start, end));

        all.forEach((row) => { row.hidden = !visible.has(row); });
        if (tableEl) tableEl.hidden = all.length === 0;
        if (emptyEl) emptyEl.hidden = all.length > 0;
        if (noResult) noResult.hidden = !(all.length > 0 && total === 0);
        if (paginationEl) paginationEl.hidden = all.length === 0;

        if (pagerBtns) {
            let html = `<button type="button" class="ly-page-btn" data-dh-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
            for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-dh-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
            }
            html += `<button type="button" class="ly-page-btn" data-dh-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
            pagerBtns.innerHTML = html;
        }
        if (pagerInfo) {
            pagerInfo.textContent = total === 0 ? '0 dari 0 dokter' : `${start + 1}–${end} dari ${total} dokter`;
        }
    }

    function applyRowSelection(row, select) {
        const slug = select.value;
        const info = rowMap.get(slug);
        const opt = select.options[select.selectedIndex];
        row.dataset.slug = slug;
        row.dataset.search = slug ? ((opt?.textContent || '') + ' ' + slug).toLowerCase() : '';
        row.dataset.status = slug && info ? info.status : '';
        const badge = row.querySelector('.lh-badge .ly-badge');
        if (badge) {
            if (slug && info) {
                badge.hidden = false;
                badge.textContent = info.status_label;
                badge.classList.toggle('is-draft', info.status === 'draft');
            } else {
                badge.hidden = true;
                badge.textContent = 'Draft';
                badge.classList.add('is-draft');
            }
        }
        const meta = row.querySelector('.lh-meta');
        if (meta) {
            meta.classList.toggle('is-empty', !slug);
            meta.innerHTML = `<small>Dibuat: ${slug && info ? escText(info.created_text) : '—'}</small><small>Diperbarui: ${slug && info ? escText(info.updated_text) : '—'}</small>`;
        }
    }

    addRowBtn?.addEventListener('click', () => {
        if (!rowsEl) return;
        rowsEl.insertAdjacentHTML('beforeend', rowHtml(nextRow++));
        renumber();
        currentPage = Math.max(1, Math.ceil(getRows().length / PAGE_SIZE));
        applyFilters();
    });

    rowsEl?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-dh-remove]');
        if (rm) {
            rm.closest('[data-dh-row]')?.remove();
            renumber();
            applyFilters();
            return;
        }
        const moveBtn = e.target.closest('[data-dh-move]');
        if (!moveBtn || moveBtn.disabled) return;
        const row = moveBtn.closest('[data-dh-row]');
        if (!row) return;
        const dir = Number(moveBtn.dataset.dhMove);
        if (dir < 0 && row.previousElementSibling) rowsEl.insertBefore(row, row.previousElementSibling);
        else if (dir > 0 && row.nextElementSibling) rowsEl.insertBefore(row.nextElementSibling, row);
        else return;
        renumber();
        applyFilters();
    });

    rowsEl?.addEventListener('change', (e) => {
        const select = e.target.closest('[data-dh-select]');
        if (!select) return;
        const row = select.closest('[data-dh-row]');
        if (!row) return;
        const slug = select.value;
        if (slug && getRows().some((r) => r !== row && r.dataset.slug === slug)) {
            toast('Dokter ini sudah dipilih di baris lain.');
            select.value = row.dataset.slug || '';
            return;
        }
        applyRowSelection(row, select);
        applyFilters();
    });

    searchInput?.addEventListener('input', () => { currentPage = 1; applyFilters(); });
    statusBtn?.addEventListener('click', () => {
        const active = statusBtn.classList.toggle('is-active');
        statusBtn.setAttribute('aria-pressed', String(active));
        currentPage = 1;
        applyFilters();
    });
    pagerBtns?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-dh-page]');
        if (!btn || btn.disabled) return;
        currentPage = Number(btn.dataset.dhPage);
        applyFilters();
    });

    renumber();
    applyFilters();

    form?.addEventListener('submit', (e) => {
        syncTitle();
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan hero banner ke website utama...'
                : 'Menyimpan hero banner sebagai draft...');
        }
    });

    updatePreview();
})();
