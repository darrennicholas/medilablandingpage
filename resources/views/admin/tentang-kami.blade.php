@extends('admin.layout')

@section('title', 'Tentang Kami')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hero-banner') }}">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Tentang Kami</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-kami.js'])
@endpush

@section('content')
    <div class="hb-page about-cms-page" id="aboutCmsPage"
         data-image-1="{{ $images[1] }}"
         data-image-2="{{ $images[2] }}"
         data-image-3="{{ $images[3] }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">BERANDA</p>
                <h1 class="hb-title">Tentang Kami</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/') }}#tentang" target="_blank" rel="noopener">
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
            <form class="hb-panel" id="aboutForm" method="POST" action="{{ route('admin.tentang-kami.save') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="hb-sections">
                    <section class="hb-section about-upload-section">
                        <div class="hb-section-head">
                            <h2 class="hb-section-title">Gambar</h2>
                            <p class="hb-help">Unggah gambar dengan format yang didukung untuk menampilkan visual yang ingin Anda gunakan (JPG, PNG, maksimal 5 MB).</p>
                        </div>

                        <div class="about-uploads">
                            @for ($i = 1; $i <= 3; $i++)
                                <div class="about-upload{{ $images[$i] ? ' is-filled' : '' }}" data-slot="{{ $i }}">
                                    <input class="about-upload-input" type="file" id="aboutImage{{ $i }}" name="image_{{ $i }}" accept="image/jpeg,image/png">
                                    <label class="about-upload-preview" for="aboutImage{{ $i }}" title="Klik untuk memilih gambar {{ $i }}">
                                        <span class="about-upload-plus" @if ($images[$i]) hidden @endif aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                            <span>Belum ada gambar</span>
                                        </span>
                                        <img class="about-upload-img" src="{{ $images[$i] }}" alt="Gambar {{ $i }}" @if (! $images[$i]) hidden @endif>
                                    </label>
                                    <div class="about-upload-foot">
                                        <span class="about-upload-cap">Gambar {{ $i }}</span>
                                        <button type="button" class="about-upload-btn">{{ $images[$i] ? 'Ganti Gambar' : 'Unggah Gambar' }}</button>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <p class="hb-error" id="aboutImageError" role="alert" hidden></p>
                    </section>

                    <div class="hb-row">
                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor about-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul">
                                    <button type="button" class="hb-tool" data-about-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-about-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-about-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-about-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                                    <button type="button" class="hb-tool" data-about-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                                    <button type="button" class="hb-tool" data-about-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                                </div>
                                <div class="hb-editor-area" id="aboutTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Tentang Kami" data-placeholder="Masukkan judul">{!! $titleEditorHtml !!}</div>
                            </div>
                            <input type="hidden" name="title" id="aboutTitleInput" value="{{ $titleValue }}">
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Subjudul</h2>
                            <textarea class="hb-textarea about-subtitle" id="aboutSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            @error('subtitle')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="aboutCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card about-preview-card" aria-labelledby="aboutPreviewTitle">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="aboutPreviewTitle">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="aboutPreviewStage">
                    <div class="hb-preview-viewport" id="aboutPreviewViewport">
                        <div class="hb-preview-canvas about-preview-canvas" id="aboutPreviewCanvas">
                            <p class="ap-label" id="aboutPreviewLabel"></p>
                            <div class="ap-lines" id="aboutPreviewLines"></div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Beranda</span>
                    <span>Bagian Tentang Kami</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
