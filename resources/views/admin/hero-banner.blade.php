@extends('admin.layout')

@section('title', 'Hero Banner')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hero-banner') }}">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Hero Banner</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/hero-banner.js'])
@endpush

@section('content')
    @php
        $subtitleVal = old('subtitle', $hero->subtitle ?? '');
    @endphp

    <div class="hb-page" id="hbPage" data-image-url="{{ $imageUrl }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">BERANDA</p>
                <h1 class="hb-title">Hero Banner</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/') }}" target="_blank" rel="noopener">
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
            <form class="hb-panel" id="hbForm" method="POST" action="{{ route('admin.hero-banner.save') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="remove_image" id="hbRemoveImage" value="0">

                <div class="hb-sections">
                    <section class="hb-section">
                        <div class="hb-section-head">
                            <h2 class="hb-section-title">Gambar</h2>
                            <p class="hb-help">Unggah gambar dengan format yang didukung untuk menampilkan visual yang ingin Anda gunakan (JPG, PNG, maksimal 5 MB).</p>
                        </div>

                        <div class="hb-dropzone{{ $imageUrl ? ' is-filled' : '' }}" id="hbDropzone" role="button" tabindex="0" aria-label="Unggah gambar hero banner">
                            <input type="file" id="hbImageInput" name="image" accept="image/jpeg,image/png" hidden>
                            <div class="hb-drop-empty" id="hbDropEmpty" @if ($imageUrl) hidden @endif>
                                <p class="hb-drop-title">Tambahkan gambar.</p>
                                <button type="button" class="hb-drop-btn" id="hbPickImage">+ Unggah Gambar</button>
                            </div>
                            <div class="hb-drop-filled" id="hbDropFilled" @if (! $imageUrl) hidden @endif>
                                <img id="hbDropPreview" @if ($imageUrl) src="{{ $imageUrl }}" @endif alt="Pratinjau gambar hero banner">
                                <div class="hb-drop-actions">
                                    <button type="button" class="hb-drop-btn" id="hbPickImage2">Ganti Gambar</button>
                                    <button type="button" class="hb-drop-remove" id="hbRemoveImageBtn">Hapus</button>
                                </div>
                            </div>
                        </div>
                        <p class="hb-error" id="hbImageError" role="alert" hidden></p>
                        @error('image')
                            <p class="hb-error">{{ $message }}</p>
                        @enderror
                    </section>

                    <div class="hb-row">
                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul">
                                    <button type="button" class="hb-tool" data-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                                    <button type="button" class="hb-tool" data-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                                    <button type="button" class="hb-tool" data-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                                </div>
                                <div class="hb-editor-area" id="hbTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul hero banner" data-placeholder="Masukkan judul">{!! $titleHtml !!}</div>
                            </div>
                            <input type="hidden" name="title" id="hbTitleInput" value="{{ $titleHtml }}">
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section hb-section-half">
                            <h2 class="hb-section-title">Subjudul</h2>
                            <textarea class="hb-textarea" id="hbSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            @error('subtitle')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>

                    <section class="hb-section hb-section-actions">
                        <div class="hb-section-head hb-section-head-row">
                            <h2 class="hb-section-title">Tombol Aksi</h2>
                            <button type="button" class="hb-add-action" id="hbAddAction">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Tombol Aksi</span>
                            </button>
                        </div>

                        <div class="hb-actions" id="hbActions">
                            <div class="hb-actions-empty" id="hbActionsEmpty" @if (count($actions) > 0) hidden @endif>
                                <p class="hb-empty-title">Belum ada tombol aksi</p>
                                <p class="hb-empty-sub">Tambahkan tombol aksi.</p>
                            </div>
                            <div class="hb-actions-list" id="hbActionsList">
                                @foreach ($actions as $i => $action)
                                    <div class="hb-action-row">
                                        <label class="hb-field">
                                            <span>Label Tombol</span>
                                            <input type="text" name="actions[{{ $i }}][label]" value="{{ $action['label'] ?? '' }}" placeholder="Contoh: Hubungi Kami">
                                        </label>
                                        <label class="hb-field hb-field-url">
                                            <span>URL Tujuan</span>
                                            <input type="text" name="actions[{{ $i }}][url]" value="{{ $action['url'] ?? '' }}" placeholder="https://... atau /hubungi-kami">
                                        </label>
                                        <button type="button" class="hb-remove-row" aria-label="Hapus tombol aksi" title="Hapus tombol aksi">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4.5h6V7M6.5 7l1 12.5h9L18 7M10 11v5M14 11v5"/></svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <section class="hb-section hb-section-ach">
                        <div class="hb-section-head">
                            <h2 class="hb-section-title">Pencapaian</h2>
                        </div>

                        <div class="hb-ach-grid">
                            @foreach ($achievements as $i => $ach)
                                <div class="hb-ach-card">
                                    <h3 class="hb-ach-title">Capaian {{ $i + 1 }}</h3>
                                    <label class="hb-field">
                                        <span>Judul</span>
                                        <input type="text" name="achievements[{{ $i }}][title]" value="{{ $ach['title'] }}" placeholder="Masukkan judul capaian">
                                    </label>
                                    <label class="hb-field">
                                        <span>Subjudul</span>
                                        <input type="text" name="achievements[{{ $i }}][subtitle]" value="{{ $ach['subtitle'] }}" placeholder="Masukkan subjudul capaian">
                                    </label>
                                    <label class="hb-field">
                                        <span>Ikon</span>
                                        <span class="hb-select-wrap">
                                            <select name="achievements[{{ $i }}][icon]">
                                                <option value="">Pilih ikon</option>
                                                @foreach ($icons as $key => $label)
                                                    <option value="{{ $key }}" @selected($ach['icon'] === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="hbCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card" aria-labelledby="hbPreviewTitle">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="hbPreviewTitle">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="hbPreviewStage">
                    <div class="hb-preview-viewport" id="hbPreviewViewport">
                        <div class="hb-preview-canvas" id="hbPreviewHero">
                            <img class="hp-img" id="hbPreviewImg" alt="">
                            <div class="hp-overlay" aria-hidden="true"></div>
                            <div class="hp-content">
                                <div class="hp-title" id="hbPreviewHeading"></div>
                                <p class="hp-sub" id="hbPreviewSub"></p>
                                <div class="hp-actions" id="hbPreviewActions"></div>
                                <ul class="hp-stats" id="hbPreviewAch"></ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Beranda</span>
                    <span>Desktop · 1920 × 880</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
