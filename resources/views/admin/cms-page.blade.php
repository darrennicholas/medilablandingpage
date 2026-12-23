@extends('admin.layout')

@section('title', $title)

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    @if ($crumbParent)
        <a href="{{ $crumbParentUrl }}">{{ $crumbParent }}</a>
        <span aria-hidden="true">/</span>
    @endif
    <span class="is-current" aria-current="page">{{ $title }}</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@section('content')
    <div class="hb-page">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">{{ $eyebrow }}</p>
                <h1 class="hb-title">{{ $title }}</h1>
                <p class="hb-subtitle">{{ $subtitle }}</p>
            </div>
            <a class="hb-preview-link" href="{{ $publicUrl }}" target="_blank" rel="noopener">
                <span>Pratinjau</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </a>
        </header>

        <section class="hb-panel cms-stub">
            <span class="cms-stub-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h8.5L18 6.5V21H6z"/><path d="M14.5 3v3.5H18M9 11h6M9 14.5h6M9 18h4"/></svg>
            </span>
            <h2>Modul {{ $title }} siap dikelola</h2>
            <p>Halaman CMS ini sudah terhubung di bawah panel admin <strong>/admin</strong>. Pengelolaan konten {{ strtolower($title) }} dapat dikembangkan pada halaman ini tanpa meninggalkan area admin.</p>
            <div class="cms-stub-actions">
                <a class="hb-btn hb-btn-publish" href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
                <a class="hb-btn hb-btn-soft" href="{{ $publicUrl }}" target="_blank" rel="noopener">Lihat Halaman Publik</a>
            </div>
        </section>
    </div>
@endsection
