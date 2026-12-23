(() => {
    const toast = document.getElementById('admToast');
    let toastTimer = null;

    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2600);
    };

    window.admShowToast = showToast;

    const flash = document.getElementById('admFlash');
    if (flash && flash.dataset.flash) {
        showToast(flash.dataset.flash);
    }

    // Modul yang belum tersedia memberi umpan balik singkat (tidak ada link mati).
    document.querySelectorAll('[data-soon]').forEach((el) => {
        el.addEventListener('click', (event) => {
            event.preventDefault();
            showToast(`${el.dataset.soon} belum tersedia di panel ini.`);
        });
    });

    // Toggle submenu Beranda di sidebar CMS.
    const berandaToggle = document.getElementById('sideBerandaToggle');
    const berandaMenu = document.getElementById('sideBerandaMenu');

    if (berandaToggle && berandaMenu) {
        berandaToggle.addEventListener('click', () => {
            const expanded = berandaToggle.getAttribute('aria-expanded') === 'true';
            const next = !expanded;
            berandaToggle.setAttribute('aria-expanded', String(next));
            berandaToggle.classList.toggle('is-active', next);
            berandaMenu.hidden = !next;
        });
    }

    // Filter menu sidebar.
    const sideSearch = document.getElementById('sideMenuSearch');
    const sideGroups = [...document.querySelectorAll('[data-side-group]')];
    const sideEmpty = document.getElementById('sideMenuEmpty');

    if (sideSearch) {
        sideSearch.addEventListener('input', () => {
            const q = sideSearch.value.trim().toLowerCase();
            let visibleGroups = 0;

            sideGroups.forEach((group) => {
                let any = false;
                const parent = group.querySelector('.side-link-parent');

                group.querySelectorAll('.side-link:not(.side-link-parent), .side-sub-link').forEach((link) => {
                    const hit = !q || link.textContent.toLowerCase().includes(q);
                    link.hidden = !hit;
                    if (hit) any = true;
                });

                group.querySelectorAll('.side-sub').forEach((sub) => {
                    const subAny = [...sub.querySelectorAll('.side-sub-link')].some((l) => !l.hidden);
                    if (q === '') {
                        sub.hidden = parent ? parent.getAttribute('aria-expanded') !== 'true' : false;
                    } else {
                        sub.hidden = !subAny;
                    }
                });

                if (parent) {
                    const ownMatch = !q || parent.textContent.toLowerCase().includes(q);
                    const subMatch = [...group.querySelectorAll('.side-sub-link')].some((l) => !l.hidden);
                    parent.hidden = !(ownMatch || subMatch);
                    if (!parent.hidden) any = true;
                }

                group.hidden = !any;
                if (any) visibleGroups += 1;
            });

            if (sideEmpty) sideEmpty.hidden = visibleGroups > 0;
        });
    }

    // Pencarian cepat kartu & pintasan pada dashboard.
    const topSearch = document.getElementById('topSearch');
    const searchables = [...document.querySelectorAll('.dash-searchable[data-search]')];

    if (topSearch && searchables.length) {
        topSearch.addEventListener('input', () => {
            const q = topSearch.value.trim().toLowerCase();
            searchables.forEach((el) => {
                const hit = !q || (el.dataset.search || '').toLowerCase().includes(q);
                el.classList.toggle('is-filtered-out', !hit);
            });
        });
    }

    // Format otomatis tanggal DD/MM/YY pada filter periode.
    document.querySelectorAll('.date-field input').forEach((input) => {
        input.addEventListener('input', () => {
            let digits = input.value.replace(/\D/g, '').slice(0, 6);
            if (digits.length > 4) {
                digits = `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
            } else if (digits.length > 2) {
                digits = `${digits.slice(0, 2)}/${digits.slice(2)}`;
            }
            input.value = digits;
        });
    });
})();
