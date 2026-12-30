(() => {
    const page = document.getElementById('adPage');
    if (!page) return;

    const form = document.getElementById('adForm');
    const editor = document.getElementById('adTitleEditor');
    const titleInput = document.getElementById('adTitleInput');
    const subtitleInput = document.getElementById('adSubtitle');
    const addBtn = document.getElementById('adAdd');
    const cancelBtn = document.getElementById('adCancel');
    const rows = document.getElementById('adRows');
    const emptyState = document.getElementById('adEmpty');
    const tableWrap = document.getElementById('adTableWrap');
    const searchInput = document.getElementById('adSearch');
    const statusBtn = document.getElementById('adStatusBtn');
    const noResult = document.getElementById('adNoResult');
    const pagerBtns = document.getElementById('adPagerBtns');
    const pagerInfo = document.getElementById('adPagerInfo');

    const tabs = [...document.querySelectorAll('[data-ad-tab]')];
    const panels = [...document.querySelectorAll('[data-ad-panel]')];
    const previewCanvases = [...document.querySelectorAll('[data-ad-preview]')];
    const previewFootSub = document.getElementById('adPreviewFootSub');

    const detailSelect = document.getElementById('adDetailSelect');
    const detailCategory = document.getElementById('adDetailCategory');
    const detailDate = document.getElementById('adDetailDate');
    const detailTitle = document.getElementById('adDetailTitle');
    const detailBody = document.getElementById('adDetailBody');
    const detailTarget = document.getElementById('adDetailTarget');
    const detailsJson = document.getElementById('adDetailsJson');

    const drop = document.getElementById('adDrop');
    const imageInput = document.getElementById('adImage');
    const dropImg = document.getElementById('adDropImg');
    const imageError = document.getElementById('adImageError');

    const preview = {
        viewport: document.getElementById('adPreviewViewport'),
        stage: document.getElementById('adPreviewStage'),
        title: document.getElementById('adPreviewTitle'),
        desc: document.getElementById('adPreviewDesc'),
        grid: document.getElementById('adPreviewGrid'),
        detailImg: document.getElementById('adPreviewDetailImg'),
        detailCat: document.getElementById('adPreviewDetailCat'),
        detailTitle: document.getElementById('adPreviewDetailTitle'),
        detailDate: document.getElementById('adPreviewDetailDate'),
        detailBody: document.getElementById('adPreviewDetailBody'),
        related: document.getElementById('adPreviewRelated'),
    };

    const DEFAULT_IMAGE = page.dataset.defaultImage || '/images/artikel/artikel-1.webp';
    const DEFAULT_DETAIL_IMAGE = page.dataset.defaultDetailImage || '/images/artikel/artikel-hero.webp';

    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
    const EDIT_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z"/><path d="m13.5 6.5 4 4"/></svg>';
    const CHEV_DOWN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    const CHEV_UP = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    const ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

    const state = {};
    const catalogEl = document.getElementById('adArticlesData');
    if (catalogEl) {
        try {
            (JSON.parse(catalogEl.textContent) || []).forEach((item) => {
                state[item.key] = {
                    key: item.key,
                    id: item.id,
                    slug: item.slug,
                    category: item.category || 'Artikel',
                    title: item.title || '',
                    date: item.date || '',
                    detail_category: item.detail_category || '',
                    detail_body: item.detail_body || '',
                    detail_image_url: item.detail_image_url || DEFAULT_DETAIL_IMAGE,
                    image_url: item.image_url || DEFAULT_IMAGE,
                    status: item.status === 'draft' ? 'draft' : 'published',
                    edit_url: item.edit_url || '',
                    created_text: item.created_text || '',
                    updated_text: item.updated_text || '',
                };
            });
        } catch (err) { /* data artikel gagal dibaca */ }
    }

    const PAGE_SIZE = 10;
    let currentPage = 1;
    let keySeq = 0;

    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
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

    document.querySelectorAll('.hb-tool[data-ad-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!editor) return;
            editor.focus();
            const cmd = tool.dataset.adCmd;
            if (cmd === 'insertImage') {
                if (typeof window.admShowToast === 'function') window.admShowToast('Sisipkan gambar tidak tersedia untuk judul daftar artikel.');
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

    /* ---------- baris master artikel ---------- */
    function currentKeys() {
        if (!rows) return [];
        return [...rows.querySelectorAll('.ab-row')].map((row) => row.dataset.key).filter((k) => k && state[k]);
    }

    function addDetailOption(key, title) {
        if (!detailSelect) return;
        const opt = document.createElement('option');
        opt.value = key;
        opt.textContent = title || 'Artikel Baru';
        detailSelect.appendChild(opt);
    }

    function buildRow(key) {
        const d = state[key];
        const row = document.createElement('div');
        row.className = 'ab-row ad-row';
        row.setAttribute('data-ad-row', '');
        row.setAttribute('data-key', key);
        row.setAttribute('role', 'row');
        const status = d.status === 'draft' ? 'draft' : 'published';
        const editLink = d.edit_url ? `<a class="ly-edit" href="${escAttr(d.edit_url)}" aria-label="Edit artikel dan berita" title="Edit artikel dan berita">${EDIT_SVG}</a>` : '';
        row.innerHTML =
            `<div class="ab-cell ab-aksi">${editLink}<button type="button" class="ly-del" data-action="delete" aria-label="Hapus artikel dan berita" title="Hapus artikel dan berita">${TRASH_SVG}</button></div>` +
            `<div class="ab-cell ly-urutan ab-urutan"><button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan">${CHEV_DOWN}</button><span class="ly-order-num"></span><button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan">${CHEV_UP}</button></div>` +
            `<div class="ab-cell ad-cat-cell"><span class="ad-select-wrap"><select class="ly-select ad-cat-select" aria-label="Kategori artikel atau berita"><option value="Artikel">Artikel</option><option value="Berita">Berita</option></select><span class="ly-select-chevron">${CHEV_DOWN}</span></span></div>` +
            `<div class="ab-cell ad-title-cell"><input type="text" class="ad-title-input" value="${escAttr(d.title)}" placeholder="Masukkan judul artikel atau berita" aria-label="Judul artikel atau berita" autocomplete="off"><input type="hidden" class="ad-id" value=""><input type="hidden" class="ad-key" value="${escAttr(key)}"><input type="hidden" class="ab-item-status" value="${status}"></div>` +
            `<div class="ab-cell ab-status-cell"><span class="ly-badge${status === 'draft' ? ' is-draft' : ''}">${status === 'draft' ? 'Draft' : 'Published'}</span></div>` +
            `<div class="ab-cell ab-meta"><small class="ab-created-text"></small><small class="ab-updated-text"></small></div>`;
        row.querySelector('.ad-cat-select').value = d.category === 'Berita' ? 'Berita' : 'Artikel';
        return row;
    }

    if (addBtn && rows) {
        addBtn.addEventListener('click', () => {
            keySeq += 1;
            const key = `new:${Date.now()}:${keySeq}`;
            const stamp = nowStamp();
            state[key] = {
                key,
                id: '',
                slug: '',
                category: 'Artikel',
                title: '',
                date: '',
                detail_category: 'Berita / Kolaborasi',
                detail_body: '',
                detail_image_url: DEFAULT_DETAIL_IMAGE,
                image_url: DEFAULT_IMAGE,
                status: 'published',
                edit_url: '',
                created_text: formatDate(stamp),
                updated_text: formatDate(stamp),
            };
            const row = buildRow(key);
            rows.appendChild(row);
            addDetailOption(key, 'Artikel Baru');
            if (detailSelect && detailSelect.options.length === 1) {
                detailSelect.value = key;
                loadDetail(key);
            }
            currentPage = Math.max(1, Math.ceil(rows.querySelectorAll('.ab-row').length / PAGE_SIZE));
            refreshRows();
            row.querySelector('.ad-title-input')?.focus();
        });
    }

    if (rows) {
        rows.addEventListener('input', (e) => {
            if (!e.target.classList.contains('ad-title-input')) return;
            const row = e.target.closest('.ab-row');
            const key = row?.dataset.key;
            if (!key || !state[key]) return;
            state[key].title = e.target.value;
            if (detailSelect) {
                const opt = [...detailSelect.options].find((o) => o.value === key);
                if (opt) opt.textContent = e.target.value.trim() || 'Artikel Baru';
            }
            if (detailTarget?.value === key && detailTitle && detailTitle.value !== e.target.value) {
                detailTitle.value = e.target.value;
            }
            updatePreview();
        });

        rows.addEventListener('change', (e) => {
            if (!e.target.classList.contains('ad-cat-select')) return;
            const row = e.target.closest('.ab-row');
            const key = row?.dataset.key;
            if (!key || !state[key]) return;
            state[key].category = e.target.value === 'Berita' ? 'Berita' : 'Artikel';
            updatePreview();
        });

        rows.addEventListener('click', async (e) => {
            const del = e.target.closest('[data-action="delete"]');
            if (del) {
                const row = del.closest('.ab-row');
                if (!row) return;
                const key = row.dataset.key;
                const confirmed = typeof window.admConfirm === 'function'
                    ? await window.admConfirm({
                        title: 'Hapus artikel dan berita?',
                        text: 'Artikel dan berita ini akan dihapus dari master. Perubahan tersimpan setelah klik Draft atau Publish.',
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    })
                    : window.confirm('Hapus artikel dan berita ini?');
                if (!confirmed) return;
                row.remove();
                delete state[key];
                removePendingUpload(key);
                if (detailSelect) {
                    const opt = [...detailSelect.options].find((o) => o.value === key);
                    if (opt) opt.remove();
                    if (detailSelect.value === key) {
                        const first = detailSelect.options[0]?.value || '';
                        detailSelect.value = first;
                        if (first) loadDetail(first);
                        else clearDetail();
                    }
                }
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
            const key = row.dataset.key;
            const num = row.querySelector('.ly-order-num');
            if (num) num.textContent = String(i + 1);
            const cat = row.querySelector('.ad-cat-select');
            if (cat) cat.name = `items[${i}][category]`;
            const title = row.querySelector('.ad-title-input');
            if (title) title.name = `items[${i}][title]`;
            const id = row.querySelector('.ad-id');
            if (id) {
                id.name = `items[${i}][id]`;
                id.value = state[key]?.id || '';
            }
            const keyInput = row.querySelector('.ad-key');
            if (keyInput) keyInput.name = `items[${i}][key]`;
            const status = row.querySelector('.ab-item-status');
            if (status) status.name = `items[${i}][status]`;

            const createdText = row.querySelector('.ab-created-text');
            const updatedText = row.querySelector('.ab-updated-text');
            if (createdText) createdText.textContent = `Dibuat: ${state[key]?.created_text || formatDate(nowStamp())}`;
            if (updatedText) updatedText.textContent = `Diperbarui: ${state[key]?.updated_text || formatDate(nowStamp())}`;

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
            const d = state[row.dataset.key] || {};
            const text = `${d.title || ''} ${d.category || ''}`.toLowerCase();
            const matchText = !q || text.includes(q);
            const matchStatus = !onlyPublished || (d.status || 'published') === 'published';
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

    /* ---------- detail halaman ---------- */
    function clearDetail() {
        if (detailTarget) detailTarget.value = '';
        if (detailCategory) detailCategory.value = '';
        if (detailDate) detailDate.value = '';
        if (detailTitle) detailTitle.value = '';
        if (detailBody) detailBody.value = '';
        if (dropImg) dropImg.src = DEFAULT_DETAIL_IMAGE;
        updatePreview();
    }

    function loadDetail(key) {
        const d = state[key];
        if (!d) {
            clearDetail();
            return;
        }
        if (detailTarget) detailTarget.value = key;
        if (detailCategory) detailCategory.value = d.detail_category || '';
        if (detailDate) detailDate.value = d.date || '';
        if (detailTitle) detailTitle.value = d.title || '';
        if (detailBody) detailBody.value = d.detail_body || '';
        const img = d.detail_image_url || DEFAULT_DETAIL_IMAGE;
        if (dropImg) dropImg.src = img;
        updatePreview();
    }

    detailSelect?.addEventListener('change', () => loadDetail(detailSelect.value));

    function syncTitleToRow(key, title) {
        const row = rows?.querySelector(`.ab-row[data-key="${key}"]`);
        if (!row) return;
        const input = row.querySelector('.ad-title-input');
        if (input && input.value !== title) input.value = title;
        if (detailSelect) {
            const opt = [...detailSelect.options].find((o) => o.value === key);
            if (opt) opt.textContent = title.trim() || 'Artikel Baru';
        }
    }

    detailCategory?.addEventListener('input', () => {
        const d = state[detailTarget?.value];
        if (!d) return;
        d.detail_category = detailCategory.value;
        updatePreview();
    });

    detailDate?.addEventListener('input', () => {
        const d = state[detailTarget?.value];
        if (!d) return;
        d.date = detailDate.value;
        updatePreview();
    });

    detailTitle?.addEventListener('input', () => {
        const key = detailTarget?.value;
        const d = state[key];
        if (!d) return;
        d.title = detailTitle.value;
        syncTitleToRow(key, detailTitle.value);
        updatePreview();
    });

    detailBody?.addEventListener('input', () => {
        const d = state[detailTarget?.value];
        if (!d) return;
        d.detail_body = detailBody.value;
        updatePreview();
    });

    /* ---------- gambar hero (upload per artikel) ---------- */
    const pendingFiles = {};

    function removePendingUpload(key) {
        delete pendingFiles[key];
        form?.querySelectorAll('[data-ad-upload]').forEach((input) => {
            if (input.dataset.key === key) input.remove();
        });
    }

    function setPendingUpload(key, file) {
        removePendingUpload(key);
        pendingFiles[key] = file;
        if (!form) return;
        const input = document.createElement('input');
        input.type = 'file';
        input.name = `detail_images[${key}]`;
        input.setAttribute('data-ad-upload', '');
        input.dataset.key = key;
        input.hidden = true;
        try {
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
        } catch (err) { /* input tetap dikirim kosong jika DataTransfer tidak didukung */ }
        form.appendChild(input);
    }

    const showImageError = (message) => {
        if (!imageError) return;
        imageError.textContent = message || '';
        imageError.hidden = !message;
    };

    imageInput?.addEventListener('change', () => {
        const file = imageInput.files?.[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            showImageError('Gambar hero harus berformat JPG, PNG, atau WEBP.');
            imageInput.value = '';
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            showImageError('Ukuran gambar hero maksimal 5 MB.');
            imageInput.value = '';
            return;
        }
        showImageError('');
        const key = detailTarget?.value;
        const d = state[key];
        if (!d) return;
        const url = URL.createObjectURL(file);
        d.detail_image_url = url;
        if (dropImg) dropImg.src = url;
        setPendingUpload(key, file);
        updatePreview();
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
            if (!file || !imageInput) return;
            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                imageInput.files = dt.files;
                imageInput.dispatchEvent(new Event('change', { bubbles: true }));
            } catch (err) { /* abaikan */ }
        });
    }

    /* ---------- preview ---------- */
    function buildKartuCard(d) {
        const title = (d.title || '').trim() || 'Judul artikel dan berita';
        return `<article class="adpv-card">` +
            `<div class="adpv-media"><img src="${escAttr(d.image_url || DEFAULT_IMAGE)}" alt=""><span class="adpv-tag">${escText(d.category || 'Artikel')}</span></div>` +
            `<p class="adpv-date">${escText(d.date || '')}</p>` +
            `<div class="adpv-name">${escText(title)}</div>` +
            `<span class="adpv-more">Baca Selengkapnya ${ARROW_SVG}</span>` +
            `</article>`;
    }

    function buildRelated(d) {
        const title = (d.title || '').trim() || 'Judul artikel dan berita';
        return `<article class="sjpv-rel">` +
            `<div class="sjpv-rel-media"><img src="${escAttr(d.image_url || DEFAULT_IMAGE)}" alt=""><span class="sjpv-rel-tag">Berita/Artikel</span></div>` +
            `<p class="sjpv-rel-date">${escText(d.date || '')}</p>` +
            `<div class="sjpv-rel-title">${escText(title)}</div>` +
            `<span class="sjpv-rel-more">Baca Selengkapnya ${ARROW_SVG}</span>` +
            `</article>`;
    }

    function fitPreview() {
        if (!preview.viewport) return;
        const width = preview.viewport.clientWidth;
        if (width <= 0) return;
        const detailCanvas = previewCanvases.find((c) => c.dataset.adPreview === 'detail');
        const kartuCanvas = previewCanvases.find((c) => c.dataset.adPreview === 'kartu');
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
        if (!preview.title || !preview.desc || !preview.grid) return;
        const titleText = editor ? editor.textContent.trim() : '';
        const desc = subtitleInput ? subtitleInput.value.trim() : '';
        const keys = currentKeys();

        preview.title.innerHTML = titleText ? getTitleHtml() : '';
        preview.desc.textContent = desc;
        preview.grid.innerHTML = keys.slice(0, 6).map((key) => buildKartuCard(state[key])).join('');
    }

    function updateDetailPreview() {
        const key = detailTarget?.value;
        const d = state[key];
        const cat = detailCategory?.value.trim() || '';
        const title = detailTitle?.value.trim() || '';
        const date = detailDate?.value.trim() || '';
        const body = detailBody?.value.trim() || '';
        const img = d?.detail_image_url || DEFAULT_DETAIL_IMAGE;

        if (preview.detailImg) preview.detailImg.src = img;
        if (preview.detailCat) preview.detailCat.textContent = cat;
        if (preview.detailTitle) preview.detailTitle.innerHTML = title ? escText(title).replace(/\r?\n/g, '<br>') : '';
        if (preview.detailDate) preview.detailDate.textContent = date;
        if (preview.detailBody) {
            const paras = body.replace(/\r\n|\r/g, '\n').split(/\n{2,}/).map((p) => p.trim()).filter(Boolean);
            preview.detailBody.innerHTML = paras.map((p) => `<p>${escText(p)}</p>`).join('');
        }
        if (preview.related) {
            const related = currentKeys().filter((k) => k !== key).slice(0, 3).map((k) => state[k]);
            preview.related.innerHTML = related.map(buildRelated).join('');
        }
    }

    function updatePreview() {
        updateKartuPreview();
        updateDetailPreview();
        requestAnimationFrame(fitPreview);
    }

    /* ---------- tab toggle ---------- */
    function setTab(name) {
        tabs.forEach((tab) => {
            const active = tab.dataset.adTab === name;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
        });
        panels.forEach((panel) => { panel.hidden = panel.dataset.adPanel !== name; });
        previewCanvases.forEach((canvas) => { canvas.hidden = canvas.dataset.adPreview !== name; });
        if (previewFootSub) previewFootSub.textContent = name === 'detail' ? 'Halaman Detail Artikel' : 'Bagian Artikel & Berita';
        requestAnimationFrame(() => {
            fitPreview();
            updatePreview();
        });
    }

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => setTab(tab.dataset.adTab));
        tab.addEventListener('keydown', (e) => {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            e.preventDefault();
            const idx = tabs.indexOf(tab);
            const next = tabs[(idx + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];
            next.focus();
            setTab(next.dataset.adTab);
        });
    });

    /* ---------- submit ---------- */
    function buildDetailsJson() {
        const out = {};
        currentKeys().forEach((key) => {
            const d = state[key];
            out[key] = {
                title: d.title || '',
                date: d.date || '',
                detail_category: d.detail_category || '',
                detail_body: d.detail_body || '',
            };
        });
        if (detailsJson) detailsJson.value = JSON.stringify(out);
        if (detailTarget && !detailTarget.value && detailSelect?.value) {
            detailTarget.value = detailSelect.value;
        }
    }

    form?.addEventListener('submit', (e) => {
        syncTitle();
        buildDetailsJson();
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading();
        }
    });

    if (cancelBtn) cancelBtn.addEventListener('click', () => window.location.reload());

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && preview.viewport) {
        const ro = new ResizeObserver(fitPreview);
        ro.observe(preview.viewport);
        const detailCanvas = previewCanvases.find((c) => c.dataset.adPreview === 'detail');
        if (detailCanvas) ro.observe(detailCanvas);
    }

    const initialKey = detailSelect?.value || currentKeys()[0] || '';
    if (initialKey) loadDetail(initialKey);
    fitPreview();
    refreshRows();
})();
