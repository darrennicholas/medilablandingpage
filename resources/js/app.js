const page = document.querySelector('.page');

function fitPage() {
    if (!page) return;
    const isDesktop = document.documentElement.clientWidth > 760;
    page.style.zoom = isDesktop ? Math.min(1, document.documentElement.clientWidth / 1920) : 1;
}

fitPage();
window.addEventListener('resize', fitPage);

const facilityTabs = [...document.querySelectorAll('.facility-tab')];
const facilityImage = document.querySelector('#facility-image');
const facilityName = document.querySelector('#facility-name');

if (facilityTabs.length && facilityImage && facilityName) {
    const selectFacility = (tab) => {
        facilityTabs.forEach((item) => {
            const selected = item === tab;
            item.classList.toggle('is-selected', selected);
            item.setAttribute('aria-selected', String(selected));
        });
        const imageUrl = `/images/${tab.dataset.image}`;
        if (facilityImage.getAttribute('src') !== imageUrl) facilityImage.src = imageUrl;
        facilityImage.alt = tab.dataset.alt;
        facilityName.textContent = tab.dataset.title;
        document.querySelector('#facility-panel')?.setAttribute('aria-labelledby', tab.id);
    };

    facilityTabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectFacility(tab));
        tab.addEventListener('keydown', (event) => {
            if (!['ArrowDown', 'ArrowUp', 'ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const nextIndex = event.key === 'Home' ? 0 : event.key === 'End' ? facilityTabs.length - 1
                : (index + (['ArrowDown', 'ArrowRight'].includes(event.key) ? 1 : -1) + facilityTabs.length) % facilityTabs.length;
            facilityTabs[nextIndex].focus();
            selectFacility(facilityTabs[nextIndex]);
        });
    });
}

const stats = [...document.querySelectorAll('.about-stats strong[data-count]')];
if (stats.length && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((entry) => entry.isIntersecting)) return;
        stats.forEach((stat) => { stat.firstChild.textContent = stat.dataset.count; });
        observer.disconnect();
    }, { threshold: 0.35 });
    stats.forEach((stat) => observer.observe(stat));
}

const glassNav = document.querySelector('.thdr');
if (glassNav) {
    const syncGlassNav = () => glassNav.classList.toggle('is-stuck', window.scrollY > 10);
    syncGlassNav();
    window.addEventListener('scroll', syncGlassNav, { passive: true });
}

/* ---------- Transisi Beranda: reveal teks & gambar saat pertama dibuka / di-scroll ---------- */
(() => {
    const pageRoot = document.querySelector('.page');
    if (!pageRoot) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = [];

    const add = (selector, cls, base = 0, step = 0) => {
        document.querySelectorAll(selector).forEach((el, i) => {
            el.classList.add(cls);
            const delay = base + step * i;
            if (delay) el.style.setProperty('--rv-delay', `${delay}ms`);
            targets.push(el);
        });
    };

    // Tentang Kami: label + 4 baris teks (stagger) + pill gambar
    add('.about-label', 'rv', 0);
    add('.about-line', 'rv', 0, 90);
    add('.pill', 'rv-media', 110, 80);
    add('.tentang-desc', 'rv', 0);
    add('.tentang-stats', 'rv', 110);

    // Layanan Kami
    add('.layanan-label', 'rv', 0);
    add('.layanan-title', 'rv', 70);
    add('.layanan-desc', 'rv', 140);
    add('.layanan-arrows', 'rv', 190);
    add('.svc', 'rv-media', 170, 110);

    // Tenaga Profesional / Dokter
    add('.dokter-label', 'rv', 0);
    add('.dokter-title', 'rv', 70);
    add('.dokter-desc', 'rv', 140);
    add('.dokter-arrows', 'rv', 190);
    add('.doc', 'rv-media', 170, 100);

    // Paket Promo
    add('.promo-label', 'rv', 0);
    add('.promo-title', 'rv', 70);
    add('.promo-desc', 'rv', 140);
    add('.promo-arrows', 'rv', 190);
    add('.promo', 'rv-media', 170, 110);

    // Berita & Artikel
    add('.artikel-label', 'rv', 0);
    add('.artikel-title', 'rv', 70);
    add('.artikel-desc', 'rv', 140);
    add('.artikel-arrows', 'rv', 170);
    add('.art', 'rv-media', 170, 110);
    add('.art-date', 'rv', 170, 110);
    add('.art-title', 'rv', 230, 110);
    add('.art-link', 'rv', 290, 110);

    // CTA banner
    add('.cta', 'rv-media', 0);

    if (reduce || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-in'));
        return;
    }

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            io.unobserve(entry.target);
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

    targets.forEach((el) => io.observe(el));
})();

/* ---------- Carousel Layanan Kami (data dari CMS/publik) ---------- */
(() => {
    const slides = [...document.querySelectorAll('[data-svc-slide]')];
    if (slides.length === 0) return;

    let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));

    const showSlide = (index) => {
        if (slides.length < 2) return;
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
    };

    document.querySelector('[data-svc-prev]')?.addEventListener('click', () => showSlide(current - 1));
    document.querySelector('[data-svc-next]')?.addEventListener('click', () => showSlide(current + 1));
})();

/* ---------- Carousel Dokter Kami (data dari CMS/publik) ---------- */
(() => {
    const slides = [...document.querySelectorAll('[data-doc-slide]')];
    if (slides.length === 0) return;

    let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));

    const showDocSlide = (index) => {
        if (slides.length < 2) return;
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
    };

    document.querySelector('[data-doc-prev]')?.addEventListener('click', () => showDocSlide(current - 1));
    document.querySelector('[data-doc-next]')?.addEventListener('click', () => showDocSlide(current + 1));
})();

/* ---------- Carousel Paket Promo (data dari CMS/publik) ---------- */
(() => {
    const slides = [...document.querySelectorAll('[data-promo-slide]')];
    if (slides.length === 0) return;

    let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));

    const showPromoSlide = (index) => {
        if (slides.length < 2) return;
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
    };

    document.querySelector('[data-promo-prev]')?.addEventListener('click', () => showPromoSlide(current - 1));
    document.querySelector('[data-promo-next]')?.addEventListener('click', () => showPromoSlide(current + 1));
})();

/* ---------- Carousel Artikel & Berita (data dari CMS/publik) ---------- */
(() => {
    const slides = [...document.querySelectorAll('[data-art-slide]')];
    if (slides.length === 0) return;

    let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));

    const showArtSlide = (index) => {
        if (slides.length < 2) return;
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
    };

    document.querySelector('[data-art-prev]')?.addEventListener('click', () => showArtSlide(current - 1));
    document.querySelector('[data-art-next]')?.addEventListener('click', () => showArtSlide(current + 1));
})();
