<div class="hk-card" data-hk-clinic>
    <div class="hk-card-head">
        <span class="hk-card-title">Lokasi <b data-hk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="hk-remove" data-hk-remove aria-label="Hapus lokasi" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <div class="hk-stack">
        <label class="hk-field">
            <span>Nama Lokasi</span>
            <input type="text" name="clinics[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Masukkan lokasi klinik" maxlength="160">
        </label>
        <label class="hk-field">
            <span>Keterangan lokasi</span>
            <textarea name="clinics[{{ $i }}][detail]" rows="2" placeholder="Masukkan alamat dan jam operasional klinik" maxlength="1000">{{ $row['detail'] ?? '' }}</textarea>
        </label>
    </div>
</div>
