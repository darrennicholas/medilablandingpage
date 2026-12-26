@extends('admin.layout')

@section('title', $isEdit ? 'Edit Mitra' : 'Tambah Mitra')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.mitra') }}">Mitra</a>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-mitra.js'])
@endpush

@section('content')
    @php
        $sectionTitleValue = \App\Http\Controllers\Admin\TentangMitraController::cleanHtml((string) ($section->title ?? \App\Http\Controllers\Admin\TentangMitraController::DEFAULTS['title']));
        $sectionSubtitleVal = (string) ($section->subtitle ?? \App\Http\Controllers\Admin\TentangMitraController::DEFAULTS['subtitle']);
    @endphp

    <div class="hb-page tentang-mitra-cms-page" id="tmItemPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Mitra</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-back-link" href="{{ route('admin.tentang.mitra') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                <span>Kembali ke Daftar</span>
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
            <form class="hb-panel tm-form-panel" id="tmItemForm" method="POST" action="{{ $isEdit ? route('admin.tentang.mitra.update', $mitra) : route('admin.tentang.mitra.store') }}" enctype="multipart/form-data" novalidate data-existing-logo="{{ $logoUrl }}">
                @csrf

                <div class="tm-form-grid">
                    <div class="tm-logo-block">
                        <span class="tm-field-title">Logo</span>
                        <div class="tm-logo-drop{{ $logoUrl ? ' is-filled' : '' }}" id="tmDrop">
                            <input class="tm-file" type="file" id="tmLogo" name="logo" accept="image/jpeg,image/png,image/webp" aria-label="Unggah logo mitra">
                            <label class="tm-drop-empty" for="tmLogo">
                                <span class="tm-drop-text">Tambahkan logo mitra.</span>
                                <span class="hb-drop-btn">+ Unggah Gambar</span>
                            </label>
                            <div class="tm-drop-filled">
                                <img id="tmDropImg" src="{{ $logoUrl }}" alt="Pratinjau logo mitra">
                                <div class="tm-drop-side">
                                    <label class="hb-drop-btn" for="tmLogo">Ganti Gambar</label>
                                    <button type="button" class="hb-drop-remove" id="tmRemoveLogo">Hapus</button>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="remove_logo" id="tmRemoveFlag" value="0">
                        <p class="hb-error" id="tmLogoError" @if (! $errors->has('logo')) hidden @endif>{{ $errors->first('logo') }}</p>
                    </div>

                    <div class="tm-fields">
                        <label class="hb-field">
                            <span>Nama Mitra</span>
                            <input type="text" id="tmName" name="name" value="{{ old('name', $mitra->name) }}" placeholder="Masukkan nama mitra" maxlength="150" required>
                            @error('name')
                                <small class="hb-error">{{ $message }}</small>
                            @enderror
                        </label>
                        <label class="hb-field">
                            <span>Tautan Website Mitra</span>
                            <input type="text" id="tmWebsite" name="website" value="{{ old('website', $mitra->website) }}" placeholder="Masukkan tautan website perusahaan mitra" maxlength="255">
                            @error('website')
                                <small class="hb-error">{{ $message }}</small>
                            @enderror
                        </label>
                        <label class="hb-field">
                            <span>Urutan</span>
                            <input type="number" id="tmSort" name="sort" value="{{ old('sort', $mitra->sort ?? 1) }}" min="1" max="999" step="1" placeholder="1">
                            @error('sort')
                                <small class="hb-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </div>

                <div class="hb-form-foot tm-foot">
                    <a class="hb-btn hb-btn-soft" href="{{ route('admin.tentang.mitra') }}">Batal</a>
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

    <script type="application/json" id="tmSectionData">{!! json_encode(['title' => $sectionTitleValue, 'subtitle' => $sectionSubtitleVal], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
