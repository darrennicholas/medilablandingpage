(() => {
    const page = document.getElementById('hbPage');
    if (!page) return;

    const form = document.getElementById('hbForm');
    const savedImageUrl = page.dataset.imageUrl || '';

    const dropzone = document.getElementById('hbDropzone');
    const fileInput = document.getElementById('hbImageInput');
    const dropEmpty = document.getElementById('hbDropEmpty');
    const dropFilled = document.getElementById('hbDropFilled');
    const dropPreview = document.getElementById('hbDropPreview');
    const pickBtn1 = document.getElementById('hbPickImage');
    const pickBtn2 = document.getElementById('hbPickImage2');
    const removeBtn = document.getElementById('hbRemoveImageBtn');
    const removeImageInput = document.getElementById('hbRemoveImage');
    const imageError = document.getElementById('hbImageError');

    const titleEditor = document.getElementById('hbTitleEditor');
    const titleInput = document.getElementById('hbTitleInput');
    const subtitleInput = document.getElementById('hbSubtitle');
    const actionsList = document.getElementById('hbActionsList');
    const actionsEmpty = document.getElementById('hbActionsEmpty');
    const addActionBtn = document.getElementById('hbAddAction');
    const cancelBtn = document.getElementById('hbCancel');

    const previewStage = document.getElementById('hbPreviewStage');
    const previewHero = document.getElementById('hbPreviewHero');
    const previewImg = document.getElementById('hbPreviewImg');
    const previewHeading = document.getElementById('hbPreviewHeading');
    const previewSub = document.getElementById('hbPreviewSub');
    const previewActions = document.getElementById('hbPreviewActions');
    const previewAch = document.getElementById('hbPreviewAch');

    const previewViewport = document.getElementById('hbPreviewViewport');
    const ICON_SVG = {
        tahun: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3.6 2.57 5.2 5.74.84-4.15 4.04.98 5.72L12 16.7l-5.14 2.7.98-5.72L3.69 9.64l5.74-.84L12 3.6Z"/></svg>',
        klien: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M2.8 19a6.2 6.2 0 0 1 12.4 0"/><path d="M16 5.3a2.8 2.8 0 0 1 0 5.4M17.4 13.2a5 5 0 0 1 3.8 4.8"/></svg>',
        kepuasan: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.6 4.4 4.4L19 6.8"/></svg>',
        dokter: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M2.8 19a6.2 6.2 0 0 1 12.4 0"/><path d="M16 5.3a2.8 2.8 0 0 1 0 5.4M17.4 13.2a5 5 0 0 1 3.8 4.8"/></svg>',
        klinik: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V6.5A1.5 1.5 0 0 1 5.5 5h9A1.5 1.5 0 0 1 16 6.5V20"/><path d="M2.5 20h19M16 10h2.2a1.3 1.3 0 0 1 1.3 1.3V20"/><path d="M8 9h4M8 13h4M8 17h4"/></svg>',
        jam: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 1.8"/></svg>',
    };
    const PHONE_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';
    const ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>';

    let currentImageSrc = savedImageUrl;
    let objectUrl = null;
    let actionSeq = actionsList ? actionsList.querySelectorAll('.hb-action-row').length : 0;

    /* ---------- gambar ---------- */
    const showImageError = (message) => {
        if (!imageError) return;
        imageError.textContent = message || '';
        imageError.hidden = !message;
    };

    const setDropzoneFilled = (filled) => {
        if (dropzone) dropzone.classList.toggle('is-filled', filled);
        if (dropEmpty) dropEmpty.hidden = filled;
        if (dropFilled) dropFilled.hidden = !filled;
        if (filled && dropPreview) dropPreview.src = currentImageSrc;
        if (!filled && dropPreview) dropPreview.removeAttribute('src');
    };

    const openPicker = () => {
        if (fileInput) fileInput.click();
    };

    if (pickBtn1) pickBtn1.addEventListener('click', (e) => { e.stopPropagation(); openPicker(); });
    if (pickBtn2) pickBtn2.addEventListener('click', (e) => { e.stopPropagation(); openPicker(); });
    if (dropzone) {
        dropzone.addEventListener('click', () => openPicker());
        dropzone.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openPicker();
            }
        });
        ['dragenter', 'dragover'].forEach((evt) => dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.add('is-dragover');
        }));
        ['dragleave', 'drop'].forEach((evt) => dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.remove('is-dragover');
        }));
        dropzone.addEventListener('drop', (e) => {
            const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
            if (file && fileInput) {
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    fileInput.files = dt.files;
                } catch (err) {
                    applyImageFile(file);
                    return;
                }
                fileInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    }

    const validateFile = (file) => {
        if (!file) return 'Pilih gambar terlebih dahulu.';
        if (!['image/jpeg', 'image/png'].includes(file.type)) return 'Gambar harus berformat JPG atau PNG.';
        if (file.size > 5 * 1024 * 1024) return 'Ukuran gambar maksimal 5 MB.';
        return '';
    };

    const applyImageFile = (file) => {
        const error = validateFile(file);
        if (error) {
            showImageError(error);
            if (fileInput) fileInput.value = '';
            return;
        }
        showImageError('');
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);
        currentImageSrc = objectUrl;
        if (removeImageInput) removeImageInput.value = '0';
        setDropzoneFilled(true);
        updatePreview();
    };

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            if (fileInput.files && fileInput.files[0]) applyImageFile(fileInput.files[0]);
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', async (e) => {
            e.stopPropagation();
            const confirmed = typeof window.admConfirm === 'function'
                ? await window.admConfirm({
                    title: 'Hapus gambar hero banner?',
                    text: 'Gambar akan dihapus dari form. Perubahan tersimpan setelah klik Draft atau Publish.',
                    confirmText: 'Ya, hapus',
                    cancelText: 'Batal',
                })
                : window.confirm('Hapus gambar hero banner ini?');
            if (!confirmed) return;
            if (fileInput) fileInput.value = '';
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
            currentImageSrc = '';
            if (removeImageInput) removeImageInput.value = savedImageUrl ? '1' : '0';
            showImageError('');
            setDropzoneFilled(false);
            updatePreview();
            if (typeof window.admAlert === 'function') {
                window.admAlert({ icon: 'success', title: 'Berhasil', text: 'Gambar hero banner berhasil dihapus.' });
            }
        });
    }

    /* ---------- editor judul ---------- */
    const syncTitle = () => {
        if (titleEditor && titleInput) titleInput.value = titleEditor.innerHTML.trim();
    };

    if (titleEditor) {
        titleEditor.addEventListener('input', () => {
            syncTitle();
            updatePreview();
        });
        titleEditor.addEventListener('keyup', syncTitle);
        titleEditor.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
        });
    }

    document.querySelectorAll('.hb-tool').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!titleEditor) return;
            titleEditor.focus();
            const cmd = tool.dataset.cmd;
            if (cmd === 'createLink') {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (url) document.execCommand('createLink', false, url);
            } else if (cmd === 'insertImage') {
                const url = window.prompt('Masukkan URL gambar:', 'https://');
                if (url) document.execCommand('insertImage', false, url);
            } else {
                document.execCommand(cmd, false, null);
            }
            syncTitle();
            updatePreview();
        });
    });

    /* ---------- tombol aksi ---------- */
    const refreshActionsEmpty = () => {
        if (!actionsList || !actionsEmpty) return;
        const has = actionsList.querySelectorAll('.hb-action-row').length > 0;
        actionsEmpty.hidden = has;
        actionsList.hidden = !has;
    };

    const bindActionRow = (row) => {
        row.querySelectorAll('input').forEach((input) => input.addEventListener('input', updatePreview));
        const remove = row.querySelector('.hb-remove-row');
        if (remove) {
            remove.addEventListener('click', async () => {
                const confirmed = typeof window.admConfirm === 'function'
                    ? await window.admConfirm({
                        title: 'Hapus tombol aksi?',
                        text: 'Tombol aksi ini akan dihapus dari daftar. Perubahan tersimpan setelah klik Draft atau Publish.',
                        confirmText: 'Ya, hapus',
                        cancelText: 'Batal',
                    })
                    : window.confirm('Hapus tombol aksi ini?');
                if (!confirmed) return;
                row.remove();
                refreshActionsEmpty();
                updatePreview();
                if (typeof window.admAlert === 'function') {
                    window.admAlert({ icon: 'success', title: 'Berhasil', text: 'Tombol aksi berhasil dihapus.' });
                }
            });
        }
    };

    if (actionsList) {
        actionsList.querySelectorAll('.hb-action-row').forEach(bindActionRow);
    }

    const addActionRow = (label = '', url = '') => {
        if (!actionsList) return;
        const row = document.createElement('div');
        row.className = 'hb-action-row';

        const labelWrap = document.createElement('label');
        labelWrap.className = 'hb-field';
        const labelTitle = document.createElement('span');
        labelTitle.textContent = 'Label Tombol';
        const labelInput = document.createElement('input');
        labelInput.type = 'text';
        labelInput.name = `actions[${actionSeq}][label]`;
        labelInput.value = label;
        labelInput.placeholder = 'Contoh: Hubungi Kami';
        labelWrap.append(labelTitle, labelInput);

        const urlWrap = document.createElement('label');
        urlWrap.className = 'hb-field hb-field-url';
        const urlTitle = document.createElement('span');
        urlTitle.textContent = 'URL Tujuan';
        const urlInput = document.createElement('input');
        urlInput.type = 'text';
        urlInput.name = `actions[${actionSeq}][url]`;
        urlInput.value = url;
        urlInput.placeholder = 'https://... atau /hubungi-kami';
        urlWrap.append(urlTitle, urlInput);

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'hb-remove-row';
        remove.setAttribute('aria-label', 'Hapus tombol aksi');
        remove.title = 'Hapus tombol aksi';
        remove.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4.5h6V7M6.5 7l1 12.5h9L18 7M10 11v5M14 11v5"/></svg>';

        row.append(labelWrap, urlWrap, remove);
        actionSeq += 1;
        actionsList.appendChild(row);
        bindActionRow(row);
        refreshActionsEmpty();
        labelInput.focus();
        updatePreview();
    };

    if (addActionBtn) addActionBtn.addEventListener('click', () => addActionRow());

    /* ---------- preview ---------- */
    function collectActions() {
        if (!actionsList) return [];
        return [...actionsList.querySelectorAll('.hb-action-row')].map((row) => {
            const inputs = row.querySelectorAll('input');
            return { label: (inputs[0]?.value || '').trim(), url: (inputs[1]?.value || '').trim() };
        }).filter((a) => a.label !== '');
    }

    function collectAchievements() {
        const items = [];
        for (let i = 0; i < 3; i++) {
            const title = document.querySelector(`[name="achievements[${i}][title]"]`)?.value.trim() || '';
            const subtitle = document.querySelector(`[name="achievements[${i}][subtitle]"]`)?.value.trim() || '';
            const icon = document.querySelector(`[name="achievements[${i}][icon]"]`)?.value || '';
            if (title || subtitle || icon) items.push({ title: title || 'Capaian', subtitle, icon });
        }
        return items;
    }

    function fitPreview() {
        if (!previewViewport || !previewHero) return;
        const width = previewViewport.clientWidth;
        const height = previewViewport.clientHeight;
        if (width > 0 && height > 0) {
            const scale = Math.min(width / 1888, height / 880);
            previewHero.style.left = `${(width - 1888 * scale) / 2}px`;
            previewHero.style.top = `${(height - 880 * scale) / 2}px`;
            previewHero.style.transform = `scale(${scale})`;
            previewHero.style.setProperty('--pv-scale', String(scale));
        }
    }

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewViewport) {
        new ResizeObserver(fitPreview).observe(previewViewport);
    }

    function updatePreview() {
        if (!previewStage) return;

        const titleHtml = titleEditor ? titleEditor.innerHTML.trim() : '';
        const titleText = titleEditor ? titleEditor.textContent.trim() : '';
        const subtitle = subtitleInput ? subtitleInput.value.trim() : '';
        const actions = collectActions();
        const achievements = collectAchievements();
        const hasAny = Boolean(currentImageSrc || titleText || subtitle || actions.length || achievements.length);

        previewStage.classList.toggle('is-filled', hasAny);
        if (!hasAny) {
            if (previewImg) previewImg.removeAttribute('src');
            if (previewHeading) previewHeading.innerHTML = '';
            if (previewSub) previewSub.textContent = '';
            if (previewActions) previewActions.innerHTML = '';
            if (previewAch) previewAch.innerHTML = '';
            return;
        }

        if (previewImg) {
            if (currentImageSrc) previewImg.src = currentImageSrc;
            else previewImg.removeAttribute('src');
        }

        if (previewHeading) previewHeading.innerHTML = titleHtml;
        if (previewSub) previewSub.textContent = subtitle;

        if (previewActions) {
            previewActions.innerHTML = '';
            actions.forEach((action, i) => {
                const link = document.createElement('a');
                link.className = 'hp-btn ' + (i === 0 ? 'is-primary' : 'is-secondary');
                link.href = action.url || '#';
                const label = document.createElement('span');
                label.textContent = action.label;
                if (i === 0) {
                    link.insertAdjacentHTML('beforeend', PHONE_SVG);
                    link.appendChild(label);
                } else {
                    link.appendChild(label);
                    link.insertAdjacentHTML('beforeend', ARROW_SVG);
                }
                link.addEventListener('click', (e) => e.preventDefault());
                previewActions.appendChild(link);
            });
        }

        if (previewAch) {
            previewAch.innerHTML = '';
            achievements.forEach((item) => {
                const li = document.createElement('li');
                const ic = document.createElement('span');
                ic.className = 'hp-stat-ic';
                ic.innerHTML = ICON_SVG[item.icon] || ICON_SVG.tahun;
                const text = document.createElement('div');
                text.className = 'hp-stat-text';
                if (item.title) {
                    const strong = document.createElement('strong');
                    strong.textContent = item.title;
                    text.appendChild(strong);
                }
                if (item.subtitle) {
                    const small = document.createElement('small');
                    small.textContent = item.subtitle;
                    text.appendChild(small);
                }
                li.append(ic, text);
                previewAch.appendChild(li);
            });
        }

        requestAnimationFrame(fitPreview);
    }

    if (subtitleInput) subtitleInput.addEventListener('input', updatePreview);
    document.querySelectorAll('[name^="achievements["]').forEach((el) => {
        el.addEventListener('input', updatePreview);
        el.addEventListener('change', updatePreview);
    });

    if (form) {
        form.addEventListener('submit', () => {
            syncTitle();
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            window.location.href = window.location.pathname;
        });
    }

    // Inisialisasi tampilan awal.
    setDropzoneFilled(Boolean(savedImageUrl));
    refreshActionsEmpty();
    updatePreview();
})();
