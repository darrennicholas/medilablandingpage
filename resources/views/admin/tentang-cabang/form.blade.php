@extends('admin.layout')

@section('title', $isEdit ? 'Edit Cabang Klinik' : 'Tambah Cabang Klinik')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.cabang') }}">Cabang Klinik</a>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-cabang.js'])
@endpush

@section('content')
    @php
        $sectionTitleValue = \App\Http\Controllers\Admin\TentangCabangController::cleanHtml((string) ($section->title ?? \App\Http\Controllers\Admin\TentangCabangController::DEFAULTS['title']));
        $sectionSubtitleVal = (string) ($section->subtitle ?? \App\Http\Controllers\Admin\TentangCabangController::DEFAULTS['subtitle']);
    @endphp

    <div class="hb-page tentang-cabang-cms-page" id="cbItemPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Cabang Klinik</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-back-link" href="{{ route('admin.tentang.cabang') }}">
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
            <form class="hb-panel cb-form-panel" id="cbItemForm" method="POST" action="{{ $isEdit ? route('admin.tentang.cabang.update', $cabang) : route('admin.tentang.cabang.store') }}" enctype="multipart/form-data" novalidate data-existing-image="{{ $imageUrl }}">
                @csrf

                <div class="cb-image-block">
                    <span class="cb-field-title">Logo</span>
                    <div class="cb-drop{{ $imageUrl ? ' is-filled' : '' }}" id="cbDrop">
                        <input class="cb-file" type="file" id="cbImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar cabang klinik">
                        <label class="cb-drop-empty" for="cbImage">
                            <span class="cb-drop-text">Tambahkan gambar cabang klinik.</span>
                            <span class="hb-drop-btn">+ Unggah Gambar</span>
                        </label>
                        <div class="cb-drop-filled">
                            <img id="cbDropImg" @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Pratinjau gambar cabang klinik">
                            <div class="cb-drop-side">
                                <label class="hb-drop-btn" for="cbImage">Ganti Gambar</label>
                            </div>
                        </div>
                    </div>
                    <p class="hb-error" id="cbImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                </div>

                <div class="cb-fields-row">
                    <label class="hb-field">
                        <span>Nama Cabang Klinik</span>
                        <input type="text" id="cbName" name="name" value="{{ old('name', $cabang->name) }}" placeholder="Masukkan nama cabang klinik" maxlength="150" required>
                        @error('name')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>
                    <label class="hb-field">
                        <span>Tautan Lokasi Cabang Klinik</span>
                        <input type="text" id="cbLink" name="link" value="{{ old('link', $cabang->link) }}" placeholder="Masukkan tautan lokasi cabang klinik" maxlength="500">
                        @error('link')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>
                </div>

                <label class="hb-field cb-field-sort">
                    <span>Urutan</span>
                    <input type="number" id="cbSort" name="sort" value="{{ old('sort', $cabang->sort ?? 1) }}" min="1" max="999" step="1" placeholder="1">
                    @error('sort')
                        <small class="hb-error">{{ $message }}</small>
                    @enderror
                </label>

                <div class="hb-form-foot cb-foot">
                    <a class="hb-btn hb-btn-soft" href="{{ route('admin.tentang.cabang') }}">Batal</a>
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

    <script type="application/json" id="cbSectionData">{!! json_encode(['title' => $sectionTitleValue, 'subtitle' => $sectionSubtitleVal], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
