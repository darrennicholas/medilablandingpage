@extends('admin.layout')

@section('title', 'Hero Banner')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hubungi.hero') }}">Hubungi Kami</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Hero Banner</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/hubungi-hero.js'])
@endpush

@section('content')
    <div class="hb-page layanan-cms-page hubungi-hero-page" id="hhPage" data-existing-image="{{ $imageUrl }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">HUBUNGI KAMI</p>
                <h1 class="hb-title">Hero Banner</h1>
                <p class="hb-subtitle">Kelola gambar, teks, nomor telepon, dan tombol pada banner "Peduli kesehatan Anda".</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/hubungi-kami') }}" target="_blank" rel="noopener">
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
            <form id="hhForm" method="POST" action="{{ route('admin.hubungi.hero.save') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <section class="hb-panel hh-panel">
                    <div class="hh-section">
                        <div class="hh-section-head">
                            <h2 class="hb-section-title">Gambar Banner</h2>
                            <p class="hh-help">Latar banner (gradient + ilustrasi ginjal). Teks di bawah tampil di atas gambar.</p>
                        </div>
                        <div class="lc-drop{{ $imageUrl ? ' is-filled' : '' }}" id="hhDrop">
                            <input class="lc-file" type="file" id="hhImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar banner Hero Banner">
                            <label class="lc-drop-empty" for="hhImage">
                                <span class="lc-drop-text">Tarik gambar ke sini atau klik untuk memilih</span>
                                <span class="lc-drop-hint">JPG, PNG, WEBP · Maks. 5 MB</span>
                                <span class="hb-drop-btn">+ Unggah Gambar</span>
                            </label>
                            <div class="lc-drop-filled">
                                <img id="hhDropImg" src="{{ $imageUrl }}" alt="Pratinjau gambar banner">
                                <label class="hb-drop-btn" for="hhImage">Ganti Gambar</label>
                            </div>
                        </div>
                        <p class="hb-error" id="hhImageError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                    </div>

                    <div class="hh-section">
                        <label class="hh-field">
                            <span>Judul Banner</span>
                            <input type="text" id="hhTitle" name="title" value="{{ $titleVal }}" placeholder="Peduli kesehatan Anda" maxlength="120" autocomplete="off">
                            <small class="hh-help">Teks besar transparan di bagian atas banner.</small>
                        </label>
                        @error('title')<p class="hb-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="hh-grid">
                        <div class="hh-section">
                            <label class="hh-field">
                                <span>Nomor Telepon</span>
                                <input type="text" id="hhPhone" name="phone" value="{{ $phoneVal }}" placeholder="+62 888 1778 9981" maxlength="60" autocomplete="off">
                                <small class="hh-help">Tampil di tengah, di bawah ilustrasi.</small>
                            </label>
                            @error('phone')<p class="hb-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="hh-section">
                            <label class="hh-field">
                                <span>Subjudul</span>
                                <input type="text" id="hhSubtitle" name="subtitle" value="{{ $subtitleVal }}" placeholder="atau Buat Janji Konsultasi" maxlength="200" autocomplete="off">
                                <small class="hh-help">Teks kecil di bawah nomor telepon.</small>
                            </label>
                            @error('subtitle')<p class="hb-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="hh-grid">
                        <div class="hh-section">
                            <label class="hh-field">
                                <span>Label Tombol</span>
                                <input type="text" id="hhButtonLabel" name="button_label" value="{{ $buttonLabelVal }}" placeholder="Atur Jadwal Konsultasi" maxlength="80" autocomplete="off">
                                <small class="hh-help">Teks pada tombol putih di bagian bawah banner.</small>
                            </label>
                            @error('button_label')<p class="hb-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="hh-section">
                            <label class="hh-field">
                                <span>Link Tombol</span>
                                <input type="text" id="hhButtonUrl" name="button_url" value="{{ $buttonUrlVal }}" placeholder="https://wa.me/..." maxlength="500" autocomplete="off">
                                <small class="hh-help">Tujuan saat tombol diklik.</small>
                            </label>
                            @error('button_url')<p class="hb-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="hb-form-foot hh-foot">
                        <button type="button" class="hb-btn hb-btn-soft" id="hhCancel">Batal</button>
                        <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                        <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                    </div>
                </section>
            </form>

            <aside class="hb-preview-card hh-preview-card" aria-labelledby="hhPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="hhPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage is-filled" id="hhPreviewStage">
                    <div class="hb-preview-viewport" id="hhPreviewViewport">
                        <div class="hb-preview-canvas hh-preview-canvas" id="hhPreviewCanvas">
                            <div class="hbn{{ $isCustomBg ? ' is-custom-bg' : '' }}" id="hhPreviewFrame">
                                <img class="hbn-bg" id="hhPreviewImg" src="{{ $imageUrl }}" alt="">
                                <span class="hbn-gradient" aria-hidden="true"></span>
                                <p class="hbn-title" id="hhPreviewTitle">{{ $titleVal }}</p>
                                <p class="hbn-phone" id="hhPreviewPhone">{{ $phoneVal }}</p>
                                <p class="hbn-sub" id="hhPreviewSub">{{ $subtitleVal }}</p>
                                <div class="hbn-btn" id="hhPreviewBtn">
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.95L2 22l5.2-1.5A9.9 9.9 0 1 0 12.04 2zm0 1.9a8 8 0 1 1-4.06 14.9l-.3-.18-3.05.88.86-2.98-.2-.32A8 8 0 0 1 12.04 3.9zm-3.3 3.9c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.43 1.03 2.6c.13.17 1.76 2.8 4.34 3.8 2.14.85 2.58.68 3.04.64.47-.04 1.5-.61 1.71-1.2.21-.6.21-1.1.15-1.21-.06-.1-.23-.17-.48-.29-.25-.13-1.5-.74-1.73-.82-.23-.09-.4-.13-.57.12-.17.25-.65.82-.8.99-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.39.11-.51.11-.11.25-.29.38-.44.12-.14.17-.25.25-.41.09-.17.04-.31-.02-.44-.06-.12-.56-1.37-.78-1.87-.2-.49-.41-.42-.56-.43h-.5z"/></svg>
                                    <span id="hhPreviewBtnLabel">{{ $buttonLabelVal }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Hubungi Kami</span>
                    <span>Banner Hero</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
