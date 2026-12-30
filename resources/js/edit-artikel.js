(() => {
    const page = document.getElementById('aePage');
    if (!page) return;

    const form = document.getElementById('aeForm');
    const tabs = [...document.querySelectorAll('[data-ae-tab]')];
    const panels = [...document.querySelectorAll('[data-ae-panel]')];
    const previewCanvases = [...document.querySelectorAll('[data-ae-preview]')];
    const footSub = document.getElementById('aePreviewFootSub');

    const fields = {
        category: document.getElementById('aeCategory'),
        title: document.getElementById('aeTitle'),
        date: document.getElementById('aeDate'),
        detailCategory: document.getElementById('aeDetailCategory'),
        detailTitle: document.getElementById('aeDetailTitle'),
        detailDate: document.getElementById('aeDetailDate'),
        detailBody: document.getElementById('aeDetailBody'),
    };

    const preview = {
        viewport: document.getElementById('aePreviewViewport'),
        stage: document.getElementById('aePreviewStage'),
        cardImg: document.getElementById('aePreviewCardImg'),
        tag: document.getElementById('aePreviewTag'),
        date: document.getElementById('aePreviewDate'),
        title: document.getElementById('aePreviewTitle'),
        detailImg: document.getElementById('aePreviewDetailImg'),
        detailCat: document.getElementById('aePreviewDetailCat'),
        detailTitle: document.getElementById('aePreviewDetailTitle'),
        detailDate: document.getElementById('aePreviewDetailDate'),
        detailBody: document.getElementById('aePreviewDetailBody'),
        related: document.getElementById('aePreviewRelated'),
    };

    const images = {
        card: { wrap: document.getElementById('aeCardDrop'), input: document.getElementById('aeCardImage'), img: document.getElementById('aeCardImg'), error: document.getElementById('aeCardError') },
        featured: { wrap: document.getElementById('aeFeaturedDrop'), input: document.getElementById('aeFeaturedImage'), img: document.getElementById('aeFeaturedImg'), error: document.getElementById('aeFeaturedError') },
        detail: { wrap: document.getElementById('aeDetailDrop'), input: document.getElementById('aeDetailImage'), img: document.getElementById('aeDetailImg'), error: document.getElementById('aeDetailError') },
    };

    const ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
    const escText = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const escAttr = (value) => escText(value).replace(/"/g, '&quot;');

    let relatedData = [];
    const relatedEl = document.getElementById('aeRelatedData');
    if (relatedEl) {
        try {
            relatedData = JSON.parse(relatedEl.textContent) || [];
        } catch (err) { /* data terkait gagal dibaca */ }
    }

    function buildRelated(item) {
        return `<article class="sjpv-rel">` +
            `<div class="sjpv-rel-media"><img src="${escAttr(item.image_url)}" alt=""><span class="sjpv-rel-tag">Berita/Artikel</span></div>` +
            `<p class="sjpv-rel-date">${escText(item.date || '')}</p>` +
            `<div class="sjpv-rel-title">${escText(item.title || '')}</div>` +
            `<span class="sjpv-rel-more">Baca Selengkapnya ${ARROW_SVG}</span>` +
            `</article>`;
    }

    function fitPreview() {
        if (!preview.viewport) return;
        const width = preview.viewport.clientWidth;
        if (width <= 0) return;
        const detailCanvas = previewCanvases.find((c) => c.dataset.aePreview === 'detail');
        const kartuCanvas = previewCanvases.find((c) => c.dataset.aePreview === 'kartu');
        const detailActive = Boolean(detailCanvas && !detailCanvas.hidden);

        if (detailActive) {
            const scale = width / 760;
            detailCanvas.style.left = '0px';
            detailCanvas.style.top = '0px';
            detailCanvas.style.transform = `scale(${scale})`;
            const height = detailCanvas.offsetHeight || 360;
            preview.stage?.classList.add('is-detail');
            preview.stage?.style.setProperty('--sj-detail-height', `${Math.ceil(height * scale)}px`);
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

    function updatePreview() {
        const title = fields.title?.value.trim() || '';
        const date = fields.date?.value.trim() || '';
        const category = fields.category?.value || 'Artikel';
        const detailCategory = fields.detailCategory?.value.trim() || '';
        const detailBody = fields.detailBody?.value.trim() || '';

        if (preview.tag) preview.tag.textContent = category;
        if (preview.date) preview.date.textContent = date;
        if (preview.title) preview.title.textContent = title || 'Judul artikel dan berita';
        if (preview.detailCat) preview.detailCat.textContent = detailCategory;
        if (preview.detailDate) preview.detailDate.textContent = date;
        if (preview.detailTitle) preview.detailTitle.innerHTML = title ? escText(title).replace(/\r?\n/g, '<br>') : '';
        if (preview.detailBody) {
            const paras = detailBody.replace(/\r\n|\r/g, '\n').split(/\n{2,}/).map((p) => p.trim()).filter(Boolean);
            preview.detailBody.innerHTML = paras.map((p) => `<p>${escText(p)}</p>`).join('');
        }
        if (preview.related) preview.related.innerHTML = relatedData.map(buildRelated).join('');

        requestAnimationFrame(fitPreview);
    }

    /* ---------- sinkron judul & tanggal antar tab ---------- */
    fields.title?.addEventListener('input', () => {
        if (fields.detailTitle && fields.detailTitle.value !== fields.title.value) fields.detailTitle.value = fields.title.value;
        updatePreview();
    });
    fields.detailTitle?.addEventListener('input', () => {
        if (fields.title && fields.title.value !== fields.detailTitle.value) fields.title.value = fields.detailTitle.value;
        updatePreview();
    });
    fields.date?.addEventListener('input', () => {
        if (fields.detailDate && fields.detailDate.value !== fields.date.value) fields.detailDate.value = fields.date.value;
        updatePreview();
    });
    fields.detailDate?.addEventListener('input', () => {
        if (fields.date && fields.date.value !== fields.detailDate.value) fields.date.value = fields.detailDate.value;
        updatePreview();
    });
    fields.category?.addEventListener('change', updatePreview);
    fields.detailCategory?.addEventListener('input', updatePreview);
    fields.detailBody?.addEventListener('input', updatePreview);

    /* ---------- gambar ---------- */
    const setImageError = (box, message) => {
        if (!box.error) return;
        box.error.textContent = message || '';
        box.error.hidden = !message;
    };

    const applyImage = (key, file) => {
        const box = images[key];
        if (!box || !file) return false;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            setImageError(box, 'Gambar harus berformat JPG, PNG, atau WEBP.');
            return false;
        }
        if (file.size > 5 * 1024 * 1024) {
            setImageError(box, 'Ukuran gambar maksimal 5 MB.');
            return false;
        }
        setImageError(box, '');
        const url = URL.createObjectURL(file);
        if (box.img) box.img.src = url;
        box.wrap?.classList.add('is-filled');
        if (key === 'card' && preview.cardImg) preview.cardImg.src = url;
        if (key === 'detail' && preview.detailImg) preview.detailImg.src = url;
        updatePreview();
        return true;
    };

    Object.entries(images).forEach(([key, box]) => {
        box.input?.addEventListener('change', () => {
            const file = box.input.files?.[0];
            if (!file) return;
            if (!applyImage(key, file)) box.input.value = '';
        });
        if (box.wrap) {
            ['dragenter', 'dragover'].forEach((evt) => box.wrap.addEventListener(evt, (e) => {
                e.preventDefault();
                box.wrap.classList.add('is-dragover');
            }));
            ['dragleave', 'dragend'].forEach((evt) => box.wrap.addEventListener(evt, () => box.wrap.classList.remove('is-dragover')));
            box.wrap.addEventListener('drop', (e) => {
                e.preventDefault();
                box.wrap.classList.remove('is-dragover');
                const file = e.dataTransfer?.files?.[0];
                if (!file || !box.input) return;
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    box.input.files = dt.files;
                    box.input.dispatchEvent(new Event('change', { bubbles: true }));
                } catch (err) { /* abaikan */ }
            });
        }
    });

    /* ---------- tab toggle ---------- */
    function setTab(name) {
        tabs.forEach((tab) => {
            const active = tab.dataset.aeTab === name;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
        });
        panels.forEach((panel) => { panel.hidden = panel.dataset.aePanel !== name; });
        previewCanvases.forEach((canvas) => { canvas.hidden = canvas.dataset.aePreview !== name; });
        if (footSub) footSub.textContent = name === 'detail' ? 'Halaman Detail Artikel' : 'Kartu Artikel';
        requestAnimationFrame(() => {
            fitPreview();
            updatePreview();
        });
    }

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => setTab(tab.dataset.aeTab));
        tab.addEventListener('keydown', (e) => {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            e.preventDefault();
            const idx = tabs.indexOf(tab);
            const next = tabs[(idx + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];
            next.focus();
            setTab(next.dataset.aeTab);
        });
    });

    form?.addEventListener('submit', (e) => {
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading();
        }
    });

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && preview.viewport) {
        const ro = new ResizeObserver(fitPreview);
        ro.observe(preview.viewport);
        const detailCanvas = previewCanvases.find((c) => c.dataset.aePreview === 'detail');
        if (detailCanvas) ro.observe(detailCanvas);
    }

    fitPreview();
    updatePreview();
})();
