@extends('admin.layout')

@section('title', 'Visi & Misi')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Visi &amp; Misi</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-visi-misi.js'])
@endpush

@section('content')
    <div class="hb-page tentang-visi-misi-page" id="tvPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Visi &amp; Misi</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/tentang') }}#visi-misi" target="_blank" rel="noopener">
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
            <form class="hb-panel tv-panel" id="tvForm" method="POST" action="{{ route('admin.tentang.visi-misi.save') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <section class="tv-upload-section">
                    <div class="tv-upload-head">
                        <h2 class="hb-section-title">Gambar</h2>
                        <p class="hb-help">Unggah gambar dengan format yang didukung untuk menampilkan visual yang ingin Anda gunakan (JPG, PNG, maksimal 5 MB).</p>
                    </div>
                    <div class="tv-uploads">
                        @for ($i = 1; $i <= 3; $i++)
                            <div class="tv-upload{{ $images[$i] ? ' is-filled' : '' }}" data-slot="{{ $i }}">
                                <input class="tv-file" type="file" id="tvImage{{ $i }}" name="image_{{ $i }}" accept="image/jpeg,image/png,image/webp">
                                <label class="tv-upload-preview" for="tvImage{{ $i }}" title="Klik untuk memilih gambar {{ $i }}">
                                    <span class="tv-upload-plus" @if ($images[$i]) hidden @endif aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                        <span>Belum ada gambar</span>
                                    </span>
                                    <img class="tv-upload-img" src="{{ $images[$i] }}" alt="Gambar {{ $i }}" @if (! $images[$i]) hidden @endif>
                                </label>
                                <div class="tv-upload-foot">
                                    <span class="tv-upload-cap">Gambar {{ $i }}</span>
                                    <button type="button" class="tv-upload-btn">{{ $images[$i] ? 'Ganti Gambar' : 'Unggah Gambar' }}</button>
                                </div>
                            </div>
                        @endfor
                    </div>
                    <p class="hb-error" id="tvImageError" hidden></p>
                </section>

                <div class="tv-fields">
                    <label class="hb-field">
                        <span>Visi</span>
                        <input type="text" id="tvVisi" name="visi" value="{{ $visiVal }}" placeholder="Masukkan visi perusahaan" maxlength="2000">
                    </label>
                    <div class="tv-misi-group">
                        <span class="tv-misi-title">Misi</span>
                        @for ($i = 0; $i < 3; $i++)
                            <label class="tv-misi-field">
                                <input type="text" id="tvMisi{{ $i }}" name="misi[]" value="{{ $misiVal[$i] }}" placeholder="Masukkan misi perusahaan" maxlength="1000" aria-label="Misi {{ $i + 1 }}">
                            </label>
                        @endfor
                    </div>
                </div>

                <div class="hb-form-foot tv-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="tvCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card tv-preview-card" aria-labelledby="tvPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="tvPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="tvPreviewStage">
                    <div class="hb-preview-viewport" id="tvPreviewViewport">
                        <div class="hb-preview-canvas tv-preview-canvas" id="tvPreviewCanvas">
                            <div class="tvp-section">
                                <div class="tvp-left">
                                    <p class="tvp-label">Visi &amp; Misi Kami</p>
                                    <div class="tvp-visi" id="tvPreviewVisi"></div>
                                    <div class="tvp-collage">
                                        <img class="tvp-photo tvp-photo-l" id="tvPreviewImg1" alt="">
                                        <img class="tvp-photo tvp-photo-c" id="tvPreviewImg2" alt="">
                                        <img class="tvp-photo tvp-photo-r" id="tvPreviewImg3" alt="">
                                    </div>
                                </div>
                                <div class="tvp-misi" id="tvPreviewMisi"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Tentang</span>
                    <span>Bagian Visi &amp; Misi</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
