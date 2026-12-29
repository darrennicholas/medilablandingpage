@php
    $jImg = \App\Http\Controllers\Admin\LayananCmsController::imageUrl($row['image'] ?? '');
@endphp
<div class="lc-repeat-item lc-jenis-item" data-lc-jenis>
    <div class="lc-repeat-head">
        <span class="lc-repeat-title">Jenis Layanan <b data-lc-num>{{ $i + 1 }}</b></span>
        <button type="button" class="lc-trash" data-lc-remove aria-label="Hapus jenis layanan" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <div class="lc-jenis-grid">
        <div class="lc-jenis-media">
            <input type="hidden" name="jenis[{{ $i }}][image]" value="{{ $row['image'] ?? '' }}">
            <input class="lc-file" type="file" id="lcJenisFile{{ $i }}" name="jenis_images[{{ $i }}]" accept="image/jpeg,image/png,image/webp">
            <label class="lc-media-drop{{ $jImg ? ' is-filled' : '' }}" for="lcJenisFile{{ $i }}">
                <span class="lc-media-empty" @if ($jImg) hidden @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    <span class="lc-media-text">Belum ada gambar</span>
                </span>
                <img class="lc-media-img" @if ($jImg) src="{{ $jImg }}" @endif alt="Gambar jenis layanan {{ $i + 1 }}" @if (! $jImg) hidden @endif>
            </label>
            <div class="lc-media-foot">
                <span class="lc-media-cap">Gambar {{ $i + 1 }}</span>
                <label class="hb-drop-btn lc-media-btn" for="lcJenisFile{{ $i }}">{{ $jImg ? 'Ganti Gambar' : '+ Unggah Gambar' }}</label>
            </div>
        </div>
        <div class="lc-jenis-fields">
            <label class="hb-field">
                <span>Nama Jenis Layanan</span>
                <input type="text" name="jenis[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Masukkan nama jenis layanan" maxlength="160">
            </label>
            <label class="hb-field">
                <span>Deskripsi Jenis Layanan</span>
                <textarea class="hb-textarea lc-textarea-sm" name="jenis[{{ $i }}][description]" rows="2" placeholder="Masukkan deskripsi jenis layanan">{{ $row['description'] ?? '' }}</textarea>
            </label>
        </div>
    </div>
</div>
