<div class="lc-repeat-item" data-dk-schedule>
    <div class="lc-repeat-head">
        <span class="lc-repeat-title">Jadwal <b data-dk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="lc-trash" data-dk-remove aria-label="Hapus jadwal praktik" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <div class="lc-field-grid-2 dk-flat-grid">
        <label class="hb-field">
            <span>Hari Praktik</span>
            <select name="schedules[{{ $i }}][day]" aria-label="Hari praktik">
                <option value="">Pilih hari praktik dokter</option>
                @foreach (\App\Http\Controllers\Admin\DokterCmsController::DAYS as $day)
                    <option value="{{ $day }}" @selected(strtoupper((string) ($row['day'] ?? '')) === $day)>{{ ucfirst(strtolower($day)) }}</option>
                @endforeach
            </select>
        </label>
        <label class="hb-field">
            <span>Jam Praktik</span>
            <input type="text" name="schedules[{{ $i }}][time]" value="{{ $row['time'] ?? '' }}" placeholder="Masukkan jam praktik dokter" maxlength="80">
        </label>
    </div>
</div>
