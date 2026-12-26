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
        stage: document.getElementById('tfPreviewStage'),
        viewport: document.getElementById('tfPreviewViewport'),
        canvas: document.getElementById('tfPreviewCanvas'),
        label: document.getElementById('tfPreviewLabel'),
        title: document.getElementById('tfPreviewTitle'),
        desc: document.getElementById('tfPreviewDesc'),
        tabs: document.getElementById('tfPreviewTabs'),
        photo: document.getElementById('tfPreviewPhoto'),
        img: document.getElementById('tfPreviewImg'),
    };

    let previewItems = [];
    let previewActive = 0;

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

    const applyPreviewPhoto = () => {
        const { img, photo } = previewEls;
        if (!img || !photo) return;
        const item = previewItems[previewActive];
        if (item && item.image_url) {
            photo.hidden = false;
            if (img.getAttribute('src') !== item.image_url) img.src = item.image_url;
            img.alt = item.alt || item.name || '';
        } else {
            photo.hidden = true;
            img.removeAttribute('src');
            img.alt = '';
        }
    };

    const setPreviewActive = (index, moveFocus = false) => {
        if (!previewEls.tabs || !previewItems[index]) return;
        previewActive = index;
        [...previewEls.tabs.querySelectorAll('.tfp-tab')].forEach((btn, i) => {
            const active = i === index;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', String(active));
            btn.tabIndex = active ? 0 : -1;
            if (active && moveFocus) btn.focus();
        });
        applyPreviewPhoto();
    };

    const renderPreview = ({ label = '', titleHtml = '', desc = '', items = [], activeIndex = 0 } = {}) => {
        const { stage, label: labelEl, title, desc: descEl, tabs, photo, img } = previewEls;
        if (!stage || !labelEl || !title || !descEl || !tabs) return;

        const cleanItems = (items || [])
            .filter((item) => item && (String(item.name || '').trim() || item.image_url))
            .map((item) => ({
                name: String(item.name || '').trim() || 'Fasilitas',
                image_url: item.image_url || '',
                alt: item.alt || '',
            }));
        const hasContent = Boolean(String(label || '').trim() || plainText(titleHtml) || String(desc || '').trim() || cleanItems.length);

        stage.classList.toggle('is-filled', hasContent);
        previewItems = cleanItems;

        if (!hasContent) {
            previewActive = 0;
            labelEl.textContent = '';
            title.innerHTML = '';
            descEl.textContent = '';
            tabs.hidden = true;
            tabs.innerHTML = '';
            if (photo) photo.hidden = true;
            if (img) { img.removeAttribute('src'); img.alt = ''; }
            return;
        }

        labelEl.textContent = label;
        title.innerHTML = titleHtml;
        descEl.textContent = desc;

        if (cleanItems.length) {
            const nextActive = Math.min(Math.max(0, Number(activeIndex) || 0), cleanItems.length - 1);
            previewActive = nextActive;
            tabs.hidden = false;
            tabs.innerHTML = cleanItems.map((item, i) => {
                const active = i === nextActive;
                return `<button type="button" class="tfp-tab${active ? ' is-active' : ''}" data-tfp-index="${i}" role="tab" aria-selected="${active ? 'true' : 'false'}" tabindex="${active ? '0' : '-1'}"><span class="tfp-tab-no">${String(i + 1).padStart(2, '0')}</span><span class="tfp-tab-label">${escText(item.name)}</span></button>`;
            }).join('');
            applyPreviewPhoto();
        } else {
            previewActive = 0;
            tabs.hidden = true;
            tabs.innerHTML = '';
            if (photo) photo.hidden = true;
            if (img) { img.removeAttribute('src'); img.alt = ''; }
        }

        requestAnimationFrame(fitPreview);
    };

    if (previewEls.tabs) {
        previewEls.tabs.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-tfp-index]');
            if (!btn) return;
            setPreviewActive(Number(btn.dataset.tfpIndex));
        });
        previewEls.tabs.addEventListener('keydown', (e) => {
            if (!['ArrowDown', 'ArrowUp', 'ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
            const btns = [...previewEls.tabs.querySelectorAll('.tfp-tab')];
            if (!btns.length) return;
            const current = Math.max(0, btns.indexOf(e.target.closest('.tfp-tab')));
            let next = current;
            if (e.key === 'Home') next = 0;
            else if (e.key === 'End') next = btns.length - 1;
            else if (e.key === 'ArrowDown' || e.key === 'ArrowRight') next = (current + 1) % btns.length;
            else next = (current - 1 + btns.length) % btns.length;
            e.preventDefault();
            setPreviewActive(next, true);
        });
    }

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewEls.viewport) {
        new ResizeObserver(fitPreview).observe(previewEls.viewport);
    }

    /* ============================================================
       HALAMAN DAFTAR FASILITAS
       ============================================================ */
    const page = document.getElementById('tfPage');
    if (page) {
        const form = document.getElementById('tfForm');
        const editor = document.getElementById('tfTitleEditor');
        const titleInput = document.getElementById('tfTitleInput');
        const labelInput = document.getElementById('tfLabel');
        const descInput = document.getElementById('tfDesc');
        const cancelBtn = document.getElementById('tfCancel');
        const rows = document.getElementById('tfRows');
        const emptyState = document.getElementById('tfEmpty');
        const tableWrap = document.getElementById('tfTableWrap');
        const searchInput = document.getElementById('tfSearch');
        const statusBtn = document.getElementById('tfStatusBtn');
        const noResult = document.getElementById('tfNoResult');
        const pagerBtns = document.getElementById('tfPagerBtns');
        const pagerInfo = document.getElementById('tfPagerInfo');

        const fasilitasMap = new Map();
        const dataEl = document.getElementById('tfFasilitasData');
        if (dataEl) {
            try {
                (JSON.parse(dataEl.textContent) || []).forEach((item) => fasilitasMap.set(Number(item.id), item));
            } catch (err) { /* data fasilitas gagal dibaca */ }
        }

        const PAGE_SIZE = 10;
        let currentPage = 1;
        const getRows = () => (rows ? [...rows.querySelectorAll('.tf-row')] : []);
        const getTitleHtml = () => (editor ? normalizeHtml(editor.innerHTML) : '');
        const syncTitle = () => { if (titleInput) titleInput.value = getTitleHtml(); };

        const updatePreview = () => {
            const ordered = getRows().map((row) => fasilitasMap.get(Number(row.dataset.id))).filter(Boolean);
            renderPreview({
                label: labelInput ? labelInput.value : '',
                titleHtml: getTitleHtml(),
                desc: descInput ? descInput.value : '',
                items: ordered,
                activeIndex: previewActive,
            });
        };

        const findGreenAncestor = (node) => {
            let el = node && node.nodeType === 3 ? node.parentElement : node;
            while (el && el !== editor) {
                if (el.classList && el.classList.contains('g')) return el;
                el = el.parentElement;
            }
            return null;
        };

        const toggleGreen = () => {
            if (!editor) return;
            const sel = window.getSelection();
            if (!sel || !sel.rangeCount) return;
            const range = sel.getRangeAt(0);
            if (range.collapsed || !editor.contains(range.commonAncestorContainer)) {
                toast('Pilih teks di dalam judul terlebih dahulu.');
                return;
            }
            const removeGreen = Boolean(findGreenAncestor(range.commonAncestorContainer));
            const frag = range.extractContents();
            if (removeGreen) {
                frag.querySelectorAll('.g').forEach((span) => {
                    span.replaceWith(...span.childNodes);
                });
                range.insertNode(frag);
                editor.focus();
            } else {
                const span = document.createElement('span');
                span.className = 'g';
                span.appendChild(frag);
                range.insertNode(span);
                editor.focus();
                const nextRange = document.createRange();
                nextRange.selectNodeContents(span);
                sel.removeAllRanges();
                sel.addRange(nextRange);
            }
            syncTitle();
            updatePreview();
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

        document.querySelectorAll('.hb-tool[data-tf-cmd]').forEach((tool) => {
            tool.addEventListener('mousedown', (e) => e.preventDefault());
            tool.addEventListener('click', () => {
                if (!editor) return;
                const cmd = tool.dataset.tfCmd;
                if (cmd === 'green') {
                    toggleGreen();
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

        [labelInput, descInput].forEach((el) => {
            if (el) el.addEventListener('input', updatePreview);
        });
        if (cancelBtn) cancelBtn.addEventListener('click', () => window.location.reload());

        function reindexRows() {
            const allRows = getRows();
            allRows.forEach((row, i) => {
                const num = row.querySelector('.ly-order-num');
                if (num) num.textContent = String(i + 1);
                const up = row.querySelector('[data-tf-move="-1"]');
                const down = row.querySelector('[data-tf-move="1"]');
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
                let html = `<button type="button" class="ly-page-btn" data-tf-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>`;
                for (let pageNo = 1; pageNo <= pageCount; pageNo++) {
                    html += `<button type="button" class="ly-page-btn${pageNo === currentPage ? ' is-active' : ''}" data-tf-page="${pageNo}" ${pageNo === currentPage ? 'aria-current="page"' : ''}>${pageNo}</button>`;
                }
                html += `<button type="button" class="ly-page-btn" data-tf-page="${currentPage + 1}" ${currentPage >= pageCount ? 'disabled' : ''} aria-label="Halaman berikutnya">›</button>`;
                pagerBtns.innerHTML = html;
            }
            if (pagerInfo) {
                pagerInfo.textContent = total === 0 ? '0 dari 0 fasilitas' : `${start + 1}–${end} dari ${total} fasilitas`;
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
                const btn = e.target.closest('[data-tf-page]');
                if (!btn || btn.disabled) return;
                currentPage = Number(btn.dataset.tfPage);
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
                const delBtn = e.target.closest('[data-tf-delete]');
                if (delBtn) {
                    const name = delBtn.dataset.name || 'fasilitas';
                    const confirmed = await confirmAction({
                        title: 'Hapus fasilitas?',
                        text: `"${name}" akan dihapus permanen dan tidak dapat dibatalkan.`,
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    });
                    if (!confirmed) return;
                    delBtn.disabled = true;
                    try {
                        const data = await request(delBtn.dataset.tfDelete, 'DELETE');
                        const row = delBtn.closest('.tf-row');
                        if (row) {
                            fasilitasMap.delete(Number(row.dataset.id));
                            row.remove();
                        }
                        refreshList();
                        await notify({ icon: 'success', title: 'Berhasil', text: data.message || 'Fasilitas berhasil dihapus.' });
                    } catch (err) {
                        delBtn.disabled = false;
                        await notify({ icon: 'error', title: 'Permintaan gagal', text: err.message || 'Gagal menghapus fasilitas.' });
                    }
                    return;
                }

                const moveBtn = e.target.closest('[data-tf-move]');
                if (!moveBtn || moveBtn.disabled) return;
                const row = moveBtn.closest('.tf-row');
                if (!row) return;
                const dir = Number(moveBtn.dataset.tfMove);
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
                    toast('Urutan fasilitas berhasil diperbarui.');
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
                        ? 'Menyimpan & mempublikasikan fasilitas ke website utama...'
                        : 'Menyimpan fasilitas sebagai draft...');
                }
            });
        }

        refreshList();
        return;
    }

    /* ============================================================
       HALAMAN TAMBAH / EDIT FASILITAS
       ============================================================ */
    const itemPage = document.getElementById('tfItemPage');
    if (!itemPage) return;

    const form = document.getElementById('tfItemForm');
    const fileInput = document.getElementById('tfImage');
    const drop = document.getElementById('tfDrop');
    const dropImg = document.getElementById('tfDropImg');
    const imageError = document.getElementById('tfImageError');
    const nameInput = document.getElementById('tfName');
    const altInput = document.getElementById('tfAlt');
    const sortInput = document.getElementById('tfSort');

    let sectionData = { label: '', title: '', description: '' };
    const sectionEl = document.getElementById('tfSectionData');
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
        const alt = (altInput?.value || '').trim();
        const hasItem = Boolean(name || selectedImageUrl);
        const items = hasItem ? [{
            name: name || 'Fasilitas',
            image_url: selectedImageUrl,
            alt: alt || (name ? `Fasilitas ${name} Klinik Utama Medialys` : ''),
        }] : [];
        renderPreview({
            label: sectionData.label || '',
            titleHtml: sectionData.title || '',
            desc: sectionData.description || '',
            items,
            activeIndex: 0,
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

    [nameInput, altInput, sortInput].forEach((el) => {
        if (el) el.addEventListener('input', updatePreview);
    });

    if (form) {
        form.addEventListener('submit', (e) => {
            let valid = true;
            const nameMissing = !nameInput || !nameInput.value.trim();
            if (nameMissing) {
                valid = false;
                toast('Nama fasilitas wajib diisi.');
                nameInput?.focus();
            }
            if (!selectedImageUrl) {
                valid = false;
                showImageError('Gambar fasilitas wajib diunggah.');
                toast('Gambar fasilitas wajib diunggah.');
                if (!nameMissing) fileInput?.focus();
            }
            if (!valid) {
                e.preventDefault();
                return;
            }
            if (typeof window.admShowLoading === 'function') {
                window.admShowLoading(e.submitter?.value === 'publish'
                    ? 'Menyimpan & mempublikasikan fasilitas ke website utama...'
                    : 'Menyimpan fasilitas sebagai draft...');
            }
        });
    }

    updatePreview();
})();
