const page = document.querySelector('.cpage');

/* Kanvas 1920 px di-zoom agar pas dengan lebar layar (pola yang sama dengan Tentang). */
function fitPage() {
    if (!page) return;
    page.style.zoom = Math.min(1, document.documentElement.clientWidth / 1920);
}

fitPage();
window.addEventListener('resize', fitPage);

/* Judul banner menyesuaikan lebar agar tidak pernah terpotong. */
const bannerTitle = document.querySelector('.hbn-title');
function fitBannerTitle() {
    if (!bannerTitle || !bannerTitle.textContent.trim()) return;
    const cs = getComputedStyle(bannerTitle);
    const scale = bannerTitle.offsetWidth ? bannerTitle.getBoundingClientRect().width / bannerTitle.offsetWidth : 1;
    const available = (bannerTitle.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight)) * scale;
    const range = document.createRange();
    let size = 132;
    bannerTitle.style.fontSize = `${size}px`;
    while (size > 48) {
        range.selectNodeContents(bannerTitle);
        if (range.getBoundingClientRect().width <= available) break;
        size -= 2;
        bannerTitle.style.fontSize = `${size}px`;
    }
}
fitBannerTitle();
if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitBannerTitle);

/* ---------- Header glass sticky ---------- */
const header = document.querySelector('.thdr');

function syncHeader() {
    if (!header) return;
    header.classList.toggle('is-stuck', window.scrollY > 10);
}

syncHeader();
window.addEventListener('scroll', syncHeader, { passive: true });

/* ---------- Modal sukses ---------- */
const modal = document.querySelector('#contact-modal');
const modalCard = modal ? modal.querySelector('.c-modal-card') : null;
let lastFocused = null;

function openModal() {
    if (!modal) return;
    lastFocused = document.activeElement;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('c-modal-open');
    if (modalCard) modalCard.focus({ preventScroll: true });
}

function closeModal() {
    if (!modal || !modal.classList.contains('is-open')) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('c-modal-open');
    if (lastFocused && typeof lastFocused.focus === 'function') {
        lastFocused.focus({ preventScroll: true });
    }
}

if (modal) {
    if (modal.classList.contains('is-open')) {
        document.body.classList.add('c-modal-open');
        if (modalCard) modalCard.focus({ preventScroll: true });
    }
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeModal();
    });
}

/* ---------- Form kirim pertanyaan (AJAX + fallback non-JS) ---------- */
const form = document.querySelector('#contact-form');
const submitBtn = form ? form.querySelector('.c-submit') : null;
const submitLabel = submitBtn ? (submitBtn.querySelector('span') || submitBtn) : null;
const formMsg = document.querySelector('#c-form-msg');
const layananSelect = form ? form.querySelector('#c-layanan') : null;

function syncSelectColor() {
    if (!layananSelect) return;
    layananSelect.classList.toggle('is-placeholder', !layananSelect.value);
}

if (layananSelect) {
    syncSelectColor();
    layananSelect.addEventListener('change', syncSelectColor);
}

function clearErrors() {
    if (!form) return;
    form.querySelectorAll('.c-field').forEach((field) => field.classList.remove('has-error'));
    form.querySelectorAll('.c-err').forEach((slot) => { slot.textContent = ''; });
    if (formMsg) {
        formMsg.classList.remove('is-on');
        formMsg.textContent = '';
    }
}

function showErrors(errors) {
    if (!form) return;
    let firstInvalid = null;
    Object.keys(errors).forEach((name) => {
        const messages = errors[name];
        const message = Array.isArray(messages) ? messages[0] : String(messages);
        const slot = form.querySelector(`.c-err[data-err="${name}"]`);
        const field = slot ? slot.closest('.c-field') : null;
        if (slot) slot.textContent = message;
        if (field) {
            field.classList.add('has-error');
            if (!firstInvalid) firstInvalid = field.querySelector('input, select, textarea');
        }
    });
    if (firstInvalid) firstInvalid.focus({ preventScroll: false });
}

function setLoading(loading) {
    if (submitBtn) submitBtn.disabled = loading;
    if (submitLabel) submitLabel.textContent = loading ? 'Mengirim...' : 'Kirim';
}

if (form) {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearErrors();
        setLoading(true);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            let data = null;
            try { data = await response.json(); } catch (error) { /* bukan JSON */ }

            if (response.ok && data && data.ok) {
                form.reset();
                syncSelectColor();
                setLoading(false);
                openModal();
                return;
            }

            if (response.status === 422 && data && data.errors) {
                setLoading(false);
                showErrors(data.errors);
                return;
            }

            throw new Error((data && data.message) || 'Terjadi kesalahan.');
        } catch (error) {
            setLoading(false);
            if (formMsg) {
                formMsg.textContent = 'Maaf, pertanyaan belum terkirim. Periksa koneksi Anda lalu coba lagi.';
                formMsg.classList.add('is-on');
            }
        }
    });

    // Hapus tanda error pada field yang mulai diperbaiki pengguna.
    form.addEventListener('input', (event) => {
        const field = event.target.closest ? event.target.closest('.c-field') : null;
        if (!field || !field.classList.contains('has-error')) return;
        field.classList.remove('has-error');
        const slot = field.querySelector('.c-err');
        if (slot) slot.textContent = '';
    });
}
