@php
    $row = $row ?? [];
    $slug = (string) ($row['slug'] ?? '');
    $isEmpty = $slug === '';
    $selfSlug = $isEdit ? (string) $doctor->slug : '';
    $status = $row['status'] ?? 'published';
@endphp
<div class="lh-row" data-dk-rec-row data-slug="{{ $slug }}" data-search="{{ $isEmpty ? '' : strtolower(($row['name'] ?? '') . ' ' . ($row['specialization'] ?? '') . ' ' . $slug) }}" data-status="{{ $isEmpty ? '' : $status }}">
    <button type="button" class="lc-trash" data-dk-rec-remove aria-label="Hapus rekomendasi" title="Hapus">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
    </button>
    <div class="lh-order ly-urutan">
        <button type="button" class="ly-move" data-dk-rec-move="1" aria-label="Turunkan urutan" title="Turunkan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <span class="ly-order-num">{{ $i + 1 }}</span>
        <button type="button" class="ly-move" data-dk-rec-move="-1" aria-label="Naikkan urutan" title="Naikkan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg></button>
    </div>
    <span class="lc-doc-select lh-select">
        <select name="recommendations[{{ $i }}][slug]" class="ly-select" data-dk-rec-select aria-label="Pilih dokter rekomendasi">
            <option value="">Pilih dokter yang akan ditampilkan</option>
            @foreach ($doctorCatalog as $opt)
                <option value="{{ $opt['slug'] }}" @selected($slug === $opt['slug']) @disabled($opt['slug'] === $selfSlug)>{{ $opt['name'] }} — {{ $opt['specialization'] }}</option>
            @endforeach
        </select>
        <svg class="ly-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
    </span>
    <span class="lh-badge">
        <span class="ly-badge{{ $status === 'draft' ? ' is-draft' : '' }}" @if ($isEmpty) hidden @endif>{{ $row['status_label'] ?? 'Published' }}</span>
    </span>
    <span class="lh-meta{{ $isEmpty ? ' is-empty' : '' }}">
        <small>Dibuat: {{ $isEmpty ? '—' : ($row['created_text'] ?? '—') }}</small>
        <small>Diperbarui: {{ $isEmpty ? '—' : ($row['updated_text'] ?? '—') }}</small>
    </span>
</div>
