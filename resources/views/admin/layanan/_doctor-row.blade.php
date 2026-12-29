@php
    $slug = $doc['slug'] ?? '';
    $entry = $doctorCatalog[$slug] ?? null;
    $search = strtolower(($entry['full'] ?? '') . ' ' . ($entry['spec'] ?? ''));
    $status = ($doc['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
@endphp
<div class="lc-doctor-row" data-lc-doctor-row data-search="{{ $search }}" data-status="{{ $status }}">
    <span class="lc-doc-select">
        <select name="doctors[{{ $i }}][slug]" class="ly-select" aria-label="Pilih dokter">
            <option value="">Pilih dokter yang akan ditampilkan</option>
            @foreach ($doctorCatalog as $s => $d)
                <option value="{{ $s }}" @selected($slug === $s)>{{ $d['full'] }} — {{ $d['spec'] }}</option>
            @endforeach
        </select>
        <svg class="ly-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
    </span>
    <span class="lc-doc-badge"><span class="ly-badge{{ $status === 'draft' ? ' is-draft' : '' }}">{{ $status === 'draft' ? 'Draft' : 'Published' }}</span></span>
    <span class="lc-doc-meta">
        <small>Dibuat: {{ ($doc['created_at'] ?? '') !== '' ? $doc['created_at'] : '—' }}</small>
        <small>Diperbarui: {{ ($doc['updated_at'] ?? '') !== '' ? $doc['updated_at'] : '—' }}</small>
    </span>
    <input type="hidden" name="doctors[{{ $i }}][created_at]" value="{{ $doc['created_at'] ?? '' }}">
    <button type="button" class="lc-trash" data-lc-remove aria-label="Hapus dokter" title="Hapus">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
    </button>
</div>
