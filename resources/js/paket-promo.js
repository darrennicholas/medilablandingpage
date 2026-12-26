(() => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const toast = (msg) => {
        if (typeof window.admShowToast === 'function') window.admShowToast(msg);
    };
    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');
    const ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>';

    const normalizeHtml = (html) => {
        let out = String(html || '');
        out = out.replace(/\r\n|\r|\n/g, '<br>');
        out = out.replace(/<\/(?:div|p)>/gi, '<br>');
        out = out.replace(/<(?:div|p)(?:\s[^>]*)?>/gi, '');
        out = out.replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>');
        out = out.replace(/^(?:\s*<br\s*\/?>)+|(?:<br\s*\/?>\s*)+$/gi, '');
        return out.trim();
    };

    const formatPriceDigits = (value) => {
        const digits = String(value || '').replace(/\D+/g, '');
        return digits ? `Rp ${Number(digits).toLocaleString('id-ID')}` : '';
    };

    const previewCard = (item) => {
        const title = item.title || 'Nama Promo';
        const img = item.image_url
            ? `<img src="${escAttr(item.image_url)}" alt="">`
            : '';
        if (item.baked) return `<div class="ppv-card">${img}</div>`;

        const lines = String(item.description || '').split(/\r?\n/).map((line) => line.trim()).filter(Boolean);
        const sub = lines.shift() || '';
        const price = item.promo_price_text && item.promo_price_text !== '—'
            ? item.promo_price_text.replace(/^Rp\s*/, '')
            : '';
        const oldPrice = item.normal_price_text && item.normal_price_text !== '—'
            ? item.normal_price_text.replace(/^Rp\s*/, '')
            : '';

        return `<div class="ppv-card has-info">${img}` +
            `<span class="ppv-card-body">` +
            `<strong class="ppv-card-title">${escText(title)}</strong>` +
            (sub ? `<small class="ppv-card-sub">${escText(sub)}</small>` : '') +
            (oldPrice ? `<span class="ppv-card-old"><i>Rp</i><s>${escText(oldPrice)}</s></span>` : '') +
            (price ? `<span class="ppv-card-price"><i>Rp</i><b>${escText(price)}</b></span>` : '') +
            (lines.length ? `<span class="ppv-card-list">${lines.slice(0, 5).map((line) => `<em>${escText(line)}</em>`).join('')}</span>` : '') +
            `</span>` +
            `<span class="ppv-card-btn">Tanya Detail Promo</span>` +
            `</div>`;
    };

    function setupPreview(previewViewport, previewCanvas) {
        const fit = () => {
            if (!previewViewport || !previewCanvas) return;
            const width = previewViewport.clientWidth;
            const height = previewViewport.clientHeight;
            if (width > 0 && height > 0) {
                const scale = Math.min(width / 760, height / 360);
                previewCanvas.style.left = `${(width - 760 * scale) / 2}px`;
                previewCanvas.style.top = `${(height - 360 * scale) / 2}px`;
                previewCanvas.style.transform = `scale(${scale})`;
            }
        };
        window.addEventListener('resize', fit);
        if (window.ResizeObserver && previewViewport) new ResizeObserver(fit).observe(previewViewport);
        return fit;
    }

    /* ============================================================
       HALAMAN DAFTAR PAKET PROMO
       ============================================================ */
    const page = document.getElementById('ppPage');
    if (page) {
        const form = document.getElementById('ppForm');
        const editor = document.getElementById('ppTitleEditor');
        const titleInput = document.getElementById('ppTitleInput');
        const subtitleInput = document.getElementById('ppSubtitle');
        const cancelBtn = document.getElementById('ppCancel');
        const rows = document.getElementById('ppRows');
        const emptyState = document.getElementById('ppEmpty');
        const tableWrap = document.getElementById('ppTableWrap');
        const searchInput = document.getElementById('ppSearch');
        const statusBtn = document.getElementById('ppStatusBtn');
        const noResult = document.getElementById('ppNoResult');
        const pagerBtns = document.getElementById('ppPagerBtns');
        const pagerInfo = document.getElementById('ppPagerInfo');

        const previewStage = document.getElementById('ppPreviewStage');
        const previewViewport = document.getElementById('ppPreviewViewport');
        const previewCanvas = document.getElementById('ppPreviewCanvas');
        const previewTitle = document.getElementById('ppPreviewTitle');
        const previewDesc = document.getElementById('ppPreviewDesc');
        const previewCards = document.getElementById('ppPreviewCards');

        const promoMap = new Map();
        const promoDataEl = document.getElementById('ppPromoData');
        if (promoDataEl) {
            try {
                (JSON.parse(promoDataEl.textContent) || []).forEach((item) => { promoMap.set(Number(item.id), item); });
            } catch (err) { /* data promo gagal dibaca */ }
        }

        const PAGE_SIZE = 10;
        let currentPage = 1;
        const fitPreview = setupPreview(previewViewport, previewCanvas);

        const getRows = () => (rows ? [...rows.querySelectorAll('.pp-row')] : []);
        const getTitleHtml = () => (editor ? normalizeHtml(editor.innerHTML) : '');
        const syncTitle = () => { if (titleInput) titleInput.value = getTitleHtml(); };

        const getOrderedItems = () => getRows()
            .map((row) => promoMap.get(Number(row.dataset.id)))
            .filter(Boolean);

        function updatePreview() {
            if (!previewStage || !previewTitle || !previewDesc || !previewCards) return;
            const titleHtml = getTitleHtml();
            const titleText = editor ? editor.textContent.trim() : '';
            const desc = subtitleInput ? subtitleInput.value.trim() : '';
            const items = getOrderedItems();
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
            previewCards.innerHTML = items.slice(0, 3).map(previewCard).join('');
            requestAnimationFrame(fitPreview);
        }

        /* editor judul */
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

        document.querySelectorAll('.hb-tool[data-pp-cmd]').forEach((tool) => {
            tool.addEventListener('mousedown', (e) => e.preventDefault());
            tool.addEventListener('click', () => {
                if (!editor) return;
                editor.focus();
                const cmd = tool.dataset.ppCmd;
                if (cmd === 'insertImage') {
                    toast('Gambar promo diunggah dari halaman Tambah Paket Promo.');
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
        if (cancelBtn) cancelBtn.addEventListener('click', () => window.location.reload());

        function reindexRows() {
            const allRows = getRows();
            allRows.forEach((row, i) => {
                const num = row.querySelector('.ly-order-num');
                if (num) num.textContent = String(i + 1);
                const up = row.querySelector('[data-pp-move="-1"]');
                const down = row.querySelector('[data-pp-move="1"]');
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
                let html = `<button type="button" class="ly-page-btn" data-pp-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
                for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                    html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-pp-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
                }
                html += `<button type="button" class="ly-page-btn" data-pp-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
                pagerBtns.innerHTML = html;
            }

            if (pagerInfo) {
                pagerInfo.textContent = total === 0 ? '0 dari 0 promo' : `${start + 1}–${end} dari ${total} promo`;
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
                const btn = e.target.closest('[data-pp-page]');
                if (!btn || btn.disabled) return;
                currentPage = Number(btn.dataset.ppPage);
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

        if (rows) {
            rows.addEventListener('click', async (e) => {
                const delBtn = e.target.closest('[data-pp-delete]');
                if (delBtn) {
                    const title = delBtn.dataset.title || 'paket promo';
                    const confirmed = typeof window.admConfirm === 'function'
                        ? await window.admConfirm({
                            title: 'Hapus paket promo?',
                            text: `"${title}" akan dihapus permanen dan tidak dapat dibatalkan.`,
                            confirmText: 'Ya, hapus',
                            cancelText: 'Batal',
                        })
                        : window.confirm(`Hapus "${title}"?`);
                    if (!confirmed) return;
                    delBtn.disabled = true;
                    try {
                        const res = await fetch(delBtn.dataset.ppDelete, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
                        if (!res.ok) throw new Error('delete failed');
                        const row = delBtn.closest('.pp-row');
                        if (row) {
                            promoMap.delete(Number(row.dataset.id));
                            row.remove();
                        }
                        refreshList();
                        if (typeof window.admAlert === 'function') {
                            window.admAlert({ icon: 'success', title: 'Berhasil', text: 'Paket promo berhasil dihapus.' });
                        } else {
                            toast('Paket promo berhasil dihapus.');
                        }
                    } catch (err) {
                        delBtn.disabled = false;
                        if (typeof window.admAlert === 'function') {
                            window.admAlert({ icon: 'error', title: 'Permintaan gagal', text: 'Gagal menghapus paket promo. Coba lagi.' });
                        } else {
                            toast('Gagal menghapus paket promo. Coba lagi.');
                        }
                    }
                    return;
                }

                const moveBtn = e.target.closest('[data-pp-move]');
                if (!moveBtn || moveBtn.disabled) return;
                const row = moveBtn.closest('.pp-row');
                if (!row) return;
                const dir = Number(moveBtn.dataset.ppMove);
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
                    const res = await fetch(page.dataset.reorderUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({ order }),
                    });
                    if (!res.ok) throw new Error('reorder failed');
                    toast('Urutan paket promo berhasil diperbarui.');
                } catch (err) {
                    toast('Gagal menyimpan urutan. Halaman dimuat ulang.');
                    window.setTimeout(() => window.location.reload(), 700);
                }
            });
        }

        if (form) form.addEventListener('submit', syncTitle);

        refreshList();
        return;
    }

    /* ============================================================
       HALAMAN TAMBAH / EDIT PAKET PROMO
       ============================================================ */
    const itemPage = document.getElementById('ppItemPage');
    if (!itemPage) return;

    const form = document.getElementById('ppItemForm');
    const fileInput = document.getElementById('ppImage');
    const drop = document.getElementById('ppDrop');
    const dropImg = document.getElementById('ppDropImg');
    const removeBtn = document.getElementById('ppRemoveImage');
    const removeFlag = document.getElementById('ppRemoveFlag');
    const imageError = document.getElementById('ppImageError');

    const titleEl = document.getElementById('ppTitle');
    const locationEl = document.getElementById('ppLocation');
    const normalEl = document.getElementById('ppNormalPrice');
    const promoEl = document.getElementById('ppPromoPrice');
    const startEl = document.getElementById('ppStartDate');
    const endEl = document.getElementById('ppEndDate');
    const descEl = document.getElementById('ppDescription');

    const previewStage = document.getElementById('ppPreviewStage');
    const previewViewport = document.getElementById('ppPreviewViewport');
    const previewCanvas = document.getElementById('ppPreviewCanvas');
    const previewTitle = document.getElementById('ppPreviewTitle');
    const previewDesc = document.getElementById('ppPreviewDesc');
    const previewCards = document.getElementById('ppPreviewCards');
    const fitPreview = setupPreview(previewViewport, previewCanvas);

    let sectionData = { title: '', subtitle: '' };
    const sectionEl = document.getElementById('ppSectionData');
    if (sectionEl) {
        try { sectionData = JSON.parse(sectionEl.textContent) || sectionData; } catch (err) { /* abaikan */ }
    }

    const existingImage = form?.dataset.existingImage || '';
    const existingBaked = form?.dataset.baked === '1';
    let selectedImageUrl = existingImage;
    let objectUrl = '';

    const showImageError = (msg) => {
        if (!imageError) return;
        imageError.textContent = msg;
        imageError.hidden = !msg;
    };

    const isPriceField = (val) => val === normalEl || val === promoEl;
    const isDateField = (val) => val === startEl || val === endEl;

    function formatPriceInput(el) {
        const digits = el.value.replace(/\D+/g, '').slice(0, 12);
        el.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    }

    function formatDateInput(el) {
        let digits = el.value.replace(/\D+/g, '').slice(0, 6);
        if (digits.length > 4) digits = `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
        else if (digits.length > 2) digits = `${digits.slice(0, 2)}/${digits.slice(2)}`;
        el.value = digits;
    }

    function updatePreview() {
        if (!previewStage || !previewTitle || !previewDesc || !previewCards) return;

        const title = (titleEl?.value || '').trim();
        const location = (locationEl?.value || '').trim();
        const normal = (normalEl?.value || '').trim();
        const promo = (promoEl?.value || '').trim();
        const start = (startEl?.value || '').trim();
        const end = (endEl?.value || '').trim();
        const desc = (descEl?.value || '').trim();
        const hasItem = Boolean(title || selectedImageUrl || normal || promo || start || end || desc);

        previewStage.classList.toggle('is-filled', hasItem);
        if (!hasItem) {
            previewTitle.innerHTML = '';
            previewDesc.textContent = '';
            previewCards.innerHTML = '';
            return;
        }

        previewTitle.innerHTML = sectionData.title || '';
        previewDesc.textContent = sectionData.subtitle || '';
        previewCards.innerHTML = previewCard({
            title: title || 'Nama Promo',
            image_url: selectedImageUrl,
            baked: selectedImageUrl && selectedImageUrl === existingImage && existingBaked,
            description: desc,
            normal_price_text: formatPriceDigits(normal),
            promo_price_text: formatPriceDigits(promo),
        });
        requestAnimationFrame(fitPreview);
    }

    [titleEl, locationEl, descEl].forEach((el) => {
        if (el) el.addEventListener('input', updatePreview);
    });

    [normalEl, promoEl].forEach((el) => {
        if (!el) return;
        el.addEventListener('input', () => {
            formatPriceInput(el);
            updatePreview();
        });
    });

    [startEl, endEl].forEach((el) => {
        if (!el) return;
        el.addEventListener('input', () => {
            formatDateInput(el);
            updatePreview();
        });
    });

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) return;
            const allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowed.includes(file.type)) {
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
            if (dropImg) dropImg.src = objectUrl;
            if (drop) drop.classList.add('is-filled');
            if (removeFlag) removeFlag.value = '0';
            updatePreview();
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', async () => {
            const confirmed = typeof window.admConfirm === 'function'
                ? await window.admConfirm({
                    title: 'Hapus gambar promo?',
                    text: 'Gambar akan dihapus dari form. Perubahan tersimpan setelah klik Draft atau Publish.',
                    confirmText: 'Ya, hapus',
                    cancelText: 'Batal',
                })
                : window.confirm('Hapus gambar promo ini?');
            if (!confirmed) return;
            if (fileInput) fileInput.value = '';
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = '';
            }
            selectedImageUrl = '';
            if (removeFlag) removeFlag.value = '1';
            if (drop) drop.classList.remove('is-filled');
            if (dropImg) dropImg.removeAttribute('src');
            showImageError('');
            updatePreview();
            if (typeof window.admAlert === 'function') {
                window.admAlert({ icon: 'success', title: 'Berhasil', text: 'Gambar promo berhasil dihapus.' });
            }
        });
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            if (!titleEl || !titleEl.value.trim()) {
                e.preventDefault();
                titleEl?.focus();
                toast('Judul promo wajib diisi.');
                return;
            }
            const loading = document.getElementById('admLoading');
            const label = document.getElementById('admLoadingLabel');
            if (loading) {
                if (label) label.textContent = e.submitter?.value === 'publish' ? 'Menyimpan & mempublikasikan ke website utama...' : 'Menyimpan sebagai draft di admin panel...';
                loading.hidden = false;
            }
        });
    }

    updatePreview();
})();
