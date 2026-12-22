const page = document.querySelector('.adpage');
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
const revealEls = [...document.querySelectorAll('.adpage [data-reveal]')];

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
    }, { threshold: 0.06, rootMargin: '0px 0px -30px 0px' });
    revealEls.forEach((el) => revealObserver.observe(el));
}
