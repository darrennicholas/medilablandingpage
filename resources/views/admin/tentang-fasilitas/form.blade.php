@extends('admin.layout')

@section('title', $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.fasilitas') }}">Fasilitas</a>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-fasilitas.js'])
@endpush

@section('content')
    @php
        $sectionLabel = (string) ($section->label ?? \App\Http\Controllers\Admin\TentangFasilitasController::DEFAULTS['label']);
        $sectionTitleValue = \App\Http\Controllers\Admin\TentangFasilitasController::cleanHtml((string) ($section->title ?? \App\Http\Controllers\Admin\TentangFasilitasController::DEFAULTS['title']));
        $sectionDesc = (string) ($section->description ?? \App\Http\Controllers\Admin\TentangFasilitasController::DEFAULTS['description']);
    @endphp

    <div class="hb-page tentang-fasilitas-cms-page" id="tfItemPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Fasilitas</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-back-link" href="{{ route('admin.tentang.fasilitas') }}">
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
            <form class="hb-panel tf-form-panel" id="tfItemForm" method="POST" action="{{ $isEdit ? route('admin.tentang.fasilitas.update', $fasilitas) : route('admin.tentang.fasilitas.store') }}" enctype="multipart/form-data" novalidate data-existing-image="{{ $imageUrl }}">
                @csrf

                <div class="tf-form-grid">
                    <div class="tf-image-block">
                        <span class="tf-field-title">Gambar</span>
                        <div class="tf-drop{{ $imageUrl ? ' is-filled' : '' }}" id="tfDrop">
                            <input class="tf-file" type="file" id="tfImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar fasilitas">
                            <label class="tf-drop-empty" for="tfImage">
                                <span class="tf-drop-text">Tambahkan gambar fasilitas.</span>
                                <span class="hb-drop-btn">+ Unggah Gambar</span>
                            </label>
                            <div class="tf-drop-filled">
                                <img id="tfDropImg" @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Pratinjau gambar fasilitas">
                                <div class="tf-drop-side">
                                    <label class="hb-drop-btn" for="tfImage">Ganti Gambar</label>
                                </div>
                            </div>
                        </div>
                        <p class="tf-field-help">Format JPG, PNG, atau WEBP. Maksimal 5 MB. Gambar tampil di panel foto saat tab fasilitas dipilih.</p>
                        <p class="hb-error" id="tfImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                    </div>

                    <div class="tf-fields">
                        <label class="hb-field">
                            <span>Nama Fasilitas</span>
                            <input type="text" id="tfName" name="name" value="{{ old('name', $fasilitas->name) }}" placeholder="Masukkan nama fasilitas" maxlength="150" required>
                            @error('name')
                                <small class="hb-error">{{ $message }}</small>
                            @enderror
                        </label>
                        <label class="hb-field">
                            <span>Teks Alternatif Gambar</span>
                            <input type="text" id="tfAlt" name="alt" value="{{ old('alt', $fasilitas->alt) }}" placeholder="Contoh: Ruang pendaftaran pasien Klinik Utama Medialys" maxlength="255">
                            <small class="tf-field-help">Deskripsi singkat isi gambar untuk aksesibilitas.</small>
                            @error('alt')
                                <small class="hb-error">{{ $message }}</small>
                            @enderror
                        </label>
                        <label class="hb-field">
                            <span>Urutan</span>
                            <input type="number" id="tfSort" name="sort" value="{{ old('sort', $fasilitas->sort ?? 1) }}" min="1" max="999" step="1" placeholder="1">
                            @error('sort')
                                <small class="hb-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </div>

                <div class="hb-form-foot tf-foot">
                    <a class="hb-btn hb-btn-soft" href="{{ route('admin.tentang.fasilitas') }}">Batal</a>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card tf-preview-card" aria-labelledby="tfPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="tfPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="tfPreviewStage">
                    <div class="hb-preview-viewport" id="tfPreviewViewport">
                        <div class="hb-preview-canvas tf-preview-canvas" id="tfPreviewCanvas">
                            <div class="tfp-wrap">
                                <div class="tfp-head">
                                    <div class="tfp-heading">
                                        <p class="tfp-label" id="tfPreviewLabel"></p>
                                        <div class="tfp-title" id="tfPreviewTitle"></div>
                                    </div>
                                    <p class="tfp-desc" id="tfPreviewDesc"></p>
                                </div>
                                <div class="tfp-body">
                                    <div class="tfp-tabs" id="tfPreviewTabs" role="tablist" aria-label="Preview fasilitas"></div>
                                    <figure class="tfp-photo" id="tfPreviewPhoto">
                                        <img id="tfPreviewImg" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Tentang</span>
                    <span>Bagian Fasilitas Klinik</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="tfSectionData">{!! json_encode(['label' => $sectionLabel, 'title' => $sectionTitleValue, 'description' => $sectionDesc], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
