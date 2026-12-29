<div class="lc-repeat-item" data-dk-testimonial>
    <div class="lc-repeat-head">
        <span class="lc-repeat-title">Testimoni <b data-dk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="lc-trash" data-dk-remove aria-label="Hapus testimoni" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <label class="hb-field dk-full-field">
        <span>Isi Testimoni</span>
        <textarea class="hb-textarea lc-textarea-sm" name="testimonials[{{ $i }}][quote]" rows="2" placeholder="Masukkan ulasan pasien" maxlength="1000">{{ $row['quote'] ?? '' }}</textarea>
    </label>
    <div class="lc-field-grid-2 dk-flat-grid">
        <label class="hb-field">
            <span>Nama Pasien</span>
            <input type="text" name="testimonials[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Masukkan nama pasien" maxlength="120">
        </label>
        <label class="hb-field">
            <span>Layanan yang Diambil</span>
            <input type="text" name="testimonials[{{ $i }}][service]" value="{{ $row['service'] ?? '' }}" placeholder="Pilih layanan yang diambil pasien" list="dkServiceList" maxlength="160" autocomplete="off">
        </label>
    </div>
</div>
