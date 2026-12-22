const page = document.querySelector('.atpage');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Kanvas 1920 px di-zoom agar pas dengan lebar layar (pola yang sama dengan halaman lain). */
function fitPage() {
    if (!page) return;
    page.style.zoom = Math.min(1, document.documentElement.clientWidth / 1920);
}

fitPage();
window.addEventListener('resize', fitPage);

/* ---------- Header glass sticky ---------- */
const header = document.querySelector('.thdr');

function syncHeader() {
    if (!header) return;
    header.classList.toggle('is-stuck', window.scrollY > 10);
}

syncHeader();
window.addEventListener('scroll', syncHeader, { passive: true });

/* ---------- Reveal saat elemen masuk viewport ---------- */
const revealEls = [...document.querySelectorAll('.at-reveal')];

if (!revealEls.length) {
    // tidak ada elemen reveal
} else if (reduceMotion || !('IntersectionObserver' in window)) {
    revealEls.forEach((el) => el.classList.add('is-in'));
} else {
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            revealObserver.unobserve(entry.target);
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach((el) => revealObserver.observe(el));
}

/* ---------- Form berlangganan email ---------- */
const subForm = document.getElementById('at-sub');
const subMail = document.getElementById('at-email');
const subMsg = document.getElementById('at-sub-msg');
let subTimer = null;

if (subForm && subMail && subMsg) {
    subForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const value = subMail.value.trim();
        const valid = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);

        subMsg.classList.remove('is-show', 'is-error');
        // reflow agar transisi bisa diputar ulang
        void subMsg.offsetWidth;

        if (!valid) {
            subMsg.textContent = 'Mohon masukkan alamat email yang valid.';
            subMsg.classList.add('is-error', 'is-show');
            subMail.focus();
            return;
        }

        subMsg.textContent = 'Terima kasih! Email Anda telah terdaftar untuk menerima informasi terbaru dari Medilab.';
        subMsg.classList.add('is-show');
        subForm.reset();
        clearTimeout(subTimer);
        subTimer = setTimeout(() => subMsg.classList.remove('is-show'), 6000);
    });

    subMail.addEventListener('input', () => {
        if (subMsg.classList.contains('is-error')) subMsg.classList.remove('is-show', 'is-error');
    });
}

/* ---------- Tab kategori + pencarian bacaan ---------- */
const grid = document.getElementById('at-grid');
const cards = grid ? [...grid.querySelectorAll('.at-card')] : [];
const emptyState = document.getElementById('at-empty');
const searchForm = document.getElementById('at-search');
const searchInput = document.getElementById('at-q');
const tabs = [...document.querySelectorAll('.at-tab')];
let activeFilter = 'Artikel';

function applyFilter() {
    if (!grid) return;
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    let shown = 0;

    cards.forEach((card) => {
        const cat = (card.dataset.category || '').toLowerCase();
        const cats = cat.split(/\s+/);
        const title = (card.dataset.title || '').toLowerCase();
        const date = (card.dataset.date || '').toLowerCase();
        const matchCat = activeFilter === 'Semua' || cats.includes(activeFilter.toLowerCase());
        const matchQuery = !q || title.includes(q) || date.includes(q) || cat.includes(q);
        const show = matchCat && matchQuery;

        card.hidden = !show;
        if (show) {
            shown += 1;
            card.classList.add('is-in');
            card.classList.remove('at-pop');
            void card.offsetWidth;
            card.classList.add('at-pop');
        }
    });

    if (emptyState) emptyState.hidden = shown !== 0;

    // Tab Berita (2 kartu = 1 baris) memakai tata letak ringkas: CTA & footer naik 792px.
    if (page) page.classList.toggle('is-compact', shown <= 3);
}

tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        if (tab.classList.contains('is-active')) return;
        tabs.forEach((t) => {
            const active = t === tab;
            t.classList.toggle('is-active', active);
            t.setAttribute('aria-selected', String(active));
        });
        activeFilter = tab.dataset.filter || 'Semua';
        applyFilter();
    });
});

if (searchForm) {
    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        applyFilter();
    });
}

if (searchInput) {
    searchInput.addEventListener('input', () => {
        if (!searchInput.value.trim()) applyFilter();
    });
}
