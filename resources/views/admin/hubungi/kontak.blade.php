@extends('admin.layout')

@section('title', 'Informasi Kontak')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.hubungi.hero') }}">Hubungi Kami</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Informasi Kontak</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/hubungi-kontak.js'])
@endpush

@section('content')
    @php
        $toolbar = '<div class="hb-toolbar" role="toolbar" aria-label="Format judul">'
            . '<button type="button" class="hb-tool" data-hk-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>'
            . '<button type="button" class="hb-tool" data-hk-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>'
            . '<button type="button" class="hb-tool" data-hk-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>'
            . '<button type="button" class="hb-tool" data-hk-cmd="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5.2h1.2V8M3.6 8h2.4M3.6 11.2h2.3L3.6 14h2.4M3.6 16.2h2.2v1.6H4.4v1.2h1.5" stroke-width="1.5"/></svg></button>'
            . '<button type="button" class="hb-tool" data-hk-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>'
            . '</div>';

        $clinicFormRows = count($clinicRows) ? $clinicRows : [];
        $emailFormRows = count($emailRows) ? $emailRows : [''];
        $phoneFormRows = count($phoneRows) ? $phoneRows : [['label' => '', 'url' => '']];
        $socialFormRows = count($socialRows) ? $socialRows : [['platform' => '', 'url' => '']];
    @endphp

    <div class="hb-page layanan-cms-page hubungi-kontak-page" id="hkPage"
         data-next-clinic="{{ count($clinicFormRows) }}"
         data-next-phone="{{ count($phoneFormRows) }}"
         data-next-social="{{ count($socialFormRows) }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">HUBUNGI KAMI</p>
                <h1 class="hb-title">Informasi Kontak</h1>
                <p class="hb-subtitle">Kelola judul, subjudul, lokasi klinik, email, pusat informasi, dan sosial media.</p>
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
            <form id="hkForm" method="POST" action="{{ route('admin.hubungi.kontak.save') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <section class="hb-panel hk-panel">
                    <div class="hk-top-grid">
                        <div class="hk-section">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                {!! $toolbar !!}
                                <div class="hb-editor-area" id="hkHeadingEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Informasi Kontak" data-placeholder="Masukkan judul">{!! $headingValue !!}</div>
                            </div>
                            <input type="hidden" name="heading" id="hkHeadingInput" value="{{ $headingValue }}">
                            @error('heading')<small class="hb-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="hk-section">
                            <label class="hk-field hk-subtitle-field" for="hkDescription">
                                <h2 class="hb-section-title">Subjudul</h2>
                                <textarea class="hb-textarea hk-subtitle" id="hkDescription" name="description" rows="5" placeholder="Masukkan subjudul">{{ $descriptionVal }}</textarea>
                            </label>
                            @error('description')<small class="hb-error">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="hk-section">
                        <div class="hk-section-head">
                            <h2 class="hb-section-title">Lokasi</h2>
                            <button type="button" class="hb-add-action" id="hkAddClinic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 19V5M5 12h14"/></svg>
                                <span>Tambah Lokasi</span>
                            </button>
                        </div>
                        <div class="hk-list" id="hkClinicList">
                            @foreach ($clinicFormRows as $i => $row)
                                @include('admin.hubungi._clinic-item', ['i' => $i, 'row' => $row])
                            @endforeach
                        </div>
                        <p class="lc-empty-inline" id="hkClinicEmpty" @if (count($clinicFormRows) > 0) hidden @endif>Belum ada lokasi klinik.</p>
                    </div>

                    <div class="hk-section">
                        <div class="hk-section-head">
                            <h2 class="hb-section-title">Email</h2>
                            <button type="button" class="hb-add-action" id="hkAddEmail">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 19V5M5 12h14"/></svg>
                                <span>Tambah Email</span>
                            </button>
                        </div>
                        <div class="hk-list" id="hkEmailList">
                            @foreach ($emailFormRows as $i => $email)
                                @include('admin.hubungi._email-item', ['i' => $i, 'value' => $email])
                            @endforeach
                        </div>
                        <p class="lc-empty-inline" id="hkEmailEmpty" hidden>Belum ada email.</p>
                    </div>

                    <div class="hk-section">
                        <div class="hk-section-head">
                            <h2 class="hb-section-title">Pusat Informasi</h2>
                            <button type="button" class="hb-add-action" id="hkAddPhone">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 19V5M5 12h14"/></svg>
                                <span>Tambah Nomor Telepon</span>
                            </button>
                        </div>
                        <div class="hk-list" id="hkPhoneList">
                            @foreach ($phoneFormRows as $i => $row)
                                @include('admin.hubungi._phone-item', ['i' => $i, 'row' => $row])
                            @endforeach
                        </div>
                        <p class="lc-empty-inline" id="hkPhoneEmpty" hidden>Belum ada nomor telepon.</p>
                    </div>

                    <div class="hk-section">
                        <div class="hk-section-head">
                            <h2 class="hb-section-title">Sosial Media</h2>
                            <button type="button" class="hb-add-action" id="hkAddSocial">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 19V5M5 12h14"/></svg>
                                <span>Tambah Sosial Media</span>
                            </button>
                        </div>
                        <div class="hk-list" id="hkSocialList">
                            @foreach ($socialFormRows as $i => $row)
                                @include('admin.hubungi._social-item', ['i' => $i, 'row' => $row])
                            @endforeach
                        </div>
                        <p class="lc-empty-inline" id="hkSocialEmpty" hidden>Belum ada sosial media.</p>
                    </div>

                    <div class="hb-form-foot hk-foot">
                        <a class="hb-btn hb-btn-soft" href="{{ route('admin.hubungi.kontak') }}">Batal</a>
                        <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                        <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                    </div>
                </section>
            </form>

            <aside class="hb-preview-card hk-preview-card" aria-labelledby="hkPreviewTitleLabel">
                <div class="hk-preview-head">
                    <h2 class="hb-preview-title" id="hkPreviewTitleLabel">Preview</h2>
                </div>
                <div class="hk-preview-stage" id="hkPreviewStage">
                    <div class="hk-preview-viewport" id="hkPreviewViewport">
                        <div class="hk-preview-canvas" id="hkPreviewCanvas">
                            @include('partials.hubungi-contact', [
                                'preview' => true,
                                'headingHtml' => $headingValue,
                                'description' => $descriptionVal,
                                'clinics' => $clinicRows,
                                'emails' => $emailRows,
                                'phones' => $phoneRows,
                                'socials' => $socialsValue,
                                'socialLogos' => $socialLogos,
                            ])
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
