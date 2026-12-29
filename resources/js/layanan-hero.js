(() => {
    const page = document.getElementById('lhPage');
    if (!page) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
    const toast = (msg) => {
        if (typeof window.admShowToast === 'function') window.admShowToast(msg);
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
    const plainText = (html) => {
        const tmp = document.createElement('div');
        tmp.innerHTML = String(html || '').replace(/<br\s*\/?>/gi, ' ');
        return (tmp.textContent || '').replace(/\u00a0/g, ' ').trim();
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

    const form = document.getElementById('lhForm');
    const drop = document.getElementById('lhDrop');
    const dropImg = document.getElementById('lhDropImg');
    const fileInput = document.getElementById('lhImage');
    const imageError = document.getElementById('lhImageError');
    const titleEditor = document.getElementById('lhTitleEditor');
    const titleInput = document.getElementById('lhTitleInput');
    const subtitleInput = document.getElementById('lhSubtitle');
    const cancelBtn = document.getElementById('lhCancel');
    const options = parseJsonScript('lhOptionsData', []);
    const rowData = parseJsonScript('lhRowData', []);
    const rowMap = new Map((Array.isArray(rowData) ? rowData : []).map((r) => [String(r.slug), r]));

    const rowsEl = document.getElementById('lhRows');
    const tableEl = document.getElementById('lhTable');
    const emptyEl = document.getElementById('lhEmpty');
    const noResult = document.getElementById('lhNoResult');
    const pagerBtns = document.getElementById('lhPagerBtns');
    const pagerInfo = document.getElementById('lhPagerInfo');
    const searchInput = document.getElementById('lhSearch');
    const statusBtn = document.getElementById('lhStatusBtn');
    const addRowBtn = document.getElementById('lhAddRow');

    let existingImage = page.dataset.existingImage || '';
    let selectedImageUrl = existingImage;
    let previewObjectUrl = '';
    let nextRow = Number(page.dataset.nextRow || 0);

    /* ---------- Preview live ---------- */
    const previewEls = {
        stage: document.getElementById('lhPreviewStage'),
        viewport: document.getElementById('lhPreviewViewport'),
        canvas: document.getElementById('lhPreviewCanvas'),
        img: document.getElementById('lhPreviewImg'),
        title: document.getElementById('lhPreviewTitle'),
        sub: document.getElementById('lhPreviewSub'),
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

    /* ---------- Upload gambar hero ---------- */
    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            if (imageError) { imageError.textContent = 'Gambar harus berformat JPG, PNG, atau WEBP.'; imageError.hidden = false; }
            fileInput.value = '';
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            if (imageError) { imageError.textContent = 'Ukuran gambar maksimal 5 MB.'; imageError.hidden = false; }
            fileInput.value = '';
            return;
        }
        if (imageError) { imageError.textContent = ''; imageError.hidden = true; }
        if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
        previewObjectUrl = URL.createObjectURL(file);
        selectedImageUrl = previewObjectUrl;
        if (dropImg) { dropImg.src = previewObjectUrl; dropImg.hidden = false; }
        drop?.classList.add('is-filled');
        updatePreview();
    });

    /* ---------- Editor judul ---------- */
    titleEditor?.addEventListener('input', () => { syncTitle(); updatePreview(); });
    titleEditor?.addEventListener('keyup', syncTitle);
    titleEditor?.addEventListener('blur', () => { syncTitle(); updatePreview(); });
    titleEditor?.addEventListener('paste', (e) => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
        document.execCommand('insertText', false, text);
    });

    document.querySelectorAll('.hb-tool[data-lh-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!titleEditor) return;
            const cmd = tool.dataset.lhCmd;
            if (cmd === 'insertImage') {
                toast('Gambar diunggah dari bagian Gambar.');
                return;
            }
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

    /* ---------- Daftar layanan ---------- */
    const optionsHtml = '<option value="">Pilih layanan yang ingin ditampilkan</option>'
        + (Array.isArray(options) ? options : []).map((o) => `<option value="${escAttr(o.slug)}">${escText(o.name)}</option>`).join('');

    const rowHtml = (idx) => `
        <div class="lh-row" data-lh-row data-slug="" data-search="" data-status="">
            <button type="button" class="lc-trash" data-lh-remove aria-label="Hapus layanan" title="Hapus">${TRASH_SVG}</button>
            <div class="lh-order ly-urutan">
                <button type="button" class="ly-move" data-lh-move="1" aria-label="Turunkan urutan" title="Turunkan">${DOWN_SVG}</button>
                <span class="ly-order-num"></span>
                <button type="button" class="ly-move" data-lh-move="-1" aria-label="Naikkan urutan" title="Naikkan">${UP_SVG}</button>
            </div>
            <span class="lc-doc-select lh-select">
                <select name="items[${idx}][slug]" class="ly-select" data-lh-select aria-label="Pilih layanan">${optionsHtml}</select>
                ${CHEV_SVG}
            </span>
            <span class="lh-badge"><span class="ly-badge is-draft" hidden>Draft</span></span>
            <span class="lh-meta is-empty"><small>Dibuat: —</small><small>Diperbarui: —</small></span>
        </div>`;

    const getRows = () => (rowsEl ? [...rowsEl.querySelectorAll('[data-lh-row]')] : []);
    const PAGE_SIZE = 10;
    let currentPage = 1;

    function renumber() {
        const all = getRows();
        all.forEach((row, i) => {
            const num = row.querySelector('.ly-order-num');
            if (num) num.textContent = String(i + 1);
            const up = row.querySelector('[data-lh-move="-1"]');
            const down = row.querySelector('[data-lh-move="1"]');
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

        if (pagerBtns) {
            let html = `<button type="button" class="ly-page-btn" data-lh-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
            for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-lh-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
            }
            html += `<button type="button" class="ly-page-btn" data-lh-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
            pagerBtns.innerHTML = html;
        }
        if (pagerInfo) {
            pagerInfo.textContent = total === 0 ? '0 dari 0 layanan' : `${start + 1}–${end} dari ${total} layanan`;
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
        // arahkan ke halaman terakhir agar baris baru terlihat
        const count = getRows().length;
        currentPage = Math.max(1, Math.ceil(count / PAGE_SIZE));
        applyFilters();
    });

    rowsEl?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-lh-remove]');
        if (rm) {
            rm.closest('[data-lh-row]')?.remove();
            renumber();
            applyFilters();
            return;
        }
        const moveBtn = e.target.closest('[data-lh-move]');
        if (!moveBtn || moveBtn.disabled) return;
        const row = moveBtn.closest('[data-lh-row]');
        if (!row) return;
        const dir = Number(moveBtn.dataset.lhMove);
        if (dir < 0 && row.previousElementSibling) rowsEl.insertBefore(row, row.previousElementSibling);
        else if (dir > 0 && row.nextElementSibling) rowsEl.insertBefore(row.nextElementSibling, row);
        else return;
        renumber();
        applyFilters();
    });

    rowsEl?.addEventListener('change', (e) => {
        const select = e.target.closest('[data-lh-select]');
        if (!select) return;
        const row = select.closest('[data-lh-row]');
        if (!row) return;
        const slug = select.value;
        if (slug && getRows().some((r) => r !== row && r.dataset.slug === slug)) {
            toast('Layanan ini sudah dipilih di baris lain.');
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
        const btn = e.target.closest('[data-lh-page]');
        if (!btn || btn.disabled) return;
        currentPage = Number(btn.dataset.lhPage);
        applyFilters();
    });

    form?.addEventListener('submit', (e) => {
        syncTitle();
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan hero banner ke website utama...'
                : 'Menyimpan hero banner sebagai draft...');
        }
    });

    renumber();
    applyFilters();
    updatePreview();
})();
