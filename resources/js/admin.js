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
    const errorFlash = document.getElementById('admErrorFlash');
    const alertBackdrop = document.getElementById('admAlertBackdrop');
    const alertDialog = document.getElementById('admAlert');
    const alertTitle = document.getElementById('admAlertTitle');
    const alertMessage = document.getElementById('admAlertMessage');
    const alertConfirm = document.getElementById('admAlertClose');
    const alertCancel = document.getElementById('admAlertCancel');
    const loading = document.getElementById('admLoading');
    const loadingLabel = document.getElementById('admLoadingLabel');
    const cmsForms = [...document.querySelectorAll('#hbForm, #aboutForm')];

    let alertResolver = null;

    const settleAlert = (result) => {
        if (alertBackdrop) alertBackdrop.hidden = true;
        const resolver = alertResolver;
        alertResolver = null;
        if (resolver) resolver(Boolean(result));
    };

    const admAlert = ({ icon = 'success', title = 'Berhasil', text = '', showCancel = false, confirmText = 'Oke', cancelText = 'Batal' } = {}) => new Promise((resolve) => {
        if (!alertBackdrop || !alertDialog) {
            if (showCancel) { resolve(window.confirm(text || title)); return; }
            window.alert(text || title);
            resolve(true);
            return;
        }
        if (alertResolver) {
            const previous = alertResolver;
            alertResolver = null;
            previous(false);
        }
        if (loading) loading.hidden = true;
        alertBackdrop.dataset.state = icon;
        if (alertTitle) alertTitle.textContent = title;
        if (alertMessage) {
            alertMessage.textContent = text || '';
            alertMessage.hidden = !text;
        }
        if (alertConfirm) alertConfirm.textContent = confirmText;
        if (alertCancel) {
            alertCancel.textContent = cancelText;
            alertCancel.hidden = !showCancel;
        }
        alertBackdrop.hidden = false;
        alertResolver = resolve;
        (showCancel ? alertCancel : alertConfirm)?.focus();
    });

    window.admAlert = admAlert;
    window.admConfirm = (options = {}) => admAlert({
        icon: 'warning',
        title: options.title || 'Konfirmasi',
        text: options.text || '',
        showCancel: true,
        confirmText: options.confirmText || 'Ya, hapus',
        cancelText: options.cancelText || 'Batal',
    });

    window.admShowLoading = (message = 'Memproses permintaan...') => {
        if (!loading) return;
        if (loadingLabel) loadingLabel.textContent = message;
        loading.hidden = false;
    };
    window.admHideLoading = () => { if (loading) loading.hidden = true; };

    alertConfirm?.addEventListener('click', () => settleAlert(true));
    alertCancel?.addEventListener('click', () => settleAlert(false));
    alertBackdrop?.addEventListener('click', (event) => {
        if (event.target === alertBackdrop) settleAlert(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && alertBackdrop && !alertBackdrop.hidden) {
            event.preventDefault();
            settleAlert(false);
        }
    });

    const flashMessage = (flash?.dataset.flash || '').trim();
    const errorMessage = (errorFlash?.dataset.flash || '').trim();
    if (errorMessage) {
        admAlert({ icon: 'error', title: 'Periksa kembali', text: errorMessage });
    } else if (flashMessage) {
        admAlert({ icon: 'success', title: 'Berhasil', text: flashMessage });
    }

    if (cmsForms.length) {
        cmsForms.forEach((form) => form.addEventListener('submit', (event) => {
            const submitter = event.submitter;
            if (submitter?.name) {
                let submitField = form.querySelector(`input[type="hidden"][data-submit-name="${submitter.name}"]`);
                if (!submitField) {
                    submitField = document.createElement('input');
                    submitField.type = 'hidden';
                    submitField.name = submitter.name;
                    submitField.dataset.submitName = submitter.name;
                    form.appendChild(submitField);
                }
                submitField.value = submitter.value;
            }
            window.admShowLoading();
            form.querySelectorAll('button[type="submit"]').forEach((button) => { button.disabled = true; });
        }));
    }

    // Loading saat berpindah halaman di panel admin (template sama seperti halaman publik/admin ISS).
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-no-loading')) return;
        const hrefAttr = (link.getAttribute('href') || '').trim();
        if (hrefAttr === '' || hrefAttr.startsWith('#') || hrefAttr.toLowerCase().startsWith('javascript:')) return;
        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin || !url.pathname.startsWith('/admin')) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search) return;
        window.admShowLoading('Memuat halaman CMS...');
    }, true);

    // Semua submit form di panel admin otomatis menampilkan loading (bubble agar menghormati preventDefault validasi).
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || form.dataset.globalNoLoading === '1' || event.defaultPrevented) return;
        window.admShowLoading('Memproses permintaan...');
    });

    window.addEventListener('pageshow', () => {
        if (loading) loading.hidden = true;
    });

    // Modul yang belum tersedia memberi umpan balik singkat (tidak ada link mati).
    document.querySelectorAll('[data-soon]').forEach((el) => {
        el.addEventListener('click', (event) => {
            event.preventDefault();
            showToast(`${el.dataset.soon} belum tersedia di panel ini.`);
        });
    });

    // Toggle submenu Beranda & Tentang di sidebar CMS.
    [['sideBerandaToggle', 'sideBerandaMenu'], ['sideTentangToggle', 'sideTentangMenu'], ['sideLayananToggle', 'sideLayananMenu'], ['sideDokterToggle', 'sideDokterMenu'], ['sideArtikelToggle', 'sideArtikelMenu'], ['sideHubungiToggle', 'sideHubungiMenu']].forEach(([toggleId, menuId]) => {
        const toggle = document.getElementById(toggleId);
        const menu = document.getElementById(menuId);
        if (!toggle || !menu) return;
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            const next = !expanded;
            toggle.setAttribute('aria-expanded', String(next));
            toggle.classList.toggle('is-active', next);
            menu.hidden = !next;
        });
    });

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
