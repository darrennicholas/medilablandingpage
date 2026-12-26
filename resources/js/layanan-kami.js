(() => {
    const page = document.getElementById('lyPage');
    if (!page) return;

    const form = document.getElementById('lyForm');
    const editor = document.getElementById('lyTitleEditor');
    const titleInput = document.getElementById('lyTitleInput');
    const subtitleInput = document.getElementById('lySubtitle');
    const addBtn = document.getElementById('lyAdd');
    const cancelBtn = document.getElementById('lyCancel');
    const rows = document.getElementById('lyRows');
    const emptyState = document.getElementById('lyEmpty');
    const tableWrap = document.getElementById('lyTableWrap');
    const searchInput = document.getElementById('lySearch');
    const statusBtn = document.getElementById('lyStatusBtn');
    const noResult = document.getElementById('lyNoResult');
    const pagerBtns = document.getElementById('lyPagerBtns');
    const pagerInfo = document.getElementById('lyPagerInfo');

    const previewStage = document.getElementById('lyPreviewStage');
    const previewViewport = document.getElementById('lyPreviewViewport');
    const previewCanvas = document.getElementById('lyPreviewCanvas');
    const previewTitle = document.getElementById('lyPreviewTitle');
    const previewDesc = document.getElementById('lyPreviewDesc');
    const previewCards = document.getElementById('lyPreviewCards');

    const catalog = {};
    const catalogEl = document.getElementById('lyCatalogData');
    if (catalogEl) {
        try {
            (JSON.parse(catalogEl.textContent) || []).forEach((item) => { catalog[item.slug] = item; });
        } catch (err) { /* katalog gagal dibaca */ }
    }

    const PAGE_SIZE = 10;
    let currentPage = 1;

    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
    const CHEV_DOWN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    const CHEV_UP = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    const ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>';

    const escText = (value) => String(value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
    const optionsHtml = '<option value="">Pilih layanan yang ingin ditampilkan</option>' +
        Object.values(catalog).map((svc) => `<option value="${escAttr(svc.slug)}">${escText(svc.name)}</option>`).join('');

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

    document.querySelectorAll('.hb-tool[data-ly-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!editor) return;
            editor.focus();
            const cmd = tool.dataset.lyCmd;
            if (cmd === 'insertImage') {
                if (typeof window.admShowToast === 'function') window.admShowToast('Gambar layanan diambil otomatis dari katalog landing page.');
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

    /* ---------- baris layanan ---------- */
    function createRow(prefillSlug = '') {
        const stamp = nowStamp();
        const row = document.createElement('div');
        row.className = 'ly-row';
        row.setAttribute('data-row', '');
        row.setAttribute('role', 'row');
        row.innerHTML =
            `<div class="ly-cell ly-aksi"><button type="button" class="ly-del" data-action="delete" aria-label="Hapus layanan" title="Hapus layanan">${TRASH_SVG}</button></div>` +
            `<div class="ly-cell ly-urutan"><button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan">${CHEV_DOWN}</button><span class="ly-order-num"></span><button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan">${CHEV_UP}</button><input type="hidden" class="ly-sort" value=""></div>` +
            `<div class="ly-cell ly-label"><select class="ly-select${prefillSlug ? '' : ' is-placeholder'}" aria-label="Label layanan">${optionsHtml}</select><span class="ly-select-chevron">${CHEV_DOWN}</span><input type="hidden" class="ly-created" value="${stamp}"><input type="hidden" class="ly-updated" value="${stamp}"><input type="hidden" class="ly-status" value="published"></div>` +
            `<div class="ly-cell ly-tampilan"><span class="ly-badge">Published</span></div>` +
            `<div class="ly-cell ly-tautan"><small class="ly-created-text"></small><small class="ly-updated-text"></small></div>` +
            `<div class="ly-cell ly-status-cell" aria-hidden="true"></div>`;
        const select = row.querySelector('.ly-select');
        select.value = prefillSlug;
        return row;
    }

    if (addBtn && rows) {
        addBtn.addEventListener('click', () => {
            const row = createRow('');
            rows.appendChild(row);
            currentPage = Math.max(1, Math.ceil(rows.querySelectorAll('.ly-row').length / PAGE_SIZE));
            refreshRows();
            row.querySelector('.ly-select')?.focus();
        });
    }

    if (rows) {
        rows.addEventListener('click', async (e) => {
            const del = e.target.closest('[data-action="delete"]');
            if (del) {
                const row = del.closest('.ly-row');
                if (!row) return;
                const confirmed = typeof window.admConfirm === 'function'
                    ? await window.admConfirm({
                        title: 'Hapus layanan?',
                        text: 'Layanan ini akan dihapus dari daftar. Perubahan tersimpan setelah klik Draft atau Publish.',
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    })
                    : window.confirm('Hapus layanan ini?');
                if (!confirmed) return;
                row.remove();
                refreshRows();
                if (typeof window.admAlert === 'function') {
                    window.admAlert({ icon: 'success', title: 'Berhasil', text: 'Layanan berhasil dihapus.' });
                } else if (typeof window.admShowToast === 'function') {
                    window.admShowToast('Layanan berhasil dihapus.');
                }
                return;
            }
            const move = e.target.closest('.ly-move');
            if (move) {
                const row = move.closest('.ly-row');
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
            if (e.target.classList.contains('ly-select')) {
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
            const sort = row.querySelector('.ly-sort');
            if (sort) { sort.name = `items[${i}][sort]`; sort.value = String(i + 1); }
            const select = row.querySelector('.ly-select');
            if (select) select.name = `items[${i}][slug]`;
            const created = row.querySelector('.ly-created');
            const updated = row.querySelector('.ly-updated');
            const status = row.querySelector('.ly-status');
            if (created) created.name = `items[${i}][created_at]`;
            if (updated) updated.name = `items[${i}][updated_at]`;
            if (status) status.name = `items[${i}][status]`;

            const createdText = row.querySelector('.ly-created-text');
            const updatedText = row.querySelector('.ly-updated-text');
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
        const allRows = [...rows.querySelectorAll('.ly-row')];
        const q = (searchInput?.value || '').trim().toLowerCase();
        const onlyPublished = Boolean(statusBtn?.classList.contains('is-active'));

        const filtered = allRows.filter((row) => {
            const select = row.querySelector('.ly-select');
            const text = (select?.selectedOptions?.[0]?.textContent || '').toLowerCase();
            const status = row.querySelector('.ly-status')?.value || 'published';
            const matchText = !q || text.includes(q) || (select?.value || '').toLowerCase().includes(q);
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
            pagerInfo.textContent = total === 0 ? '0 dari 0 layanan' : `${start + 1}–${end} dari ${total} layanan`;
        }
    }

    function refreshRows() {
        if (!rows) return;
        const allRows = [...rows.querySelectorAll('.ly-row')];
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
    function validItems() {
        if (!rows) return [];
        return [...rows.querySelectorAll('.ly-row')].map((row) => {
            const slug = row.querySelector('.ly-select')?.value || '';
            return catalog[slug] || null;
        }).filter(Boolean);
    }

    function buildCard(svc) {
        const tags = (svc.landing_tags || svc.tags || []).map((tag) => `<span>${escText(tag)}</span>`).join('');
        const desc = svc.landing_desc || svc.desc || '';
        return `<div class="lp-card">` +
            `<img src="${escAttr(svc.image)}" alt="">` +
            `<div class="lp-card-tags">${tags}</div>` +
            `<div class="lp-card-body"><span class="lp-card-name">${escText(svc.name)}</span><span class="lp-card-desc">${escText(desc)}</span></div>` +
            `<span class="lp-card-go" aria-hidden="true">${ARROW_SVG}</span>` +
            `</div>`;
    }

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

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewViewport) {
        new ResizeObserver(fitPreview).observe(previewViewport);
    }

    function updatePreview() {
        if (!previewStage || !previewTitle || !previewDesc || !previewCards) return;

        const titleHtml = getTitleHtml();
        const titleText = editor ? editor.textContent.trim() : '';
        const desc = subtitleInput ? subtitleInput.value.trim() : '';
        const items = validItems();
        const hasAny = Boolean(titleText || desc || items.length);

        previewStage.classList.toggle('is-filled', hasAny);
        if (!hasAny) {
            previewTitle.innerHTML = '';
            previewDesc.textContent = '';
            previewCards.innerHTML = '';
            return;
        }

        previewTitle.innerHTML = titleHtml;
        previewDesc.textContent = desc;
        previewCards.innerHTML = items.slice(0, 2).map(buildCard).join('');
        requestAnimationFrame(fitPreview);
    }

    if (form) {
        form.addEventListener('submit', () => syncTitle());
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => { window.location.href = window.location.pathname; });
    }

    refreshRows();
})();
