@extends('admin.layout')

@section('title', 'Cabang Klinik')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Cabang Klinik</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-cabang.js'])
@endpush

@section('content')
    @php
        $editSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4.2L19 9.2 14.8 5 4 15.8V20Z"/><path d="m12.8 7 4.2 4.2"/></svg>';
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
        $linkSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg>';
    @endphp

    <div class="hb-page tentang-cabang-cms-page" id="cbPage" data-reorder-url="{{ route('admin.tentang.cabang.reorder') }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Cabang Klinik</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/tentang') }}#cabang-klinik" target="_blank" rel="noopener">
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
            <form class="hb-panel" id="cbForm" method="POST" action="{{ route('admin.tentang.cabang.save') }}" novalidate>
                @csrf

                <div class="hb-sections">
                    <div class="hb-row">
                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul">
                                    <button type="button" class="hb-tool" data-cb-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-cb-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-cb-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-cb-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                                    <button type="button" class="hb-tool" data-cb-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan">{!! $linkSvg !!}</button>
                                    <button type="button" class="hb-tool" data-cb-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                                </div>
                                <div class="hb-editor-area" id="cbTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Cabang Klinik" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                            </div>
                            <input type="hidden" name="title" id="cbTitleInput" value="{{ $titleValue }}">
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Subjudul</h2>
                            <textarea class="hb-textarea cb-subtitle" id="cbSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            @error('subtitle')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>

                    <section class="hb-section cb-list-section">
                        <div class="hb-section-head hb-section-head-row">
                            <h2 class="hb-section-title">Cabang Klinik</h2>
                            <a class="hb-add-action" id="cbAdd" href="{{ route('admin.tentang.cabang.create') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Cabang Klinik</span>
                            </a>
                        </div>

                        <div class="ly-body">
                            <div class="ly-empty" id="cbEmpty" @if (count($itemsData) > 0) hidden @endif>
                                <p class="ly-empty-title">Belum ada cabang klinik</p>
                                <p class="ly-empty-sub">Tambahkan cabang klinik.</p>
                            </div>

                            <div class="cb-table-wrap" id="cbTableWrap" @if (count($itemsData) === 0) hidden @endif>
                                <div class="ly-toolbar cb-toolbar">
                                    <label class="ly-search">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                        <input type="search" id="cbSearch" placeholder="Cari nama cabang klinik" aria-label="Cari nama cabang klinik" autocomplete="off">
                                    </label>
                                    <button type="button" class="ly-status-btn" id="cbStatusBtn" aria-pressed="false">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                        <span>Status</span>
                                    </button>
                                </div>

                                <div class="cb-table" role="table" aria-label="Daftar cabang klinik">
                                    <div class="cb-thead" role="row">
                                        <span role="columnheader">Aksi</span>
                                        <span role="columnheader">Urutan</span>
                                        <span role="columnheader">Gambar</span>
                                        <span role="columnheader">Cabang Klinik</span>
                                        <span role="columnheader">Tautan Lokasi</span>
                                        <span role="columnheader">Status</span>
                                        <span role="columnheader">Tanggal</span>
                                    </div>
                                    <div class="cb-rows" id="cbRows">
                                        @foreach ($itemsData as $it)
                                            <div class="cb-row" data-row role="row" data-id="{{ $it['id'] }}" data-search="{{ strtolower($it['name'] . ' ' . $it['link']) }}" data-status="{{ $it['status'] }}">
                                                <div class="cb-cell cb-actions">
                                                    <a class="cb-icon-btn is-edit" href="{{ $it['edit_url'] }}" aria-label="Edit {{ $it['name'] }}" title="Edit">{!! $editSvg !!}</a>
                                                    <button type="button" class="cb-icon-btn is-delete" data-cb-delete="{{ $it['delete_url'] }}" data-name="{{ $it['name'] }}" aria-label="Hapus {{ $it['name'] }}" title="Hapus">{!! $trashSvg !!}</button>
                                                </div>
                                                <div class="cb-cell cb-order ly-urutan">
                                                    <button type="button" class="ly-move" data-cb-move="1" aria-label="Turunkan urutan {{ $it['name'] }}" title="Turunkan">{!! $chevDown !!}</button>
                                                    <span class="ly-order-num">{{ $loop->iteration }}</span>
                                                    <button type="button" class="ly-move" data-cb-move="-1" aria-label="Naikkan urutan {{ $it['name'] }}" title="Naikkan">{!! $chevUp !!}</button>
                                                </div>
                                                <div class="cb-cell cb-thumb">
                                                    @if ($it['image_url'])
                                                        <img src="{{ $it['image_url'] }}" alt="" loading="lazy">
                                                    @else
                                                        <span class="cb-thumb-empty" aria-hidden="true">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg>
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="cb-cell cb-name" role="cell"><strong>{{ $it['name'] }}</strong></div>
                                                <div class="cb-cell cb-link" role="cell">
                                                    @if ($it['link'] !== '')
                                                        <a href="{{ $it['link'] }}" target="_blank" rel="noopener" title="{{ $it['link'] }}">{!! $linkSvg !!}<span>{{ preg_replace('#^https?://#i', '', $it['link']) }}</span></a>
                                                    @else
                                                        <span class="cb-muted">—</span>
                                                    @endif
                                                </div>
                                                <div class="cb-cell cb-badge" role="cell"><span class="ly-badge{{ $it['status'] === 'published' ? '' : ' is-draft' }}">{{ $it['status_label'] }}</span></div>
                                                <div class="cb-cell cb-meta" role="cell">
                                                    <small>Dibuat: {{ $it['created_text'] }}</small>
                                                    <small>Diperbarui: {{ $it['updated_text'] }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <p class="ly-noresult" id="cbNoResult" hidden>Tidak ada cabang klinik yang cocok.</p>

                                <div class="ly-pagination" id="cbPagination">
                                    <div class="ly-pager-btns" id="cbPagerBtns"></div>
                                    <p class="ly-pager-info" id="cbPagerInfo"></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="cbCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card cb-preview-card" aria-labelledby="cbPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="cbPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="cbPreviewStage">
                    <div class="hb-preview-viewport" id="cbPreviewViewport">
                        <div class="hb-preview-canvas cb-preview-canvas" id="cbPreviewCanvas">
                            <div class="cbp-panel">
                                <p class="cbp-label">CABANG KLINIK</p>
                                <div class="cbp-head">
                                    <div class="cbp-title" id="cbPreviewTitle"></div>
                                    <p class="cbp-desc" id="cbPreviewDesc"></p>
                                </div>
                                <div class="cbp-cards" id="cbPreviewCards"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Tentang</span>
                    <span>Bagian Cabang Klinik</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="cbCabangData">{!! json_encode($itemsData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
