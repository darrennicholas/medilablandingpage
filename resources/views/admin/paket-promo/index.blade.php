@extends('admin.layout')

@section('title', 'Paket Promo')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hero-banner') }}">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Paket Promo</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/paket-promo.js'])
@endpush

@section('content')
    @php
        $editSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4.2L19 9.2 14.8 5 4 15.8V20Z"/><path d="m12.8 7 4.2 4.2"/></svg>';
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    @endphp

    <div class="hb-page paket-promo-cms-page" id="ppPage" data-reorder-url="{{ route('admin.paket-promo.reorder') }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">BERANDA</p>
                <h1 class="hb-title">Paket Promo</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/') }}#promo" target="_blank" rel="noopener">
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
            <form class="hb-panel" id="ppForm" method="POST" action="{{ route('admin.paket-promo.save') }}" novalidate>
                @csrf

                <div class="hb-sections">
                    <div class="hb-row">
                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul">
                                    <button type="button" class="hb-tool" data-pp-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-pp-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-pp-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-pp-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                                    <button type="button" class="hb-tool" data-pp-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                                    <button type="button" class="hb-tool" data-pp-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                                </div>
                                <div class="hb-editor-area" id="ppTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Paket Promo" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                            </div>
                            <input type="hidden" name="title" id="ppTitleInput" value="{{ $titleValue }}">
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Subjudul</h2>
                            <textarea class="hb-textarea ly-subtitle" id="ppSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            @error('subtitle')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>

                    <section class="hb-section pp-list-section">
                        <div class="hb-section-head hb-section-head-row">
                            <h2 class="hb-section-title">Paket Promo</h2>
                            <a class="hb-add-action" id="ppAdd" href="{{ route('admin.paket-promo.create') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Paket Promo</span>
                            </a>
                        </div>

                        <div class="ly-body">
                            <div class="ly-empty" id="ppEmpty" @if (count($promosData) > 0) hidden @endif>
                                <p class="ly-empty-title">Belum ada paket promo</p>
                                <p class="ly-empty-sub">Tambahkan paket promo.</p>
                            </div>

                            <div class="pp-table-wrap" id="ppTableWrap" @if (count($promosData) === 0) hidden @endif>
                                <div class="ly-toolbar pp-toolbar">
                                    <label class="ly-search">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                        <input type="search" id="ppSearch" placeholder="Cari nama label" aria-label="Cari nama label" autocomplete="off">
                                    </label>
                                    <button type="button" class="ly-status-btn" id="ppStatusBtn" aria-pressed="false">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                        <span>Status</span>
                                    </button>
                                </div>

                                <div class="pp-table" role="table" aria-label="Daftar paket promo">
                                    <div class="pp-rows" id="ppRows">
                                        @foreach ($promosData as $p)
                                            <div class="pp-row" data-row role="row" data-id="{{ $p['id'] }}" data-search="{{ strtolower($p['title'] . ' ' . $p['location']) }}" data-status="{{ $p['status'] }}">
                                                <div class="pp-cell pp-actions">
                                                    <a class="pp-icon-btn is-edit" href="{{ $p['edit_url'] }}" aria-label="Edit {{ $p['title'] }}" title="Edit">{!! $editSvg !!}</a>
                                                    <button type="button" class="pp-icon-btn is-delete" data-pp-delete="{{ $p['delete_url'] }}" data-title="{{ $p['title'] }}" aria-label="Hapus {{ $p['title'] }}" title="Hapus">{!! $trashSvg !!}</button>
                                                </div>
                                                <div class="pp-cell ly-urutan pp-order">
                                                    <button type="button" class="ly-move" data-pp-move="1" aria-label="Turunkan urutan {{ $p['title'] }}" title="Turunkan">{!! $chevDown !!}</button>
                                                    <span class="ly-order-num">{{ $loop->iteration }}</span>
                                                    <button type="button" class="ly-move" data-pp-move="-1" aria-label="Naikkan urutan {{ $p['title'] }}" title="Naikkan">{!! $chevUp !!}</button>
                                                </div>
                                                <div class="pp-cell pp-title" role="cell"><strong>{{ $p['title'] }}</strong></div>
                                                <div class="pp-cell pp-location" role="cell">{{ $p['location'] !== '' ? $p['location'] : '—' }}</div>
                                                <div class="pp-cell pp-price" role="cell">
                                                    <small><span>Harga normal:</span> {{ $p['normal_price_text'] }}</small>
                                                    <small><span>Harga promo:</span> <b>{{ $p['promo_price_text'] }}</b></small>
                                                </div>
                                                <div class="pp-cell pp-date" role="cell">
                                                    <small><span>Tgl mulai:</span> {{ $p['start_date_text'] }}</small>
                                                    <small><span>Tgl berakhir:</span> {{ $p['end_date_text'] }}</small>
                                                </div>
                                                <div class="pp-cell pp-status" role="cell"><span class="ly-badge{{ $p['status'] === 'published' ? '' : ' is-draft' }}">{{ $p['status_label'] }}</span></div>
                                                <div class="pp-cell pp-meta" role="cell">
                                                    <small>Dibuat: {{ $p['created_text'] }}</small>
                                                    <small>Diperbarui: {{ $p['updated_text'] }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <p class="ly-noresult" id="ppNoResult" hidden>Tidak ada paket promo yang cocok.</p>

                                <div class="ly-pagination" id="ppPagination">
                                    <div class="ly-pager-btns" id="ppPagerBtns"></div>
                                    <p class="ly-pager-info" id="ppPagerInfo"></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="ppCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card promo-preview-card" aria-labelledby="ppPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="ppPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="ppPreviewStage">
                    <div class="hb-preview-viewport" id="ppPreviewViewport">
                        <div class="hb-preview-canvas promo-preview-canvas" id="ppPreviewCanvas">
                            <div class="ppv-copy">
                                <p class="ppv-label">Paket Promo</p>
                                <div class="ppv-title" id="ppPreviewTitle"></div>
                                <p class="ppv-desc" id="ppPreviewDesc"></p>
                            </div>
                            <div class="ppv-cards" id="ppPreviewCards"></div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Beranda</span>
                    <span>Bagian Paket Promo</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="ppPromoData">{!! json_encode($promosData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
