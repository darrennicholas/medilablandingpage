@extends('admin.layout')

@section('title', 'Deskripsi Singkat')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Deskripsi Singkat</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-deskripsi.js'])
@endpush

@section('content')
    <div class="hb-page tentang-deskripsi-page" id="tdPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Deskripsi Singkat Perusahaan</h1>
                <p class="hb-subtitle">Deskripsi singkat yang menggambarkan Medilab.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/tentang') }}" target="_blank" rel="noopener">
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
            <form class="hb-panel td-panel" id="tdForm" method="POST" action="{{ route('admin.tentang.deskripsi.save') }}" novalidate>
                @csrf

                <div class="hb-editor td-editor">
                    <div class="hb-toolbar" role="toolbar" aria-label="Format deskripsi singkat">
                        <button type="button" class="hb-tool" data-td-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                        <button type="button" class="hb-tool" data-td-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                        <button type="button" class="hb-tool" data-td-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                        <button type="button" class="hb-tool" data-td-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>
                        <button type="button" class="hb-tool" data-td-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                        <button type="button" class="hb-tool" data-td-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>
                    </div>
                    <div class="hb-editor-area td-editor-area" id="tdEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Deskripsi Singkat Perusahaan" data-placeholder="Masukkan deskripsi perusahaan">{!! $descriptionValue !!}</div>
                </div>
                <input type="hidden" name="description" id="tdInput" value="{{ $descriptionValue }}">
                @error('description')
                    <p class="hb-error">{{ $message }}</p>
                @enderror

                <div class="td-stats-block">
                    <div class="td-stats-head">
                        <h2 class="td-stats-title">Statistik Pencapaian</h2>
                        <p class="td-stats-sub">Atur angka dan keterangan statistik yang tampil di bawah deskripsi.</p>
                    </div>
                    <div class="td-stats-fields">
                        @for ($i = 0; $i < 3; $i++)
                            <div class="td-stat-field">
                                <span class="td-stat-no">Statistik {{ $i + 1 }}</span>
                                <label class="hb-field">
                                    <span>Angka / Teks</span>
                                    <input type="text" name="stats[{{ $i }}][value]" id="tdStatValue{{ $i }}" value="{{ $statsVal[$i]['value'] }}" placeholder="40+" maxlength="40" data-td-stat-value="{{ $i }}">
                                </label>
                                <label class="hb-field">
                                    <span>Keterangan</span>
                                    <input type="text" name="stats[{{ $i }}][label]" id="tdStatLabel{{ $i }}" value="{{ $statsVal[$i]['label'] }}" placeholder="tahun melayani klien" maxlength="160" data-td-stat-label="{{ $i }}">
                                </label>
                            </div>
                        @endfor
                    </div>
                    @error('stats')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="hb-form-foot td-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="tdCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card td-preview-card" aria-labelledby="tdPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="tdPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="tdPreviewStage">
                    <div class="hb-preview-viewport" id="tdPreviewViewport">
                        <div class="hb-preview-canvas td-preview-canvas" id="tdPreviewCanvas">
                            <div class="tdp-wrap">
                                <div class="tdp-desc" id="tdPreviewDesc"></div>
                                <div class="tdp-stats" id="tdPreviewStats" aria-hidden="true"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Beranda &amp; Tentang</span>
                    <span>Bagian Deskripsi Singkat</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
