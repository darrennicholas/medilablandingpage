(() => {
    const page = document.getElementById('sjPage');
    if (!page) return;

    const form = document.getElementById('sjForm');
    const editor = document.getElementById('sjTitleEditor');
    const titleInput = document.getElementById('sjTitleInput');
    const subtitleInput = document.getElementById('sjSubtitle');
    const addBtn = document.getElementById('sjAdd');
    const cancelBtn = document.getElementById('sjCancel');
    const rows = document.getElementById('sjRows');
    const emptyState = document.getElementById('sjEmpty');
    const tableWrap = document.getElementById('sjTableWrap');
    const searchInput = document.getElementById('sjSearch');
    const statusBtn = document.getElementById('sjStatusBtn');
    const noResult = document.getElementById('sjNoResult');
    const pagerBtns = document.getElementById('sjPagerBtns');
    const pagerInfo = document.getElementById('sjPagerInfo');

    const tabs = [...document.querySelectorAll('[data-sj-tab]')];
    const panels = [...document.querySelectorAll('[data-sj-panel]')];
    const previewCanvases = [...document.querySelectorAll('[data-sj-preview]')];
    const previewFootSub = document.getElementById('sjPreviewFootSub');

    const preview = {
        viewport: document.getElementById('sjPreviewViewport'),
        stage: document.getElementById('sjPreviewStage'),
        title: document.getElementById('sjPreviewTitle'),
        desc: document.getElementById('sjPreviewDesc'),
        main: document.getElementById('sjPreviewMain'),
        side: document.getElementById('sjPreviewSide'),
        detailImg: document.getElementById('sjPreviewDetailImg'),
        detailCat: document.getElementById('sjPreviewDetailCat'),
        detailTitle: document.getElementById('sjPreviewDetailTitle'),
        detailDate: document.getElementById('sjPreviewDetailDate'),
        detailBody: document.getElementById('sjPreviewDetailBody'),
        related: document.getElementById('sjPreviewRelated'),
    };

    const detailFields = {
        category: document.getElementById('sjDetailCategory'),
        title: document.getElementById('sjDetailTitle'),
        date: document.getElementById('sjDetailDate'),
        body: document.getElementById('sjDetailBody'),
    };

    const drop = document.getElementById('sjDrop');
    const imageInput = document.getElementById('sjImage');
    const dropImg = document.getElementById('sjDropImg');
    const imageError = document.getElementById('sjImageError');

    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
    const CHEV_DOWN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    const CHEV_UP = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    const ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

    const catalog = {};
    const catalogList = [];
    const catalogEl = document.getElementById('sjCatalogData');
    if (catalogEl) {
        try {
            (JSON.parse(catalogEl.textContent) || []).forEach((item) => {
                catalog[item.slug] = item;
                catalogList.push(item);
            });
        } catch (err) { /* katalog gagal dibaca */ }
    }

    const PAGE_SIZE = 10;
    let currentPage = 1;

    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
    const optionsHtml = '<option value="">Pilih sorotan yang ingin ditampilkan</option>' +
        catalogList.map((art) => {
            const image = art.image_url || art.featured_image_url || '';
            const meta = [art.date || '', art.category || ''].filter(Boolean).join(' · ');
            return `<option value="${escAttr(art.slug)}" data-image="${escAttr(image)}" data-meta="${escAttr(meta)}">${escText(art.name)}</option>`;
        }).join('');

    const pad2 = (num) => String(num).padStart(2, '0');

    function nowStamp() {
        const d = new Date();
        return `${d.getFullYear()}-${pad2(d.getMonth() + 1)}-${pad2(d.getDate())} ${pad2(d.getHours())}:${pad2(d.getMinutes())}:${pad2(d.getSeconds())}`;
    }

    function formatDate(value) {
        const raw = String(value || '').trim();
        if (!raw) return '--/--/---- --:--';
        const m = raw.match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/);
        if (!m) return raw;
        return `${m[3]}/${m[2]}/${m[1]} ${m[4]}:${m[5]}`;
    }

    function normalizeHtml(html) {
        let out = String(html || '');
        out = out.replace(/\r\n|\r|\n/g, '<br>');
        out = out.replace(/<\/(?:div|p)>/gi, '<br>');
        out = out.replace(/<(?:div|p)(?:\s[^>]*)?>/gi, '');
        out = out.replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>');
        out = out.replace(/^(?:\s*<br\s*\/?>)+|(?:<br\s*\/?>\s*)+$/gi, '');
        return out.trim();
    }

    const getTitleHtml = () => (editor ? normalizeHtml(editor.innerHTML) : '');
    const syncTitle = () => { if (titleInput) titleInput.value = getTitleHtml(); };

    /* ---------- editor judul ---------- */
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

    document.querySelectorAll('.hb-tool[data-sj-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!editor) return;
            editor.focus();
            const cmd = tool.dataset.sjCmd;
            if (cmd === 'insertImage') {
                if (typeof window.admShowToast === 'function') window.admShowToast('Sisipkan gambar tidak tersedia untuk judul sorotan.');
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

    if (subtitleInput) subtitleInput.addEventListener('input', updatePreview);

    /* ---------- baris sorotan ---------- */
    function createRow(prefillSlug = '') {
        const stamp = nowStamp();
        const row = document.createElement('div');
        row.className = 'ab-row';
        row.setAttribute('data-sj-row', '');
        row.setAttribute('role', 'row');
        row.innerHTML =
            `<div class="ab-cell ab-aksi"><button type="button" class="ly-del" data-action="delete" aria-label="Hapus sorotan" title="Hapus sorotan">${TRASH_SVG}</button></div>` +
            `<div class="ab-cell ly-urutan ab-urutan"><button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan">${CHEV_DOWN}</button><span class="ly-order-num"></span><button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan">${CHEV_UP}</button></div>` +
            `<div class="ab-cell ab-kategori-label" role="cell">Kategori</div>` +
            `<div class="ab-cell ab-label"><select class="ly-select ab-select${prefillSlug ? '' : ' is-placeholder'}" aria-label="Pilih sorotan yang ingin ditampilkan">${optionsHtml}</select><input type="hidden" class="ab-created" value="${stamp}"><input type="hidden" class="ab-updated" value="${stamp}"><input type="hidden" class="ab-item-status" value="published"></div>` +
            `<div class="ab-cell ab-status-cell"><span class="ly-badge">Published</span></div>` +
            `<div class="ab-cell ab-meta"><small class="ab-created-text"></small><small class="ab-updated-text"></small></div>`;
        const select = row.querySelector('.ab-select');
        select.value = prefillSlug;
        return row;
    }

    if (addBtn && rows) {
        addBtn.addEventListener('click', () => {
            const row = createRow('');
            rows.appendChild(row);
            currentPage = Math.max(1, Math.ceil(rows.querySelectorAll('.ab-row').length / PAGE_SIZE));
            refreshRows();
            row.querySelector('.ab-select')?.focus();
        });
    }

    if (rows) {
        rows.addEventListener('click', async (e) => {
            const del = e.target.closest('[data-action="delete"]');
            if (del) {
                const row = del.closest('.ab-row');
                if (!row) return;
                const confirmed = typeof window.admConfirm === 'function'
                    ? await window.admConfirm({
                        title: 'Hapus sorotan?',
                        text: 'Sorotan ini akan dihapus dari daftar. Perubahan tersimpan setelah klik Draft atau Publish.',
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    })
                    : window.confirm('Hapus sorotan ini?');
                if (!confirmed) return;
                row.remove();
                refreshRows();
                if (typeof window.admAlert === 'function') {
                    window.admAlert({ icon: 'success', title: 'Berhasil', text: 'Sorotan berhasil dihapus.' });
                } else if (typeof window.admShowToast === 'function') {
                    window.admShowToast('Sorotan berhasil dihapus.');
                }
                return;
            }
            const move = e.target.closest('.ly-move');
            if (move) {
                const row = move.closest('.ab-row');
                if (!row) return;
                const dir = Number(move.dataset.move);
                if (dir < 0 && row.previousElementSibling) {
                    rows.insertBefore(row, row.previousElementSibling);
                    refreshRows();
                } else if (dir > 0 && row.nextElementSibling) {
                    rows.insertBefore(row.nextElementSibling, row);
                    refreshRows();
                }
            }
        });

        rows.addEventListener('change', (e) => {
            if (e.target.classList.contains('ab-select')) {
                e.target.classList.toggle('is-placeholder', e.target.value === '');
                refreshRows();
            }
        });
    }

    if (pagerBtns) {
        pagerBtns.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-page]');
            if (!btn || btn.disabled) return;
            currentPage = Number(btn.dataset.page);
            applyFilters();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            currentPage = 1;
            applyFilters();
        });
    }

    if (statusBtn) {
        statusBtn.addEventListener('click', () => {
            const active = statusBtn.classList.toggle('is-active');
            statusBtn.setAttribute('aria-pressed', String(active));
            currentPage = 1;
            applyFilters();
        });
    }

    function reindexRows(allRows) {
        allRows.forEach((row, i) => {
            const num = row.querySelector('.ly-order-num');
            if (num) num.textContent = String(i + 1);
            const select = row.querySelector('.ab-select');
            if (select) select.name = `items[${i}][slug]`;
            const created = row.querySelector('.ab-created');
            const updated = row.querySelector('.ab-updated');
            const status = row.querySelector('.ab-item-status');
            if (created) created.name = `items[${i}][created_at]`;
            if (updated) updated.name = `items[${i}][updated_at]`;
            if (status) status.name = `items[${i}][status]`;

            const createdText = row.querySelector('.ab-created-text');
            const updatedText = row.querySelector('.ab-updated-text');
            if (createdText) createdText.textContent = `Dibuat: ${formatDate(created?.value)}`;
            if (updatedText) updatedText.textContent = `Diperbarui: ${formatDate(updated?.value)}`;

            const up = row.querySelector('[data-move="-1"]');
            const down = row.querySelector('[data-move="1"]');
            if (up) up.disabled = i === 0;
            if (down) down.disabled = i === allRows.length - 1;
        });
    }

    function applyFilters() {
        if (!rows) return;
        const allRows = [...rows.querySelectorAll('.ab-row')];
        const q = (searchInput?.value || '').trim().toLowerCase();
        const onlyPublished = Boolean(statusBtn?.classList.contains('is-active'));

        const filtered = allRows.filter((row) => {
            const select = row.querySelector('.ab-select');
            const text = (select?.selectedOptions?.[0]?.textContent || '').toLowerCase();
            const slug = (select?.value || '').toLowerCase();
            const status = row.querySelector('.ab-item-status')?.value || 'published';
            const matchText = !q || text.includes(q) || slug.includes(q);
            const matchStatus = !onlyPublished || status === 'published';
            return matchText && matchStatus;
        });

        const total = filtered.length;
        const pageCount = Math.max(1, Math.ceil(total / PAGE_SIZE));
        currentPage = Math.min(Math.max(1, currentPage), pageCount);
        const start = total === 0 ? 0 : (currentPage - 1) * PAGE_SIZE;
        const end = Math.min(total, start + PAGE_SIZE);
        const visible = new Set(filtered.slice(start, end));

        allRows.forEach((row) => { row.hidden = !visible.has(row); });

        if (noResult) noResult.hidden = total !== 0;

        if (pagerBtns) {
            let html = `<button type="button" class="ly-page-btn" data-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
            for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
            }
            html += `<button type="button" class="ly-page-btn" data-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
            pagerBtns.innerHTML = html;
        }

        if (pagerInfo) {
            pagerInfo.textContent = total === 0 ? '0 dari 0 sorotan' : `${start + 1}–${end} dari ${total} sorotan`;
        }
    }

    function refreshRows() {
        if (!rows) return;
        const allRows = [...rows.querySelectorAll('.ab-row')];
        reindexRows(allRows);

        const isEmpty = allRows.length === 0;
        if (emptyState) emptyState.hidden = !isEmpty;
        if (tableWrap) tableWrap.hidden = isEmpty;

        if (!isEmpty) applyFilters();
        else if (noResult) noResult.hidden = true;

        syncTitle();
        updatePreview();
    }

    /* ---------- preview ---------- */
    let currentDetailImage = page.dataset.detailImage || '';

    function validItems() {
        if (!rows) return [];
        return [...rows.querySelectorAll('.ab-row')].map((row) => catalog[row.querySelector('.ab-select')?.value || ''] || null).filter(Boolean);
    }

    function buildMainCard(art) {
        return `<div class="sjpv-main-card">` +
            `<div class="sjpv-main-media"><img src="${escAttr(art.featured_image_url || art.image_url)}" alt=""><span class="sjpv-tag">${escText(art.category)}</span></div>` +
            `<p class="sjpv-main-date">${escText(art.date)}</p>` +
            `<div class="sjpv-main-title">${escText(art.title)}</div>` +
            `<span class="sjpv-more">Baca Selengkapnya ${ARROW_SVG}</span>` +
            `</div>`;
    }

    function buildSideCard(art) {
        return `<div class="sjpv-side-card">` +
            `<div class="sjpv-side-media"><img src="${escAttr(art.image_url)}" alt=""><span class="sjpv-tag">${escText(art.category)}</span></div>` +
            `<div class="sjpv-side-body">` +
            `<p class="sjpv-side-date">${escText(art.date)}</p>` +
            `<div class="sjpv-side-title">${escText(art.title)}</div>` +
            `<span class="sjpv-more">Baca Selengkapnya ${ARROW_SVG}</span>` +
            `</div></div>`;
    }

    function buildRelated(art) {
        return `<article class="sjpv-rel">` +
            `<div class="sjpv-rel-media"><img src="${escAttr(art.image_url)}" alt=""><span class="sjpv-rel-tag">Berita/Artikel</span></div>` +
            `<p class="sjpv-rel-date">${escText(art.date)}</p>` +
            `<div class="sjpv-rel-title">${escText(art.title)}</div>` +
            `<span class="sjpv-rel-more">Baca Selengkapnya ${ARROW_SVG}</span>` +
            `</article>`;
    }

    function fitPreview() {
        if (!preview.viewport) return;
        const width = preview.viewport.clientWidth;
        if (width <= 0) return;
        const detailCanvas = previewCanvases.find((c) => c.dataset.sjPreview === 'detail');
        const kartuCanvas = previewCanvases.find((c) => c.dataset.sjPreview === 'kartu');
        const detailActive = Boolean(detailCanvas && !detailCanvas.hidden);

        if (detailActive) {
            const scale = width / 760;
            detailCanvas.style.left = '0px';
            detailCanvas.style.top = '0px';
            detailCanvas.style.transform = `scale(${scale})`;
            const height = detailCanvas.offsetHeight || 360;
            preview.stage?.classList.add('is-detail');
            preview.stage?.style.setProperty('--sj-detail-h', `${Math.ceil(height * scale)}px`);
            return;
        }

        preview.stage?.classList.remove('is-detail');
        preview.stage?.style.removeProperty('--sj-detail-h');
        const height = preview.viewport.clientHeight;
        if (height <= 0 || !kartuCanvas) return;
        const scale = Math.min(width / 760, height / 360);
        kartuCanvas.style.left = `${(width - 760 * scale) / 2}px`;
        kartuCanvas.style.top = `${(height - 360 * scale) / 2}px`;
        kartuCanvas.style.transform = `scale(${scale})`;
    }

    function updateKartuPreview() {
        if (!preview.title || !preview.desc || !preview.main || !preview.side) return;
        const titleText = editor ? editor.textContent.trim() : '';
        const desc = subtitleInput ? subtitleInput.value.trim() : '';
        const items = validItems();
        const hasAny = Boolean(titleText || desc || items.length);

        preview.stage?.classList.toggle('is-filled', hasAny);
        preview.title.innerHTML = hasAny ? getTitleHtml() : '';
        preview.desc.textContent = hasAny ? desc : '';
        preview.main.innerHTML = items.length ? buildMainCard(items[0]) : '';
        preview.side.innerHTML = items.slice(1, 3).map(buildSideCard).join('');
    }

    function updateDetailPreview() {
        const cat = detailFields.category?.value.trim() || '';
        const title = detailFields.title?.value.trim() || '';
        const date = detailFields.date?.value.trim() || '';
        const body = detailFields.body?.value.trim() || '';

        if (preview.detailImg && currentDetailImage) preview.detailImg.src = currentDetailImage;
        if (preview.detailCat) preview.detailCat.textContent = cat;
        if (preview.detailTitle) preview.detailTitle.innerHTML = title ? escText(title).replace(/\r?\n/g, '<br>') : '';
        if (preview.detailDate) preview.detailDate.textContent = date;
        if (preview.detailBody) {
            const paras = body.replace(/\r\n|\r/g, '\n').split(/\n{2,}/).map((p) => p.trim()).filter(Boolean);
            preview.detailBody.innerHTML = paras.map((p) => `<p>${escText(p)}</p>`).join('');
        }
        if (preview.related) preview.related.innerHTML = catalogList.slice(0, 3).map(buildRelated).join('');
    }

    function updatePreview() {
        updateKartuPreview();
        updateDetailPreview();
        requestAnimationFrame(fitPreview);
    }

    /* ---------- tab toggle ---------- */
    function setTab(name) {
        tabs.forEach((tab) => {
            const active = tab.dataset.sjTab === name;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
        });
        panels.forEach((panel) => { panel.hidden = panel.dataset.sjPanel !== name; });
        previewCanvases.forEach((canvas) => { canvas.hidden = canvas.dataset.sjPreview !== name; });
        if (previewFootSub) previewFootSub.textContent = name === 'detail' ? 'Halaman Detail Artikel' : 'Bagian Sorotan';
        requestAnimationFrame(() => {
            fitPreview();
            updatePreview();
        });
    }

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => setTab(tab.dataset.sjTab));
        tab.addEventListener('keydown', (e) => {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            e.preventDefault();
            const idx = tabs.indexOf(tab);
            const next = tabs[(idx + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];
            next.focus();
            setTab(next.dataset.sjTab);
        });
    });

    Object.values(detailFields).forEach((el) => el?.addEventListener('input', updatePreview));

    /* ---------- gambar hero detail ---------- */
    const showImageError = (message) => {
        if (!imageError) return;
        imageError.textContent = message || '';
        imageError.hidden = !message;
    };

    function applyImageFile(file) {
        if (!file) return false;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            showImageError('Gambar hero harus berformat JPG, PNG, atau WEBP.');
            return false;
        }
        if (file.size > 5 * 1024 * 1024) {
            showImageError('Ukuran gambar hero maksimal 5 MB.');
            return false;
        }
        showImageError('');
        if (currentDetailImage.startsWith('blob:')) URL.revokeObjectURL(currentDetailImage);
        currentDetailImage = URL.createObjectURL(file);
        if (dropImg) dropImg.src = currentDetailImage;
        if (preview.detailImg) preview.detailImg.src = currentDetailImage;
        drop?.classList.add('is-filled');
        return true;
    }

    imageInput?.addEventListener('change', () => {
        const file = imageInput.files?.[0];
        if (!file) return;
        if (!applyImageFile(file)) imageInput.value = '';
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
            if (applyImageFile(file)) {
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    if (imageInput) imageInput.files = dt.files;
                } catch (err) { /* preview tetap tampil */ }
            }
        });
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            syncTitle();
            if (typeof window.admShowLoading === 'function') {
                window.admShowLoading();
            }
        });
    }

    if (cancelBtn) cancelBtn.addEventListener('click', () => window.location.reload());

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && preview.viewport) {
        const ro = new ResizeObserver(fitPreview);
        ro.observe(preview.viewport);
        const detailCanvas = previewCanvases.find((c) => c.dataset.sjPreview === 'detail');
        if (detailCanvas) ro.observe(detailCanvas);
    }

    fitPreview();
    refreshRows();
})();
