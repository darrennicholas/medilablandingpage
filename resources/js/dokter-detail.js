const page = document.querySelector('.ddpage');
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

/* ---------- FAQ accordion (default item ke-2 terbuka; satu item terbuka pada satu waktu) ---------- */
const faqItems = [...document.querySelectorAll('.dd-faq-item')];

faqItems.forEach((item) => {
    const button = item.querySelector('.dd-faq-q');
    const answer = item.querySelector('.dd-faq-a');
    if (!button || !answer) return;

    button.addEventListener('click', () => {
        const isOpen = item.classList.contains('is-open');

        faqItems.forEach((other) => {
            other.classList.remove('is-open');
            const otherBtn = other.querySelector('.dd-faq-q');
            const otherAnswer = other.querySelector('.dd-faq-a');
            if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
            if (otherAnswer) otherAnswer.hidden = true;
        });

        if (!isOpen) {
            item.classList.add('is-open');
            button.setAttribute('aria-expanded', 'true');
            answer.hidden = false;
        }
    });
});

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
