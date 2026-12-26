(() => {
    const page = document.getElementById('abPage');
    if (!page) return;

    const form = document.getElementById('abForm');
    const editor = document.getElementById('abTitleEditor');
    const titleInput = document.getElementById('abTitleInput');
    const subtitleInput = document.getElementById('abSubtitle');
    const addBtn = document.getElementById('abAdd');
    const cancelBtn = document.getElementById('abCancel');
    const rows = document.getElementById('abRows');
    const emptyState = document.getElementById('abEmpty');
    const tableWrap = document.getElementById('abTableWrap');
    const searchInput = document.getElementById('abSearch');
    const statusBtn = document.getElementById('abStatusBtn');
    const noResult = document.getElementById('abNoResult');
    const pagerBtns = document.getElementById('abPagerBtns');
    const pagerInfo = document.getElementById('abPagerInfo');

    const previewStage = document.getElementById('abPreviewStage');
    const previewViewport = document.getElementById('abPreviewViewport');
    const previewCanvas = document.getElementById('abPreviewCanvas');
    const previewTitle = document.getElementById('abPreviewTitle');
    const previewDesc = document.getElementById('abPreviewDesc');
    const previewCards = document.getElementById('abPreviewCards');

    const catalog = {};
    const catalogEl = document.getElementById('abCatalogData');
    if (catalogEl) {
        try {
            (JSON.parse(catalogEl.textContent) || []).forEach((item) => { catalog[item.slug] = item; });
        } catch (err) { /* katalog gagal dibaca */ }
    }

    const PAGE_SIZE = 10;
    let currentPage = 1;

    const ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
    const optionsHtml = '<option value="">Pilih artikel atau berita yang ingin ditampilkan</option>' +
        Object.values(catalog).map((art) => `<option value="${escAttr(art.slug)}">${escText(art.name)}</option>`).join('');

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

    document.querySelectorAll('.hb-tool[data-ab-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!editor) return;
            editor.focus();
            const cmd = tool.dataset.abCmd;
            if (cmd === 'insertImage') {
                if (typeof window.admShowToast === 'function') window.admShowToast('Gambar artikel diambil otomatis dari katalog artikel dan berita.');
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

    /* ---------- baris artikel & berita ---------- */
    function createRow(prefillSlug = '') {
        const stamp = nowStamp();
        const row = document.createElement('div');
        row.className = 'ab-row';
        row.setAttribute('data-row', '');
        row.setAttribute('role', 'row');
        row.innerHTML =
            `<div class="ab-cell ab-aksi"><button type="button" class="ly-del" data-action="delete" aria-label="Hapus artikel dan berita" title="Hapus artikel dan berita"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg></button></div>` +
            `<div class="ab-cell ly-urutan ab-urutan"><button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button><span class="ly-order-num"></span><button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg></button></div>` +
            `<div class="ab-cell ab-kategori-label" role="cell">Kategori</div>` +
            `<div class="ab-cell ab-label"><select class="ly-select ab-select${prefillSlug ? '' : ' is-placeholder'}" aria-label="Kategori artikel atau berita">${optionsHtml}</select><span class="ly-select-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></span><input type="hidden" class="ab-created" value="${stamp}"><input type="hidden" class="ab-updated" value="${stamp}"><input type="hidden" class="ab-item-status" value="published"></div>` +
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
                        title: 'Hapus artikel dan berita?',
                        text: 'Artikel dan berita ini akan dihapus dari daftar. Perubahan tersimpan setelah klik Draft atau Publish.',
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    })
                    : window.confirm('Hapus artikel dan berita ini?');
                if (!confirmed) return;
                row.remove();
                refreshRows();
                if (typeof window.admAlert === 'function') {
                    window.admAlert({ icon: 'success', title: 'Berhasil', text: 'Artikel dan berita berhasil dihapus.' });
                } else if (typeof window.admShowToast === 'function') {
                    window.admShowToast('Artikel dan berita berhasil dihapus.');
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
            pagerInfo.textContent = total === 0 ? '0 dari 0 artikel dan berita' : `${start + 1}–${end} dari ${total} artikel dan berita`;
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
    function validItems() {
        if (!rows) return [];
        return [...rows.querySelectorAll('.ab-row')].map((row) => catalog[row.querySelector('.ab-select')?.value || ''] || null).filter(Boolean);
    }

    function buildCard(art) {
        return `<div class="abp-card">` +
            `<div class="abp-media"><img src="${escAttr(art.image_url)}" alt=""><span class="abp-tag">${escText(art.category)}</span></div>` +
            `<p class="abp-date">${escText(art.date)}</p>` +
            `<div class="abp-name">${escText(art.title)}</div>` +
            `<span class="abp-more">Baca Selengkapnya ${ARROW_SVG}</span>` +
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
        previewCards.innerHTML = items.slice(0, 3).map(buildCard).join('');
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
