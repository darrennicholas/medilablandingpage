@php($activeNav = $activeNav ?? 'home')
@php($isHome = $activeNav === 'home')
<header class="thdr" id="thdr">
    <div class="thdr-bar" aria-hidden="true"></div>
    <a class="thdr-logo" href="{{ $isHome ? '#beranda' : url('/') }}" aria-label="Medilab — Laboratorium Klinik & Medialys, kembali ke Beranda">
        <img src="{{ asset('images/logo-header.png') }}?v=2" alt="Medilab — Laboratorium Klinik & Medialys" width="213" height="33">
    </a>
    <nav class="thdr-nav" aria-label="Navigasi utama">
        <a class="{{ $isHome ? 'active' : '' }}" href="{{ $isHome ? '#beranda' : url('/') }}" @if($isHome) aria-current="page" @endif>Beranda</a>
        <a class="{{ $activeNav === 'about' ? 'active' : '' }}" href="{{ url('/tentang') }}" @if($activeNav === 'about') aria-current="page" @endif>Tentang</a>
        <a class="{{ $activeNav === 'layanan' ? 'active' : '' }}" href="{{ url('/layanan') }}" @if($activeNav === 'layanan') aria-current="page" @endif>Layanan</a>
        <a class="{{ $activeNav === 'dokter' ? 'active' : '' }}" href="{{ url('/dokter') }}" @if($activeNav === 'dokter') aria-current="page" @endif>Dokter</a>
        <a class="{{ $activeNav === 'artikel' ? 'active' : '' }}" href="{{ url('/artikel') }}" @if($activeNav === 'artikel') aria-current="page" @endif>Artikel</a>
    </nav>
    <a class="thdr-btn{{ $activeNav === 'contact' ? ' is-current' : '' }}" href="{{ url('/hubungi-kami') }}" @if($activeNav === 'contact') aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <span>Hubungi Kami</span>
    </a>
</header>
