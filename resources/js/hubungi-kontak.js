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
    const TRASH_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';

    const form = document.getElementById('hkForm');
    const headingEditor = document.getElementById('hkHeadingEditor');
    const headingInput = document.getElementById('hkHeadingInput');
    const syncHeading = () => { if (headingEditor && headingInput) headingInput.value = normalizeHtml(headingEditor.innerHTML); };

    headingEditor?.addEventListener('input', syncHeading);
    headingEditor?.addEventListener('blur', syncHeading);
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
                const safeUrl = /^(https?:|\/|#|mailto:)/i.test(url) ? url : `https://${url}`;
                document.execCommand('createLink', false, safeUrl);
            } else {
                document.execCommand(cmd, null, null);
            }
            syncHeading();
        });
    });

    /* ---------- Klinik ---------- */
    const clinicList = document.getElementById('hkClinicList');
    const clinicEmpty = document.getElementById('hkClinicEmpty');
    let nextClinic = Number(page.dataset.nextClinic || 0);
    const clinicHtml = (idx) => `
        <div class="lc-repeat-item" data-hk-clinic>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">Klinik <b data-hk-num></b></span>
                <button type="button" class="lc-trash" data-hk-remove aria-label="Hapus klinik" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="hk-grid">
                <label class="hb-field hk-span"><span>Nama Klinik</span><input type="text" name="clinics[${idx}][name]" value="" placeholder="Masukkan nama klinik" maxlength="160"></label>
                <label class="hb-field"><span>Alamat</span><textarea class="hb-textarea lc-textarea-sm" name="clinics[${idx}][address]" rows="3" placeholder="Masukkan alamat klinik" maxlength="500"></textarea></label>
                <label class="hb-field"><span>Jam Operasional</span><textarea class="hb-textarea lc-textarea-sm" name="clinics[${idx}][hours]" rows="3" placeholder="Masukkan jam operasional" maxlength="300"></textarea></label>
            </div>
        </div>`;

    /* ---------- Kontak ---------- */
    const phoneList = document.getElementById('hkPhoneList');
    const phoneEmpty = document.getElementById('hkPhoneEmpty');
    let nextPhone = Number(page.dataset.nextPhone || 0);
    const phoneHtml = (idx) => `
        <div class="lc-repeat-item" data-hk-phone>
            <div class="lc-repeat-head">
                <span class="lc-repeat-title">Kontak <b data-hk-num></b></span>
                <button type="button" class="lc-trash" data-hk-remove aria-label="Hapus kontak" title="Hapus">${TRASH_SVG}</button>
            </div>
            <div class="hk-phone-grid">
                <label class="hb-field"><span>Label</span><input type="text" name="phones[${idx}][label]" value="" placeholder="Contoh: (021) 4249 758" maxlength="120"></label>
                <label class="hb-field"><span>Link</span><input type="text" name="phones[${idx}][url]" value="" placeholder="tel:0214249758 atau https://wa.me/..." maxlength="255"></label>
            </div>
        </div>`;

    const renumber = (list, selector) => {
        if (!list) return;
        [...list.querySelectorAll(selector)].forEach((el, i) => {
            const num = el.querySelector('[data-hk-num]');
            if (num) num.textContent = String(i + 1);
        });
    };

    const refreshEmpty = () => {
        if (clinicEmpty) clinicEmpty.hidden = Boolean(clinicList?.querySelector('[data-hk-clinic]'));
        if (phoneEmpty) phoneEmpty.hidden = Boolean(phoneList?.querySelector('[data-hk-phone]'));
    };

    document.getElementById('hkAddClinic')?.addEventListener('click', () => {
        if (!clinicList) return;
        clinicList.insertAdjacentHTML('beforeend', clinicHtml(nextClinic++));
        renumber(clinicList, '[data-hk-clinic]');
        refreshEmpty();
    });
    clinicList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-hk-remove]');
        if (!rm) return;
        rm.closest('[data-hk-clinic]')?.remove();
        renumber(clinicList, '[data-hk-clinic]');
        refreshEmpty();
    });

    document.getElementById('hkAddPhone')?.addEventListener('click', () => {
        if (!phoneList) return;
        phoneList.insertAdjacentHTML('beforeend', phoneHtml(nextPhone++));
        renumber(phoneList, '[data-hk-phone]');
        refreshEmpty();
    });
    phoneList?.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-hk-remove]');
        if (!rm) return;
        rm.closest('[data-hk-phone]')?.remove();
        renumber(phoneList, '[data-hk-phone]');
        refreshEmpty();
    });

    form?.addEventListener('submit', (e) => {
        syncHeading();
        if (typeof window.admShowLoading === 'function') {
            window.admShowLoading(e.submitter?.value === 'publish'
                ? 'Menyimpan & mempublikasikan informasi kontak ke website utama...'
                : 'Menyimpan informasi kontak sebagai draft...');
        }
    });

    refreshEmpty();
})();
