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
    @endphp

    <div class="hb-page layanan-cms-page hubungi-kontak-page" id="hkPage"
         data-next-clinic="{{ count($clinicRows) }}"
         data-next-phone="{{ count($phoneRows) }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">HUBUNGI KAMI</p>
                <h1 class="hb-title">Informasi Kontak</h1>
                <p class="hb-subtitle">Kelola judul, deskripsi, lokasi klinik, kontak, dan social media.</p>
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

        <form class="lc-form" id="hkForm" method="POST" action="{{ route('admin.hubungi.kontak.save') }}" novalidate>
            @csrf

            <section class="hb-panel lc-card">
                <h2 class="hb-section-title lc-card-title">Judul &amp; Deskripsi</h2>
                <div class="hb-row lc-sec-row">
                    <div class="lc-section-block">
                        <h3 class="lc-sub-title">Judul</h3>
                        <div class="hb-editor">
                            {!! $toolbar !!}
                            <div class="hb-editor-area" id="hkHeadingEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Informasi Kontak" data-placeholder="Masukkan judul">{!! $headingValue !!}</div>
                        </div>
                        <input type="hidden" name="heading" id="hkHeadingInput" value="{{ $headingValue }}">
                        @error('heading')<small class="hb-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="lc-section-block">
                        <h3 class="lc-sub-title">Deskripsi</h3>
                        <textarea class="hb-textarea" id="hkDescription" name="description" rows="5" placeholder="Masukkan deskripsi">{{ $descriptionVal }}</textarea>
                        @error('description')<small class="hb-error">{{ $message }}</small>@enderror
                    </div>
                </div>
            </section>

            <section class="hb-panel lc-card">
                <div class="lc-card-head">
                    <h2 class="hb-section-title lc-card-title">Lokasi Klinik</h2>
                    <button type="button" class="hb-add-action lc-add-inline" id="hkAddClinic">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        <span>Tambah Klinik</span>
                    </button>
                </div>
                <div class="lc-repeat-list" id="hkClinicList">
                    @foreach ($clinicRows as $i => $row)
                        @include('admin.hubungi._clinic-item', ['i' => $i, 'row' => $row])
                    @endforeach
                </div>
                <p class="lc-empty-inline" id="hkClinicEmpty" @if (count($clinicRows) > 0) hidden @endif>Belum ada lokasi klinik.</p>
            </section>

            <section class="hb-panel lc-card">
                <h2 class="hb-section-title lc-card-title">Kontak &amp; Social Media</h2>
                <div class="hk-grid">
                    <label class="hb-field">
                        <span>Email</span>
                        <textarea class="hb-textarea lc-textarea-sm" id="hkEmails" name="emails" rows="3" placeholder="Satu email per baris">{{ $emailsText }}</textarea>
                        <small class="lc-help">Satu email per baris.</small>
                        @error('emails')<small class="hb-error">{{ $message }}</small>@enderror
                    </label>
                    <div class="hk-block">
                        <div class="hk-block-head">
                            <span class="lc-sub-title">Pusat Informasi</span>
                            <button type="button" class="hb-add-action lc-add-inline" id="hkAddPhone">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Kontak</span>
                            </button>
                        </div>
                        <div class="lc-repeat-list" id="hkPhoneList">
                            @foreach ($phoneRows as $i => $row)
                                @include('admin.hubungi._phone-item', ['i' => $i, 'row' => $row])
                            @endforeach
                        </div>
                        <p class="lc-empty-inline" id="hkPhoneEmpty" @if (count($phoneRows) > 0) hidden @endif>Belum ada kontak.</p>
                    </div>
                </div>

                <div class="hk-social-grid">
                    <label class="hb-field">
                        <span>Instagram</span>
                        <input type="text" name="socials[instagram]" value="{{ $socialsValue['instagram'] ?? '' }}" placeholder="https://instagram.com/..." maxlength="255">
                    </label>
                    <label class="hb-field">
                        <span>YouTube</span>
                        <input type="text" name="socials[youtube]" value="{{ $socialsValue['youtube'] ?? '' }}" placeholder="https://youtube.com/..." maxlength="255">
                    </label>
                    <label class="hb-field">
                        <span>TikTok</span>
                        <input type="text" name="socials[tiktok]" value="{{ $socialsValue['tiktok'] ?? '' }}" placeholder="https://tiktok.com/..." maxlength="255">
                    </label>
                    <label class="hb-field">
                        <span>Facebook</span>
                        <input type="text" name="socials[facebook]" value="{{ $socialsValue['facebook'] ?? '' }}" placeholder="https://facebook.com/..." maxlength="255">
                    </label>
                </div>
            </section>

            <div class="hb-form-foot lc-foot">
                <a class="hb-btn hb-btn-soft lc-cancel" href="{{ route('admin.hubungi.kontak') }}">Batal</a>
                <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
            </div>
        </form>
    </div>
@endsection
