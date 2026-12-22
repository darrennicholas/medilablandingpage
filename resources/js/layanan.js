const page = document.querySelector('.lpage');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Kanvas 1920 px di-zoom agar pas dengan lebar layar (pola yang sama dengan Tentang). */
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

/* ---------- Filter lokasi + pencarian layanan ---------- */
const cards = [...document.querySelectorAll('.l-card')];
const filterButtons = [...document.querySelectorAll('.l-filter')];
const searchForm = document.querySelector('#l-search-form');
const searchInput = document.querySelector('#l-search');
const emptyState = document.querySelector('#l-empty');
let activeLocation = 'Semua';
let searchQuery = searchInput ? searchInput.value : '';

// Urutan kartu khusus per lokasi (sesuai desain toggle Lampung: Vaksinasi sebelum Homecare Services).
const LOCATION_ORDER = {
    'Lampung': ['Hemodialisa', 'Medical Check Up (MCU)', 'Vaksinasi', 'Homecare Services', 'Farmasi', 'Konsultasi Dokter & Spesialis'],
};

function reflowLayout(visible) {
    if (!page) return;
    const sheetTop = page.classList.contains('is-cp') ? 578 : 600;
    const rows = visible > 0 ? Math.ceil(visible / 4) : 0;
    const gridHeight = rows > 0 ? rows * 372 + (rows - 1) * 24 : 170; // 170 = tinggi kotak pesan kosong
    const ctaTop = sheetTop + 221 + gridHeight + 120;
    const footerTop = ctaTop + 712 + 73;
    page.style.setProperty('--cta-top', ctaTop + 'px');
    page.style.setProperty('--footer-top', footerTop + 'px');
    page.style.setProperty('--page-h', (footerTop + 664) + 'px');
}

function applyFilters() {
    const query = searchQuery.trim().toLowerCase();
    const order = LOCATION_ORDER[activeLocation] || null;
    let visible = 0;

    cards.forEach((card) => {
        const locations = (card.dataset.loc || '').split(',');
        const matchLocation = activeLocation === 'Semua' || locations.includes(activeLocation);
        const haystack = ((card.dataset.name || '') + ' ' + (card.textContent || '')).toLowerCase();
        const matchQuery = !query || haystack.includes(query);
        const show = matchLocation && matchQuery;
        card.classList.toggle('is-hidden', !show);
        if (order && order.includes(card.dataset.name)) {
            card.style.order = String(order.indexOf(card.dataset.name));
        } else {
            card.style.order = '';
        }
        if (show) visible += 1;
    });

    if (emptyState) emptyState.hidden = visible > 0;
    reflowLayout(visible);
}

filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
        activeLocation = button.dataset.filter || 'Semua';
        filterButtons.forEach((item) => {
            const selected = item === button;
            item.classList.toggle('is-active', selected);
            item.setAttribute('aria-pressed', String(selected));
        });
        if (page) page.classList.toggle('is-cp', activeLocation === 'Cempaka Putih');
        applyFilters();
    });
});

if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        searchQuery = searchInput.value;
        applyFilters();
    });
    searchInput.addEventListener('input', () => {
        searchQuery = searchInput.value;
        applyFilters();
    });
}

applyFilters();

/* ---------- Reveal saat elemen masuk viewport ---------- */
const revealEls = [...document.querySelectorAll('[data-reveal]')];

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
    }, { threshold: 0.05, rootMargin: '0px 0px -30px 0px' });
    revealEls.forEach((el) => revealObserver.observe(el));
}
