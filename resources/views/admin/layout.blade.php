@php
    $adminUser = auth()->user();
    $adminName = $adminUser->name ?? 'Admin';
    $adminEmail = $adminUser->email ?? 'admin@medilab.com';
    $adminInitial = mb_strtoupper(mb_substr($adminName, 0, 1));
    $isCmsPage = request()->routeIs('admin.hero-banner', 'admin.tentang-kami', 'admin.layanan-kami', 'admin.dokter-kami', 'admin.artikel-berita', 'admin.artikel.*', 'admin.paket-promo', 'admin.paket-promo.*', 'admin.beranda.*', 'admin.tentang.*', 'admin.layanan.*', 'admin.dokter.*', 'admin.hubungi.*', 'admin.module');
    $isLayananPage = request()->routeIs('admin.layanan.*', 'admin.layanan-kami');
    $activeLayananSub = request()->routeIs('admin.layanan.hero') ? 'hero' : (request()->routeIs('admin.layanan.*') ? 'daftar' : null);
    $isDokterPage = request()->routeIs('admin.dokter.*');
    $activeDokterSub = request()->routeIs('admin.dokter.hero') ? 'hero' : (request()->routeIs('admin.dokter.*') ? 'daftar' : null);
    $isArtikelPage = request()->routeIs('admin.artikel.*');
    $activeArtikelSub = match (true) {
        request()->routeIs('admin.artikel.hero') => 'hero',
        request()->routeIs('admin.artikel.sorotan') => 'sorotan',
        request()->routeIs('admin.artikel.daftar') => 'daftar',
        default => null,
    };
    $isHubungiPage = request()->routeIs('admin.hubungi.*', 'admin.messages');
    $activeHubungiSub = match (true) {
        request()->routeIs('admin.hubungi.hero') => 'hero',
        request()->routeIs('admin.hubungi.kontak') => 'kontak',
        request()->routeIs('admin.hubungi.question', 'admin.hubungi.question.save', 'admin.messages') => 'pertanyaan',
        default => null,
    };
    $isBerandaPage = request()->routeIs('admin.hero-banner', 'admin.tentang-kami', 'admin.layanan-kami', 'admin.dokter-kami', 'admin.artikel-berita', 'admin.paket-promo', 'admin.paket-promo.*', 'admin.beranda.*');
    $isTentangPage = request()->routeIs('admin.tentang.*');
    $activeTentangSub = match (true) {
        request()->routeIs('admin.tentang.deskripsi') => 'deskripsi-singkat',
        request()->routeIs('admin.tentang.mitra', 'admin.tentang.mitra.*') => 'mitra',
        request()->routeIs('admin.tentang.visi-misi') => 'visi-misi',
        request()->routeIs('admin.tentang.fasilitas', 'admin.tentang.fasilitas.*') => 'fasilitas',
        request()->routeIs('admin.tentang.cabang', 'admin.tentang.cabang.*') => 'cabang-klinik',
        request()->routeIs('admin.tentang.sertifikat', 'admin.tentang.sertifikat.*') => 'sertifikat',
        request()->routeIs('admin.tentang.section') => request()->route('section'),
        default => null,
    };
    $activeBerandaSub = request()->routeIs('admin.tentang-kami')
        ? 'tentang-kami'
        : (request()->routeIs('admin.layanan-kami')
            ? 'layanan-kami'
            : (request()->routeIs('admin.dokter-kami')
                ? 'dokter-kami'
                : (request()->routeIs('admin.paket-promo', 'admin.paket-promo.*')
                    ? 'paket-promo'
                    : (request()->routeIs('admin.artikel-berita')
                        ? 'artikel-berita'
                        : (request()->routeIs('admin.beranda.page') ? request()->route('page') : null)))));
    $activeModule = request()->routeIs('admin.module') ? request()->route('module') : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — CMS Landing Medilab</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>
        (function () {
            var root = document.documentElement;
            var fit = function () {
                var width = root.clientWidth;
                if (width <= 1080) {
                    root.style.setProperty('--adm-scale', '1');
                    root.style.setProperty('--adm-vh', '100vh');
                    root.style.setProperty('--adm-shell-width', '100%');
                    return;
                }
                var scale = Math.min(1, (width / 2000) * 1.02);
                root.style.setProperty('--adm-scale', String(scale));
                root.style.setProperty('--adm-shell-width', Math.min(2000, width / scale) + 'px');
                root.style.setProperty('--adm-vh', (window.innerHeight / scale) + 'px');
            };
            fit();
            window.addEventListener('resize', fit);
        })();
    </script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @stack('styles')
