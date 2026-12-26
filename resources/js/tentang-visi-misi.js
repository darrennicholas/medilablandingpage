(() => {
    const page = document.getElementById('tvPage');
    if (!page) return;

    const form = document.getElementById('tvForm');
    const cancelBtn = document.getElementById('tvCancel');
    const visiInput = document.getElementById('tvVisi');
    const misiInputs = [0, 1, 2].map((i) => document.getElementById(`tvMisi${i}`));
    const imageError = document.getElementById('tvImageError');

    const previewStage = document.getElementById('tvPreviewStage');
    const previewViewport = document.getElementById('tvPreviewViewport');
    const previewCanvas = document.getElementById('tvPreviewCanvas');
    const previewVisi = document.getElementById('tvPreviewVisi');
    const previewMisi = document.getElementById('tvPreviewMisi');
    const previewImgs = [1, 2, 3].map((i) => document.getElementById(`tvPreviewImg${i}`));

    const boxes = [...document.querySelectorAll('.tv-upload')];
    const imageUrls = { 1: '', 2: '', 3: '' };
    const objectUrls = { 1: '', 2: '', 3: '' };

    boxes.forEach((box) => {
        const slot = Number(box.dataset.slot);
        const img = box.querySelector('.tv-upload-img');
        const plus = box.querySelector('.tv-upload-plus');
        const input = box.querySelector('input[type="file"]');
        const uploadBtn = box.querySelector('.tv-upload-btn');
        imageUrls[slot] = img && !img.hidden ? img.getAttribute('src') || '' : '';

        if (uploadBtn) uploadBtn.addEventListener('click', () => input?.click());

        input?.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                if (imageError) { imageError.textContent = 'Gambar harus berformat JPG, PNG, atau WEBP.'; imageError.hidden = false; }
                input.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                if (imageError) { imageError.textContent = 'Ukuran gambar maksimal 5 MB.'; imageError.hidden = false; }
                input.value = '';
                return;
            }
            if (imageError) { imageError.textContent = ''; imageError.hidden = true; }
            if (objectUrls[slot]) URL.revokeObjectURL(objectUrls[slot]);
            objectUrls[slot] = URL.createObjectURL(file);
            imageUrls[slot] = objectUrls[slot];
            if (img) { img.src = objectUrls[slot]; img.hidden = false; }
            if (plus) plus.hidden = true;
            if (uploadBtn) uploadBtn.textContent = 'Ganti Gambar';
            box.classList.add('is-filled');
            updatePreview();
        });
    });

    function fitPreview() {
        if (!previewViewport || !previewCanvas) return;
        const width = previewViewport.clientWidth;
        const height = previewViewport.clientHeight;
        if (width > 0 && height > 0) {
            const scale = Math.min(width / 760, height / 360);
            previewCanvas.style.left = `${(width - 760 * scale) / 2}px`;
            previewCanvas.style.top = `${(height - 360 * scale) / 2}px`;
            previewCanvas.style.transform = `scale(${scale})`;
        }
    }

    function renderMisi() {
        if (!previewMisi) return;
        previewMisi.innerHTML = misiInputs.map((input, i) => {
            const no = String(i + 1).padStart(2, '0');
            const text = (input?.value || '').trim();
            return `<div class="tvp-misi-item"><span class="tvp-misi-no">${no}</span><p class="tvp-misi-text">${escapeHtml(text)}</p></div>`;
        }).join('');
    }

    const escapeHtml = (value) => String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

    function updatePreview() {
        if (!previewStage) return;
        const visi = (visiInput?.value || '').trim();
        const misi = misiInputs.map((input) => (input?.value || '').trim());
        const hasImages = [1, 2, 3].some((slot) => Boolean(imageUrls[slot]));
        const hasContent = Boolean(visi || misi.some(Boolean) || hasImages);

        previewStage.classList.toggle('is-filled', hasContent);
        if (!hasContent) {
            if (previewVisi) previewVisi.textContent = '';
            if (previewMisi) previewMisi.innerHTML = '';
            previewImgs.forEach((img) => { if (img) { img.hidden = true; img.removeAttribute('src'); } });
            return;
        }

        if (previewVisi) previewVisi.textContent = visi;
        renderMisi();
        previewImgs.forEach((img, index) => {
            const src = imageUrls[index + 1];
            if (!img) return;
            if (src) { img.src = src; img.hidden = false; } else { img.hidden = true; img.removeAttribute('src'); }
        });
        requestAnimationFrame(fitPreview);
    }

    if (visiInput) visiInput.addEventListener('input', updatePreview);
    misiInputs.forEach((input) => input?.addEventListener('input', updatePreview));

    if (form) {
        form.addEventListener('submit', () => {
            if (typeof window.admShowLoading === 'function') {
                window.admShowLoading(form.querySelector('.hb-btn-publish:focus') ? 'Menyimpan & mempublikasikan Visi & Misi...' : 'Menyimpan Visi & Misi...');
            }
        });
    }
    if (cancelBtn) cancelBtn.addEventListener('click', () => window.location.reload());

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && previewViewport) new ResizeObserver(fitPreview).observe(previewViewport);

    updatePreview();
})();
