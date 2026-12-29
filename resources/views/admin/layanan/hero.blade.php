@extends('admin.layout')

@section('title', 'Hero Banner')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.layanan.index') }}">Layanan</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Hero Banner</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/layanan-hero.js'])
@endpush

@section('content')
    @php
        $toolbar = '<div class="hb-toolbar" role="toolbar" aria-label="Format judul">'
            . '<button type="button" class="hb-tool" data-lh-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>'
            . '<button type="button" class="hb-tool" data-lh-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>'
            . '<button type="button" class="hb-tool" data-lh-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>'
            . '<button type="button" class="hb-tool" data-lh-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>'
            . '<button type="button" class="hb-tool" data-lh-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>'
            . '<button type="button" class="hb-tool" data-lh-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>'
            . '</div>';
    @endphp

    <div class="hb-page layanan-cms-page layanan-hero-page" id="lhPage" data-next-row="{{ count($rows) }}" data-existing-image="{{ $imageUrl }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">LAYANAN</p>
                <h1 class="hb-title">Hero Banner</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/layanan') }}" target="_blank" rel="noopener">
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

        <div class="hb-layout lh-layout">
            <form class="lh-form" id="lhForm" method="POST" action="{{ route('admin.layanan.hero.save') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <section class="hb-panel lh-panel lh-image-section">
                    <h2 class="hb-section-title">Gambar</h2>
                    <div class="lc-drop lh-drop{{ $imageUrl ? ' is-filled' : '' }}" id="lhDrop">
                        <input class="lc-file" type="file" id="lhImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar hero banner">
                        <label class="lc-drop-empty" for="lhImage">
                            <span class="lc-drop-text">Tambahkan gambar.</span>
                            <span class="hb-drop-btn">+ Unggah Gambar</span>
                        </label>
                        <div class="lc-drop-filled">
                            <img id="lhDropImg" @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Pratinjau gambar hero banner">
                            <label class="hb-drop-btn" for="lhImage">Ganti Gambar</label>
                        </div>
                    </div>
                    <p class="hb-error" id="lhImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                </section>

                <div class="hb-row lh-two">
                    <section class="hb-panel lh-panel lh-title-card">
                        <h2 class="hb-section-title">Judul</h2>
                        <div class="hb-editor">
                            {!! $toolbar !!}
                            <div class="hb-editor-area" id="lhTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Hero Banner" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                        </div>
                        <input type="hidden" name="title" id="lhTitleInput" value="{{ $titleValue }}">
                        @error('title')<p class="hb-error">{{ $message }}</p>@enderror
                    </section>
                    <section class="hb-panel lh-panel lh-sub-card">
                        <h2 class="hb-section-title">Subjudul</h2>
                        <textarea class="hb-textarea lh-subtitle" id="lhSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                        @error('subtitle')<p class="hb-error">{{ $message }}</p>@enderror
                    </section>
                </div>

                <section class="hb-panel lh-panel lh-list-section">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title">Layanan</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="lhAddRow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah Layanan</span>
                        </button>
                    </div>
                    <div class="ly-toolbar lh-toolbar">
                        <label class="ly-search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                            <input type="search" id="lhSearch" placeholder="Cari nama layanan" aria-label="Cari nama layanan" autocomplete="off">
                        </label>
                        <button type="button" class="ly-status-btn" id="lhStatusBtn" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                            <span>Status</span>
                        </button>
                    </div>
                    <div class="lh-table" id="lhTable">
                        <div class="lh-rows" id="lhRows">
                            @foreach ($rows as $i => $row)
                                @include('admin.layanan._hero-row', ['i' => $i, 'row' => $row, 'options' => $options])
                            @endforeach
                        </div>
                    </div>
                    <p class="ly-noresult" id="lhNoResult" hidden>Tidak ada layanan yang cocok.</p>
                    <p class="lc-empty-inline" id="lhEmpty" @if (count($rows) > 0) hidden @endif>Belum ada layanan.</p>
                    <div class="ly-pagination">
                        <div class="ly-pager-btns" id="lhPagerBtns"></div>
                        <p class="ly-pager-info" id="lhPagerInfo"></p>
                    </div>
                </section>

                <div class="hb-panel lh-panel lh-foot-panel">
                    <div class="hb-form-foot lh-foot">
                        <button type="button" class="hb-btn hb-btn-soft" id="lhCancel">Batal</button>
                        <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                        <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                    </div>
                </div>
            </form>

            <aside class="hb-preview-card lh-preview-card" aria-labelledby="lhPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="lhPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="lhPreviewStage">
                    <div class="hb-preview-viewport" id="lhPreviewViewport">
                        <div class="hb-preview-canvas lh-preview-canvas" id="lhPreviewCanvas">
                            <div class="lhp-frame" id="lhPreviewFrame">
                                <img id="lhPreviewImg" alt="">
                                <span class="lhp-shade" aria-hidden="true"></span>
                                <div class="lhp-copy">
                                    <div class="lhp-title" id="lhPreviewTitle"></div>
                                    <p class="lhp-sub" id="lhPreviewSub"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Layanan</span>
                    <span>Bagian Hero Banner</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="lhOptionsData">{!! json_encode($options, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
    <script type="application/json" id="lhRowData">{!! json_encode(\App\Http\Controllers\Admin\LayananHeroController::optionData(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