</head>
<body class="adm-body">
<div class="adm-shell">
    <aside class="adm-side">
        <a class="side-brand" href="{{ route('admin.dashboard') }}" aria-label="CMS Medilab — Dashboard">
            <img src="{{ asset('images/admin/logo-medilab.png') }}" alt="Medilab — Laboratorium Klinik &amp; Medialys" width="232" height="36">
        </a>

        <label class="side-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
            <input type="search" id="sideMenuSearch" placeholder="Cari menu" aria-label="Cari menu" autocomplete="off">
        </label>

        <div class="side-sep" aria-hidden="true"></div>

        <nav class="side-nav" aria-label="Navigasi admin panel">
            <div class="side-group" data-side-group>
                <p class="side-label">DASHBOARD</p>
                <a class="side-link{{ request()->routeIs('admin.dashboard') ? ' is-active' : '' }}" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7.5" height="7.5" rx="1.6"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.6"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.6"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.6"/></svg>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="side-group" data-side-group>
                <p class="side-label">HALAMAN</p>
                <button class="side-link side-link-parent{{ $isBerandaPage ? ' is-active' : '' }}" type="button" id="sideBerandaToggle" aria-expanded="{{ $isBerandaPage ? 'true' : 'false' }}" aria-controls="sideBerandaMenu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V5.5A2.5 2.5 0 0 1 6.5 3h7A2.5 2.5 0 0 1 16 5.5V20"/><path d="M2.5 20h19M16 9h2.2A2.3 2.3 0 0 1 20.5 11.3V20"/><path d="M8 7h4M8 11h4M8 15h4"/></svg>
                    <span>Beranda</span>
                    <svg class="side-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="side-sub" id="sideBerandaMenu" aria-label="Submenu Beranda" @if (! $isBerandaPage) hidden @endif>
                    <a class="side-sub-link{{ request()->routeIs('admin.hero-banner') ? ' is-active' : '' }}" href="{{ route('admin.hero-banner') }}" @if (request()->routeIs('admin.hero-banner')) aria-current="page" @endif>Hero Banner</a>
                    @foreach (\App\Http\Controllers\Admin\CmsPageController::BERANDA_PAGES as $slug => $meta)
                        @php
                            $subUrl = match ($slug) {
                                'layanan-kami' => route('admin.layanan-kami'),
                                'dokter-kami' => route('admin.dokter-kami'),
                                'paket-promo' => route('admin.paket-promo'),
                                'artikel-berita' => route('admin.artikel-berita'),
                                default => route('admin.beranda.page', ['page' => $slug]),
                            };
                        @endphp
                        <a class="side-sub-link{{ $activeBerandaSub === $slug ? ' is-active' : '' }}" href="{{ $subUrl }}" @if ($activeBerandaSub === $slug) aria-current="page" @endif>{{ $meta['title'] }}</a>
                    @endforeach
                </div>

                <button class="side-link side-link-parent{{ $isTentangPage ? ' is-active' : '' }}" type="button" id="sideTentangToggle" aria-expanded="{{ $isTentangPage ? 'true' : 'false' }}" aria-controls="sideTentangMenu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="9" cy="11" r="2"/><path d="M6 16.2a3.4 3.4 0 0 1 6 0M14.5 10h4M14.5 14h3"/></svg>
                    <span>Tentang</span>
                    <svg class="side-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="side-sub" id="sideTentangMenu" aria-label="Submenu Tentang" @if (! $isTentangPage) hidden @endif>
                    @foreach (\App\Http\Controllers\Admin\CmsPageController::TENTANG_PAGES as $slug => $meta)
                        @php
                            $tentangUrl = match ($slug) {
                                'deskripsi-singkat' => route('admin.tentang.deskripsi'),
                                'mitra' => route('admin.tentang.mitra'),
                                'visi-misi' => route('admin.tentang.visi-misi'),
                                'fasilitas' => route('admin.tentang.fasilitas'),
                                'cabang-klinik' => route('admin.tentang.cabang'),
                                'sertifikat' => route('admin.tentang.sertifikat'),
                                default => route('admin.tentang.section', ['section' => $slug]),
                            };
                        @endphp
                        <a class="side-sub-link{{ $activeTentangSub === $slug ? ' is-active' : '' }}" href="{{ $tentangUrl }}" @if ($activeTentangSub === $slug) aria-current="page" @endif>{{ $meta['title'] }}</a>
                    @endforeach
                </div>
                <button class="side-link side-link-parent{{ $isLayananPage ? ' is-active' : '' }}" type="button" id="sideLayananToggle" aria-expanded="{{ $isLayananPage ? 'true' : 'false' }}" aria-controls="sideLayananMenu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3v4.8a4.2 4.2 0 0 0 8.4 0V3"/><path d="M9.2 12v1.6a5 5 0 0 0 10 0v-1.2"/><circle cx="19.2" cy="10.4" r="2"/></svg>
                    <span>Layanan</span>
                    <svg class="side-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="side-sub" id="sideLayananMenu" aria-label="Submenu Layanan" @if (! $isLayananPage) hidden @endif>
                    <a class="side-sub-link{{ $activeLayananSub === 'daftar' ? ' is-active' : '' }}" href="{{ route('admin.layanan.index') }}" @if ($activeLayananSub === 'daftar') aria-current="page" @endif>Manajemen Layanan</a>
                    <a class="side-sub-link{{ $activeLayananSub === 'hero' ? ' is-active' : '' }}" href="{{ route('admin.layanan.hero') }}" @if ($activeLayananSub === 'hero') aria-current="page" @endif>Hero Banner</a>
                </div>
                <button class="side-link side-link-parent{{ $isDokterPage ? ' is-active' : '' }}" type="button" id="sideDokterToggle" aria-expanded="{{ $isDokterPage ? 'true' : 'false' }}" aria-controls="sideDokterMenu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8.5" r="3.2"/><path d="M2.8 19.5a6.2 6.2 0 0 1 12.4 0"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17.5 13.5a5.3 5.3 0 0 1 3.7 5"/></svg>
                    <span>Dokter</span>
                    <svg class="side-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="side-sub" id="sideDokterMenu" aria-label="Submenu Dokter" @if (! $isDokterPage) hidden @endif>
                    <a class="side-sub-link{{ $activeDokterSub === 'daftar' ? ' is-active' : '' }}" href="{{ route('admin.dokter.index') }}" @if ($activeDokterSub === 'daftar') aria-current="page" @endif>Manajemen Dokter</a>
                    <a class="side-sub-link{{ $activeDokterSub === 'hero' ? ' is-active' : '' }}" href="{{ route('admin.dokter.hero') }}" @if ($activeDokterSub === 'hero') aria-current="page" @endif>Hero Banner</a>
                </div>
                <button class="side-link side-link-parent{{ $isArtikelPage ? ' is-active' : '' }}" type="button" id="sideArtikelToggle" aria-expanded="{{ $isArtikelPage ? 'true' : 'false' }}" aria-controls="sideArtikelMenu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8.5L18 6.5V21H6z"/><path d="M14.5 3v3.5H18M9 11h6M9 14.5h6M9 18h4"/></svg>
                    <span>Artikel &amp; Berita</span>
                    <svg class="side-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="side-sub" id="sideArtikelMenu" aria-label="Submenu Artikel &amp; Berita" @if (! $isArtikelPage) hidden @endif>
                    <a class="side-sub-link{{ $activeArtikelSub === 'hero' ? ' is-active' : '' }}" href="{{ route('admin.artikel.hero') }}" @if ($activeArtikelSub === 'hero') aria-current="page" @endif>Hero Banner</a>
                    <a class="side-sub-link{{ $activeArtikelSub === 'sorotan' ? ' is-active' : '' }}" href="{{ route('admin.artikel.sorotan') }}" @if ($activeArtikelSub === 'sorotan') aria-current="page" @endif>Sorotan</a>
                    <a class="side-sub-link{{ $activeArtikelSub === 'daftar' ? ' is-active' : '' }}" href="{{ route('admin.artikel.daftar') }}" @if ($activeArtikelSub === 'daftar') aria-current="page" @endif>Daftar Artikel dan Berita</a>
                </div>
                <button class="side-link side-link-parent{{ $isHubungiPage ? ' is-active' : '' }}" type="button" id="sideHubungiToggle" aria-expanded="{{ $isHubungiPage ? 'true' : 'false' }}" aria-controls="sideHubungiMenu">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.5 6.5A2.5 2.5 0 0 1 6 4h12a2.5 2.5 0 0 1 2.5 2.5v11A2.5 2.5 0 0 1 18 20H6a2.5 2.5 0 0 1-2.5-2.5v-11Zm2.1.3 6.4 4.9 6.4-4.9H5.6Z"/></svg>
                    <span>Hubungi Kami</span>
                    <svg class="side-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="side-sub" id="sideHubungiMenu" aria-label="Submenu Hubungi Kami" @if (! $isHubungiPage) hidden @endif>
                    <a class="side-sub-link{{ $activeHubungiSub === 'hero' ? ' is-active' : '' }}" href="{{ route('admin.hubungi.hero') }}" @if ($activeHubungiSub === 'hero') aria-current="page" @endif>Hero Banner</a>
                    <a class="side-sub-link{{ $activeHubungiSub === 'kontak' ? ' is-active' : '' }}" href="{{ route('admin.hubungi.kontak') }}" @if ($activeHubungiSub === 'kontak') aria-current="page" @endif>Informasi Kontak</a>
                    <a class="side-sub-link{{ $activeHubungiSub === 'pertanyaan' ? ' is-active' : '' }}" href="{{ route('admin.hubungi.question') }}" @if ($activeHubungiSub === 'pertanyaan') aria-current="page" @endif>Kirim Pertanyaan</a>
                </div>
            </div>

            <div class="side-group" data-side-group>
                <p class="side-label">SEO</p>
                <button class="side-link side-link-btn" type="button" data-soon="SEO">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.2-4.2"/><path d="M16.8 4.6v2.2M15.7 5.7h2.2"/></svg>
                    <span>SEO</span>
                </button>
            </div>

            <div class="side-group" data-side-group>
                <p class="side-label">PENGATURAN SISTEM</p>
                <button class="side-link side-link-btn" type="button" data-soon="Manajemen User">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8.5" r="3.2"/><path d="M2.8 19.5a6.2 6.2 0 0 1 12.4 0"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17.5 13.5a5.3 5.3 0 0 1 3.7 5"/></svg>
                    <span>Manajemen User</span>
                </button>
                <button class="side-link side-link-btn" type="button" data-soon="Hak Akses">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.4"/><path d="M5.7 5.7c2.1 1.8 3.4 3.9 3.4 6.3s-1.3 4.5-3.4 6.3M18.3 5.7c-2.1 1.8-3.4 3.9-3.4 6.3s1.3 4.5 3.4 6.3"/></svg>
                    <span>Hak Akses</span>
                </button>
                <button class="side-link side-link-btn" type="button" data-soon="Log Aktivitas">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.6 12a8.4 8.4 0 1 0 2.5-6L3.5 8.2"/><path d="M3.5 4.2v4h4"/><path d="M12 7.6V12l2.8 1.8"/></svg>
                    <span>Log Aktivitas</span>
                </button>
            </div>

            <p class="side-empty" id="sideMenuEmpty" hidden>Menu tidak ditemukan.</p>
        </nav>

        <form class="side-foot" method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="side-user" type="submit" title="Klik untuk keluar dari admin panel" aria-label="Keluar dari admin panel">
                <span class="side-avatar">{{ $adminInitial }}</span>
                <span class="side-user-text">
                    <strong>{{ $adminName }}</strong>
                    <small>{{ $adminEmail }}</small>
                </span>
                <svg class="side-user-out" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/><path d="M15 8l4 4-4 4M19 12H9"/></svg>
            </button>
        </form>
    </aside>

    <div class="adm-main">
        @if ($isCmsPage)
            <header class="adm-top adm-top-crumb">
                <nav class="hb-crumb" aria-label="Breadcrumb">
                    @yield('breadcrumb')
                </nav>
                <div class="top-admin">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="9" cy="11" r="2"/><path d="M6 16.2a3.4 3.4 0 0 1 6 0M14.5 10h4M14.5 14h3"/></svg>
                    <span>{{ $adminName }} Medialys</span>
                </div>
            </header>
        @else
        <header class="adm-top">
            <label class="top-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                <input type="search" id="topSearch" placeholder="Cari konten, modul, aset..." aria-label="Cari konten, modul, aset" autocomplete="off">
            </label>

            <a class="btn-site" href="{{ url('/') }}" target="_blank" rel="noopener" aria-label="Lihat Website">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13.5 5H19v5.5"/><path d="M19 5 10.5 13.5"/><path d="M11 6.5H6.5A2.5 2.5 0 0 0 4 9v8.5A2.5 2.5 0 0 0 6.5 20H15a2.5 2.5 0 0 0 2.5-2.5V13"/></svg>
                <span>Lihat Website</span>
            </a>

            <div class="top-user" title="{{ $adminName }} — {{ $adminEmail }}">
                <span class="top-avatar">{{ $adminInitial }}</span>
                <span class="top-user-text">
                    <strong>{{ $adminName }}</strong>
                    <small>{{ $adminEmail }}</small>
                </span>
            </div>
        </header>
        @endif

        <main class="dash-main{{ $isCmsPage ? ' hb-main' : '' }}">
            @yield('content')
        </main>
    </div>
