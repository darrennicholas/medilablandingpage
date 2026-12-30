@extends('admin.layout')

@section('title', 'Hero Banner')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.artikel.hero') }}">Artikel &amp; Berita</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Hero Banner</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/artikel-hero.js'])
@endpush

@section('content')
    @php
        $toolbar = '<div class="hb-toolbar" role="toolbar" aria-label="Format judul">'
            . '<button type="button" class="hb-tool" data-ah-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>'
            . '<button type="button" class="hb-tool" data-ah-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>'
            . '<button type="button" class="hb-tool" data-ah-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>'
            . '<button type="button" class="hb-tool" data-ah-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>'
            . '<button type="button" class="hb-tool" data-ah-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>'
            . '</div>';
    @endphp

    <div class="hb-page artikel-hero-page" id="ahPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">ARTIKEL &amp; BERITA</p>
                <h1 class="hb-title">Hero Banner</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/artikel') }}" target="_blank" rel="noopener">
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
            <form class="hb-panel ah-panel" id="ahForm" method="POST" action="{{ route('admin.artikel.hero.save') }}" novalidate>
                @csrf

                <div class="ah-field">
                    <h2 class="ah-label">Judul</h2>
                    <div class="hb-editor">
                        {!! $toolbar !!}
                        <div class="hb-editor-area" id="ahTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul hero banner" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                    </div>
                    <input type="hidden" name="title" id="ahTitleInput" value="{{ $titleValue }}">
                    @error('title')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="ah-field">
                    <label class="ah-label" for="ahSubtitle">Deskripsi</label>
                    <textarea class="hb-textarea ah-textarea" id="ahSubtitle" name="subtitle" rows="3" placeholder="Masukkan deskripsi">{{ $subtitleVal }}</textarea>
                    @error('subtitle')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="ah-field">
                    <label class="ah-label" for="ahEmailPlaceholder">Placeholder Email</label>
                    <input class="ah-input" type="text" id="ahEmailPlaceholder" name="email_placeholder" value="{{ $emailPlaceholderVal }}" placeholder="Ketik email Anda di sini..." maxlength="120" autocomplete="off">
                    @error('email_placeholder')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="hb-form-foot ah-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="ahCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card artikel-hero-preview-card" aria-labelledby="ahPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="ahPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage is-filled" id="ahPreviewStage">
                    <div class="hb-preview-viewport" id="ahPreviewViewport">
                        <div class="hb-preview-canvas ah-preview-canvas" id="ahPreviewCanvas">
                            <div class="ahp-inner">
                                <div class="ahp-title" id="ahPreviewTitle"></div>
                                <p class="ahp-sub" id="ahPreviewSub"></p>
                                <div class="ahp-subscribe">
                                    <svg class="ahp-mail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="m3.5 7 8.5 6.2L20.5 7"/></svg>
                                    <span class="ahp-placeholder" id="ahPreviewPlaceholder"></span>
                                    <span class="ahp-btn" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Artikel &amp; Berita</span>
                    <span>Bagian Hero Banner</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
