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
    const parseJsonScript = (id, fallback) => {
        const el = document.getElementById(id);
        if (!el) return fallback;
        try { return JSON.parse(el.textContent) ?? fallback; } catch (err) { return fallback; }
    };

    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
    const DOWN_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    const UP_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    const CHEV_SVG = '<svg class="ly-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

    /* ============================================================
       HALAMAN DAFTAR DOKTER
       ============================================================ */
    const page = document.getElementById('dkPage');
    if (page) {
        const rows = document.getElementById('dkRows');
        const emptyState = document.getElementById('dkEmpty');
        const tableWrap = document.getElementById('dkTableWrap');
        const searchInput = document.getElementById('dkSearch');
        const statusBtn = document.getElementById('dkStatusBtn');
        const noResult = document.getElementById('dkNoResult');
        const pagerBtns = document.getElementById('dkPagerBtns');
        const pagerInfo = document.getElementById('dkPagerInfo');

        const PAGE_SIZE = 10;
        let currentPage = 1;
        const getRows = () => (rows ? [...rows.querySelectorAll('.lc-row')] : []);

        function reindexRows() {
            const all = getRows();
            all.forEach((row, i) => {
                row.dataset.id = row.dataset.id || '';
                const num = row.querySelector('.ly-order-num');
                if (num) num.textContent = String(i + 1);
                const up = row.querySelector('[data-dk-move="-1"]');
                const down = row.querySelector('[data-dk-move="1"]');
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
                let html = `<button type="button" class="ly-page-btn" data-dk-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
                for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                    html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-dk-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
                }
                html += `<button type="button" class="ly-page-btn" data-dk-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
                pagerBtns.innerHTML = html;
            }
            if (pagerInfo) {
                pagerInfo.textContent = total === 0 ? '0 dari 0 dokter' : `${start + 1}–${end} dari ${total} dokter`;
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

        pagerBtns?.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-dk-page]');
            if (!btn || btn.disabled) return;
            currentPage = Number(btn.dataset.dkPage);
            applyFilters();
        });
        searchInput?.addEventListener('input', () => { currentPage = 1; applyFilters(); });
        statusBtn?.addEventListener('click', () => {
            const active = statusBtn.classList.toggle('is-active');
            statusBtn.setAttribute('aria-pressed', String(active));
            currentPage = 1;
            applyFilters();
        });

        rows?.addEventListener('click', async (e) => {
            const delBtn = e.target.closest('[data-dk-delete]');
            if (delBtn) {
                const name = delBtn.dataset.name || 'dokter';
                const confirmed = await confirmAction({
                    title: 'Hapus dokter?',
                    text: `"${name}" akan dihapus permanen dan tidak dapat dibatalkan.`,
                    confirmText: 'Ya, hapus',
                    cancelText: 'Batal',
                });
                if (!confirmed) return;
                delBtn.disabled = true;
                try {
                    const response = await request(delBtn.dataset.dkDelete, 'DELETE');
                    delBtn.closest('.lc-row')?.remove();
                    refreshList();
                    await notify({ icon: 'success', title: 'Berhasil', text: response.message || 'Dokter berhasil dihapus.' });
                } catch (err) {
                    delBtn.disabled = false;
                    await notify({ icon: 'error', title: 'Permintaan gagal', text: err.message || 'Gagal menghapus dokter.' });
                }
                return;
            }

            const moveBtn = e.target.closest('[data-dk-move]');
            if (!moveBtn || moveBtn.disabled) return;
            const row = moveBtn.closest('.lc-row');
            if (!row) return;
            const dir = Number(moveBtn.dataset.dkMove);
            if (dir < 0 && row.previousElementSibling) rows.insertBefore(row, row.previousElementSibling);
            else if (dir > 0 && row.nextElementSibling) rows.insertBefore(row.nextElementSibling, row);
            else return;
            reindexRows();
            applyFilters();
            try {
                const order = getRows().map((r) => Number(r.dataset.id));
                await request(page.dataset.reorderUrl, 'POST', { order });
                toast('Urutan dokter berhasil diperbarui.');
            } catch (err) {
                toast('Gagal menyimpan urutan. Halaman dimuat ulang.');
                window.setTimeout(() => window.location.reload(), 700);
            }
        });

        refreshList();
        return;
    }

    /* ============================================================
       HALAMAN TAMBAH / EDIT DOKTER
       ============================================================ */
    const itemPage = document.getElementById('dkItemPage');
    if (!itemPage) return;

    const form = document.getElementById('dkForm');
    const drop = document.getElementById('dkDrop');
    const dropImg = document.getElementById('dkDropImg');
    const fileInput = document.getElementById('dkImage');
    const imageError = document.getElementById('dkImageError');
    const nameInput = document.getElementById('dkName');
    const specInput = document.getElementById('dkSpec');
    const locationError = document.getElementById('dkLocationError');
    const locBox = document.getElementById('dkLocBox');
    const locControl = document.getElementById('dkLocControl');
    const locMenu = document.getElementById('dkLocMenu');
    const locText = document.getElementById('dkLocText');
    const locMirror = document.getElementById('dkLocMirror');
    const locPlaceholder = 'Pilih lokasi praktik dokter';

    const doctorRowsData = parseJsonScript('dkDoctorData', []);
    const doctorMap = new Map();
    let selfSlug = '';
    (Array.isArray(doctorRowsData) ? doctorRowsData : []).forEach((row) => {
        doctorMap.set(String(row.slug), row);
        if (row.is_self) selfSlug = String(row.slug);
    });

    const heroDrop = document.getElementById('dkHeroDrop');
    const heroDropImg = document.getElementById('dkHeroDropImg');
    const heroFileInput = document.getElementById('dkHeroImage');
    const heroImageError = document.getElementById('dkHeroImageError');
    const yearsInput = document.getElementById('dkYears');
    const sipInput = document.getElementById('dkSip');
    const existingHeroBg = itemPage.dataset.existingHeroBg || 'linear-gradient(115deg, #dfe7e6 0%, #8a9a94 45%, #3f4a48 100%)';

    let existingImage = itemPage.dataset.existingImage || '';
    let selectedImageUrl = existingImage;
    let previewObjectUrl = '';
    let existingHeroImage = itemPage.dataset.existingHeroImage || '';
    let selectedHeroImageUrl = existingHeroImage;
    let heroPreviewObjectUrl = '';

    const previewEls = {
        stage: document.getElementById('dkPreviewStage'),
        viewport: document.getElementById('dkPreviewViewport'),
        canvas: document.getElementById('dkPreviewCanvas'),
        img: document.getElementById('dkPreviewImg'),
        name: document.getElementById('dkPreviewName'),
        spec: document.getElementById('dkPreviewSpec'),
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

    const heroPreviewEls = {
        stage: document.getElementById('dkHeroPreviewStage'),
        viewport: document.getElementById('dkHeroPreviewViewport'),
        canvas: document.getElementById('dkHeroPreviewCanvas'),
        frame: document.getElementById('dkHeroPreviewFrame'),
        img: document.getElementById('dkHeroPreviewImg'),
        cutout: document.getElementById('dkHeroPreviewCutout'),
        name: document.getElementById('dkHeroPreviewName'),
        sip: document.getElementById('dkHeroPreviewSip'),
        spec: document.getElementById('dkHeroPreviewSpec'),
        years: document.getElementById('dkHeroPreviewYears'),
    };

    const fitHeroPreview = () => {
        const { viewport, canvas } = heroPreviewEls;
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

    const splitName = (value) => {
        const full = String(value || '').trim().replace(/\s+/g, ' ');
        if (!full) return ['', ''];
        const parts = full.split(' ');
        if (parts.length <= 2) return [full, ''];
        const big = `${parts[0]} ${parts[1].replace(/,+$/, '')}`;
        const sub = parts.slice(2).join(' ');
        return [big, sub];
    };

    const badgeSpec = (value) => String(value || '').trim().replace(/^Dokter\s+/i, '').trim();

    const updateHeroPreview = () => {
        const { stage, frame, img, cutout, name, sip, spec, years } = heroPreviewEls;
        if (!stage || !frame || !img || !cutout || !name || !sip || !spec || !years) return;
        const nameValue = (nameInput?.value || '').trim();
        const specValue = (specInput?.value || '').trim();
        const sipValue = (sipInput?.value || '').trim();
        const yearsValue = (yearsInput?.value || '').trim();
        const hasContent = Boolean(nameValue || specValue || sipValue || yearsValue || selectedHeroImageUrl || selectedImageUrl);

        stage.classList.toggle('is-filled', hasContent);
        if (!hasContent) {
            name.textContent = '';
            img.removeAttribute('src');
            img.hidden = true;
            cutout.removeAttribute('src');
            cutout.hidden = true;
            return;
        }

        frame.style.background = existingHeroBg;
        if (selectedHeroImageUrl) {
            img.src = selectedHeroImageUrl;
            img.hidden = false;
            cutout.removeAttribute('src');
            cutout.hidden = true;
        } else {
            img.removeAttribute('src');
            img.hidden = true;
            if (selectedImageUrl) {
                cutout.src = selectedImageUrl;
                cutout.hidden = false;
            } else {
                cutout.removeAttribute('src');
                cutout.hidden = true;
            }
        }

        const [big, sub] = splitName(nameValue);
        name.innerHTML = `${escText(big || 'Nama Dokter')}${sub ? `<small>${escText(sub)}</small>` : ''}`;
        sip.textContent = sipValue || '-';
        spec.textContent = badgeSpec(specValue) || 'Spesialisasi';
        years.textContent = yearsValue || '-';
        requestAnimationFrame(fitHeroPreview);
    };

    const updatePreview = () => {
        const { stage, img, name, spec } = previewEls;
        if (!stage || !img || !name || !spec) return;
        updateHeroPreview();
        const nameValue = (nameInput?.value || '').trim();
        const specValue = (specInput?.value || '').trim();
        const hasContent = Boolean(nameValue || specValue || selectedImageUrl);
        stage.classList.toggle('is-filled', hasContent);
        if (!hasContent) {
            name.textContent = '';
            spec.textContent = '';
            img.removeAttribute('src');
            img.hidden = true;
            return;
        }
        const [big, sub] = splitName(nameValue);
        name.innerHTML = `${escText(big || 'Nama Dokter')}${sub ? `<small>${escText(sub)}</small>` : ''}`;
        spec.textContent = specValue || 'Spesialisasi';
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
    window.addEventListener('resize', fitHeroPreview);
    if (window.ResizeObserver && previewEls.viewport) new ResizeObserver(fitPreview).observe(previewEls.viewport);
    if (window.ResizeObserver && heroPreviewEls.viewport) new ResizeObserver(fitHeroPreview).observe(heroPreviewEls.viewport);

    /* ---------- Multi lokasi ---------- */
    const getLocations = () => [...(locMenu?.querySelectorAll('input[type="checkbox"]:checked') || [])].map((c) => c.value);
    const syncLocationText = () => {
        const selected = getLocations();
        const text = selected.length ? selected.join(', ') : '';
        if (locText) {
            locText.textContent = selected.length ? text : locPlaceholder;
            locText.classList.toggle('is-placeholder', selected.length === 0);
        }
        if (locMirror) locMirror.value = text;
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
    locMenu?.addEventListener('change', syncLocationText);
    syncLocationText();

    /* ---------- Upload gambar ---------- */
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

    const checkHeroImageFile = (file) => {
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            if (heroImageError) { heroImageError.textContent = 'Gambar harus berformat JPG, PNG, atau WEBP.'; heroImageError.hidden = false; }
            toast('Gambar harus berformat JPG, PNG, atau WEBP.');
            return false;
        }
        if (file.size > 5 * 1024 * 1024) {
            if (heroImageError) { heroImageError.textContent = 'Ukuran gambar maksimal 5 MB.'; heroImageError.hidden = false; }
            toast('Ukuran gambar maksimal 5 MB.');
            return false;
        }
        return true;
    };

    const applyHeroImageFile = (file) => {
        if (!file || !checkHeroImageFile(file)) return false;
        if (heroImageError) { heroImageError.textContent = ''; heroImageError.hidden = true; }
        if (heroPreviewObjectUrl) URL.revokeObjectURL(heroPreviewObjectUrl);
        heroPreviewObjectUrl = URL.createObjectURL(file);
        selectedHeroImageUrl = heroPreviewObjectUrl;
        if (heroDropImg) { heroDropImg.src = heroPreviewObjectUrl; heroDropImg.hidden = false; }
        heroDrop?.classList.add('is-filled');
        updateHeroPreview();
        return true;
    };

    const bindDropzone = (dropEl, inputEl, applyFn) => {
        if (!dropEl) return;
        ['dragenter', 'dragover'].forEach((evt) => dropEl.addEventListener(evt, (e) => {
            e.preventDefault();
            dropEl.classList.add('is-dragover');
        }));
        ['dragleave', 'dragend'].forEach((evt) => dropEl.addEventListener(evt, () => dropEl.classList.remove('is-dragover')));
        dropEl.addEventListener('drop', (e) => {
            e.preventDefault();
            dropEl.classList.remove('is-dragover');
            const file = e.dataTransfer?.files?.[0];
            if (!file) return;
            if (!applyFn(file)) return;
            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                if (inputEl) inputEl.files = dt.files;
            } catch (err) { /* biarkan preview tetap tampil */ }
        });
    };

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        if (!applyImageFile(file)) fileInput.value = '';
    });
    heroFileInput?.addEventListener('change', () => {
        const file = heroFileInput.files?.[0];
        if (!file) return;
        if (!applyHeroImageFile(file)) heroFileInput.value = '';
    });

    bindDropzone(drop, fileInput, applyImageFile);
    bindDropzone(heroDrop, heroFileInput, applyHeroImageFile);

    nameInput?.addEventListener('input', updatePreview);
    specInput?.addEventListener('input', updatePreview);
    yearsInput?.addEventListener('input', updateHeroPreview);
    sipInput?.addEventListener('input', updateHeroPreview);

    /* ---------- Repeatable: jadwal, testimoni, FAQ ---------- */
    const scheduleList = document.getElementById('dkScheduleList');
    const scheduleEmpty = document.getElementById('dkScheduleEmpty');
    const testimonialList = document.getElementById('dkTestimonialList');
    const testimonialEmpty = document.getElementById('dkTestimonialEmpty');
    const faqList = document.getElementById('dkFaqList');
    const faqEmpty = document.getElementById('dkFaqEmpty');

    let nextSchedule = Number(itemPage.dataset.nextSchedule || 0);
    let nextTestimonial = Number(itemPage.dataset.nextTestimonial || 0);
    let nextFaq = Number(itemPage.dataset.nextFaq || 0);

    const dayOptions = ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU', 'MINGGU']
        .map((d) => `<option value="${d}">${d.charAt(0) + d.slice(1).toLowerCase()}</option>`).join('');

    const scheduleHtml = (idx) => `
        <div class="lc-repeat-item" data-dk-schedule>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">Jadwal <b data-dk-num></b></span>
                <button type="button" class="lc-trash" data-dk-remove aria-label="Hapus jadwal praktik" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="lc-field-grid-2 dk-flat-grid">
                <label class="hb-field"><span>Hari Praktik</span>
                    <select name="schedules[${idx}][day]" aria-label="Hari praktik"><option value="">Pilih hari praktik dokter</option>${dayOptions}</select>
                </label>
                <label class="hb-field"><span>Jam Praktik</span><input type="text" name="schedules[${idx}][time]" value="" placeholder="Masukkan jam praktik dokter" maxlength="80"></label>
            </div>
        </div>`;

    const testimonialHtml = (idx) => `
        <div class="lc-repeat-item" data-dk-testimonial>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">Testimoni <b data-dk-num></b></span>
                <button type="button" class="lc-trash" data-dk-remove aria-label="Hapus testimoni" title="Hapus">${TRASH_SVG}</button>
            </div>
            <label class="hb-field dk-full-field"><span>Isi Testimoni</span><textarea class="hb-textarea lc-textarea-sm" name="testimonials[${idx}][quote]" rows="2" placeholder="Masukkan ulasan pasien" maxlength="1000"></textarea></label>
            <div class="lc-field-grid-2 dk-flat-grid">
                <label class="hb-field"><span>Nama Pasien</span><input type="text" name="testimonials[${idx}][name]" value="" placeholder="Masukkan nama pasien" maxlength="120"></label>
                <label class="hb-field"><span>Layanan yang Diambil</span><input type="text" name="testimonials[${idx}][service]" value="" placeholder="Pilih layanan yang diambil pasien" list="dkServiceList" maxlength="160" autocomplete="off"></label>
            </div>
        </div>`;

    const faqHtml = (idx) => `
        <div class="lc-repeat-item lc-faq-item" data-dk-faq>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">FAQ <b data-dk-num></b></span>
                <button type="button" class="lc-trash" data-dk-remove aria-label="Hapus FAQ" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="lc-faq-grid">
                <label class="hb-field"><span>Pertanyaan</span><input type="text" name="faqs[${idx}][question]" value="" placeholder="Masukkan pertanyaan" maxlength="500"></label>
                <label class="hb-field"><span>Jawaban</span><textarea class="hb-textarea lc-textarea-sm" name="faqs[${idx}][answer]" rows="2" placeholder="Masukkan jawaban"></textarea></label>
            </div>
        </div>`;

    const renumber = (list, selector) => {
        if (!list) return;
        [...list.querySelectorAll(selector)].forEach((el, i) => {
            const num = el.querySelector('[data-dk-num]');
            if (num) num.textContent = String(i + 1);
        });
    };

    const refreshExtras = () => {
        if (scheduleEmpty) scheduleEmpty.hidden = Boolean(scheduleList?.querySelector('[data-dk-schedule]'));
        if (testimonialEmpty) testimonialEmpty.hidden = Boolean(testimonialList?.querySelector('[data-dk-testimonial]'));
        if (faqEmpty) faqEmpty.hidden = Boolean(faqList?.querySelector('[data-dk-faq]'));
    };

    document.getElementById('dkAddSchedule')?.addEventListener('click', () => {
        if (!scheduleList) return;
        scheduleList.insertAdjacentHTML('beforeend', scheduleHtml(nextSchedule++));
        renumber(scheduleList, '[data-dk-schedule]');
        refreshExtras();
    });
    scheduleList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-dk-remove]');
        if (!rm) return;
        rm.closest('[data-dk-schedule]')?.remove();
        renumber(scheduleList, '[data-dk-schedule]');
        refreshExtras();
    });

    document.getElementById('dkAddTestimonial')?.addEventListener('click', () => {
        if (!testimonialList) return;
        testimonialList.insertAdjacentHTML('beforeend', testimonialHtml(nextTestimonial++));
        renumber(testimonialList, '[data-dk-testimonial]');
        refreshExtras();
    });
    testimonialList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-dk-remove]');
        if (!rm) return;
        rm.closest('[data-dk-testimonial]')?.remove();
        renumber(testimonialList, '[data-dk-testimonial]');
        refreshExtras();
    });

    document.getElementById('dkAddFaq')?.addEventListener('click', () => {
        if (!faqList) return;
        faqList.insertAdjacentHTML('beforeend', faqHtml(nextFaq++));
        renumber(faqList, '[data-dk-faq]');
        refreshExtras();
    });
    faqList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-dk-remove]');
        if (!rm) return;
        rm.closest('[data-dk-faq]')?.remove();
        renumber(faqList, '[data-dk-faq]');
        refreshExtras();
    });

    /* ---------- Rekomendasi dokter ---------- */
    const recRows = document.getElementById('dkRecRows');
    const recTable = document.getElementById('dkRecTable');
    const recEmpty = document.getElementById('dkRecEmpty');
    const recNoResult = document.getElementById('dkRecNoResult');
    const recPagerBtns = document.getElementById('dkRecPagerBtns');
    const recPagerInfo = document.getElementById('dkRecPagerInfo');
    const recPagination = document.getElementById('dkRecPagination');
    const recSearch = document.getElementById('dkRecSearch');
    const recStatusBtn = document.getElementById('dkRecStatusBtn');
    const recAddBtn = document.getElementById('dkAddRec');

    let nextRec = Number(itemPage.dataset.nextRecommendation || 0);
    let recPage = 1;
    const REC_PAGE_SIZE = 10;

    const docOptionsHtml = (selected = '') => '<option value="">Pilih dokter yang akan ditampilkan</option>' +
        (Array.isArray(doctorRowsData) ? doctorRowsData : []).map((d) =>
            `<option value="${escAttr(d.slug)}" ${d.is_self || d.slug === selfSlug ? 'disabled' : ''} ${selected === d.slug ? 'selected' : ''}>${escText(d.name)} — ${escText(d.specialization)}</option>`
        ).join('');

    const recHtml = (idx) => `
        <div class="lh-row" data-dk-rec-row data-slug="" data-search="" data-status="">
            <button type="button" class="lc-trash" data-dk-rec-remove aria-label="Hapus rekomendasi" title="Hapus">${TRASH_SVG}</button>
            <div class="lh-order ly-urutan">
                <button type="button" class="ly-move" data-dk-rec-move="1" aria-label="Turunkan urutan" title="Turunkan">${DOWN_SVG}</button>
                <span class="ly-order-num"></span>
                <button type="button" class="ly-move" data-dk-rec-move="-1" aria-label="Naikkan urutan" title="Naikkan">${UP_SVG}</button>
            </div>
            <span class="lc-doc-select lh-select">
                <select name="recommendations[${idx}][slug]" class="ly-select" data-dk-rec-select aria-label="Pilih dokter rekomendasi">${docOptionsHtml()}</select>
                ${CHEV_SVG}
            </span>
            <span class="lh-badge"><span class="ly-badge is-draft" hidden>Draft</span></span>
            <span class="lh-meta is-empty"><small>Dibuat: —</small><small>Diperbarui: —</small></span>
        </div>`;

    const getRecRows = () => (recRows ? [...recRows.querySelectorAll('[data-dk-rec-row]')] : []);

    const renumberRec = () => {
        const all = getRecRows();
        all.forEach((row, i) => {
            const num = row.querySelector('.ly-order-num');
            if (num) num.textContent = String(i + 1);
            const up = row.querySelector('[data-dk-rec-move="-1"]');
            const down = row.querySelector('[data-dk-rec-move="1"]');
            if (up) up.disabled = i === 0;
            if (down) down.disabled = i === all.length - 1;
        });
    };

    function applyRecFilters() {
        const all = getRecRows();
        const q = (recSearch?.value || '').trim().toLowerCase();
        const onlyPublished = Boolean(recStatusBtn?.classList.contains('is-active'));
        const filtered = all.filter((row) => {
            const matchText = !q || (row.dataset.search || '').includes(q);
            const matchStatus = !onlyPublished || row.dataset.status === 'published';
            return matchText && matchStatus;
        });
        const total = filtered.length;
        const pageCount = Math.max(1, Math.ceil(total / REC_PAGE_SIZE));
        recPage = Math.min(Math.max(1, recPage), pageCount);
        const start = total === 0 ? 0 : (recPage - 1) * REC_PAGE_SIZE;
        const end = Math.min(total, start + REC_PAGE_SIZE);
        const visible = new Set(filtered.slice(start, end));

        all.forEach((row) => { row.hidden = !visible.has(row); });
        if (recTable) recTable.hidden = all.length === 0;
        if (recEmpty) recEmpty.hidden = all.length > 0;
        if (recNoResult) recNoResult.hidden = !(all.length > 0 && total === 0);
        if (recPagination) recPagination.hidden = all.length === 0;

        if (recPagerBtns) {
            let html = `<button type="button" class="ly-page-btn" data-dk-rec-page="${recPage - 1}" ${recPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
            for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                html += `<button type="button" class="ly-page-btn${pageNo === recPage ? ' is-active' : ''}" data-dk-rec-page="${pageNo}" ${pageNo === recPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
            }
            html += `<button type="button" class="ly-page-btn" data-dk-rec-page="${recPage + 1}" ${recPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
            recPagerBtns.innerHTML = html;
        }
        if (recPagerInfo) {
            recPagerInfo.textContent = total === 0 ? '0 dari 0 dokter' : `${start + 1}–${end} dari ${total} dokter`;
        }
    }

    function applyRecSelection(row, select) {
        const slug = select.value;
        const info = doctorMap.get(slug);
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

    recAddBtn?.addEventListener('click', () => {
        if (!recRows) return;
        recRows.insertAdjacentHTML('beforeend', recHtml(nextRec++));
        renumberRec();
        recPage = Math.max(1, Math.ceil(getRecRows().length / REC_PAGE_SIZE));
        applyRecFilters();
    });

    recRows?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-dk-rec-remove]');
        if (rm) {
            rm.closest('[data-dk-rec-row]')?.remove();
            renumberRec();
            applyRecFilters();
            return;
        }
        const moveBtn = e.target.closest('[data-dk-rec-move]');
        if (!moveBtn || moveBtn.disabled) return;
        const row = moveBtn.closest('[data-dk-rec-row]');
        if (!row) return;
        const dir = Number(moveBtn.dataset.dkRecMove);
        if (dir < 0 && row.previousElementSibling) recRows.insertBefore(row, row.previousElementSibling);
        else if (dir > 0 && row.nextElementSibling) recRows.insertBefore(row.nextElementSibling, row);
        else return;
        renumberRec();
        applyRecFilters();
    });

    recRows?.addEventListener('change', (e) => {
        const select = e.target.closest('[data-dk-rec-select]');
        if (!select) return;
        const row = select.closest('[data-dk-rec-row]');
        if (!row) return;
        const slug = select.value;
        if (slug && getRecRows().some((r) => r !== row && r.dataset.slug === slug)) {
            toast('Dokter ini sudah dipilih di baris lain.');
            select.value = row.dataset.slug || '';
            return;
        }
        applyRecSelection(row, select);
        applyRecFilters();
    });

    recSearch?.addEventListener('input', () => { recPage = 1; applyRecFilters(); });
    recStatusBtn?.addEventListener('click', () => {
        const active = recStatusBtn.classList.toggle('is-active');
        recStatusBtn.setAttribute('aria-pressed', String(active));
        recPage = 1;
        applyRecFilters();
    });
    recPagerBtns?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-dk-rec-page]');
        if (!btn || btn.disabled) return;
        recPage = Number(btn.dataset.dkRecPage);
        applyRecFilters();
    });

    /* ---------- Submit ---------- */
    form?.addEventListener('submit', (e) => {
        let valid = true;
        if (!getLocations().length) {
            valid = false;
            if (locationError) {
                locationError.textContent = 'Pilih minimal satu lokasi praktik dokter.';
                locationError.hidden = false;
            }
            setLocMenu(true);
            locControl?.focus();
            toast('Pilih minimal satu lokasi praktik dokter.');
        }
        if (!nameInput || !nameInput.value.trim()) {
            valid = false;
            if (getLocations().length) {
                nameInput?.focus();
                toast('Nama dokter wajib diisi.');
            }
        }
        if (!specInput || !specInput.value.trim()) {
            valid = false;
            if (getLocations().length && nameInput?.value.trim()) {
                specInput?.focus();
                toast('Spesialisasi wajib diisi.');
            }
        }
        if (!selectedImageUrl) {
            valid = false;
            if (imageError) { imageError.textContent = 'Gambar dokter wajib diunggah.'; imageError.hidden = false; }
            toast('Gambar dokter wajib diunggah.');
        }
        if (!valid) {
            e.preventDefault();
            return;
        }
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan dokter ke website utama...'
                : 'Menyimpan dokter sebagai draft...');
        }
    });

    refreshExtras();
    renumberRec();
    applyRecFilters();
    updatePreview();
})();
