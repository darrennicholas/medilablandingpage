<div class="lc-repeat-item lc-support-card" data-lc-support-card>
    <div class="lc-repeat-head">
        <span class="lc-repeat-title">Kartu <b data-lc-num>{{ $i + 1 }}</b></span>
        <button type="button" class="lc-trash" data-lc-remove-support @if ($i < 2) hidden @endif aria-label="Hapus kartu" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <label class="hb-field">
        <span>Judul</span>
        <input type="text" name="support[cards][{{ $i }}][title]" value="{{ str_replace(["\r", "\n"], ' ', (string) ($card['title'] ?? '')) }}" placeholder="Masukkan judul" maxlength="200">
    </label>
    <label class="hb-field">
        <span>Subjudul</span>
        <input type="text" name="support[cards][{{ $i }}][subtitle]" value="{{ $card['subtitle'] ?? '' }}" placeholder="Masukkan subjudul" maxlength="500">
    </label>
</div>
