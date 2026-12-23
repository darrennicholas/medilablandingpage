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

    const ICON_MAP = { tahun: '🏆', klien: '👥', kepuasan: '⭐', dokter: '🩺', klinik: '🏥', jam: '⏱' };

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
        removeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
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
            remove.addEventListener('click', () => {
                row.remove();
                refreshActionsEmpty();
                updatePreview();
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
            if (previewImg) { previewImg.hidden = true; previewImg.removeAttribute('src'); }
            if (previewHeading) previewHeading.innerHTML = '';
            if (previewSub) previewSub.textContent = '';
            if (previewActions) previewActions.innerHTML = '';
            if (previewAch) previewAch.innerHTML = '';
            return;
        }

        if (currentImageSrc) {
            previewImg.src = currentImageSrc;
            previewImg.hidden = false;
        } else {
            previewImg.hidden = true;
            previewImg.removeAttribute('src');
        }

        const hasText = Boolean(titleText || subtitle || actions.length || achievements.length);
        previewHero.classList.toggle('no-text', !hasText);

        previewHeading.innerHTML = titleHtml;
        previewSub.textContent = subtitle;

        previewActions.innerHTML = '';
        actions.forEach((action, i) => {
            const link = document.createElement('a');
            link.className = 'hb-preview-action' + (i > 0 ? ' is-secondary' : '');
            link.textContent = action.label;
            link.href = action.url || '#';
            if (/^https?:\/\//i.test(action.url || '')) {
                link.target = '_blank';
                link.rel = 'noopener';
            }
            link.addEventListener('click', (e) => e.preventDefault());
            previewActions.appendChild(link);
        });

        previewAch.innerHTML = '';
        achievements.forEach((item) => {
            const cell = document.createElement('div');
            cell.className = 'hb-preview-ach-item';
            const ic = document.createElement('span');
            ic.className = 'hb-preview-ach-ic';
            ic.textContent = ICON_MAP[item.icon] || '★';
            const t = document.createElement('span');
            t.className = 'hb-preview-ach-title';
            t.textContent = item.title;
            const s = document.createElement('span');
            s.className = 'hb-preview-ach-sub';
            s.textContent = item.subtitle;
            cell.append(ic, t, s);
            previewAch.appendChild(cell);
        });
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
