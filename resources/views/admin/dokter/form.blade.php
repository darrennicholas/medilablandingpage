@extends('admin.layout')

@section('title', 'Manajemen Dokter')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.dokter.index') }}">Dokter</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Manajemen Dokter</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/dokter-cms.js'])
@endpush

@section('content')
    <div class="hb-page layanan-cms-page dokter-cms-page dokter-manage-page" id="dkItemPage"
         data-existing-image="{{ $imageUrl }}"
         data-existing-hero-image="{{ $heroImageUrl }}"
         data-existing-hero-bg="{{ $heroBgValue }}"
         data-next-schedule="{{ count($scheduleRows) }}"
         data-next-testimonial="{{ count($testimonialRows) }}"
         data-next-recommendation="{{ count($recommendationRows) }}"
         data-next-faq="{{ count($faqRows) }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">DOKTER</p>
                <h1 class="hb-title">Manajemen Dokter</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-back-link" href="{{ route('admin.dokter.index') }}">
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
            <form class="lc-form" id="dkForm" method="POST" action="{{ $isEdit ? route('admin.dokter.update', $doctor) : route('admin.dokter.store') }}" enctype="multipart/form-data" novalidate>
                @csrf

                {{-- ================= LOKASI PRAKTIK DOKTER ================= --}}
                <section class="hb-panel lc-top-panel">
                    <label class="lc-field-label" for="dkLocControl">Lokasi Praktik Dokter</label>
                    <div class="lc-multi" id="dkLocBox">
                        <div class="lc-multi-control" id="dkLocControl" tabindex="0" role="button" aria-haspopup="listbox" aria-expanded="false">
                            <span class="lc-multi-text{{ count($locationsSelected) ? '' : ' is-placeholder' }}" id="dkLocText">{{ count($locationsSelected) ? implode(', ', $locationsSelected) : 'Pilih lokasi praktik dokter' }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        <div class="lc-multi-menu" id="dkLocMenu" role="listbox" aria-multiselectable="true" hidden>
                            @foreach (\App\Http\Controllers\Admin\DokterCmsController::LOCATIONS as $loc)
                                <label class="lc-multi-opt">
                                    <input type="checkbox" name="locations[]" value="{{ $loc }}" @checked(in_array($loc, $locationsSelected, true))>
                                    <span>{{ $loc }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <p class="hb-error" id="dkLocationError" @if (! $errors->has('locations')) hidden @endif>{{ $errors->first('locations') }}</p>
                </section>

                {{-- ================= HERO BANNER ================= --}}
                <section class="hb-panel lc-card">
                    <h2 class="hb-section-title lc-card-title">Hero Banner</h2>
                    <div class="dk-media-grid">
                        <div class="lc-form-block">
                            <span class="lc-field-label">Gambar Kartu Dokter</span>
                            <div class="lc-drop{{ $imageUrl ? ' is-filled' : '' }}" id="dkDrop">
                                <input class="lc-file" type="file" id="dkImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar kartu dokter">
                                <label class="lc-drop-empty" for="dkImage">
                                    <span class="lc-drop-text">Choose an image or drag &amp; drop it here.</span>
                                    <span class="lc-drop-hint">JPG, PNG, WEBP up to 5 MB.</span>
                                    <span class="hb-drop-btn">+ Unggah Gambar</span>
                                </label>
                                <div class="lc-drop-filled">
                                    <img id="dkDropImg" @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Pratinjau gambar kartu dokter">
                                    <label class="hb-drop-btn" for="dkImage">Ganti Gambar</label>
                                </div>
                            </div>
                            <p class="lc-help">Tampil di kartu daftar dokter &amp; Beranda.</p>
                            <p class="hb-error" id="dkImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                        </div>
                        <div class="lc-form-block">
                            <span class="lc-field-label">Gambar Banner Detail</span>
                            <div class="lc-drop{{ $heroImageUrl ? ' is-filled' : '' }}" id="dkHeroDrop">
                                <input class="lc-file" type="file" id="dkHeroImage" name="hero_image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar banner detail dokter">
                                <label class="lc-drop-empty" for="dkHeroImage">
                                    <span class="lc-drop-text">Choose an image or drag &amp; drop it here.</span>
                                    <span class="lc-drop-hint">JPG, PNG, WEBP up to 5 MB.</span>
                                    <span class="hb-drop-btn">+ Unggah Gambar</span>
                                </label>
                                <div class="lc-drop-filled">
                                    <img id="dkHeroDropImg" @if ($heroImageUrl) src="{{ $heroImageUrl }}" @endif alt="Pratinjau gambar banner detail dokter">
                                    <label class="hb-drop-btn" for="dkHeroImage">Ganti Gambar</label>
                                </div>
                            </div>
                            <p class="lc-help">Tampil sebagai latar hero di halaman detail dokter.</p>
                            <p class="hb-error" id="dkHeroImageError" @if (! $errors->has('hero_image')) hidden @endif>{{ $errors->first('hero_image') }}</p>
                        </div>
                    </div>
                    <div class="lc-field-grid-2">
                        <label class="hb-field">
                            <span>Nama Dokter</span>
                            <input type="text" id="dkName" name="name" value="{{ old('name', $doctor->name) }}" placeholder="Masukkan nama dokter" maxlength="160" required>
                            @error('name')<small class="hb-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="hb-field">
                            <span>Masa Praktik</span>
                            <input type="text" id="dkYears" name="years" value="{{ old('years', $doctor->years) }}" placeholder="Masukkan lama masa praktik dokter" maxlength="60">
                            @error('years')<small class="hb-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="hb-field">
                            <span>No SIP</span>
                            <input type="text" id="dkSip" name="sip" value="{{ old('sip', $doctor->sip) }}" placeholder="Masukkan nomor SIP dokter" maxlength="80">
                            @error('sip')<small class="hb-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="hb-field">
                            <span>Lokasi Praktik</span>
                            <input type="text" id="dkLocMirror" value="{{ implode(', ', $locationsSelected) }}" placeholder="Pilih lokasi praktik dokter" readonly tabindex="-1" aria-label="Lokasi praktik terpilih">
                        </label>
                        <label class="hb-field">
                            <span>Spesialisasi</span>
                            <input type="text" id="dkSpec" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" placeholder="Masukkan bidang spesialisasi dokter" maxlength="120" required>
                            @error('specialization')<small class="hb-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="hb-field">
                            <span>Urutan</span>
                            <input type="number" id="dkSort" name="sort" value="{{ $sortValue }}" min="1" max="9999" placeholder="1">
                            @error('sort')<small class="hb-error">{{ $message }}</small>@enderror
                        </label>
                    </div>
                    @include('admin.dokter._footer')
                </section>

                {{-- ================= JADWAL PRAKTIK ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">Jadwal Praktik</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="dkAddSchedule">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah Jadwal Praktik</span>
                        </button>
                    </div>
                    <div class="lc-repeat-list" id="dkScheduleList">
                        @foreach ($scheduleRows as $i => $row)
                            @include('admin.dokter._schedule-item', ['i' => $i, 'row' => $row])
                        @endforeach
                    </div>
                    <p class="lc-empty-inline" id="dkScheduleEmpty" @if (count($scheduleRows) > 0) hidden @endif>Belum ada jadwal praktik.</p>
                    @include('admin.dokter._footer')
                </section>

                {{-- ================= TESTIMONI ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">Testimoni</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="dkAddTestimonial">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah Testimoni</span>
                        </button>
                    </div>
                    <div class="lc-repeat-list" id="dkTestimonialList">
                        @foreach ($testimonialRows as $i => $row)
                            @include('admin.dokter._testimonial-item', ['i' => $i, 'row' => $row])
                        @endforeach
                    </div>
                    <p class="lc-empty-inline" id="dkTestimonialEmpty" @if (count($testimonialRows) > 0) hidden @endif>Belum ada testimoni.</p>
                    @include('admin.dokter._footer')
                </section>

                {{-- ================= REKOMENDASI DOKTER ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">Rekomendasi Dokter</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="dkAddRec">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah Rekomendasi</span>
                        </button>
                    </div>
                    <div class="ly-toolbar lh-toolbar">
                        <label class="ly-search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                            <input type="search" id="dkRecSearch" placeholder="Cari nama dokter" aria-label="Cari nama dokter" autocomplete="off">
                        </label>
                        <button type="button" class="ly-status-btn" id="dkRecStatusBtn" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                            <span>Status</span>
                        </button>
                    </div>
                    <div class="lh-table" id="dkRecTable" @if (count($recommendationRows) === 0) hidden @endif>
                        <div class="lh-rows" id="dkRecRows">
                            @foreach ($recommendationRows as $i => $row)
                                @include('admin.dokter._recommendation-row', ['i' => $i, 'row' => $row, 'isEdit' => $isEdit, 'doctor' => $doctor, 'doctorCatalog' => $doctorCatalog])
                            @endforeach
                        </div>
                    </div>
                    <p class="ly-noresult" id="dkRecNoResult" hidden>Tidak ada dokter yang cocok.</p>
                    <p class="lc-empty-inline" id="dkRecEmpty" @if (count($recommendationRows) > 0) hidden @endif>Belum ada rekomendasi dokter.</p>
                    <div class="ly-pagination" id="dkRecPagination" @if (count($recommendationRows) === 0) hidden @endif>
                        <div class="ly-pager-btns" id="dkRecPagerBtns"></div>
                        <p class="ly-pager-info" id="dkRecPagerInfo"></p>
                    </div>
                    @include('admin.dokter._footer')
                </section>

                {{-- ================= FAQ ================= --}}
                <section class="hb-panel lc-card">
                    <div class="lc-card-head">
                        <h2 class="hb-section-title lc-card-title">FAQ</h2>
                        <button type="button" class="hb-add-action lc-add-inline" id="dkAddFaq">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah FAQ</span>
                        </button>
                    </div>
                    <div class="lc-repeat-list lc-faq-list" id="dkFaqList">
                        @foreach ($faqRows as $i => $row)
                            @include('admin.dokter._faq-item', ['i' => $i, 'row' => $row])
                        @endforeach
                    </div>
                    <p class="lc-empty-inline" id="dkFaqEmpty" @if (count($faqRows) > 0) hidden @endif>Belum ada FAQ.</p>
                    @include('admin.dokter._footer')
                </section>
            </form>

            <div class="dk-preview-stack">
                <aside class="hb-preview-card lc-preview-card dk-preview-card" aria-labelledby="dkPreviewTitleLabel">
                    <div class="hb-preview-head">
                        <h2 class="hb-preview-title" id="dkPreviewTitleLabel">Preview</h2>
                        <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                    </div>
                    <div class="hb-preview-stage" id="dkPreviewStage">
                        <div class="hb-preview-viewport" id="dkPreviewViewport">
                            <div class="hb-preview-canvas dk-preview-canvas" id="dkPreviewCanvas">
                                <div class="dkp-wrap">
                                    <article class="dkp-card">
                                        <span class="dkp-panel" aria-hidden="true"></span>
                                        <img class="dkp-photo" id="dkPreviewImg" alt="Pratinjau foto dokter">
                                        <span class="dkp-body">
                                            <span class="dkp-name" id="dkPreviewName"></span>
                                            <span class="dkp-spec" id="dkPreviewSpec"></span>
                                        </span>
                                        <span class="dkp-btn" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                        </span>
                                    </article>
                                    <p class="dkp-hint">Preview kartu dokter di halaman /dokter</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hb-preview-foot">
                        <span>Halaman Dokter</span>
                        <span>Kartu Daftar Dokter</span>
                    </div>
                </aside>

                <aside class="hb-preview-card dk-hero-preview-card" aria-labelledby="dkHeroPreviewTitleLabel">
                    <div class="hb-preview-head">
                        <h2 class="hb-preview-title" id="dkHeroPreviewTitleLabel">Preview Hero Detail</h2>
                        <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                    </div>
                    <div class="hb-preview-stage" id="dkHeroPreviewStage">
                        <div class="hb-preview-viewport" id="dkHeroPreviewViewport">
                            <div class="hb-preview-canvas dk-hero-preview-canvas" id="dkHeroPreviewCanvas">
                                <div class="dkh-wrap">
                                    <div class="dkh-frame" id="dkHeroPreviewFrame">
                                        <img class="dkh-bg-img" id="dkHeroPreviewImg" alt="" hidden>
                                        <img class="dkh-cutout" id="dkHeroPreviewCutout" alt="" hidden>
                                        <span class="dkh-shade" aria-hidden="true"></span>
                                        <span class="dkh-back" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                                            <span>Kembali</span>
                                        </span>
                                        <div class="dkh-badges">
                                            <span class="dkh-badge" id="dkHeroPreviewSip">SK0000040064773</span>
                                            <span class="dkh-badge-row">
                                                <span class="dkh-badge" id="dkHeroPreviewSpec">Umum &amp; ICV</span>
                                                <span class="dkh-badge" id="dkHeroPreviewYears">10 Tahun</span>
                                            </span>
                                        </div>
                                        <span class="dkh-name" id="dkHeroPreviewName"></span>
                                    </div>
                                    <p class="dkp-hint">Tombol Kembali tetap (tidak dapat diubah dari CMS)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hb-preview-foot">
                        <span>Halaman Detail Dokter</span>
                        <span>Hero Detail</span>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <datalist id="dkServiceList">
        @foreach ($serviceOptions as $service)
            <option value="{{ $service }}"></option>
        @endforeach
    </datalist>

    <script type="application/json" id="dkDoctorData">{!! json_encode($doctorCatalog, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
