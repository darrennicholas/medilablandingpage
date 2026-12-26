@extends('admin.layout')

@section('title', 'Mitra')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Mitra</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-mitra.js'])
@endpush

@section('content')
    @php
        $editSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4.2L19 9.2 14.8 5 4 15.8V20Z"/><path d="m12.8 7 4.2 4.2"/></svg>';
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
        $linkSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg>';
    @endphp

    <div class="hb-page tentang-mitra-cms-page" id="tmPage" data-reorder-url="{{ route('admin.tentang.mitra.reorder') }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Mitra</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/tentang') }}#mitra" target="_blank" rel="noopener">
                <span>Pratinjau</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </a>
        </header>

        @if ($errors->any())
            <div class="hb-alert" role="alert">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="hb-layout">
            <form class="hb-panel" id="tmForm" method="POST" action="{{ route('admin.tentang.mitra.save') }}" novalidate>
                @csrf

                <div class="hb-sections">
                    <div class="hb-row">
                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul">
                                    <button type="button" class="hb-tool" data-tm-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-tm-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-tm-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-tm-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                                    <button type="button" class="hb-tool" data-tm-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                                    <button type="button" class="hb-tool" data-tm-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                                </div>
                                <div class="hb-editor-area" id="tmTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Mitra" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                            </div>
                            <input type="hidden" name="title" id="tmTitleInput" value="{{ $titleValue }}">
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Subjudul</h2>
                            <textarea class="hb-textarea tm-subtitle" id="tmSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            @error('subtitle')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>

                    <section class="hb-section tm-list-section">
                        <div class="hb-section-head hb-section-head-row">
                            <h2 class="hb-section-title">Mitra</h2>
                            <a class="hb-add-action" id="tmAdd" href="{{ route('admin.tentang.mitra.create') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Mitra</span>
                            </a>
                        </div>

                        <div class="ly-body">
                            <div class="ly-empty" id="tmEmpty" @if (count($itemsData) > 0) hidden @endif>
                                <p class="ly-empty-title">Belum ada mitra</p>
                                <p class="ly-empty-sub">Tambahkan mitra.</p>
                            </div>

                            <div class="tm-table-wrap" id="tmTableWrap" @if (count($itemsData) === 0) hidden @endif>
                                <div class="ly-toolbar tm-toolbar">
                                    <label class="ly-search">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                        <input type="search" id="tmSearch" placeholder="Cari nama mitra" aria-label="Cari nama mitra" autocomplete="off">
                                    </label>
                                    <button type="button" class="ly-status-btn" id="tmStatusBtn" aria-pressed="false">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                        <span>Status</span>
                                    </button>
                                </div>

                                <div class="tm-table" role="table" aria-label="Daftar mitra">
                                    <div class="tm-thead" role="row">
                                        <span role="columnheader">Aksi</span>
                                        <span role="columnheader">Urutan</span>
                                        <span role="columnheader">Gambar</span>
                                        <span role="columnheader">Mitra</span>
                                        <span role="columnheader">Tautan</span>
                                        <span role="columnheader">Status</span>
                                        <span role="columnheader">Tanggal</span>
                                    </div>
                                    <div class="tm-rows" id="tmRows">
                                        @foreach ($itemsData as $it)
                                            <div class="tm-row" data-row role="row" data-id="{{ $it['id'] }}" data-search="{{ strtolower($it['name'] . ' ' . $it['website']) }}" data-status="{{ $it['status'] }}">
                                                <div class="tm-cell tm-actions">
                                                    <a class="tm-icon-btn is-edit" href="{{ $it['edit_url'] }}" aria-label="Edit {{ $it['name'] }}" title="Edit">{!! $editSvg !!}</a>
                                                    <button type="button" class="tm-icon-btn is-delete" data-tm-delete="{{ $it['delete_url'] }}" data-name="{{ $it['name'] }}" aria-label="Hapus {{ $it['name'] }}" title="Hapus">{!! $trashSvg !!}</button>
                                                </div>
                                                <div class="tm-cell tm-order ly-urutan">
                                                    <button type="button" class="ly-move" data-tm-move="1" aria-label="Turunkan urutan {{ $it['name'] }}" title="Turunkan">{!! $chevDown !!}</button>
                                                    <span class="ly-order-num">{{ $loop->iteration }}</span>
                                                    <button type="button" class="ly-move" data-tm-move="-1" aria-label="Naikkan urutan {{ $it['name'] }}" title="Naikkan">{!! $chevUp !!}</button>
                                                </div>
                                                <div class="tm-cell tm-thumb">
                                                    @if ($it['logo_url'])
                                                        <img src="{{ $it['logo_url'] }}" alt="" loading="lazy">
                                                    @else
                                                        <span class="tm-thumb-empty" aria-hidden="true">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg>
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="tm-cell tm-name" role="cell"><strong>{{ $it['name'] }}</strong></div>
                                                <div class="tm-cell tm-link" role="cell">
                                                    @if ($it['website'] !== '')
                                                        <a href="{{ $it['website'] }}" target="_blank" rel="noopener" title="{{ $it['website'] }}">{!! $linkSvg !!}<span>{{ preg_replace('#^https?://#i', '', $it['website']) }}</span></a>
                                                    @else
                                                        <span class="tm-muted">—</span>
                                                    @endif
                                                </div>
                                                <div class="tm-cell tm-badge" role="cell"><span class="ly-badge{{ $it['status'] === 'published' ? '' : ' is-draft' }}">{{ $it['status_label'] }}</span></div>
                                                <div class="tm-cell tm-meta" role="cell">
                                                    <small>Dibuat: {{ $it['created_text'] }}</small>
                                                    <small>Diperbarui: {{ $it['updated_text'] }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <p class="ly-noresult" id="tmNoResult" hidden>Tidak ada mitra yang cocok.</p>

                                <div class="ly-pagination" id="tmPagination">
                                    <div class="ly-pager-btns" id="tmPagerBtns"></div>
                                    <p class="ly-pager-info" id="tmPagerInfo"></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="tmCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card tm-preview-card" aria-labelledby="tmPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="tmPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="tmPreviewStage">
                    <div class="hb-preview-viewport" id="tmPreviewViewport">
                        <div class="hb-preview-canvas tm-preview-canvas" id="tmPreviewCanvas">
                            <div class="tmp-wrap">
                                <p class="tmp-label">Mitra Kami</p>
                                <div class="tmp-title" id="tmPreviewTitle"></div>
                                <p class="tmp-desc" id="tmPreviewDesc"></p>
                                <div class="tmp-marquee" id="tmPreviewMarquee">
                                    <div class="tmp-marquee-track" id="tmPreviewTrack"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Tentang</span>
                    <span>Bagian Mitra Kami</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="tmMitraData">{!! json_encode($itemsData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
