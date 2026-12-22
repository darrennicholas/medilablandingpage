const page = document.querySelector('.tpage');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Kanvas 1920 px di-zoom agar pas dengan lebar layar (pola yang sama dengan landing). */
function fitPage() {
    if (!page) return;
    const scale = Math.min(1, document.documentElement.clientWidth / 1920);
    page.style.zoom = scale;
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

/* ---------- Counter statistik: 00+ -> 40+ (digit roll-up ala odometer) ---------- */
const counters = [...document.querySelectorAll('.t-count')];

counters.forEach((el) => {
    const raw = (el.dataset.target || '40').trim();
    const target = raw.padStart(el.textContent.trim().length || 2, '0');
    el.setAttribute('aria-label', target);
    el.textContent = '';

    target.split('').forEach((_, i) => {
        // posisi digit: langkah = nilai prefix (mis. 40 -> puluh 4 langkah, satuan 40 langkah)
        const steps = parseInt(target.slice(0, i + 1), 10);

        const reel = document.createElement('span');
        reel.className = 't-reel';
        reel.setAttribute('aria-hidden', 'true');

        const strip = document.createElement('span');
        strip.className = 't-reel-strip';
        // +3 digit cadangan di bawah target agar pantulan ke atas tetap menampilkan angka
        for (let s = 0; s <= steps + 3; s++) {
            const digit = document.createElement('span');
            digit.className = 't-digit';
            digit.textContent = String(s % 10);
            strip.appendChild(digit);
        }

        reel.appendChild(strip);
        reel._strip = strip;
        reel._steps = steps;
        el.appendChild(reel);
    });
});

function runCounters() {
    if (!counters.length) return;

    const firstReel = counters[0].querySelector('.t-reel');
    const zoom = parseFloat(document.querySelector('.tpage')?.style.zoom) || 1;
    const h = firstReel ? Math.round(firstReel.getBoundingClientRect().height / zoom) : 82;
    const H = h || 82;
    const reels = counters.flatMap((el) => [...el.querySelectorAll('.t-reel')]);

    counters.forEach((el) => el.classList.add('is-rolling'));

    const setPos = (reel, pos) => {
        reel._strip.style.transform = `translateY(${(-pos * H).toFixed(2)}px)`;
    };

    if (reduceMotion) {
        reels.forEach((r) => setPos(r, r._steps));
        return;
    }

    const ROLL = 1050;    // durasi gulir 00 -> 40
    const BOUNCE = 1150;  // durasi pantulan naik-turun sebelum mengunci di 40
    const start = performance.now();

    const frame = (now) => {
        const t = now - start;
        reels.forEach((r) => {
            const S = r._steps;
            let pos;
            if (t <= ROLL) {
                const p = Math.min(1, t / ROLL);
                pos = S * (1 - Math.pow(1 - p, 3));
            } else {
                const q = Math.min(1, (t - ROLL) / BOUNCE);
                // pegas teredam: digit sedikit melewati target lalu memantul ke atas-bawah
                pos = q >= 1 ? S : S + 0.62 * Math.exp(-3.6 * q) * Math.sin(Math.PI * 2 * 2.35 * q);
            }
            setPos(r, pos);
        });
        if (t < ROLL + BOUNCE) {
            requestAnimationFrame(frame);
        } else {
            reels.forEach((r) => setPos(r, r._steps));
            counters.forEach((el) => el.classList.remove('is-rolling'));
        }
    };

    requestAnimationFrame(frame);
}

const statsSection = document.querySelector('.t-stats');
if (counters.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
        runCounters();
    } else {
        const counterObserver = new IntersectionObserver((entries) => {
            if (!entries.some((entry) => entry.isIntersecting)) return;
            counterObserver.disconnect();
            runCounters();
        }, { threshold: 0.25 });
        counterObserver.observe(statsSection || counters[0]);
    }
}

/* ---------- Tab fasilitas klinik (crossfade foto) ---------- */
const tabs = [...document.querySelectorAll('.t-tab')];
const layers = [...document.querySelectorAll('.t-fas-img')];
let activeLayer = 0;

if (tabs.length && layers.length === 2) {
    const panel = document.querySelector('#t-fas-panel');
    let loadToken = 0;

    const selectTab = (tab) => {
        tabs.forEach((item) => {
            const selected = item === tab;
            item.classList.toggle('is-active', selected);
            item.setAttribute('aria-selected', String(selected));
            item.tabIndex = selected ? 0 : -1;
        });

        const current = layers[activeLayer];
        const nextSrc = tab.dataset.img;
        if (current.getAttribute('src') === nextSrc) return;

        const token = ++loadToken;
        const next = layers[activeLayer ^ 1];
        let fired = false;
        const showNext = () => {
            if (fired || token !== loadToken) return;
            fired = true;
            next.onload = null;
            next.onerror = null;
            current.classList.remove('is-on');
            current.setAttribute('aria-hidden', 'true');
            next.classList.add('is-on');
            next.removeAttribute('aria-hidden');
            activeLayer ^= 1;
        };

        next.onload = showNext;
        next.onerror = showNext;
        next.alt = tab.dataset.alt || tab.querySelector('.t-tab-label').textContent;
        next.src = nextSrc;
        if (next.complete && next.naturalWidth > 1) showNext();
        if (panel) panel.setAttribute('aria-labelledby', tab.id);
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectTab(tab));
        tab.addEventListener('keydown', (event) => {
            if (!['ArrowDown', 'ArrowUp', 'ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const nextIndex = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1
                : (index + (['ArrowDown', 'ArrowRight'].includes(event.key) ? 1 : -1) + tabs.length) % tabs.length;
            tabs[nextIndex].focus();
            selectTab(tabs[nextIndex]);
        });
    });
}

/* ---------- Reveal saat elemen masuk viewport ---------- */
const revealEls = [...document.querySelectorAll('[data-reveal]')];

if (!revealEls.length) {
    // halaman lain tidak memakai reveal
} else if (reduceMotion || !('IntersectionObserver' in window)) {
    revealEls.forEach((el) => el.classList.add('is-in'));
} else {
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            revealObserver.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach((el) => revealObserver.observe(el));
}
