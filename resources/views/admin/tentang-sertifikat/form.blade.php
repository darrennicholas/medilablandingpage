@extends('admin.layout')

@section('title', $isEdit ? 'Edit Sertifikat' : 'Tambah Sertifikat')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.sertifikat') }}">Sertifikat</a>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-sertifikat.js'])
@endpush

@section('content')
    @php
        $sectionTitleValue = \App\Http\Controllers\Admin\TentangSertifikatController::cleanHtml((string) ($section->title ?? \App\Http\Controllers\Admin\TentangSertifikatController::DEFAULTS['title']));
        $sectionSubtitleVal = (string) ($section->subtitle ?? \App\Http\Controllers\Admin\TentangSertifikatController::DEFAULTS['subtitle']);
    @endphp

    <div class="hb-page tentang-sertifikat-cms-page" id="srItemPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Sertifikat</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-back-link" href="{{ route('admin.tentang.sertifikat') }}">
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
            <form class="hb-panel sr-form-panel" id="srItemForm" method="POST" action="{{ $isEdit ? route('admin.tentang.sertifikat.update', $sertifikat) : route('admin.tentang.sertifikat.store') }}" enctype="multipart/form-data" novalidate data-existing-image="{{ $imageUrl }}">
                @csrf

                <div class="sr-image-block">
                    <span class="sr-field-title">Gambar</span>
                    <div class="sr-drop{{ $imageUrl ? ' is-filled' : '' }}" id="srDrop">
                        <input class="sr-file" type="file" id="srImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar sertifikat">
                        <label class="sr-drop-empty" for="srImage">
                            <span class="sr-drop-text">Tambahkan gambar sertifikat.</span>
                            <span class="hb-drop-btn">+ Unggah Gambar</span>
                        </label>
                        <div class="sr-drop-filled">
                            <img id="srDropImg" @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Pratinjau gambar sertifikat">
                            <div class="sr-drop-side">
                                <label class="hb-drop-btn" for="srImage">Ganti Gambar</label>
                            </div>
                        </div>
                    </div>
                    <p class="hb-error" id="srImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                </div>

                <div class="sr-fields-row">
                    <label class="hb-field">
                        <span>Nama Sertifikat</span>
                        <input type="text" id="srName" name="name" value="{{ old('name', $sertifikat->name) }}" placeholder="Masukkan nama sertifikat" maxlength="180" required>
                        @error('name')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>
                    <label class="hb-field">
                        <span>Urutan</span>
                        <input type="number" id="srSort" name="sort" value="{{ old('sort', $sertifikat->sort ?? 1) }}" min="1" max="999" step="1" placeholder="1">
                        @error('sort')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>
                </div>

                <div class="hb-form-foot sr-foot">
                    <a class="hb-btn hb-btn-soft" href="{{ route('admin.tentang.sertifikat') }}">Batal</a>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card sr-preview-card" aria-labelledby="srPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="srPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="srPreviewStage">
                    <div class="hb-preview-viewport" id="srPreviewViewport">
                        <div class="hb-preview-canvas sr-preview-canvas" id="srPreviewCanvas">
                            <div class="srp-wrap">
                                <p class="srp-label">SERTIFIKASI KLINIK</p>
                                <div class="srp-head">
                                    <div class="srp-title" id="srPreviewTitle"></div>
                                    <p class="srp-desc" id="srPreviewDesc"></p>
                                </div>
                                <div class="srp-cards" id="srPreviewCards"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Tentang</span>
                    <span>Bagian Sertifikasi Klinik</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="srSectionData">{!! json_encode(['title' => $sectionTitleValue, 'subtitle' => $sectionSubtitleVal], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
