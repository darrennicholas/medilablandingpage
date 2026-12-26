@extends('admin.layout')

@section('title', $isEdit ? 'Edit Paket Promo' : 'Tambah Paket Promo')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hero-banner') }}">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.paket-promo') }}">Paket Promo</a>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/paket-promo.js'])
@endpush

@section('content')
    @php
        $titleVal = old('title', $isEdit ? $promo->title : '');
        $locationVal = old('location', $isEdit ? $promo->location : '');
        $normalVal = old('normal_price', $isEdit && $promo->normal_price !== null ? number_format((int) $promo->normal_price, 0, ',', '.') : '');
        $promoVal = old('promo_price', $isEdit && $promo->promo_price !== null ? number_format((int) $promo->promo_price, 0, ',', '.') : '');
        $startVal = old('start_date', $isEdit && $promo->start_date ? $promo->start_date->format('d/m/y') : '');
        $endVal = old('end_date', $isEdit && $promo->end_date ? $promo->end_date->format('d/m/y') : '');
        $descVal = old('description', $isEdit ? $promo->description : '');
        $sortVal = old('sort', $isEdit ? $promo->sort : ($promo->sort ?? 1));
        $existingImageUrl = $isEdit ? \App\Http\Controllers\Admin\PaketPromoController::imageUrl($promo->image) : null;
        $sectionTitleValue = \App\Http\Controllers\Admin\PaketPromoController::cleanHtml((string) ($section->title ?? \App\Http\Controllers\Admin\PaketPromoController::DEFAULTS['title']));
        $sectionSubtitleVal = (string) ($section->subtitle ?? \App\Http\Controllers\Admin\PaketPromoController::DEFAULTS['subtitle']);
    @endphp

    <div class="hb-page paket-promo-cms-page" id="ppItemPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">BERANDA</p>
                <h1 class="hb-title">Paket Promo</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-back-link" href="{{ route('admin.paket-promo') }}">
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
            <form class="hb-panel pp-form-panel" id="ppItemForm" method="POST" action="{{ $isEdit ? route('admin.paket-promo.update', $promo) : route('admin.paket-promo.store') }}" enctype="multipart/form-data" novalidate data-existing-image="{{ $existingImageUrl }}" data-baked="{{ $isEdit && \App\Http\Controllers\Admin\PaketPromoController::isBaked((string) $promo->image) ? '1' : '0' }}">
                @csrf

                <div class="pp-upload-block">
                    <h2 class="hb-section-title">Gambar</h2>
                    <div class="pp-drop{{ $existingImageUrl ? ' is-filled' : '' }}" id="ppDrop">
                        <input class="pp-file" type="file" id="ppImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar promo">
                        <label class="pp-drop-empty" for="ppImage">
                            <span class="pp-drop-title">Tambahkan gambar</span>
                            <span class="hb-drop-btn">+ Unggah Gambar</span>
                            <span class="pp-drop-hint">JPG, PNG, atau WEBP. Maksimal 5 MB.</span>
                        </label>
                        <div class="pp-drop-filled">
                            <img id="ppDropImg" src="{{ $existingImageUrl }}" alt="Pratinjau gambar promo">
                            <div class="pp-drop-side">
                                <label class="hb-drop-btn" for="ppImage">Ganti Gambar</label>
                                <button type="button" class="hb-drop-remove" id="ppRemoveImage">Hapus Gambar</button>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="remove_image" id="ppRemoveFlag" value="0">
                    <p class="hb-error" id="ppImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                </div>

                <div class="pp-fields">
                    <label class="hb-field">
                        <span>Judul</span>
                        <input type="text" name="title" id="ppTitle" value="{{ $titleVal }}" placeholder="Masukkan nama promo" maxlength="150" required>
                        @error('title')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="hb-field">
                        <span>Lokasi</span>
                        <input type="text" name="location" id="ppLocation" value="{{ $locationVal }}" placeholder="Masukkan lokasi berlakunya promo" maxlength="150">
                        @error('location')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="hb-field">
                        <span>Harga Normal</span>
                        <span class="pp-input-wrap">
                            <span class="pp-prefix" aria-hidden="true">Rp</span>
                            <input type="text" name="normal_price" id="ppNormalPrice" value="{{ $normalVal }}" placeholder="" inputmode="numeric" autocomplete="off">
                        </span>
                        @error('normal_price')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="hb-field">
                        <span>Harga Promo</span>
                        <span class="pp-input-wrap">
                            <span class="pp-prefix" aria-hidden="true">Rp</span>
                            <input type="text" name="promo_price" id="ppPromoPrice" value="{{ $promoVal }}" placeholder="" inputmode="numeric" autocomplete="off">
                        </span>
                        @error('promo_price')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="hb-field">
                        <span>Tanggal Mulai Promo</span>
                        <span class="pp-input-wrap">
                            <input type="text" name="start_date" id="ppStartDate" class="pp-date-input" value="{{ $startVal }}" placeholder="DD/MM/YY" maxlength="8" inputmode="numeric" autocomplete="off">
                            <svg class="pp-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M3.5 9.5h17M8 3.5v3M16 3.5v3"/></svg>
                        </span>
                        @error('start_date')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="hb-field">
                        <span>Tanggal Berakhir Promo</span>
                        <span class="pp-input-wrap">
                            <input type="text" name="end_date" id="ppEndDate" class="pp-date-input" value="{{ $endVal }}" placeholder="DD/MM/YY" maxlength="8" inputmode="numeric" autocomplete="off">
                            <svg class="pp-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M3.5 9.5h17M8 3.5v3M16 3.5v3"/></svg>
                        </span>
                        @error('end_date')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="hb-field pp-field-desc">
                        <span>Deskripsi</span>
                        <textarea name="description" id="ppDescription" class="pp-textarea" rows="2" placeholder="Masukkan informasi pendukung promo" maxlength="2000">{{ $descVal }}</textarea>
                        @error('description')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="hb-field">
                        <span>Urutan</span>
                        <input type="number" name="sort" id="ppSort" class="pp-sort-input" value="{{ $sortVal }}" min="1" max="999" step="1" placeholder="1" inputmode="numeric">
                        @error('sort')
                            <small class="hb-error">{{ $message }}</small>
                        @enderror
                    </label>
                </div>

                <div class="hb-form-foot">
                    <a class="hb-btn hb-btn-soft" href="{{ route('admin.paket-promo') }}">Batal</a>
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

    <script type="application/json" id="ppSectionData">{!! json_encode(['title' => $sectionTitleValue, 'subtitle' => $sectionSubtitleVal], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
