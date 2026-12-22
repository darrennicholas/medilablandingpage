@php($inboxCount = \App\Models\ContactMessage::count())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') — CMS Landing Medilab</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    @vite(['resources/css/admin.css'])
</head>
<body class="adm-body">
<div class="adm-shell">
    <aside class="adm-side">
        <a class="adm-brand" href="{{ route('admin.dashboard') }}">
            <span class="adm-tile"><img src="{{ asset('images/admin/medilab-mark.png') }}" alt="Logo Medilab" width="40" height="40"></span>
            <span class="adm-brand-text"><strong>CMS Landing</strong><small>PT Prima Indo Medilab</small></span>
        </a>

        <nav class="adm-nav" aria-label="Navigasi admin panel">
            <p class="adm-nav-label">Panel</p>
            <a class="adm-link{{ request()->routeIs('admin.dashboard') ? ' is-active' : '' }}" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7.5" height="7.5" rx="2"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="2"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="2"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="2"/></svg>
                <span>Dashboard</span>
            </a>
            <a class="adm-link{{ request()->routeIs('admin.messages') ? ' is-active' : '' }}" href="{{ route('admin.messages') }}" @if(request()->routeIs('admin.messages')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.3 8.8 8.8 0 0 1-3.4-.7L3.5 21l1.7-5A8 8 0 0 1 4 11.5 8.4 8.4 0 0 1 12.5 3.2 8.4 8.4 0 0 1 21 11.5Z"/><path d="M8.5 10.7h7M8.5 14h4.5"/></svg>
                <span>Pesan Masuk</span>
                <span class="adm-count">{{ $inboxCount }}</span>
            </a>

            <p class="adm-nav-label">Halaman Publik</p>
            <a class="adm-link" href="{{ url('/') }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 10.5 12 3.5l8.5 7"/><path d="M5.5 9.5V20h13V9.5"/><path d="M10 20v-5.5h4V20"/></svg>
                <span>Beranda</span>
            </a>
            <a class="adm-link" href="{{ url('/tentang') }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 10.8v5.4M12 7.6v.2"/></svg>
                <span>Tentang</span>
            </a>
            <a class="adm-link" href="{{ url('/layanan') }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.5v17M3.5 12h17"/><circle cx="12" cy="12" r="9"/></svg>
                <span>Layanan</span>
            </a>
            <a class="adm-link" href="{{ url('/dokter') }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                <span>Dokter</span>
            </a>
            <a class="adm-link" href="{{ url('/artikel') }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3.5h9l3.5 3.5v13.5H6z"/><path d="M15 3.5V7h3.5M9 11.5h6M9 15h6M9 18.2h4"/></svg>
                <span>Artikel</span>
            </a>
            <a class="adm-link" href="{{ url('/hubungi-kami') }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16.9v2.8a1.9 1.9 0 0 1-2.1 1.9 18.8 18.8 0 0 1-8.2-2.9 18.5 18.5 0 0 1-5.7-5.7A18.8 18.8 0 0 1 2.1 4.8 1.9 1.9 0 0 1 4 2.7h2.8a1.9 1.9 0 0 1 1.9 1.6c.12.9.34 1.8.66 2.66a1.9 1.9 0 0 1-.43 2l-1.2 1.2a15.2 15.2 0 0 0 5.7 5.7l1.2-1.2a1.9 1.9 0 0 1 2-.43c.86.32 1.76.54 2.66.66A1.9 1.9 0 0 1 21 16.9Z"/></svg>
                <span>Hubungi Kami</span>
            </a>
        </nav>

        <div class="adm-side-foot">
            <div class="adm-user">
                <span class="adm-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <span class="adm-user-text"><strong>{{ auth()->user()->name ?? 'Admin' }}</strong><small>{{ auth()->user()->email ?? '' }}</small></span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="adm-logout" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/><path d="M15 8l4 4-4 4M19 12H9"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="adm-main">
        <header class="adm-top">
            <div class="adm-top-title">
                <p class="adm-crumb">Admin Panel <span>/</span> @yield('crumb', 'Dashboard')</p>
                <h1>@yield('heading', 'Dashboard')</h1>
            </div>
            <a class="adm-ghost" href="{{ url('/') }}" target="_blank" rel="noopener">
                <span>Lihat Website</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </a>
        </header>

        <main class="adm-content">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
