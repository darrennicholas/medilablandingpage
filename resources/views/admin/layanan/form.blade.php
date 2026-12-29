@extends('admin.layout')

@section('title', 'Manajemen Layanan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.layanan.index') }}">Layanan</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Manajemen Layanan</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/layanan-cms.js'])
@endpush

@section('content')
    @php
        $toolbar = '<div class="hb-toolbar" role="toolbar" aria-label="Format judul">'
            . '<button type="button" class="hb-tool" data-lc-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>'
            . '<button type="button" class="hb-tool" data-lc-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>'
            . '<button type="button" class="hb-tool" data-lc-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>'
            . '<button type="button" class="hb-tool" data-lc-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>'
            . '<button type="button" class="hb-tool" data-lc-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>'
            . '<button type="button" class="hb-tool" data-lc-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>'
            . '</div>';
        $supportImgUrls = [];
        foreach ($support['images'] as $si => $sp) {
            $supportImgUrls[$si] = \App\Http\Controllers\Admin\LayananCmsController::imageUrl($sp);
        }
    @endphp

    <div class="hb-page layanan-cms-page lc-form-page" id="lcItemPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">LAYANAN</p>
                <h1 class="hb-title">Manajemen Daftar Layanan</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-back-link" href="{{ route('admin.layanan.index') }}">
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

        <div class="hb-layout lc-layout">
            <form class="lc-form" id="lcForm" method="POST" action="{{ $isEdit ? route('admin.layanan.update', $layanan) : route('admin.layanan.store') }}" enctype="multipart/form-data" novalidate
                  data-existing-image="{{ $imageUrl }}"
                  data-next-jenis="{{ count($jenisRows) }}"
                  data-next-doctor="{{ count($doctorRows) }}"
                  data-next-faq="{{ count($faqRows) }}"
                  data-next-support-card="{{ count($support['cards']) }}">
                @csrf

                {{-- ================= LOKASI LAYANAN ================= --}}
                <section class="hb-panel lc-top-panel">
                    <label class="lc-field-label" for="lcLocControl">Lokasi Layanan</label>
                    <div class="lc-multi" id="lcLocBox">
                        <div class="lc-multi-control" id="lcLocControl" tabindex="0" role="button" aria-haspopup="listbox" aria-expanded="false">
                            <span class="lc-multi-text" id="lcLocText">Pilih lokasi yang menyediakan layanan</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        <div class="lc-multi-menu" id="lcLocMenu" role="listbox" aria-multiselectable="true" hidden>
                            @foreach (\App\Http\Controllers\Admin\LayananCmsController::LOCATIONS as $loc)
                                <label class="lc-multi-opt">
                                    <input type="checkbox" name="locations[]" value="{{ $loc }}" @checked(in_array($loc, $locationsSelected, true))>
                                    <span>{{ $loc }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <p class="hb-error" id="lcLocationError" @if (! $errors->has('locations')) hidden @endif>{{ $errors->first('locations') }}</p>
                </section>

                {{-- ================= HERO BANNER ================= --}}
                <section class="hb-panel lc-card">
                    <h2 class="hb-section-title lc-card-title">Hero Banner</h2>
                    <div class="lc-form-block">
                        <span class="lc-field-label">Gambar</span>
                        <div class="lc-drop{{ $imageUrl ? ' is-filled' : '' }}" id="lcDrop">
                            <input class="lc-file" type="file" id="lcImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar hero layanan">
                            <label class="lc-drop-empty" for="lcImage">
                                <span class="lc-drop-text">Tambahkan gambar</span>
                                <span class="hb-drop-btn">+ Unggah Gambar</span>
                            </label>
                            <div class="lc-drop-filled">
                                <img id="lcDropImg" @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Pratinjau gambar layanan">
                                <label class="hb-drop-btn" for="lcImage">Ganti Gambar</label>
                            </div>
                        </div>
                        <p class="hb-error" id="lcImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                    </div>
                    <div class="lc-field-grid-2">
                        <label class="hb-field">
                            <span>Nama Layanan</span>
                            <input type="text" id="lcName" name="name" value="{{ old('name', $layanan->name) }}" placeholder="Masukkan nama layanan" maxlength="160" required>
                            @error('name')<small class="hb-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="hb-field">
                            <span>Deskripsi Singkat (Kartu Layanan)</span>
                            <textarea class="hb-textarea lc-textarea-sm" id="lcDesc" name="description" rows="3" placeholder="Masukkan deskripsi layanan" maxlength="1200">{{ old('description', $layanan->description) }}</textarea>
                            @error('description')<small class="hb-error">{{ $message }}</small>@enderror
                        </label>
                    </div>
                    <label class="hb-field lc-tags-field">
                        <span>Tag / Label Layanan</span>
                        <input type="text" id="lcTags" name="tags" value="{{ old('tags', $tagsValue) }}" placeholder="Contoh: On-Site, Walk-In, 4 Layanan, 3 Tenaga Medis" maxlength="255">
                        <small class="lc-help">Pisahkan tiap tag dengan koma.</small>
                        @error('tags')<small class="hb-error">{{ $message }}</small>@enderror
                    </label>
                    @include('admin.layanan._footer')
                </section>

                {{-- ================= JENIS LAYANAN ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">Jenis Layanan</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="lcAddJenis">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah Jenis Layanan</span>
                        </button>
                    </div>
                    <div class="hb-row lc-sec-row">
                        <div class="lc-section-block">
                            <h3 class="lc-sub-title">Judul</h3>
                            <div class="hb-editor">
                                {!! $toolbar !!}
                                <div class="hb-editor-area" id="lcJenisTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Jenis Layanan" data-placeholder="Masukkan judul">{!! $titleJenisValue !!}</div>
                            </div>
                            <input type="hidden" name="jenis_title" id="lcJenisTitleInput" value="{{ $titleJenisValue }}">
                        </div>
                        <div class="lc-section-block">
                            <h3 class="lc-sub-title">Subjudul</h3>
                            <textarea class="hb-textarea" id="lcJenisSubtitle" name="jenis_subtitle" rows="4" placeholder="Masukkan subjudul">{{ old('jenis_subtitle', $layanan->jenis_subtitle) }}</textarea>
                        </div>
                    </div>
                    <div class="lc-repeat-list" id="lcJenisList">
                        @foreach ($jenisRows as $i => $row)
                            @include('admin.layanan._jenis-item', ['i' => $i, 'row' => $row])
                        @endforeach
                    </div>
                    <p class="lc-empty-inline" id="lcJenisEmpty" @if (count($jenisRows) > 0) hidden @endif>Belum ada jenis layanan.</p>
                    @include('admin.layanan._footer')
                </section>

                {{-- ================= INFORMASI PENDUKUNG ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">Informasi Pendukung</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="lcAddSupportCard">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah Jenis Layanan</span>
                        </button>
                    </div>
                    <div class="hb-row lc-sec-row">
                        <div class="lc-section-block">
                            <h3 class="lc-sub-title">Judul</h3>
                            <div class="hb-editor">
                                {!! $toolbar !!}
                                <div class="hb-editor-area" id="lcSupportTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Informasi Pendukung" data-placeholder="Masukkan judul">{!! $titleSupportValue !!}</div>
                            </div>
                            <input type="hidden" name="support_title" id="lcSupportTitleInput" value="{{ $titleSupportValue }}">
                        </div>
                        <div class="lc-section-block">
                            <h3 class="lc-sub-title">Subjudul</h3>
                            <textarea class="hb-textarea" id="lcSupportSubtitle" name="support_subtitle" rows="4" placeholder="Masukkan subjudul">{{ old('support_subtitle', $layanan->support_subtitle) }}</textarea>
                        </div>
                    </div>
                    <div class="lc-form-block">
                        <h3 class="lc-sub-title">Gambar</h3>
                        <p class="lc-help">Unggah gambar dengan format yang didukung untuk menampilkan visual yang ingin Anda gunakan (JPG, PNG, maksimal 5 MB).</p>
                        <div class="lc-support-images">
                            @for ($i = 0; $i < 3; $i++)
                                @php $sImg = $supportImgUrls[$i] ?? null; @endphp
                                <div class="lc-support-img-card{{ $sImg ? ' is-filled' : '' }}" data-lc-support-slot="{{ $i }}">
                                    <input type="hidden" name="support[images][{{ $i }}]" value="{{ $support['images'][$i] ?? '' }}">
                                    <input class="lc-file" type="file" id="lcSupportImage{{ $i }}" name="support_image_files[{{ $i }}]" accept="image/jpeg,image/png,image/webp">
                                    <label class="lc-support-preview" for="lcSupportImage{{ $i }}">
                                        <span class="lc-support-plus" @if ($sImg) hidden @endif aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                            <em>Belum ada gambar</em>
                                        </span>
                                        <img class="lc-support-img" @if ($sImg) src="{{ $sImg }}" @endif alt="Gambar {{ $i + 1 }}" @if (! $sImg) hidden @endif>
                                    </label>
                                    <div class="lc-support-foot">
                                        <span class="lc-support-cap">Gambar {{ $i + 1 }}</span>
                                        <button type="button" class="hb-drop-btn lc-support-btn">{{ $sImg ? 'Ganti Gambar' : 'Unggah Gambar' }}</button>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                    <div class="lc-repeat-list lc-support-cards" id="lcSupportCards">
                        @foreach ($support['cards'] as $i => $card)
                            @include('admin.layanan._support-card', ['i' => $i, 'card' => $card])
                        @endforeach
                    </div>
                    @include('admin.layanan._footer')
                </section>

                {{-- ================= DOKTER ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">Dokter</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="lcAddDoctor">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah Dokter</span>
                        </button>
                    </div>
                    <div class="ly-toolbar lc-doctor-toolbar">
                        <label class="ly-search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                            <input type="search" id="lcDoctorSearch" placeholder="Cari nama dokter" aria-label="Cari nama dokter" autocomplete="off">
                        </label>
                        <button type="button" class="ly-status-btn" id="lcDoctorStatusBtn" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                            <span>Status</span>
                        </button>
                    </div>
                    <div class="lc-doctor-table" id="lcDoctorTable">
                        <div class="lc-doctor-thead">
                            <span>Dokter</span>
                            <span>Status</span>
                            <span>Tanggal</span>
                            <span></span>
                        </div>
                        <div class="lc-doctor-rows" id="lcDoctorRows">
                            @foreach ($doctorRows as $i => $doc)
                                @include('admin.layanan._doctor-row', ['i' => $i, 'doc' => $doc])
                            @endforeach
                        </div>
                    </div>
                    <p class="ly-noresult" id="lcDoctorNoResult" hidden>Tidak ada dokter yang cocok.</p>
                    <p class="lc-empty-inline" id="lcDoctorEmpty" @if (count($doctorRows) > 0) hidden @endif>Belum ada dokter.</p>
                    @include('admin.layanan._footer')
                </section>

                {{-- ================= FAQ ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">FAQ</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="lcAddFaq">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah FAQ</span>
                        </button>
                    </div>
                    <div class="lc-repeat-list lc-faq-list" id="lcFaqList">
                        @foreach ($faqRows as $i => $faq)
                            @include('admin.layanan._faq-item', ['i' => $i, 'faq' => $faq])
                        @endforeach
                    </div>
                    <p class="lc-empty-inline" id="lcFaqEmpty" @if (count($faqRows) > 0) hidden @endif>Belum ada FAQ.</p>
                    @include('admin.layanan._footer')
                </section>
            </form>

            <aside class="hb-preview-card lc-preview-card" aria-labelledby="lcPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="lcPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="lcPreviewStage">
                    <div class="hb-preview-viewport" id="lcPreviewViewport">
                        <div class="hb-preview-canvas lc-preview-canvas" id="lcPreviewCanvas">
                            <div class="lcp-wrap">
                                <article class="lcp-card" id="lcPreviewCard">
                                    <img class="lcp-img" id="lcPreviewImg" alt="">
                                    <span class="lcp-fade" aria-hidden="true"></span>
                                    <span class="lcp-tags" id="lcPreviewTags"></span>
                                    <span class="lcp-body">
                                        <span class="lcp-title" id="lcPreviewName"></span>
                                        <span class="lcp-desc" id="lcPreviewDesc"></span>
                                    </span>
                                    <span class="lcp-btn" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                    </span>
                                </article>
                                <p class="lcp-hint">Preview kartu layanan di halaman /layanan</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Layanan</span>
                    <span>Kartu Daftar Layanan</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="lcDoctorCatalog">{!! json_encode(array_values($doctorCatalog), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
    <script type="application/json" id="lcFallbackImage">{!! json_encode(asset('images/layanan/hemodialisa.webp')) !!}</script>
@endsection
