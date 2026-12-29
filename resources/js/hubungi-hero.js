(() => {
    const page = document.getElementById('hhPage');
    if (!page) return;

    const toast = (msg) => {
        if (typeof window.admShowToast === 'function') window.admShowToast(msg);
    };

    const form = document.getElementById('hhForm');
    const cancelBtn = document.getElementById('hhCancel');

    const fields = {
        title: document.getElementById('hhTitle'),
        phone: document.getElementById('hhPhone'),
        subtitle: document.getElementById('hhSubtitle'),
        buttonLabel: document.getElementById('hhButtonLabel'),
    };

    const preview = {
        viewport: document.getElementById('hhPreviewViewport'),
        canvas: document.getElementById('hhPreviewCanvas'),
        frame: document.getElementById('hhPreviewFrame'),
        img: document.getElementById('hhPreviewImg'),
        title: document.getElementById('hhPreviewTitle'),
        phone: document.getElementById('hhPreviewPhone'),
        sub: document.getElementById('hhPreviewSub'),
        btn: document.getElementById('hhPreviewBtn'),
        btnLabel: document.getElementById('hhPreviewBtnLabel'),
    };

    const fitTitle = () => {
        const el = preview.title;
        if (!el || el.hidden) return;
        const cs = getComputedStyle(el);
        const scale = el.offsetWidth ? el.getBoundingClientRect().width / el.offsetWidth : 1;
        const available = (el.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight)) * scale;
        const range = document.createRange();
        let size = 132;
        el.style.fontSize = `${size}px`;
        while (size > 48) {
            range.selectNodeContents(el);
            if (range.getBoundingClientRect().width <= available) break;
            size -= 2;
            el.style.fontSize = `${size}px`;
        }
    };

    const fitPreview = () => {
        const { viewport, canvas } = preview;
        if (!viewport || !canvas) return;
        const width = viewport.clientWidth;
        if (width > 0) canvas.style.transform = `scale(${width / 1680})`;
        fitTitle();
    };

    const setText = (el, value) => {
        if (!el) return;
        const text = String(value || '').trim();
        el.textContent = text;
        el.hidden = text === '';
    };

    const updatePreview = () => {
        setText(preview.title, fields.title?.value);
        setText(preview.phone, fields.phone?.value);
        setText(preview.sub, fields.subtitle?.value);
        setText(preview.btnLabel, fields.buttonLabel?.value);
        if (preview.btn) preview.btn.hidden = String(fields.buttonLabel?.value || '').trim() === '';
        fitTitle();
    };

    Object.values(fields).forEach((input) => input?.addEventListener('input', updatePreview));

    /* ---------- Gambar Banner ---------- */
    const drop = document.getElementById('hhDrop');
    const fileInput = document.getElementById('hhImage');
    const dropImg = document.getElementById('hhDropImg');
    const imageError = document.getElementById('hhImageError');
    let objectUrl = '';

    const showImageError = (message) => {
        if (!imageError) return;
        imageError.textContent = message;
        imageError.hidden = !message;
    };

    const applyFile = (file) => {
        if (!file) return false;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            showImageError('Gambar banner harus berformat JPG, PNG, atau WEBP.');
            toast('Gambar banner harus berformat JPG, PNG, atau WEBP.');
            return false;
        }
        if (file.size > 5 * 1024 * 1024) {
            showImageError('Ukuran gambar banner maksimal 5 MB.');
            toast('Ukuran gambar banner maksimal 5 MB.');
            return false;
        }
        showImageError('');
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);
        if (dropImg) dropImg.src = objectUrl;
        if (preview.img) preview.img.src = objectUrl;
        preview.frame?.classList.add('is-custom-bg');
        drop?.classList.add('is-filled');
        return true;
    };

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        if (!applyFile(file)) fileInput.value = '';
    });

    if (drop) {
        ['dragenter', 'dragover'].forEach((evt) => drop.addEventListener(evt, (e) => {
            e.preventDefault();
            drop.classList.add('is-dragover');
        }));
        ['dragleave', 'dragend'].forEach((evt) => drop.addEventListener(evt, () => drop.classList.remove('is-dragover')));
        drop.addEventListener('drop', (e) => {
            e.preventDefault();
            drop.classList.remove('is-dragover');
            const file = e.dataTransfer?.files?.[0];
            if (!file) return;
            if (!applyFile(file)) return;
            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                if (fileInput) fileInput.files = dt.files;
            } catch (err) { /* preview tetap tampil */ }
        });
    }

    cancelBtn?.addEventListener('click', () => window.location.reload());

    form?.addEventListener('submit', (e) => {
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan hero banner ke website utama...'
                : 'Menyimpan hero banner sebagai draft...');
        }
    });

    window.addEventListener('resize', fitPreview);
    if (window.ResizeObserver && preview.viewport) new ResizeObserver(fitPreview).observe(preview.viewport);
    fitPreview();
    updatePreview();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitPreview);
})();
