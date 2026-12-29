(() => {
    const page = document.getElementById('hkPage');
    if (!page) return;

    const toast = (msg) => {
        if (typeof window.admShowToast === 'function') window.admShowToast(msg);
    };

    const normalizeHtml = (html) => {
        let out = String(html || '');
        out = out.replace(/\r\n|\r|\n/g, '<br>');
        out = out.replace(/<\/(?:div|p)>/gi, '<br>');
        out = out.replace(/<(?:div|p)(?:\s[^>]*)?>/gi, '');
        out = out.replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>');
        out = out.replace(/^(?:\s*<br\s*\/?>)+|(?:<br\s*\/?>\s*)+$/gi, '');
        return out.trim();
    };
    const esc = (value) => String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    const nl2br = (value) => esc(value).replace(/\r?\n/g, '<br>');
    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
    const CHEV_SVG = '<svg class="hk-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

    const SOCIAL_ORDER = ['instagram', 'youtube', 'tiktok', 'facebook'];
    const SOCIAL_ICONS = {
        instagram: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/></svg>',
        youtube: '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.83.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.83-.43a2.5 2.5 0 0 0 1.77-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/></svg>',
        tiktok: '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-1.59-2.4V9.9a5.9 5.9 0 1 0 4.16 5.64V8.87a7.35 7.35 0 0 0 4.3 1.38V7.16a4.3 4.3 0 0 1-2.72-1.34z"/></svg>',
        facebook: '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5h1.65V3.6c-.3-.04-1.3-.13-2.45-.13-2.4 0-4.05 1.47-4.05 4.17V9.9H7.5V13h2.7v8h3.3z"/></svg>',
    };

    const GENERIC_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.5"/><circle cx="8.5" cy="9.5" r="1.6"/><path d="m4.5 17 4.8-4.2 3 2.6 2.4-2.2 4.8 3.8"/></svg>';
    const cap = (text) => text.charAt(0).toUpperCase() + text.slice(1);

    const form = document.getElementById('hkForm');
    const headingEditor = document.getElementById('hkHeadingEditor');
    const headingInput = document.getElementById('hkHeadingInput');
    const descInput = document.getElementById('hkDescription');

    const preview = {
        viewport: document.getElementById('hkPreviewViewport'),
        canvas: document.getElementById('hkPreviewCanvas'),
        title: document.getElementById('hkPreviewTitle'),
        desc: document.getElementById('hkPreviewDesc'),
        clinics: document.getElementById('hkPreviewClinics'),
        emails: document.getElementById('hkPreviewEmails'),
        phones: document.getElementById('hkPreviewPhones'),
        socials: document.getElementById('hkPreviewSocials'),
    };

    const syncHeading = () => {
        if (headingEditor && headingInput) headingInput.value = normalizeHtml(headingEditor.innerHTML);
    };

    const phoneHref = (label) => {
        const text = String(label || '').trim();
        if (!text) return '#';
        const first = text.split(/[,;\/]/)[0].trim();
        const compact = first.replace(/[\s\-().]+/g, '');
        let digits = first.replace(/\D+/g, '');
        if (!digits) return '#';
        if (/^(?:\+?62|0)8/.test(compact)) {
            if (digits.startsWith('0')) digits = '62' + digits.slice(1);
            return 'https://wa.me/' + digits;
        }
        return 'tel:' + digits;
    };

    const safeUrl = (value) => {
        const url = String(value || '').trim();
        if (!url) return '';
        if (/^(?:javascript|data|vbscript):/i.test(url)) return '';
        if (/^(?:https?:\/\/|tel:|mailto:|\/|#)/i.test(url)) return url;
        return 'https://' + url.replace(/^\/+/, '');
    };

    const fitPreview = () => {
        const { viewport, canvas } = preview;
        if (!viewport || !canvas) return;
        const width = viewport.clientWidth;
        if (!width) return;
        const scale = width / 570;
        canvas.style.transform = `scale(${scale})`;
        viewport.style.height = `${Math.ceil(canvas.scrollHeight * scale)}px`;
    };

    const renderClinics = () => {
        if (!preview.clinics) return;
        const rows = [...document.querySelectorAll('#hkClinicList [data-hk-clinic]')]
            .map((row) => ({
                name: (row.querySelector('input')?.value || '').trim(),
                detail: (row.querySelector('textarea')?.value || '').trim(),
            }))
            .filter((row) => row.name || row.detail);
        preview.clinics.innerHTML = rows.map((row) => `
            <div class="hci-clinic">
                ${row.name ? `<strong>${esc(row.name)}</strong>` : ''}
                ${row.detail ? `<p>${nl2br(row.detail)}</p>` : ''}
            </div>`).join('');
    };

    const renderEmails = () => {
        if (!preview.emails) return;
        const list = [...document.querySelectorAll('#hkEmailList input[name="emails[]"]')]
            .map((input) => input.value.trim())
            .filter((value) => value !== '');
        preview.emails.innerHTML = list.map((email) => `<a href="mailto:${esc(email)}">${esc(email)}</a>`).join('');
    };

    const renderPhones = () => {
        if (!preview.phones) return;
        const list = [...document.querySelectorAll('#hkPhoneList input')]
            .map((input) => input.value.trim())
            .filter((value) => value !== '');
        preview.phones.innerHTML = list.map((label) => `<a href="${esc(phoneHref(label))}">${esc(label)}</a>`).join('');
    };

    const revokeRowLogo = (row) => {
        if (row?.dataset.newLogoUrl) {
            URL.revokeObjectURL(row.dataset.newLogoUrl);
            delete row.dataset.newLogoUrl;
        }
    };
    const rowLogoUrl = (row) => {
        if (!row) return '';
        if (row.dataset.newLogoUrl) return row.dataset.newLogoUrl;
        const keep = row.querySelector('[data-hk-keep-logo]')?.value !== '0';
        return keep ? (row.dataset.logoUrl || '') : '';
    };
    const updateRowLogo = (row) => {
        if (!row) return;
        const platform = row.querySelector('select')?.value || '';
        const icon = row.querySelector('[data-hk-social-icon]');
        const img = row.querySelector('[data-hk-social-img]');
        const label = row.querySelector('[data-hk-upload-label]');
        const removeBtn = row.querySelector('[data-hk-social-logo-remove]');
        const file = row.querySelector('[data-hk-social-file]');
        const src = rowLogoUrl(row);
        if (icon) {
            icon.innerHTML = SOCIAL_ICONS[platform] || GENERIC_ICON;
            icon.hidden = Boolean(src);
        }
        if (img) {
            if (src) { img.src = src; img.hidden = false; }
            else { img.hidden = true; img.removeAttribute('src'); }
        }
        if (label) label.textContent = src ? 'Ganti Logo' : 'Unggah Logo';
        if (removeBtn) removeBtn.hidden = !(src || (file?.files?.length > 0));
    };

    const renderSocials = () => {
        if (!preview.socials) return;
        const map = {};
        document.querySelectorAll('#hkSocialList [data-hk-social]').forEach((row) => {
            const platform = row.querySelector('select')?.value || '';
            const url = safeUrl(row.querySelector('input[type="text"]')?.value || '');
            if (!SOCIAL_ORDER.includes(platform) || !url) return;
            map[platform] = { url, logo: rowLogoUrl(row) };
        });
        preview.socials.innerHTML = SOCIAL_ORDER
            .filter((platform) => map[platform])
            .map((platform) => {
                const { url, logo } = map[platform];
                if (logo) {
                    return `<a href="${esc(url)}" target="_blank" rel="noopener" aria-label="${cap(platform)}" class="has-logo"><img src="${esc(logo)}" alt="Logo ${cap(platform)}"></a>`;
                }
                return `<a href="${esc(url)}" target="_blank" rel="noopener" aria-label="${cap(platform)}">${SOCIAL_ICONS[platform]}</a>`;
            })
            .join('');
    };

    const updatePreview = () => {
        if (preview.title) {
            const html = normalizeHtml(headingEditor?.innerHTML || '');
            preview.title.innerHTML = html;
            preview.title.hidden = preview.title.textContent.trim() === '';
        }
        if (preview.desc) {
            const text = (descInput?.value || '').trim();
            preview.desc.textContent = text;
            preview.desc.hidden = text === '';
        }
        renderClinics();
        renderEmails();
        renderPhones();
        renderSocials();
        fitPreview();
    };

    /* ---------- Heading editor ---------- */
    headingEditor?.addEventListener('input', () => { syncHeading(); updatePreview(); });
    headingEditor?.addEventListener('keyup', syncHeading);
    headingEditor?.addEventListener('blur', () => { syncHeading(); updatePreview(); });
    headingEditor?.addEventListener('paste', (e) => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
        document.execCommand('insertText', false, text);
    });

    document.querySelectorAll('.hb-tool[data-hk-cmd]').forEach((tool) => {
        tool.addEventListener('mousedown', (e) => e.preventDefault());
        tool.addEventListener('click', () => {
            if (!headingEditor) return;
            headingEditor.focus();
            const cmd = tool.dataset.hkCmd;
            if (cmd === 'createLink') {
                const url = window.prompt('Masukkan URL tautan:', 'https://');
                if (!url) return;
                const safe = /^(https?:|\/|#|mailto:)/i.test(url) ? url : `https://${url}`;
                document.execCommand('createLink', false, safe);
            } else {
                document.execCommand(cmd, null, null);
            }
            syncHeading();
            updatePreview();
        });
    });

    /* ---------- Repeatable rows ---------- */
    const clinicList = document.getElementById('hkClinicList');
    const clinicEmpty = document.getElementById('hkClinicEmpty');
    let nextClinic = Number(page.dataset.nextClinic || 0);
    const clinicHtml = (idx) => `
        <div class="hk-card" data-hk-clinic>
            <div class="hk-card-head">
                <span class="hk-card-title">Lokasi <b data-hk-num></b></span>
                <button type="button" class="hk-remove" data-hk-remove aria-label="Hapus lokasi" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="hk-stack">
                <label class="hk-field"><span>Nama Lokasi</span><input type="text" name="clinics[${idx}][name]" value="" placeholder="Masukkan lokasi klinik" maxlength="160"></label>
                <label class="hk-field"><span>Keterangan lokasi</span><textarea name="clinics[${idx}][detail]" rows="2" placeholder="Masukkan alamat dan jam operasional klinik" maxlength="1000"></textarea></label>
            </div>
        </div>`;

    const emailList = document.getElementById('hkEmailList');
    const emailEmpty = document.getElementById('hkEmailEmpty');
    const emailHtml = () => `
        <div class="hk-card" data-hk-email>
            <div class="hk-card-head">
                <span class="hk-card-title">Email <b data-hk-num></b></span>
                <button type="button" class="hk-remove" data-hk-remove aria-label="Hapus email" title="Hapus">${TRASH_SVG}</button>
            </div>
            <label class="hk-field"><span>Alamat Email</span><input type="email" name="emails[]" value="" placeholder="Masukkan alamat email perusahaan" maxlength="190"></label>
        </div>`;

    const phoneList = document.getElementById('hkPhoneList');
    const phoneEmpty = document.getElementById('hkPhoneEmpty');
    let nextPhone = Number(page.dataset.nextPhone || 0);
    const phoneHtml = (idx) => `
        <div class="hk-card" data-hk-phone>
            <div class="hk-card-head">
                <span class="hk-card-title">No Telepon <b data-hk-num></b></span>
                <button type="button" class="hk-remove" data-hk-remove aria-label="Hapus nomor telepon" title="Hapus">${TRASH_SVG}</button>
            </div>
            <label class="hk-field"><span>No Telepon</span><input type="text" name="phones[${idx}][label]" value="" placeholder="Masukkan nomor telepon perusahaan" maxlength="120"></label>
        </div>`;

    const socialList = document.getElementById('hkSocialList');
    const socialEmpty = document.getElementById('hkSocialEmpty');
    let nextSocial = Number(page.dataset.nextSocial || 0);
    const socialHtml = (idx) => `
        <div class="hk-card" data-hk-social>
            <div class="hk-card-head">
                <span class="hk-card-title">Sosial Media <b data-hk-num></b></span>
                <button type="button" class="hk-remove" data-hk-remove aria-label="Hapus sosial media" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="hk-social-row">
                <div class="hk-social-logo">
                    <div class="hk-social-logo-preview">
                        <span class="hk-social-default" data-hk-social-icon>${GENERIC_ICON}</span>
                        <img data-hk-social-img alt="Logo sosial media" hidden>
                    </div>
                    <div class="hk-social-logo-actions">
                        <label class="hk-upload-btn" for="hkSocialLogo${idx}"><span data-hk-upload-label>Unggah Logo</span></label>
                        <input class="hk-file" type="file" id="hkSocialLogo${idx}" name="social_logos[${idx}]" accept="image/jpeg,image/png,image/webp" data-hk-social-file>
                        <button type="button" class="hk-logo-remove" data-hk-social-logo-remove hidden>Hapus Logo</button>
                    </div>
                </div>
                <div class="hk-social-fields">
                    <label class="hk-field hk-field-select">
                        <span>Ikon Sosial Media</span>
                        <select name="socials_rows[${idx}][platform]">
                            <option value="">Pilih ikon sosial media</option>
                            <option value="instagram">Instagram</option>
                            <option value="youtube">YouTube</option>
                            <option value="tiktok">TikTok</option>
                            <option value="facebook">Facebook</option>
                        </select>
                        ${CHEV_SVG}
                    </label>
                    <label class="hk-field"><span>Tautan URL Tujuan</span><input type="text" name="socials_rows[${idx}][url]" value="" placeholder="Masukkan tautan URL tujuan" maxlength="255"></label>
                </div>
            </div>
            <input type="hidden" name="socials_rows[${idx}][keep_logo]" value="0" data-hk-keep-logo>
        </div>`;

    const renumberClinics = () => {
        [...(clinicList?.querySelectorAll('[data-hk-clinic]') || [])].forEach((row, i) => {
            const num = row.querySelector('[data-hk-num]');
            if (num) num.textContent = String(i + 1);
            const name = row.querySelector('input');
            const detail = row.querySelector('textarea');
            if (name) name.name = `clinics[${i}][name]`;
            if (detail) detail.name = `clinics[${i}][detail]`;
        });
    };
    const renumberPhones = () => {
        [...(phoneList?.querySelectorAll('[data-hk-phone]') || [])].forEach((row, i) => {
            const num = row.querySelector('[data-hk-num]');
            if (num) num.textContent = String(i + 1);
            const input = row.querySelector('input');
            if (input) input.name = `phones[${i}][label]`;
        });
    };
    const renumberSocials = () => {
        [...(socialList?.querySelectorAll('[data-hk-social]') || [])].forEach((row, i) => {
            const num = row.querySelector('[data-hk-num]');
            if (num) num.textContent = String(i + 1);
            const select = row.querySelector('select');
            const input = row.querySelector('input[type="text"]');
            const file = row.querySelector('[data-hk-social-file]');
            const keep = row.querySelector('[data-hk-keep-logo]');
            if (select) select.name = `socials_rows[${i}][platform]`;
            if (input) input.name = `socials_rows[${i}][url]`;
            if (file) file.name = `social_logos[${i}]`;
            if (keep) keep.name = `socials_rows[${i}][keep_logo]`;
        });
    };
    const renumberEmails = () => {
        [...(emailList?.querySelectorAll('[data-hk-email]') || [])].forEach((row, i) => {
            const num = row.querySelector('[data-hk-num]');
            if (num) num.textContent = String(i + 1);
        });
    };

    const refreshEmpty = () => {
        if (clinicEmpty) clinicEmpty.hidden = Boolean(clinicList?.querySelector('[data-hk-clinic]'));
        if (emailEmpty) emailEmpty.hidden = Boolean(emailList?.querySelector('[data-hk-email]'));
        if (phoneEmpty) phoneEmpty.hidden = Boolean(phoneList?.querySelector('[data-hk-phone]'));
        if (socialEmpty) socialEmpty.hidden = Boolean(socialList?.querySelector('[data-hk-social]'));
    };

    document.getElementById('hkAddClinic')?.addEventListener('click', () => {
        if (!clinicList) return;
        clinicList.insertAdjacentHTML('beforeend', clinicHtml(nextClinic++));
        renumberClinics();
        refreshEmpty();
        updatePreview();
    });
    clinicList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-hk-remove]');
        if (!rm) return;
        rm.closest('[data-hk-clinic]')?.remove();
        renumberClinics();
        refreshEmpty();
        updatePreview();
    });

    document.getElementById('hkAddEmail')?.addEventListener('click', () => {
        if (!emailList) return;
        emailList.insertAdjacentHTML('beforeend', emailHtml());
        renumberEmails();
        refreshEmpty();
        updatePreview();
    });
    emailList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-hk-remove]');
        if (!rm) return;
        rm.closest('[data-hk-email]')?.remove();
        renumberEmails();
        refreshEmpty();
        updatePreview();
    });

    document.getElementById('hkAddPhone')?.addEventListener('click', () => {
        if (!phoneList) return;
        phoneList.insertAdjacentHTML('beforeend', phoneHtml(nextPhone++));
        renumberPhones();
        refreshEmpty();
        updatePreview();
    });
    phoneList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-hk-remove]');
        if (!rm) return;
        rm.closest('[data-hk-phone]')?.remove();
        renumberPhones();
        refreshEmpty();
        updatePreview();
    });

    document.getElementById('hkAddSocial')?.addEventListener('click', () => {
        if (!socialList) return;
        socialList.insertAdjacentHTML('beforeend', socialHtml(nextSocial++));
        const row = socialList.lastElementChild;
        updateRowLogo(row);
        renumberSocials();
        refreshEmpty();
        updatePreview();
    });
    socialList?.addEventListener('click', (e) => {
        const logoRemove = e.target.closest('[data-hk-social-logo-remove]');
        if (logoRemove) {
            const row = logoRemove.closest('[data-hk-social]');
            if (!row) return;
            const keep = row.querySelector('[data-hk-keep-logo]');
            if (keep) keep.value = '0';
            const file = row.querySelector('[data-hk-social-file]');
            if (file) file.value = '';
            revokeRowLogo(row);
            updateRowLogo(row);
            updatePreview();
            return;
        }
        const rm = e.target.closest('[data-hk-remove]');
        if (!rm) return;
        const row = rm.closest('[data-hk-social]');
        revokeRowLogo(row);
        row?.remove();
        renumberSocials();
        refreshEmpty();
        updatePreview();
    });

    form?.addEventListener('input', (e) => {
        if (e.target === headingEditor || e.target.matches?.('[data-hk-social-file]')) return;
        updatePreview();
    });
    form?.addEventListener('change', (e) => {
        if (e.target === headingEditor) return;
        const socialRow = e.target.closest?.('[data-hk-social]');
        if (socialRow) {
            if (e.target.matches?.('[data-hk-social-file]')) {
                const file = e.target.files?.[0];
                if (file) {
                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                        toast('Logo sosial media harus berformat JPG, PNG, atau WEBP.');
                        e.target.value = '';
                        updateRowLogo(socialRow);
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        toast('Ukuran logo sosial media maksimal 5 MB.');
                        e.target.value = '';
                        updateRowLogo(socialRow);
                        return;
                    }
                    revokeRowLogo(socialRow);
                    socialRow.dataset.newLogoUrl = URL.createObjectURL(file);
                } else {
                    revokeRowLogo(socialRow);
                }
                updateRowLogo(socialRow);
                updatePreview();
                return;
            }
            if (e.target.tagName === 'SELECT') {
                const keep = socialRow.querySelector('[data-hk-keep-logo]');
                if (keep) {
                    keep.value = socialRow.dataset.logoPlatform && socialRow.dataset.logoPlatform === e.target.value ? '1' : '0';
                }
                updateRowLogo(socialRow);
            }
        }
        updatePreview();
    });

    form?.addEventListener('submit', (e) => {
        syncHeading();
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan informasi kontak ke website utama...'
                : 'Menyimpan informasi kontak sebagai draft...');
        }
    });

    window.addEventListener('resize', fitPreview);
    document.querySelectorAll('#hkSocialList [data-hk-social]').forEach(updateRowLogo);
    refreshEmpty();
    updatePreview();
    fitPreview();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => { fitPreview(); updatePreview(); });
})();
