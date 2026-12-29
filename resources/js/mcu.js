const page = document.querySelector('.mcpage');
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

/* ---------- Akordeon: section boleh beberapa item terbuka, FAQ satu item ---------- */
function initAccordion(selector, headSelector, bodySelector, allowMultiple = false) {
    const items = [...document.querySelectorAll(selector)];

    items.forEach((item) => {
        const button = item.querySelector(headSelector);
        const answer = item.querySelector(bodySelector);
        if (!button || !answer) return;

        button.addEventListener('click', () => {
            const isOpen = item.classList.contains('is-open');

            if (!allowMultiple) {
                [...item.parentElement.querySelectorAll(selector)].forEach((other) => {
                    if (other === item) return;
                    other.classList.remove('is-open');
                    const otherBtn = other.querySelector(headSelector);
                    const otherAnswer = other.querySelector(bodySelector);
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                    if (otherAnswer) otherAnswer.hidden = true;
                });
            }

            item.classList.toggle('is-open', !isOpen);
            button.setAttribute('aria-expanded', String(!isOpen));
            answer.hidden = isOpen;
        });
    });
}

initAccordion('.mc-acc-item', '.mc-acc-head', '.mc-acc-body', true);
initAccordion('.mc-faq-item', '.mc-faq-q', '.mc-faq-a');

/* ---------- Akordeon terbuka: gambar rontgen memanjang sejajar teks & konten di bawah ikut turun (tidak tertutup) ---------- */
(function () {
    const acc = document.querySelector('.mc-acc');
    const pageEl = document.querySelector('.mcpage');
    if (!acc || !pageEl) return;

    const items = [...acc.querySelectorAll('.mc-acc-item')];
    const xray = document.querySelector('.mc-xray');
    const s1 = acc.closest('section');
    const below = s1 ? [...s1.parentElement.children].filter((el) => el !== s1 && (s1.compareDocumentPosition(el) & Node.DOCUMENT_POSITION_FOLLOWING)) : [];
    const baseHeight = pageEl.offsetHeight;
    const closedHeight = items.length * 125;

    // Kolom gambar rontgen: tiap baris akordeon punya segmen gambar sendiri.
    // Tertutup = satu film dari tumpukan film; terbuka = foto dokter memegang film rontgen utuh (tidak terpotong-potong).
    const xrayImg = xray ? xray.querySelector('img') : null;
    const stackUrl = xrayImg ? xrayImg.getAttribute('src') : '';
    const openUrl = new URL('/images/xray-open.webp', window.location.origin).href;
    const segs = [];
    if (xray && xrayImg) {
        xrayImg.style.display = 'none';
        items.forEach(() => {
            const seg = document.createElement('span');
            seg.setAttribute('aria-hidden', 'true');
            seg.style.cssText = 'display:block;width:100%;height:125px;';
            xray.appendChild(seg);
            segs.push(seg);
        });
    }

    function paintXray() {
        if (!xray) return;
        items.forEach((it, i) => {
            const seg = segs[i];
            if (!seg) return;
            if (it.classList.contains('is-open')) {
                seg.style.backgroundImage = `url("${it.dataset.openImg || openUrl}")`;
                seg.style.backgroundRepeat = 'no-repeat';
                seg.style.backgroundSize = 'contain';
                seg.style.backgroundPosition = 'center top';
            } else {
                seg.style.backgroundImage = `url("${stackUrl}")`;
                seg.style.backgroundRepeat = 'repeat-y';
                seg.style.backgroundSize = '100% 500px';
                seg.style.backgroundPosition = `0 ${-i * 125}px`;
            }
            seg.style.height = `${it.offsetHeight}px`;
        });
        xray.style.height = `${acc.offsetHeight}px`;
    }

    function syncLayout() {
        const delta = Math.max(0, acc.offsetHeight - closedHeight);
        below.forEach((el) => {
            if (delta) el.style.transform = `translate3d(0, ${delta}px, 0)`;
            else el.style.removeProperty('transform');
        });
        pageEl.style.height = `${baseHeight + delta}px`;
        paintXray();
    }

    items.forEach((it) => {
        const btn = it.querySelector('.mc-acc-head');
        if (btn) btn.addEventListener('click', syncLayout);
    });
    syncLayout();
})();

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
