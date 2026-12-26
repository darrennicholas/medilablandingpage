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

    const buildPreview = (els, titleHtml, subtitle, items) => {
        const { stage, viewport, canvas, title, desc, marquee, track } = els;
        if (!stage || !title || !desc || !track) return;
        const valid = (items || []).filter((it) => it && (it.logo_url || it.name));
        const titleText = titleHtml.replace(/<[^>]*>/g, '').trim();
        const hasContent = Boolean(titleText || (subtitle || '').trim() || valid.length);

        stage.classList.toggle('is-filled', hasContent);
        if (!hasContent) {
            title.innerHTML = '';
            desc.textContent = '';
            track.innerHTML = '';
            return;
        }

        title.innerHTML = titleHtml;
        desc.textContent = subtitle || '';

        if (!valid.length) {
            track.innerHTML = '';
            if (marquee) marquee.hidden = true;
        } else {
            if (marquee) marquee.hidden = false;
            const setHtml = valid.map((item) => {
                if (item.logo_url) {
                    const h = Math.max(20, Math.min(58, Math.round((Number(item.height) || 46) * 0.9)));
                    return `<span class="tmp-logo" style="height:${h}px"><img src="${escAttr(item.logo_url)}" alt="${escAttr(item.name || '')}"></span>`;
                }
                const initial = escText((item.name || 'M').trim().charAt(0).toUpperCase() || 'M');
                return `<span class="tmp-logo tmp-logo-ph">${initial}</span>`;
            }).join('');
            const repeats = Math.max(1, Math.ceil(6 / valid.length));
            const oneSet = `<div class="tmp-marquee-set">${setHtml.repeat(repeats)}</div>`;
            track.innerHTML = oneSet + `<div class="tmp-marquee-set" aria-hidden="true">${setHtml.repeat(repeats)}</div>`;
        }

        if (viewport && canvas) {
            requestAnimationFrame(() => {
                const width = viewport.clientWidth;
                const height = viewport.clientHeight;
                if (width > 0 && height > 0) {
                    const scale = Math.min(width / 760, height / 360);
                    canvas.style.left = `${(width - 760 * scale) / 2}px`;
                    canvas.style.top = `${(height - 360 * scale) / 2}px`;
                    canvas.style.transform = `scale(${scale})`;
                }
            });
        }
    };

    const previewEls = {
        stage: document.getElementById('tmPreviewStage'),
        viewport: document.getElementById('tmPreviewViewport'),
        canvas: document.getElementById('tmPreviewCanvas'),
        title: document.getElementById('tmPreviewTitle'),
        desc: document.getElementById('tmPreviewDesc'),
        marquee: document.getElementById('tmPreviewMarquee'),
        track: document.getElementById('tmPreviewTrack'),
    };

    /* ============================================================
       HALAMAN DAFTAR MITRA
       ============================================================ */
    const page = document.getElementById('tmPage');
    if (page) {
        const form = document.getElementById('tmForm');
        const editor = document.getElementById('tmTitleEditor');
        const titleInput = document.getElementById('tmTitleInput');
        const subtitleInput = document.getElementById('tmSubtitle');
        const cancelBtn = document.getElementById('tmCancel');
        const rows = document.getElementById('tmRows');
        const emptyState = document.getElementById('tmEmpty');
        const tableWrap = document.getElementById('tmTableWrap');
        const searchInput = document.getElementById('tmSearch');
        const statusBtn = document.getElementById('tmStatusBtn');
        const noResult = document.getElementById('tmNoResult');
        const pagerBtns = document.getElementById('tmPagerBtns');
        const pagerInfo = document.getElementById('tmPagerInfo');

        const mitraMap = new Map();
        const dataEl = document.getElementById('tmMitraData');
        if (dataEl) {
            try {
                (JSON.parse(dataEl.textContent) || []).forEach((item) => mitraMap.set(Number(item.id), item));
            } catch (err) { /* data mitra gagal dibaca */ }
        }

        const PAGE_SIZE = 10;
        let currentPage = 1;
        const getRows = () => (rows ? [...rows.querySelectorAll('.tm-row')] : []);
        const getTitleHtml = () => (editor ? normalizeHtml(editor.innerHTML) : '');
        const syncTitle = () => { if (titleInput) titleInput.value = getTitleHtml(); };

        const updatePreview = () => {
            const ordered = getRows().map((row) => mitraMap.get(Number(row.dataset.id))).filter(Boolean);
            buildPreview(previewEls, getTitleHtml(), subtitleInput ? subtitleInput.value : '', ordered);
        };

        if (editor) {
            editor.addEventListener('input', () => { syncTitle(); updatePreview(); });
            editor.addEventListener('keyup', syncTitle);
            editor.addEventListener('paste', (e) => {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text/plain');
                document.execCommand('insertText', false, text);
            });
        }
        document.querySelectorAll('.hb-tool[data-tm-cmd]').forEach((tool) => {
            tool.addEventListener('mousedown', (e) => e.preventDefault());
            tool.addEventListener('click', () => {
                if (!editor) return;
                editor.focus();
                const cmd = tool.dataset.tmCmd;
                if (cmd === 'insertImage') {
                    toast('Logo mitra diunggah dari halaman Tambah Mitra.');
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
                const up = row.querySelector('[data-tm-move="-1"]');
                const down = row.querySelector('[data-tm-move="1"]');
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
                let html = `<button type="button" class="ly-page-btn" data-tm-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
                for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                    html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-tm-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
                }
                html += `<button type="button" class="ly-page-btn" data-tm-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
                pagerBtns.innerHTML = html;
            }
            if (pagerInfo) {
                pagerInfo.textContent = total === 0 ? '0 dari 0 mitra' : `${start + 1}–${end} dari ${total} mitra`;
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
                const btn = e.target.closest('[data-tm-page]');
                if (!btn || btn.disabled) return;
                currentPage = Number(btn.dataset.tmPage);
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
                const delBtn = e.target.closest('[data-tm-delete]');
                if (delBtn) {
                    const name = delBtn.dataset.name || 'mitra';
                    const confirmed = await confirmAction({
                        title: 'Hapus mitra?',
                        text: `"${name}" akan dihapus permanen dan tidak dapat dibatalkan.`,
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    });
                    if (!confirmed) return;
                    delBtn.disabled = true;
                    try {
                        const data = await request(delBtn.dataset.tmDelete, 'DELETE');
                        const row = delBtn.closest('.tm-row');
                        if (row) {
                            mitraMap.delete(Number(row.dataset.id));
                            row.remove();
                        }
                        refreshList();
                        await notify({ icon: 'success', title: 'Berhasil', text: data.message || 'Mitra berhasil dihapus.' });
                    } catch (err) {
                        delBtn.disabled = false;
                        await notify({ icon: 'error', title: 'Permintaan gagal', text: err.message || 'Gagal menghapus mitra.' });
                    }
                    return;
                }

                const moveBtn = e.target.closest('[data-tm-move]');
                if (!moveBtn || moveBtn.disabled) return;
                const row = moveBtn.closest('.tm-row');
                if (!row) return;
                const dir = Number(moveBtn.dataset.tmMove);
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
                    toast('Urutan mitra berhasil diperbarui.');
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
       HALAMAN TAMBAH / EDIT MITRA
       ============================================================ */
    const itemPage = document.getElementById('tmItemPage');
    if (!itemPage) return;

    const form = document.getElementById('tmItemForm');
    const fileInput = document.getElementById('tmLogo');
    const drop = document.getElementById('tmDrop');
    const dropImg = document.getElementById('tmDropImg');
    const removeBtn = document.getElementById('tmRemoveLogo');
    const removeFlag = document.getElementById('tmRemoveFlag');
    const logoError = document.getElementById('tmLogoError');
    const nameInput = document.getElementById('tmName');
    const websiteInput = document.getElementById('tmWebsite');
    const sortInput = document.getElementById('tmSort');

    let sectionData = { title: '', subtitle: '' };
    const sectionEl = document.getElementById('tmSectionData');
    if (sectionEl) {
        try { sectionData = JSON.parse(sectionEl.textContent) || sectionData; } catch (err) { /* abaikan */ }
    }

    const existingLogo = form?.dataset.existingLogo || '';
    let selectedLogoUrl = existingLogo;
    let objectUrl = '';

    const showLogoError = (msg) => {
        if (!logoError) return;
        logoError.textContent = msg || '';
        logoError.hidden = !msg;
    };

    const updatePreview = () => {
        const name = (nameInput?.value || '').trim();
        const website = (websiteInput?.value || '').trim();
        const hasItem = Boolean(name || selectedLogoUrl || website);
        const items = hasItem ? [{ name, logo_url: selectedLogoUrl, website }] : [];
        if (!hasItem) {
            buildPreview(previewEls, '', '', []);
            return;
        }
        buildPreview(previewEls, sectionData.title || '', sectionData.subtitle || '', items);
    };

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                showLogoError('Logo harus berformat JPG, PNG, atau WEBP.');
                fileInput.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                showLogoError('Ukuran logo maksimal 5 MB.');
                fileInput.value = '';
                return;
            }
            showLogoError('');
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            selectedLogoUrl = objectUrl;
            if (dropImg) dropImg.src = objectUrl;
            if (drop) drop.classList.add('is-filled');
            if (removeFlag) removeFlag.value = '0';
            updatePreview();
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', async () => {
            const confirmed = await confirmAction({
                title: 'Hapus logo mitra?',
                text: 'Logo akan dihapus dari form. Perubahan tersimpan setelah klik Draft atau Publish.',
                confirmText: 'Ya, hapus',
                cancelText: 'Batal',
            });
            if (!confirmed) return;
            if (fileInput) fileInput.value = '';
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = '';
            }
            selectedLogoUrl = '';
            if (removeFlag) removeFlag.value = '1';
            if (drop) drop.classList.remove('is-filled');
            if (dropImg) dropImg.removeAttribute('src');
            showLogoError('');
            updatePreview();
            await notify({ icon: 'success', title: 'Berhasil', text: 'Logo mitra berhasil dihapus.' });
        });
    }

    [nameInput, websiteInput].forEach((el) => {
        if (el) el.addEventListener('input', updatePreview);
    });

    if (form) {
        form.addEventListener('submit', (e) => {
            if (!nameInput || !nameInput.value.trim()) {
                e.preventDefault();
                nameInput?.focus();
                toast('Nama mitra wajib diisi.');
                return;
            }
            if (typeof window.admShowLoading === 'function') {
                window.admShowLoading(e.submitter?.value === 'publish'
                    ? 'Menyimpan & mempublikasikan mitra ke website utama...'
                    : 'Menyimpan mitra sebagai draft...');
            }
        });
    }

    updatePreview();
})();
