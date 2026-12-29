<div class="lc-repeat-item" data-hk-phone>
    <div class="lc-repeat-head">
        <span class="lc-repeat-title">Kontak <b data-hk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="lc-trash" data-hk-remove aria-label="Hapus kontak" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <div class="hk-phone-grid">
        <label class="hb-field">
            <span>Label</span>
            <input type="text" name="phones[{{ $i }}][label]" value="{{ $row['label'] ?? '' }}" placeholder="Contoh: (021) 4249 758" maxlength="120">
        </label>
        <label class="hb-field">
            <span>Link</span>
            <input type="text" name="phones[{{ $i }}][url]" value="{{ $row['url'] ?? '' }}" placeholder="tel:0214249758 atau https://wa.me/..." maxlength="255">
        </label>
    </div>
</div>
