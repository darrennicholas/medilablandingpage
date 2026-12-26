@extends('admin.layout')

@section('title', 'Artikel & Berita')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hero-banner') }}">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Artikel &amp; Berita</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/artikel-berita.js'])
@endpush

@section('content')
    @php
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    @endphp

    <div class="hb-page artikel-cms-page" id="abPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">BERANDA</p>
                <h1 class="hb-title">Artikel &amp; Berita</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/') }}#artikel" target="_blank" rel="noopener">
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
            <form class="hb-panel" id="abForm" method="POST" action="{{ route('admin.artikel-berita.save') }}" novalidate>
                @csrf

                <div class="hb-sections">
                    <div class="hb-row">
                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul">
                                    <button type="button" class="hb-tool" data-ab-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-ab-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-ab-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-ab-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                                    <button type="button" class="hb-tool" data-ab-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                                    <button type="button" class="hb-tool" data-ab-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                                </div>
                                <div class="hb-editor-area" id="abTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Artikel dan Berita" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                            </div>
                            <input type="hidden" name="title" id="abTitleInput" value="{{ $titleValue }}">
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Subjudul</h2>
                            <textarea class="hb-textarea" id="abSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            @error('subtitle')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>

                    <section class="hb-section ab-list-section">
                        <div class="hb-section-head hb-section-head-row">
                            <h2 class="hb-section-title">Artikel dan Berita</h2>
                            <button type="button" class="hb-add-action" id="abAdd">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Artikel dan Berita</span>
                            </button>
                        </div>

                        <div class="ly-body">
                            <div class="ly-empty" id="abEmpty" @if (count($items) > 0) hidden @endif>
                                <p class="ly-empty-title">Belum ada artikel dan berita</p>
                                <p class="ly-empty-sub">Tambahkan artikel dan berita.</p>
                            </div>

                            <div class="ab-table-wrap" id="abTableWrap" @if (count($items) === 0) hidden @endif>
                                <div class="ly-toolbar ab-toolbar">
                                    <label class="ly-search">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                        <input type="search" id="abSearch" placeholder="Cari judul artikel atau berita" aria-label="Cari judul artikel atau berita" autocomplete="off">
                                    </label>
                                    <button type="button" class="ly-status-btn" id="abStatusBtn" aria-pressed="false">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                        <span>Status</span>
                                    </button>
                                </div>

                                <div class="ab-table" role="table" aria-label="Daftar artikel dan berita">
                                    <div class="ab-rows" id="abRows">
                                        @foreach ($items as $idx => $it)
                                            <div class="ab-row" data-row role="row">
                                                <div class="ab-cell ab-aksi">
                                                    <button type="button" class="ly-del" data-action="delete" aria-label="Hapus artikel dan berita" title="Hapus artikel dan berita">{!! $trashSvg !!}</button>
                                                </div>
                                                <div class="ab-cell ly-urutan ab-urutan">
                                                    <button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan">{!! $chevDown !!}</button>
                                                    <span class="ly-order-num">{{ $idx + 1 }}</span>
                                                    <button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan">{!! $chevUp !!}</button>
                                                </div>
                                                <div class="ab-cell ab-kategori-label" role="cell">Kategori</div>
                                                <div class="ab-cell ab-label">
                                                    <select class="ly-select ab-select{{ $it['slug'] === '' ? ' is-placeholder' : '' }}" name="items[{{ $idx }}][slug]" aria-label="Kategori artikel atau berita">
                                                        <option value="">Pilih artikel atau berita yang ingin ditampilkan</option>
                                                        @foreach ($catalog as $art)
                                                            <option value="{{ $art['slug'] }}" @selected($it['slug'] === $art['slug'])>{{ $art['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="ly-select-chevron">{!! $chevDown !!}</span>
                                                    <input type="hidden" class="ab-created" name="items[{{ $idx }}][created_at]" value="{{ $it['created_at'] }}">
                                                    <input type="hidden" class="ab-updated" name="items[{{ $idx }}][updated_at]" value="{{ $it['updated_at'] }}">
                                                    <input type="hidden" class="ab-item-status" name="items[{{ $idx }}][status]" value="{{ $it['status'] }}">
                                                </div>
                                                <div class="ab-cell ab-status-cell"><span class="ly-badge">Published</span></div>
                                                <div class="ab-cell ab-meta">
                                                    <small class="ab-created-text">Dibuat: {{ date('d/m/Y H:i', strtotime($it['created_at'])) }}</small>
                                                    <small class="ab-updated-text">Diperbarui: {{ date('d/m/Y H:i', strtotime($it['updated_at'])) }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <p class="ly-noresult" id="abNoResult" hidden>Tidak ada artikel dan berita yang cocok.</p>

                                <div class="ly-pagination" id="abPagination">
                                    <div class="ly-pager-btns" id="abPagerBtns"></div>
                                    <p class="ly-pager-info" id="abPagerInfo"></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="abCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card artikel-preview-card" aria-labelledby="abPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="abPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="abPreviewStage">
                    <div class="hb-preview-viewport" id="abPreviewViewport">
                        <div class="hb-preview-canvas ab-preview-canvas" id="abPreviewCanvas">
                            <div class="abp-head">
                                <div class="abp-title" id="abPreviewTitle"></div>
                                <p class="abp-desc" id="abPreviewDesc"></p>
                            </div>
                            <div class="abp-cards" id="abPreviewCards"></div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Beranda</span>
                    <span>Bagian Artikel &amp; Berita</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="abCatalogData">{!! json_encode($catalog, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
