<div class="lc-repeat-item" data-hk-clinic>
    <div class="lc-repeat-head">
        <span class="lc-repeat-title">Klinik <b data-hk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="lc-trash" data-hk-remove aria-label="Hapus klinik" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <div class="hk-grid">
        <label class="hb-field hk-span">
            <span>Nama Klinik</span>
            <input type="text" name="clinics[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Masukkan nama klinik" maxlength="160">
        </label>
        <label class="hb-field">
            <span>Alamat</span>
            <textarea class="hb-textarea lc-textarea-sm" name="clinics[{{ $i }}][address]" rows="3" placeholder="Masukkan alamat klinik" maxlength="500">{{ $row['address'] ?? '' }}</textarea>
        </label>
        <label class="hb-field">
            <span>Jam Operasional</span>
            <textarea class="hb-textarea lc-textarea-sm" name="clinics[{{ $i }}][hours]" rows="3" placeholder="Masukkan jam operasional" maxlength="300">{{ $row['hours'] ?? '' }}</textarea>
        </label>
    </div>
</div>
