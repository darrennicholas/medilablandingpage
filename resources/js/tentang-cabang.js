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

    const plainText = (html) => {
        const tmp = document.createElement('div');
        tmp.innerHTML = String(html || '').replace(/<br\s*\/?>/gi, ' ');
        return (tmp.textContent || '').replace(/\u00a0/g, ' ').trim();
    };

    /* ============================================================
       PREVIEW BERSAMA (daftar & form)
       ============================================================ */
    const previewEls = {
        stage: document.getElementById('cbPreviewStage'),
        viewport: document.getElementById('cbPreviewViewport'),
        canvas: document.getElementById('cbPreviewCanvas'),
        title: document.getElementById('cbPreviewTitle'),
        desc: document.getElementById('cbPreviewDesc'),
        cards: document.getElementById('cbPreviewCards'),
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

    const renderPreview = ({ titleHtml = '', desc = '', items = [] } = {}) => {
        const { stage, title, desc: descEl, cards } = previewEls;
        if (!stage || !title || !descEl || !cards) return;

        const cleanItems = (items || [])
            .filter((item) => item && (item.image_url || String(item.name || '').trim()))
            .map((item) => ({
                name: String(item.name || '').trim(),
                image_url: item.image_url || '',
                link: String(item.link || '').trim(),
            }));
        const hasContent = Boolean(plainText(titleHtml) || String(desc || '').trim() || cleanItems.length);

        stage.classList.toggle('is-filled', hasContent);
        if (!hasContent) {
            title.innerHTML = '';
            descEl.textContent = '';
            cards.innerHTML = '';
            return;
        }

        title.innerHTML = titleHtml;
        descEl.textContent = desc;

        if (cleanItems.length) {
            cards.innerHTML = cleanItems.map((item) => {
                const name = item.name || 'Cabang Klinik';
                const media = item.image_url
                    ? `<div class="cbp-card-img"><img src="${escAttr(item.image_url)}" alt="${escAttr('Gedung ' + name)}"></div>`
                    : '<div class="cbp-card-img cbp-card-img-empty" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></div>';
                return `<article class="cbp-card">${media}<div class="cbp-card-body"><strong>${escText(name)}</strong><span class="cbp-card-link">Lihat Lokasi <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></span></div></article>`;
            }).join('');
        } else {
            cards.innerHTML = '<p class="cbp-empty">Belum ada cabang klinik.</p>';
        }

        requestAnimationFrame(fitPreview);
    };

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewEls.viewport) {
        new ResizeObserver(fitPreview).observe(previewEls.viewport);
    }

    /* ============================================================
       HALAMAN DAFTAR CABANG KLINIK
       ============================================================ */
    const page = document.getElementById('cbPage');
    if (page) {
        const form = document.getElementById('cbForm');
        const editor = document.getElementById('cbTitleEditor');
        const titleInput = document.getElementById('cbTitleInput');
        const subtitleInput = document.getElementById('cbSubtitle');
        const cancelBtn = document.getElementById('cbCancel');
        const rows = document.getElementById('cbRows');
        const emptyState = document.getElementById('cbEmpty');
        const tableWrap = document.getElementById('cbTableWrap');
        const searchInput = document.getElementById('cbSearch');
        const statusBtn = document.getElementById('cbStatusBtn');
        const noResult = document.getElementById('cbNoResult');
        const pagerBtns = document.getElementById('cbPagerBtns');
        const pagerInfo = document.getElementById('cbPagerInfo');

        const cabangMap = new Map();
        const dataEl = document.getElementById('cbCabangData');
        if (dataEl) {
            try {
                (JSON.parse(dataEl.textContent) || []).forEach((item) => cabangMap.set(Number(item.id), item));
            } catch (err) { /* data cabang gagal dibaca */ }
        }

        const PAGE_SIZE = 10;
        let currentPage = 1;
        const getRows = () => (rows ? [...rows.querySelectorAll('.cb-row')] : []);
        const getTitleHtml = () => (editor ? normalizeHtml(editor.innerHTML) : '');
        const syncTitle = () => { if (titleInput) titleInput.value = getTitleHtml(); };

        const updatePreview = () => {
            const ordered = getRows().map((row) => cabangMap.get(Number(row.dataset.id))).filter(Boolean);
            renderPreview({
                titleHtml: getTitleHtml(),
                desc: subtitleInput ? subtitleInput.value : '',
                items: ordered,
            });
        };

        if (editor) {
            editor.addEventListener('input', () => { syncTitle(); updatePreview(); });
            editor.addEventListener('keyup', syncTitle);
            editor.addEventListener('blur', () => { syncTitle(); updatePreview(); });
            editor.addEventListener('paste', (e) => {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text/plain');
                document.execCommand('insertText', false, text);
            });
        }

        document.querySelectorAll('.hb-tool[data-cb-cmd]').forEach((tool) => {
            tool.addEventListener('mousedown', (e) => e.preventDefault());
            tool.addEventListener('click', () => {
                if (!editor) return;
                const cmd = tool.dataset.cbCmd;
                if (cmd === 'insertImage') {
                    toast('Gambar cabang klinik diunggah dari halaman Tambah Cabang Klinik.');
                    return;
                }
                editor.focus();
                if (cmd === 'createLink') {
                    const url = window.prompt('Masukkan URL tautan:', 'https://');
                    if (!url) return;
                    const safeUrl = /^(https?:|\/|#|mailto:)/i.test(url) ? url : `https://${url}`;
                    document.execCommand('createLink', false, safeUrl);
                } else {
                    document.execCommand(cmd, false, null);
                }
                syncTitle();
                updatePreview();
            });
        });

        if (subtitleInput) subtitleInput.addEventListener('input', updatePreview);
        if (cancelBtn) cancelBtn.addEventListener('click', () => window.location.reload());

        function reindexRows() {
            const allRows = getRows();
            allRows.forEach((row, i) => {
                const num = row.querySelector('.ly-order-num');
                if (num) num.textContent = String(i + 1);
                const up = row.querySelector('[data-cb-move="-1"]');
                const down = row.querySelector('[data-cb-move="1"]');
                if (up) up.disabled = i === 0;
                if (down) down.disabled = i === allRows.length - 1;
            });
        }

        function applyFilters() {
            const allRows = getRows();
            const q = (searchInput?.value || '').trim().toLowerCase();
            const onlyPublished = Boolean(statusBtn?.classList.contains('is-active'));
            const filtered = allRows.filter((row) => {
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

            allRows.forEach((row) => { row.hidden = !visible.has(row); });
            if (noResult) noResult.hidden = total !== 0;

            if (pagerBtns) {
                let html = `<button type="button" class="ly-page-btn" data-cb-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
                for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                    html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-cb-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
                }
                html += `<button type="button" class="ly-page-btn" data-cb-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
                pagerBtns.innerHTML = html;
            }
            if (pagerInfo) {
                pagerInfo.textContent = total === 0 ? '0 dari 0 cabang klinik' : `${start + 1}–${end} dari ${total} cabang klinik`;
            }
        }

        function refreshList() {
            const allRows = getRows();
            const isEmpty = allRows.length === 0;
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
            syncTitle();
            updatePreview();
        }

        if (pagerBtns) {
            pagerBtns.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-cb-page]');
                if (!btn || btn.disabled) return;
                currentPage = Number(btn.dataset.cbPage);
                applyFilters();
            });
        }
        if (searchInput) {
            searchInput.addEventListener('input', () => { currentPage = 1; applyFilters(); });
        }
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
                const delBtn = e.target.closest('[data-cb-delete]');
                if (delBtn) {
                    const name = delBtn.dataset.name || 'cabang klinik';
                    const confirmed = await confirmAction({
                        title: 'Hapus cabang klinik?',
                        text: `"${name}" akan dihapus permanen dan tidak dapat dibatalkan.`,
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    });
                    if (!confirmed) return;
                    delBtn.disabled = true;
                    try {
                        const data = await request(delBtn.dataset.cbDelete, 'DELETE');
                        const row = delBtn.closest('.cb-row');
                        if (row) {
                            cabangMap.delete(Number(row.dataset.id));
                            row.remove();
                        }
                        refreshList();
                        await notify({ icon: 'success', title: 'Berhasil', text: data.message || 'Cabang klinik berhasil dihapus.' });
                    } catch (err) {
                        delBtn.disabled = false;
                        await notify({ icon: 'error', title: 'Permintaan gagal', text: err.message || 'Gagal menghapus cabang klinik.' });
                    }
                    return;
                }

                const moveBtn = e.target.closest('[data-cb-move]');
                if (!moveBtn || moveBtn.disabled) return;
                const row = moveBtn.closest('.cb-row');
                if (!row) return;
                const dir = Number(moveBtn.dataset.cbMove);
                if (dir < 0 && row.previousElementSibling) {
                    rows.insertBefore(row, row.previousElementSibling);
                } else if (dir > 0 && row.nextElementSibling) {
                    rows.insertBefore(row.nextElementSibling, row);
                } else {
                    return;
                }
                reindexRows();
                applyFilters();
                updatePreview();
                try {
                    const order = getRows().map((r) => Number(r.dataset.id));
                    await request(page.dataset.reorderUrl, 'POST', { order });
                    toast('Urutan cabang klinik berhasil diperbarui.');
                } catch (err) {
                    toast('Gagal menyimpan urutan. Halaman dimuat ulang.');
                    window.setTimeout(() => window.location.reload(), 700);
                }
            });
        }

        if (form) {
            form.addEventListener('submit', (e) => {
                syncTitle();
                if (typeof window.admShowLoading === 'function') {
                    window.admShowLoading(e.submitter?.value === 'publish'
                        ? 'Menyimpan & mempublikasikan cabang klinik ke website utama...'
                        : 'Menyimpan cabang klinik sebagai draft...');
                }
            });
        }

        refreshList();
        return;
    }

    /* ============================================================
       HALAMAN TAMBAH / EDIT CABANG KLINIK
       ============================================================ */
    const itemPage = document.getElementById('cbItemPage');
    if (!itemPage) return;

    const form = document.getElementById('cbItemForm');
    const fileInput = document.getElementById('cbImage');
    const drop = document.getElementById('cbDrop');
    const dropImg = document.getElementById('cbDropImg');
    const imageError = document.getElementById('cbImageError');
    const nameInput = document.getElementById('cbName');
    const linkInput = document.getElementById('cbLink');
    const sortInput = document.getElementById('cbSort');

    let sectionData = { title: '', subtitle: '' };
    const sectionEl = document.getElementById('cbSectionData');
    if (sectionEl) {
        try { sectionData = JSON.parse(sectionEl.textContent) || sectionData; } catch (err) { /* abaikan */ }
    }

    const existingImage = form?.dataset.existingImage || '';
    let selectedImageUrl = existingImage;
    let objectUrl = '';

    const showImageError = (msg) => {
        if (!imageError) return;
        imageError.textContent = msg || '';
        imageError.hidden = !msg;
    };

    const updatePreview = () => {
        const name = (nameInput?.value || '').trim();
        const link = (linkInput?.value || '').trim();
        const hasItem = Boolean(name || selectedImageUrl);
        const items = hasItem ? [{ name: name || 'Cabang Klinik', image_url: selectedImageUrl, link }] : [];
        renderPreview({
            titleHtml: sectionData.title || '',
            desc: sectionData.subtitle || '',
            items,
        });
    };

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                showImageError('Gambar harus berformat JPG, PNG, atau WEBP.');
                fileInput.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                showImageError('Ukuran gambar maksimal 5 MB.');
                fileInput.value = '';
                return;
            }
            showImageError('');
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            selectedImageUrl = objectUrl;
            if (dropImg) {
                dropImg.src = objectUrl;
                dropImg.hidden = false;
            }
            if (drop) drop.classList.add('is-filled');
            updatePreview();
        });
    }

    [nameInput, linkInput, sortInput].forEach((el) => {
        if (el) el.addEventListener('input', updatePreview);
    });

    if (form) {
        form.addEventListener('submit', (e) => {
            let valid = true;
            const nameMissing = !nameInput || !nameInput.value.trim();
            if (nameMissing) {
                valid = false;
                toast('Nama cabang klinik wajib diisi.');
                nameInput?.focus();
            }
            if (!selectedImageUrl) {
                valid = false;
                showImageError('Gambar cabang klinik wajib diunggah.');
                toast('Gambar cabang klinik wajib diunggah.');
                if (!nameMissing) fileInput?.focus();
            }
            if (!valid) {
                e.preventDefault();
                return;
            }
            if (typeof window.admShowLoading === 'function') {
                window.admShowLoading(e.submitter?.value === 'publish'
                    ? 'Menyimpan & mempublikasikan cabang klinik ke website utama...'
                    : 'Menyimpan cabang klinik sebagai draft...');
            }
        });
    }

    updatePreview();
})();