</div>

<div class="adm-toast" id="admToast" role="status" aria-live="polite"></div>
<span id="admFlash" data-flash="{{ session('success') }}" hidden></span>
<span id="admErrorFlash" data-flash="{{ $errors->first() }}" hidden></span>
<div class="adm-loading" id="admLoading" role="status" aria-live="polite" aria-busy="true" hidden>
    <div class="adm-loading-card">
        <span class="adm-spinner" aria-hidden="true"></span>
        <span class="adm-loading-copy">
            <strong>Mohon tunggu</strong>
            <small id="admLoadingLabel">Memproses permintaan...</small>
        </span>
    </div>
</div>
<div class="adm-alert-backdrop" id="admAlertBackdrop" hidden data-state="success">
    <section class="adm-alert-dialog" id="admAlert" role="alertdialog" aria-modal="true" aria-labelledby="admAlertTitle" aria-describedby="admAlertMessage">
        <span class="adm-alert-icon" id="admAlertIcon" aria-hidden="true">
            <svg class="adm-alert-symbol adm-alert-symbol-success" viewBox="0 0 48 48" fill="none"><path d="M11 24.5 20 33l17-18" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <svg class="adm-alert-symbol adm-alert-symbol-error" viewBox="0 0 48 48" fill="none"><path d="M15 15 33 33M33 15 15 33" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>
            <svg class="adm-alert-symbol adm-alert-symbol-warning" viewBox="0 0 48 48" fill="none"><path d="M24 11v17M24 36h.01" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>
            <svg class="adm-alert-symbol adm-alert-symbol-info" viewBox="0 0 48 48" fill="none"><path d="M24 21v13M24 14h.01" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>
        </span>
        <h2 id="admAlertTitle">Berhasil</h2>
        <p id="admAlertMessage"></p>
        <div class="adm-alert-actions">
            <button type="button" class="adm-alert-btn adm-alert-cancel" id="admAlertCancel" hidden>Batal</button>
            <button type="button" class="adm-alert-btn adm-alert-confirm" id="admAlertClose">Oke</button>
        </div>
    </section>
</div>
@stack('scripts')
</body>
</html>
