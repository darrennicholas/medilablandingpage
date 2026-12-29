@extends('admin.layout')

@section('title', 'Kirim Pertanyaan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hubungi.hero') }}">Hubungi Kami</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Kirim Pertanyaan</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/hubungi-pertanyaan.js'])
@endpush

@section('content')
    @php
        $toolbar = '<div class="hb-toolbar" role="toolbar" aria-label="Format judul">'
            . '<button type="button" class="hb-tool" data-hq-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>'
            . '<button type="button" class="hb-tool" data-hq-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>'
            . '<button type="button" class="hb-tool" data-hq-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>'
            . '<button type="button" class="hb-tool" data-hq-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>'
            . '<button type="button" class="hb-tool" data-hq-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>'
            . '</div>';
    @endphp

    <div class="hb-page layanan-cms-page hubungi-kontak-page hubungi-question-page" id="hqPage">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">HUBUNGI KAMI</p>
                <h1 class="hb-title">Kirim Pertanyaan</h1>
                <p class="hb-subtitle">Kelola judul dan subjudul formulir Kirim Pertanyaan di halaman Hubungi Kami.</p>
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

        <div class="hb-layout hk-layout">
            <form id="hqForm" method="POST" action="{{ route('admin.hubungi.question.save') }}" novalidate>
                @csrf

                <section class="hb-panel hk-panel">
                    <div class="hk-top-grid">
                        <div class="hk-section">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                {!! $toolbar !!}
                                <div class="hb-editor-area" id="hqHeadingEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Kirim Pertanyaan" data-placeholder="Masukkan judul">{!! $headingValue !!}</div>
                            </div>
                            <input type="hidden" name="heading" id="hqHeadingInput" value="{{ $headingValue }}">
                            @error('heading')<small class="hb-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="hk-section">
                            <label class="hk-field hk-subtitle-field" for="hqSubtitle">
                                <h2 class="hb-section-title">Subjudul</h2>
                                <textarea class="hb-textarea hk-subtitle" id="hqSubtitle" name="subtitle" rows="5" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                            </label>
                            @error('subtitle')<small class="hb-error">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="hb-form-foot hk-foot">
                        <a class="hb-btn hb-btn-soft" href="{{ route('admin.hubungi.question') }}">Batal</a>
                        <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                        <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                    </div>
                </section>
            </form>

            <aside class="hb-preview-card hk-preview-card hq-preview-card" aria-labelledby="hqPreviewTitleLabel">
                <div class="hk-preview-head">
                    <h2 class="hb-preview-title" id="hqPreviewTitleLabel">Preview</h2>
                </div>
                <div class="hk-preview-stage">
                    <div class="hq-preview-viewport" id="hqPreviewViewport">
                        <div class="hq-preview-canvas" id="hqPreviewCanvas">
                            @include('partials.hubungi-question-preview', [
                                'headingHtml' => $headingValue,
                                'subtitle' => $subtitleVal,
                            ])
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
