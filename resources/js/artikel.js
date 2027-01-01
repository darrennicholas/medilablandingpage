const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Header glass sticky ---------- */
const header = document.querySelector('.thdr');
const footer = document.querySelector('.t-footer');

/* Navbar & footer global (kanvas 1920) diskalakan di semua lebar agar tidak terpotong di mobile. */
function fitGlobalCanvas() {
    const zoom = Math.min(1, document.documentElement.clientWidth / 1920);
    if (header) header.style.zoom = zoom;
    if (footer) footer.style.zoom = zoom;
}

fitGlobalCanvas();
window.addEventListener('resize', fitGlobalCanvas);

function syncHeader() {
    if (!header) return;
    header.classList.toggle('is-stuck', window.scrollY > 10);
}

syncHeader();
window.addEventListener('scroll', syncHeader, { passive: true });

/* ---------- Reveal saat elemen masuk viewport (semua teks & gambar) ---------- */
(() => {
    const page = document.querySelector('.atpage');
    if (!page) return;

    const els = [];
    const add = (selector, cls, base = 0, step = 0) => {
        page.querySelectorAll(selector).forEach((el, i) => {
            el.classList.add(cls);
            const delay = base + step * i;
            if (delay) el.style.setProperty('--at-delay', `${delay}ms`);
            els.push(el);
        });
    };

    // Sorotan
    add('.at-feat-main .at-feat-media', 'at-rv-media', 150);
    add('.at-feat-main .at-feat-date', 'at-rv', 230);
    add('.at-feat-main .at-feat-title', 'at-rv', 280);
    add('.at-feat-main > .at-more', 'at-rv', 330);
    add('.at-feat-side .at-side-media', 'at-rv-media', 210, 90);
    add('.at-feat-side .at-side-body', 'at-rv', 270, 110);

    // Berita & Artikel
    add('.at-g-label', 'at-rv', 0);
    add('.at-g-title', 'at-rv', 70);
    add('.at-g-desc', 'at-rv', 130);
    add('.at-toolbar .at-tab', 'at-rv', 160, 55);
    add('.at-search', 'at-rv', 220);
    add('.at-card-media', 'at-rv-media', 40, 85);
    add('.at-card .at-date', 'at-rv', 100, 85);
    add('.at-card-title', 'at-rv', 140, 85);
    add('.at-card > .at-more', 'at-rv', 180, 85);

    // CTA kolaborasi
    add('.at-cta-title', 'at-rv', 0);
    add('.at-cta-desc', 'at-rv', 90);
    add('.at-cta-btn', 'at-rv', 170);

    if (!els.length) return;
    if (reduceMotion || !('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-in'));
        return;
    }

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            revealObserver.unobserve(entry.target);
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    els.forEach((el) => revealObserver.observe(el));
})();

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

function applyFilter(forceReveal = false) {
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
            if (forceReveal) {
                card.querySelectorAll('.at-rv, .at-rv-media').forEach((el) => el.classList.add('is-in'));
            }
            card.classList.add('is-in');
            card.classList.remove('at-pop');
            void card.offsetWidth;
            card.classList.add('at-pop');
        }
    });

    if (emptyState) emptyState.hidden = shown !== 0;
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
        applyFilter(true);
    });
});

if (searchForm) {
    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        applyFilter(true);
    });
}

if (searchInput) {
    searchInput.addEventListener('input', () => {
        if (!searchInput.value.trim()) applyFilter(true);
    });
}

// Terapkan tab aktif sejak awal agar kartu yang tampil sesuai tab default.
applyFilter();
