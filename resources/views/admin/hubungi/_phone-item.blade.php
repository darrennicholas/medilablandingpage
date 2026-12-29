<div class="hk-card" data-hk-phone>
    <div class="hk-card-head">
        <span class="hk-card-title">No Telepon <b data-hk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="hk-remove" data-hk-remove aria-label="Hapus nomor telepon" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <label class="hk-field">
        <span>No Telepon</span>
        <input type="text" name="phones[{{ $i }}][label]" value="{{ $row['label'] ?? '' }}" placeholder="Masukkan nomor telepon perusahaan" maxlength="120">
    </label>
</div>
