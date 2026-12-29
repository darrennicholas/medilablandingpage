(() => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
    const toast = (msg) => {
        if (typeof window.admShowToast === 'function') window.admShowToast(msg);
    };
    const notify = (options) => {
        if (typeof window.admAlert === 'function') return window.admAlert(options);
        window.alert(options?.text || options?.title || '');
        return Promise.resolve(true);
    };
    const confirmAction = (options) => {
        if (typeof window.admConfirm === 'function') return window.admConfirm(options);
        return Promise.resolve(window.confirm(options.text || options.title || 'Lanjutkan?'));
    };
    const request = async (url, method, body = null) => {
        const res = await fetch(url, {
            method,
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: body ? JSON.stringify(body) : undefined,
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || data.ok === false) throw new Error(data.message || 'Permintaan tidak dapat diproses.');
        return data;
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
    const parseJsonScript = (id, fallback) => {
        const el = document.getElementById(id);
        if (!el) return fallback;
        try { return JSON.parse(el.textContent) ?? fallback; } catch (err) { return fallback; }
    };
    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';

    /* ============================================================
       HALAMAN DAFTAR LAYANAN
       ============================================================ */
    const page = document.getElementById('lcPage');
    if (page) {
        const rows = document.getElementById('lcRows');
        const emptyState = document.getElementById('lcEmpty');
        const tableWrap = document.getElementById('lcTableWrap');
        const searchInput = document.getElementById('lcSearch');
        const statusBtn = document.getElementById('lcStatusBtn');
        const noResult = document.getElementById('lcNoResult');
        const pagerBtns = document.getElementById('lcPagerBtns');
        const pagerInfo = document.getElementById('lcPagerInfo');

        const layananMap = new Map();
        const data = parseJsonScript('lcLayananData', []);
        if (Array.isArray(data)) data.forEach((item) => layananMap.set(Number(item.id), item));

        const PAGE_SIZE = 10;
        let currentPage = 1;
        const getRows = () => (rows ? [...rows.querySelectorAll('.lc-row')] : []);

        function reindexRows() {
            const all = getRows();
            all.forEach((row, i) => {
                const num = row.querySelector('.ly-order-num');
                if (num) num.textContent = String(i + 1);
                const up = row.querySelector('[data-lc-move="-1"]');
                const down = row.querySelector('[data-lc-move="1"]');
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
            if (noResult) noResult.hidden = total !== 0;
            if (pagerBtns) {
                let html = `<button type="button" class="ly-page-btn" data-lc-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
                for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                    html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-lc-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
                }
                html += `<button type="button" class="ly-page-btn" data-lc-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
                pagerBtns.innerHTML = html;
            }
            if (pagerInfo) {
                pagerInfo.textContent = total === 0 ? '0 dari 0 layanan' : `${start + 1}–${end} dari ${total} layanan`;
            }
        }

        function refreshList() {
            const all = getRows();
            const isEmpty = all.length === 0;
            if (emptyState) emptyState.hidden = !isEmpty;
            if (tableWrap) tableWrap.hidden = isEmpty;
            if (isEmpty) {
                if (noResult) noResult.hidden = true;
                if (pagerBtns) pagerBtns.innerHTML = '';
                if (pagerInfo) pagerInfo.textContent = '';
            } else {
                reindexRows();
                applyFilters();
            }
        }

        if (pagerBtns) {
            pagerBtns.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-lc-page]');
                if (!btn || btn.disabled) return;
                currentPage = Number(btn.dataset.lcPage);
                applyFilters();
            });
        }
        if (searchInput) searchInput.addEventListener('input', () => { currentPage = 1; applyFilters(); });
        if (statusBtn) {
            statusBtn.addEventListener('click', () => {
                const active = statusBtn.classList.toggle('is-active');
                statusBtn.setAttribute('aria-pressed', String(active));
                currentPage = 1;
                applyFilters();
            });
        }

        if (rows) {
            rows.addEventListener('click', async (e) => {
                const delBtn = e.target.closest('[data-lc-delete]');
                if (delBtn) {
                    const name = delBtn.dataset.name || 'layanan';
                    const confirmed = await confirmAction({
                        title: 'Hapus layanan?',
                        text: `"${name}" akan dihapus permanen dan tidak dapat dibatalkan.`,
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    });
                    if (!confirmed) return;
                    delBtn.disabled = true;
                    try {
                        const response = await request(delBtn.dataset.lcDelete, 'DELETE');
                        const row = delBtn.closest('.lc-row');
                        if (row) {
                            layananMap.delete(Number(row.dataset.id));
                            row.remove();
                        }
                        refreshList();
                        await notify({ icon: 'success', title: 'Berhasil', text: response.message || 'Layanan berhasil dihapus.' });
                    } catch (err) {
                        delBtn.disabled = false;
                        await notify({ icon: 'error', title: 'Permintaan gagal', text: err.message || 'Gagal menghapus layanan.' });
                    }
                    return;
                }

                const moveBtn = e.target.closest('[data-lc-move]');
                if (!moveBtn || moveBtn.disabled) return;
                const row = moveBtn.closest('.lc-row');
                if (!row) return;
                const dir = Number(moveBtn.dataset.lcMove);
                if (dir < 0 && row.previousElementSibling) rows.insertBefore(row, row.previousElementSibling);
                else if (dir > 0 && row.nextElementSibling) rows.insertBefore(row.nextElementSibling, row);
                else return;
                reindexRows();
                applyFilters();
                try {
                    const order = getRows().map((r) => Number(r.dataset.id));
                    await request(page.dataset.reorderUrl, 'POST', { order });
                    toast('Urutan layanan berhasil diperbarui.');
                } catch (err) {
                    toast('Gagal menyimpan urutan. Halaman dimuat ulang.');
                    window.setTimeout(() => window.location.reload(), 700);
                }
            });
        }

        refreshList();
        return;
    }

    /* ============================================================
       HALAMAN TAMBAH / EDIT LAYANAN
       ============================================================ */
    const itemPage = document.getElementById('lcItemPage');
    if (!itemPage) return;

    const form = document.getElementById('lcForm');
    const drop = document.getElementById('lcDrop');
    const dropImg = document.getElementById('lcDropImg');
    const fileInput = document.getElementById('lcImage');
    const imageError = document.getElementById('lcImageError');
    const nameInput = document.getElementById('lcName');
    const descInput = document.getElementById('lcDesc');
    const tagsInput = document.getElementById('lcTags');
    const locationError = document.getElementById('lcLocationError');
    const locBox = document.getElementById('lcLocBox');
    const locControl = document.getElementById('lcLocControl');
    const locMenu = document.getElementById('lcLocMenu');
    const locText = document.getElementById('lcLocText');
    const locPlaceholder = 'Pilih lokasi yang menyediakan layanan';
    const catalog = parseJsonScript('lcDoctorCatalog', []);
    const fallbackImage = parseJsonScript('lcFallbackImage', '');

    let existingImage = form?.dataset.existingImage || '';
    let selectedImageUrl = existingImage;
    let previewObjectUrl = '';
    const objectUrls = [];

    const previewEls = {
        stage: document.getElementById('lcPreviewStage'),
        viewport: document.getElementById('lcPreviewViewport'),
        canvas: document.getElementById('lcPreviewCanvas'),
        card: document.getElementById('lcPreviewCard'),
        img: document.getElementById('lcPreviewImg'),
        tags: document.getElementById('lcPreviewTags'),
        name: document.getElementById('lcPreviewName'),
        desc: document.getElementById('lcPreviewDesc'),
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

    const checkImageFile = (file, kind = 'Gambar') => {
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            toast(`${kind} harus berformat JPG, PNG, atau WEBP.`);
            return false;
        }
        if (file.size > 5 * 1024 * 1024) {
            toast(`Ukuran ${kind.toLowerCase()} maksimal 5 MB.`);
            return false;
        }
        return true;
    };

    /* ---------- Multi lokasi ---------- */
    const getLocations = () => [...(locMenu?.querySelectorAll('input[type="checkbox"]:checked') || [])].map((c) => c.value);
    const syncLocationText = () => {
        const selected = getLocations();
        if (locText) {
            locText.textContent = selected.length ? selected.join(', ') : locPlaceholder;
            locText.classList.toggle('is-placeholder', selected.length === 0);
        }
        if (selected.length && locationError) { locationError.hidden = true; locationError.textContent = ''; }
    };
    const setLocMenu = (open) => {
        if (!locMenu || !locControl) return;
        locMenu.hidden = !open;
        locControl.setAttribute('aria-expanded', String(open));
        locBox?.classList.toggle('is-open', open);
    };
    locControl?.addEventListener('click', () => setLocMenu(locMenu?.hidden));
    locControl?.addEventListener('keydown', (e) => {
        if (['Enter', ' '].includes(e.key)) { e.preventDefault(); setLocMenu(locMenu?.hidden); }
        if (e.key === 'Escape') setLocMenu(false);
    });
    document.addEventListener('click', (e) => {
        if (locBox && !locBox.contains(e.target)) setLocMenu(false);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') setLocMenu(false);
    });
    locMenu?.addEventListener('change', () => { syncLocationText(); updatePreview(); });
    syncLocationText();

    /* ---------- Preview kartu ---------- */
    function updatePreview() {
        const { stage, card, img, tags, name, desc } = previewEls;
        if (!stage || !card || !img || !tags || !name || !desc) return;
        const title = (nameInput?.value || '').trim();
        const description = (descInput?.value || '').trim();
        const tagsList = (tagsInput?.value || '').split(',').map((t) => t.trim()).filter(Boolean);
        const hasContent = Boolean(title || description || selectedImageUrl || tagsList.length);
        stage.classList.toggle('is-filled', hasContent);
        if (!hasContent) {
            name.textContent = '';
            desc.textContent = '';
            tags.innerHTML = '';
            img.removeAttribute('src');
            img.hidden = true;
            return;
        }
        const imgUrl = selectedImageUrl || fallbackImage;
        if (imgUrl) { img.src = imgUrl; img.hidden = false; } else { img.removeAttribute('src'); img.hidden = true; }
        tags.innerHTML = tagsList.map((t) => `<span class="lcp-tag">${escText(t)}</span>`).join('');
        name.textContent = title || 'Nama Layanan';
        desc.textContent = description;
        desc.hidden = !description;
        requestAnimationFrame(fitPreview);
    }

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewEls.viewport) new ResizeObserver(fitPreview).observe(previewEls.viewport);

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) return;
            if (!checkImageFile(file, 'Gambar')) { fileInput.value = ''; return; }
            if (imageError) { imageError.hidden = true; imageError.textContent = ''; }
            if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = URL.createObjectURL(file);
            selectedImageUrl = previewObjectUrl;
            if (dropImg) { dropImg.src = previewObjectUrl; dropImg.hidden = false; }
            drop?.classList.add('is-filled');
            updatePreview();
        });
    }

    nameInput?.addEventListener('input', updatePreview);
    descInput?.addEventListener('input', updatePreview);
    tagsInput?.addEventListener('input', updatePreview);

    /* ---------- Rich editor (Judul Jenis & Informasi Pendukung) ---------- */
    const editors = [
        { editor: document.getElementById('lcJenisTitleEditor'), input: document.getElementById('lcJenisTitleInput') },
        { editor: document.getElementById('lcSupportTitleEditor'), input: document.getElementById('lcSupportTitleInput') },
    ].filter((e) => e.editor);

    const syncEditor = (item) => { if (item.input) item.input.value = normalizeHtml(item.editor.innerHTML); };

    editors.forEach((item) => {
        item.editor.addEventListener('input', () => syncEditor(item));
        item.editor.addEventListener('blur', () => syncEditor(item));
        item.editor.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
        });
    });

    document.querySelectorAll('.hb-tool[data-lc-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            const editorWrap = tool.closest('.hb-editor');
            const area = editorWrap?.querySelector('.hb-editor-area');
            if (!area) return;
            const item = editors.find((e) => e.editor === area);
            const cmd = tool.dataset.lcCmd;
            if (cmd === 'insertImage') {
                toast('Gambar diunggah dari bagian Gambar.');
                return;
            }
            area.focus();
            if (cmd === 'createLink') {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (!url) return;
                const safeUrl = /^(https?:|\/|#|mailto:)/i.test(url) ? url : `https://${url}`;
                document.execCommand('createLink', false, safeUrl);
            } else {
                document.execCommand(cmd, false, null);
            }
            if (item) syncEditor(item);
        });
    });

    /* ---------- Jenis Layanan (repeatable) ---------- */
    const jenisList = document.getElementById('lcJenisList');
    const jenisEmpty = document.getElementById('lcJenisEmpty');
    let nextJenis = Number(form?.dataset.nextJenis || 0);

    const jenisItemHtml = (idx) => `
        <div class="lc-repeat-item lc-jenis-item" data-lc-jenis>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">Jenis Layanan <b data-lc-num></b></span>
                <button type="button" class="lc-trash" data-lc-remove aria-label="Hapus jenis layanan" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="lc-jenis-grid">
                <div class="lc-jenis-media">
                    <input type="hidden" name="jenis[${idx}][image]" value="">
                    <input class="lc-file" type="file" id="lcJenisFile${idx}" name="jenis_images[${idx}]" accept="image/jpeg,image/png,image/webp">
                    <label class="lc-media-drop" for="lcJenisFile${idx}">
                        <span class="lc-media-empty">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span class="lc-media-text">Belum ada gambar</span>
                        </span>
                        <img class="lc-media-img" alt="" hidden>
                    </label>
                    <div class="lc-media-foot">
                        <span class="lc-media-cap">Gambar ${idx + 1}</span>
                        <label class="hb-drop-btn lc-media-btn" for="lcJenisFile${idx}">+ Unggah Gambar</label>
                    </div>
                </div>
                <div class="lc-jenis-fields">
                    <label class="hb-field"><span>Nama Jenis Layanan</span><input type="text" name="jenis[${idx}][name]" value="" placeholder="Masukkan nama jenis layanan" maxlength="160"></label>
                    <label class="hb-field"><span>Deskripsi Jenis Layanan</span><textarea class="hb-textarea lc-textarea-sm" name="jenis[${idx}][description]" rows="2" placeholder="Masukkan deskripsi jenis layanan"></textarea></label>
                </div>
            </div>
        </div>`;

    const renumber = (list, selector) => {
        if (!list) return;
        [...list.querySelectorAll(selector)].forEach((el, i) => {
            const num = el.querySelector('[data-lc-num]');
            if (num) num.textContent = String(i + 1);
            if (selector === '[data-lc-jenis]') {
                const cap = el.querySelector('.lc-media-cap');
                if (cap) cap.textContent = `Gambar ${i + 1}`;
            }
        });
    };

    const refreshExtras = () => {
        if (jenisEmpty) jenisEmpty.hidden = Boolean(jenisList?.querySelector('[data-lc-jenis]'));
        if (faqEmpty) faqEmpty.hidden = Boolean(faqList?.querySelector('[data-lc-faq]'));
        if (doctorEmpty) doctorEmpty.hidden = Boolean(doctorRows?.querySelector('[data-lc-doctor-row]'));
    };

    document.getElementById('lcAddJenis')?.addEventListener('click', () => {
        if (!jenisList) return;
        jenisList.insertAdjacentHTML('beforeend', jenisItemHtml(nextJenis++));
        renumber(jenisList, '[data-lc-jenis]');
        refreshExtras();
    });

    jenisList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-lc-remove]');
        if (!rm) return;
        rm.closest('[data-lc-jenis]')?.remove();
        renumber(jenisList, '[data-lc-jenis]');
        refreshExtras();
    });

    jenisList?.addEventListener('change', (e) => {
        const input = e.target.closest('input[type="file"]');
        if (!input) return;
        const file = input.files?.[0];
        if (!file) return;
        if (!checkImageFile(file, 'Gambar')) { input.value = ''; return; }
        const url = URL.createObjectURL(file);
        objectUrls.push(url);
        const box = input.closest('.lc-jenis-media');
        const img = box?.querySelector('.lc-media-img');
        const empty = box?.querySelector('.lc-media-empty');
        const label = box?.querySelector('.lc-media-drop');
        const btn = box?.querySelector('.lc-media-btn');
        if (img) { img.src = url; img.hidden = false; }
        if (empty) empty.hidden = true;
        if (btn) btn.textContent = 'Ganti Gambar';
        label?.classList.add('is-filled');
    });

    /* ---------- Informasi Pendukung: gambar (3 slot) ---------- */
    const supportList = document.getElementById('lcSupportCards');
    document.querySelectorAll('[data-lc-support-slot]').forEach((slot) => {
        const input = slot.querySelector('input[type="file"]');
        const img = slot.querySelector('.lc-support-img');
        const plus = slot.querySelector('.lc-support-plus');
        const btn = slot.querySelector('.lc-support-btn');
        btn?.addEventListener('click', () => input?.click());
        input?.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            if (!checkImageFile(file, 'Gambar')) { input.value = ''; return; }
            const url = URL.createObjectURL(file);
            objectUrls.push(url);
            if (img) { img.src = url; img.hidden = false; }
            if (plus) plus.hidden = true;
            slot.classList.add('is-filled');
            if (btn) btn.textContent = 'Ganti Gambar';
        });
    });

    /* ---------- Informasi Pendukung: kartu ---------- */
    let nextSupportCard = Number(form?.dataset.nextSupportCard || 2);
    const supportCardHtml = (idx) => `
        <div class="lc-repeat-item lc-support-card" data-lc-support-card>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">Kartu <b data-lc-num></b></span>
                <button type="button" class="lc-trash" data-lc-remove-support aria-label="Hapus kartu" title="Hapus">${TRASH_SVG}</button>
            </div>
            <label class="hb-field"><span>Judul</span><input type="text" name="support[cards][${idx}][title]" value="" placeholder="Masukkan judul" maxlength="200"></label>
            <label class="hb-field"><span>Subjudul</span><input type="text" name="support[cards][${idx}][subtitle]" value="" placeholder="Masukkan subjudul" maxlength="500"></label>
        </div>`;

    document.getElementById('lcAddSupportCard')?.addEventListener('click', () => {
        if (!supportList) return;
        supportList.insertAdjacentHTML('beforeend', supportCardHtml(nextSupportCard++));
        renumber(supportList, '[data-lc-support-card]');
        // tombol hapus hanya tampil untuk kartu ke-3+
        [...supportList.querySelectorAll('[data-lc-remove-support]')].forEach((btn, i) => { btn.hidden = i < 2; });
    });

    supportList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-lc-remove-support]');
        if (!rm) return;
        const card = rm.closest('[data-lc-support-card]');
        const all = [...(supportList?.querySelectorAll('[data-lc-support-card]') || [])];
        if (!card || all.length <= 2) return;
        card.remove();
        renumber(supportList, '[data-lc-support-card]');
        [...supportList.querySelectorAll('[data-lc-remove-support]')].forEach((btn, i) => { btn.hidden = i < 2; });
    });

    /* ---------- Dokter ---------- */
    const doctorRows = document.getElementById('lcDoctorRows');
    const doctorEmpty = document.getElementById('lcDoctorEmpty');
    const doctorNoResult = document.getElementById('lcDoctorNoResult');
    const doctorSearch = document.getElementById('lcDoctorSearch');
    const doctorStatusBtn = document.getElementById('lcDoctorStatusBtn');
    let nextDoctor = Number(form?.dataset.nextDoctor || 0);
    const doctorSvg = '<svg class="ly-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    const doctorRowHtml = (idx) => `
        <div class="lc-doctor-row" data-lc-doctor-row data-search="" data-status="published">
            <span class="lc-doc-select">
                <select name="doctors[${idx}][slug]" class="ly-select" aria-label="Pilih dokter">
                    <option value="">Pilih dokter yang akan ditampilkan</option>
                    ${catalog.map((d) => `<option value="${escAttr(d.slug)}">${escText(d.full)} — ${escText(d.spec)}</option>`).join('')}
                </select>
                ${doctorSvg}
            </span>
            <span class="lc-doc-badge"><span class="ly-badge">Published</span></span>
            <span class="lc-doc-meta"><small>Dibuat: —</small><small>Diperbarui: —</small></span>
            <input type="hidden" name="doctors[${idx}][created_at]" value="">
            <button type="button" class="lc-trash" data-lc-remove aria-label="Hapus dokter" title="Hapus">${TRASH_SVG}</button>
        </div>`;

    function filterDoctors() {
        if (!doctorRows) return;
        const all = [...doctorRows.querySelectorAll('[data-lc-doctor-row]')];
        const q = (doctorSearch?.value || '').trim().toLowerCase();
        const onlyPublished = Boolean(doctorStatusBtn?.classList.contains('is-active'));
        let visible = 0;
        all.forEach((row) => {
            const matchText = !q || (row.dataset.search || '').includes(q);
            const matchStatus = !onlyPublished || row.dataset.status === 'published';
            const show = matchText && matchStatus;
            row.hidden = !show;
            if (show) visible += 1;
        });
        if (doctorEmpty) doctorEmpty.hidden = all.length > 0;
        if (doctorNoResult) doctorNoResult.hidden = !(all.length > 0 && visible === 0);
    }

    document.getElementById('lcAddDoctor')?.addEventListener('click', () => {
        if (!doctorRows) return;
        doctorRows.insertAdjacentHTML('beforeend', doctorRowHtml(nextDoctor++));
        filterDoctors();
    });

    doctorRows?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-lc-remove]');
        if (!rm) return;
        rm.closest('[data-lc-doctor-row]')?.remove();
        filterDoctors();
    });

    doctorRows?.addEventListener('change', (e) => {
        const select = e.target.closest('select');
        if (!select) return;
        const row = select.closest('[data-lc-doctor-row]');
        const opt = select.options[select.selectedIndex];
        if (row) row.dataset.search = select.value ? (opt?.textContent || '').toLowerCase() : '';
        filterDoctors();
    });

    doctorSearch?.addEventListener('input', filterDoctors);
    doctorStatusBtn?.addEventListener('click', () => {
        const active = doctorStatusBtn.classList.toggle('is-active');
        doctorStatusBtn.setAttribute('aria-pressed', String(active));
        filterDoctors();
    });

    /* ---------- FAQ ---------- */
    const faqList = document.getElementById('lcFaqList');
    const faqEmpty = document.getElementById('lcFaqEmpty');
    let nextFaq = Number(form?.dataset.nextFaq || 0);
    const faqHtml = (idx) => `
        <div class="lc-repeat-item lc-faq-item" data-lc-faq>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">FAQ <b data-lc-num></b></span>
                <button type="button" class="lc-trash" data-lc-remove aria-label="Hapus FAQ" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="lc-faq-grid">
                <label class="hb-field"><span>Pertanyaan</span><input type="text" name="faqs[${idx}][question]" value="" placeholder="Masukkan pertanyaan" maxlength="500"></label>
                <label class="hb-field"><span>Jawaban</span><textarea class="hb-textarea lc-textarea-sm" name="faqs[${idx}][answer]" rows="2" placeholder="Masukkan jawaban"></textarea></label>
            </div>
        </div>`;

    document.getElementById('lcAddFaq')?.addEventListener('click', () => {
        if (!faqList) return;
        faqList.insertAdjacentHTML('beforeend', faqHtml(nextFaq++));
        renumber(faqList, '[data-lc-faq]');
        refreshExtras();
    });

    faqList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-lc-remove]');
        if (!rm) return;
        rm.closest('[data-lc-faq]')?.remove();
        renumber(faqList, '[data-lc-faq]');
        refreshExtras();
    });

    /* ---------- Submit ---------- */
    form?.addEventListener('submit', (e) => {
        editors.forEach(syncEditor);
        let valid = true;
        if (!getLocations().length) {
            valid = false;
            if (locationError) {
                locationError.textContent = 'Pilih minimal satu lokasi layanan.';
                locationError.hidden = false;
            }
            setLocMenu(true);
            locControl?.focus();
            toast('Pilih minimal satu lokasi layanan.');
        }
        const nameMissing = !nameInput || !nameInput.value.trim();
        if (nameMissing) {
            valid = false;
            toast('Nama layanan wajib diisi.');
            if (valid === false && getLocations().length) nameInput?.focus();
        }
        if (!selectedImageUrl) {
            valid = false;
            if (imageError) { imageError.textContent = 'Gambar hero banner wajib diunggah.'; imageError.hidden = false; }
            toast('Gambar hero banner wajib diunggah.');
        }
        if (!valid) {
            e.preventDefault();
            return;
        }
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan layanan ke website utama...'
                : 'Menyimpan layanan sebagai draft...');
        }
    });

    refreshExtras();
    updatePreview();
})();
