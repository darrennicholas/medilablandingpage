@php
    $emptyRow = empty($row['slug']);
    $status = $row['status'] ?? 'draft';
    $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
    $downSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    $upSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
@endphp
<div class="lh-row" data-lh-row data-slug="{{ $row['slug'] ?? '' }}" data-search="{{ strtolower(($row['name'] ?? '') . ' ' . ($row['slug'] ?? '')) }}" data-status="{{ $emptyRow ? '' : $status }}">
    <button type="button" class="lc-trash" data-lh-remove aria-label="Hapus layanan" title="Hapus">{!! $trashSvg !!}</button>
    <div class="lh-order ly-urutan">
        <button type="button" class="ly-move" data-lh-move="1" aria-label="Turunkan urutan" title="Turunkan">{!! $downSvg !!}</button>
        <span class="ly-order-num">{{ $i + 1 }}</span>
        <button type="button" class="ly-move" data-lh-move="-1" aria-label="Naikkan urutan" title="Naikkan">{!! $upSvg !!}</button>
    </div>
    <span class="lc-doc-select lh-select">
        <select name="items[{{ $i }}][slug]" class="ly-select" data-lh-select aria-label="Pilih layanan">
            <option value="">Pilih layanan yang ingin ditampilkan</option>
            @foreach ($options as $opt)
                <option value="{{ $opt['slug'] }}" @selected(($row['slug'] ?? '') === $opt['slug'])>{{ $opt['name'] }}</option>
            @endforeach
        </select>
        <svg class="ly-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
    </span>
    <span class="lh-badge">
        <span class="ly-badge{{ $status === 'draft' ? ' is-draft' : '' }}" @if ($emptyRow) hidden @endif>{{ $emptyRow ? 'Draft' : ($row['status_label'] ?? 'Draft') }}</span>
    </span>
    <span class="lh-meta{{ $emptyRow ? ' is-empty' : '' }}">
        <small>Dibuat: {{ $emptyRow ? '—' : ($row['created_text'] ?? '—') }}</small>
        <small>Diperbarui: {{ $emptyRow ? '—' : ($row['updated_text'] ?? '—') }}</small>
    </span>
</div>
