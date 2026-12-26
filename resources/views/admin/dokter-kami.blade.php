@extends('admin.layout')

@section('title', 'Dokter Kami')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hero-banner') }}">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Dokter Kami</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/dokter-kami.js'])
@endpush

@section('content')
    @php
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    @endphp

    <div class="hb-page dokter-cms-page" id="dkPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">BERANDA</p>
                <h1 class="hb-title">Dokter Kami</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/') }}#dokter" target="_blank" rel="noopener">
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
            <form class="hb-panel" id="dkForm" method="POST" action="{{ route('admin.dokter-kami.save') }}" novalidate>
                @csrf

                <div class="hb-sections">
                    <div class="hb-row">
                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul">
                                    <button type="button" class="hb-tool" data-dk-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-dk-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-dk-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-dk-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                                    <button type="button" class="hb-tool" data-dk-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                                    <button type="button" class="hb-tool" data-dk-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                                </div>
                                <div class="hb-editor-area" id="dkTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Dokter Kami" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                            </div>
                            <input type="hidden" name="title" id="dkTitleInput" value="{{ $titleValue }}">
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Subjudul</h2>
                            <textarea class="hb-textarea" id="dkSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            @error('subtitle')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>

                    <section class="hb-section ly-section">
                        <div class="hb-section-head hb-section-head-row">
                            <h2 class="hb-section-title">Dokter</h2>
                            <button type="button" class="hb-add-action" id="dkAdd">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Dokter</span>
                            </button>
                        </div>

                        <div class="ly-body">
                            <div class="ly-empty" id="dkEmpty" @if (count($items) > 0) hidden @endif>
                                <p class="ly-empty-title">Belum ada dokter</p>
                                <p class="ly-empty-sub">Tambahkan dokter.</p>
                            </div>

                            <div class="ly-table-wrap" id="dkTableWrap" @if (count($items) === 0) hidden @endif>
                                <div class="ly-toolbar">
                                    <label class="ly-search">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                        <input type="search" id="dkSearch" placeholder="Cari nama dokter" aria-label="Cari nama dokter" autocomplete="off">
                                    </label>
                                    <button type="button" class="ly-status-btn" id="dkStatusBtn" aria-pressed="false">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                        <span>Status</span>
                                    </button>
                                </div>

                                <div class="ly-table" role="table" aria-label="Daftar dokter">
                                    <div class="ly-thead" role="row">
                                        <span role="columnheader">Aksi</span>
                                        <span role="columnheader">Urutan</span>
                                        <span role="columnheader">Label</span>
                                        <span role="columnheader">Tampilan</span>
                                        <span role="columnheader">Tautan</span>
                                        <span role="columnheader">Status</span>
                                    </div>
                                    <div class="ly-rows" id="dkRows">
                                        @foreach ($items as $idx => $it)
                                            <div class="ly-row" data-row role="row">
                                                <div class="ly-cell ly-aksi">
                                                    <button type="button" class="ly-del" data-action="delete" aria-label="Hapus dokter" title="Hapus dokter">{!! $trashSvg !!}</button>
                                                </div>
                                                <div class="ly-cell ly-urutan">
                                                    <button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan">{!! $chevDown !!}</button>
                                                    <span class="ly-order-num">{{ $idx + 1 }}</span>
                                                    <button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan">{!! $chevUp !!}</button>
                                                    <input type="hidden" class="ly-sort" name="items[{{ $idx }}][sort]" value="{{ $idx + 1 }}">
                                                </div>
                                                <div class="ly-cell ly-label">
                                                    <select class="ly-select{{ $it['slug'] === '' ? ' is-placeholder' : '' }}" name="items[{{ $idx }}][slug]" aria-label="Label dokter">
                                                        <option value="">Pilih dokter yang ingin ditampilkan</option>
                                                        @foreach ($catalog as $svc)
                                                            <option value="{{ $svc['slug'] }}" @selected($it['slug'] === $svc['slug'])>{{ $svc['full'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="ly-select-chevron">{!! $chevDown !!}</span>
                                                    <input type="hidden" class="ly-created" name="items[{{ $idx }}][created_at]" value="{{ $it['created_at'] }}">
                                                    <input type="hidden" class="ly-updated" name="items[{{ $idx }}][updated_at]" value="{{ $it['updated_at'] }}">
                                                    <input type="hidden" class="ly-status" name="items[{{ $idx }}][status]" value="{{ $it['status'] }}">
                                                </div>
                                                <div class="ly-cell ly-tampilan"><span class="ly-badge">Published</span></div>
                                                <div class="ly-cell ly-tautan">
                                                    <small class="ly-created-text">Dibuat: {{ date('d/m/Y H:i', strtotime($it['created_at'])) }}</small>
                                                    <small class="ly-updated-text">Diperbarui: {{ date('d/m/Y H:i', strtotime($it['updated_at'])) }}</small>
                                                </div>
                                                <div class="ly-cell ly-status-cell" aria-hidden="true"></div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <p class="ly-noresult" id="dkNoResult" hidden>Tidak ada dokter yang cocok.</p>

                                <div class="ly-pagination" id="dkPagination">
                                    <div class="ly-pager-btns" id="dkPagerBtns"></div>
                                    <p class="ly-pager-info" id="dkPagerInfo"></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="dkCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card dokter-preview-card" aria-labelledby="dkPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="dkPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="dkPreviewStage">
                    <div class="hb-preview-viewport" id="dkPreviewViewport">
                        <div class="hb-preview-canvas dokter-preview-canvas" id="dkPreviewCanvas">
                            <div class="dp-copy">
                                <p class="dp-label">Tenaga Profesional Kami</p>
                                <div class="dp-title" id="dkPreviewTitle"></div>
                                <p class="dp-desc" id="dkPreviewDesc"></p>
                            </div>
                            <div class="dp-arrows" id="dkPreviewArrows" aria-hidden="true">
                                <span class="dp-arrow prev"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></span>
                                <span class="dp-arrow next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                            </div>
                            <div class="dp-cards" id="dkPreviewCards"></div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Beranda</span>
                    <span>Bagian Dokter Kami</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="dkCatalogData">{!! json_encode($catalog, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
