@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    @php
        $gridIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/></svg>';
        $arrowIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 12h15M13.5 6l6 6-6 6"/></svg>';
        $cards = [
            ['title' => 'TOTAL LAYANAN', 'value' => $stats['services'], 'publish' => $stats['services_publish'], 'draft' => $stats['services_draft'], 'search' => 'total layanan services'],
            ['title' => 'TOTAL DOKTER', 'value' => $stats['doctors'], 'publish' => $stats['doctors_publish'], 'draft' => $stats['doctors_draft'], 'search' => 'total dokter doctors'],
            ['title' => 'TOTAL CABANG KLINIK', 'value' => $stats['branches'], 'publish' => $stats['branches_publish'], 'draft' => $stats['branches_draft'], 'search' => 'total cabang klinik branches'],
            ['title' => 'TOTAL ARTIKEL DAN BERITA', 'value' => $stats['articles'], 'publish' => $stats['articles_publish'], 'draft' => $stats['articles_draft'], 'search' => 'total artikel dan berita articles'],
        ];
    @endphp

    <section class="dash-welcome">
        <div class="dash-greeting">
            <p class="dash-hello">Selamat datang,</p>
            <h1 class="dash-title">{{ auth()->user()->name ?? 'Admin' }}!</h1>
            <p class="dash-sub">Kelola konten dan pantau aktivitas website Medilab melalui dashboard ini.</p>
        </div>

        <form class="dash-period" method="GET" action="{{ route('admin.dashboard') }}" aria-label="Filter periode">
            <label class="date-field">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                <input type="text" name="start" value="{{ $periodStart }}" placeholder="DD/MM/YY" inputmode="numeric" maxlength="8" autocomplete="off" aria-label="Tanggal mulai periode">
            </label>
            <span class="period-dash" aria-hidden="true">—</span>
            <label class="date-field">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                <input type="text" name="end" value="{{ $periodEnd }}" placeholder="DD/MM/YY" inputmode="numeric" maxlength="8" autocomplete="off" aria-label="Tanggal akhir periode">
            </label>
            <button class="btn-period" type="submit">Terapkan Periode</button>
        </form>
    </section>

    <div class="dash-layout">
        <div class="dash-stats">
            @foreach ($cards as $card)
                <article class="stat-card dash-searchable" data-search="{{ $card['search'] }}">
                    <div class="card-head">
                        <h2 class="stat-title">{{ $card['title'] }}</h2>
                        <span class="card-badge">{!! $gridIcon !!}</span>
                    </div>
                    <p class="stat-value">{{ $card['value'] }}</p>
                    <p class="stat-meta">
                        <span>{{ $card['publish'] }} Publish</span>
                        <i aria-hidden="true">|</i>
                        <span>{{ $card['draft'] }} Draft</span>
                    </p>
                </article>
            @endforeach

            <a class="stat-card stat-span is-plain stat-link dash-searchable" href="{{ route('admin.messages') }}" data-search="pesan masuk messages inbox" title="Lihat pesan masuk">
                <div class="card-head">
                    <h2 class="stat-title">Pesan Masuk</h2>
                    <span class="card-badge">{!! $gridIcon !!}</span>
                </div>
                <p class="stat-value">{{ $stats['messages'] }}</p>
                <p class="stat-meta">
                    <span>{{ $stats['messages'] }} Masuk</span>
                    <i aria-hidden="true">|</i>
                    <span>{{ $stats['messages_today'] }} Hari Ini</span>
                </p>
            </a>
        </div>

        <div class="dash-side">
            <section class="card shortcut-card dash-searchable" data-search="pintasan tambah layanan dokter artikel berita promo" aria-labelledby="shortcut-title">
                <div class="card-head">
                    <h2 class="shortcut-title" id="shortcut-title">Pintasan</h2>
                    <span class="card-badge">{!! $gridIcon !!}</span>
                </div>

                <ul class="shortcut-list">
                    <li data-search="tambah layanan">
                        <button class="shortcut-item" type="button" data-soon="Tambah Layanan">
                            <span class="shortcut-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3v4.8a4.2 4.2 0 0 0 8.4 0V3"/><path d="M9.2 12v1.6a5 5 0 0 0 10 0v-1.2"/><circle cx="19.2" cy="10.4" r="2"/></svg>
                            </span>
                            <span>Tambah Layanan</span>
                            <span class="shortcut-arrow">{!! $arrowIcon !!}</span>
                        </button>
                    </li>
                    <li data-search="tambah dokter">
                        <button class="shortcut-item" type="button" data-soon="Tambah Dokter">
                            <span class="shortcut-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8.5" r="3.2"/><path d="M2.8 19.5a6.2 6.2 0 0 1 12.4 0"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17.5 13.5a5.3 5.3 0 0 1 3.7 5"/></svg>
                            </span>
                            <span>Tambah Dokter</span>
                            <span class="shortcut-arrow">{!! $arrowIcon !!}</span>
                        </button>
                    </li>
                    <li data-search="tambah artikel dan berita">
                        <button class="shortcut-item" type="button" data-soon="Tambah Artikel dan Berita">
                            <span class="shortcut-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8.5L18 6.5V21H6z"/><path d="M14.5 3v3.5H18M9 11h6M9 14.5h6M9 18h4"/></svg>
                            </span>
                            <span>Tambah Artikel dan Berita</span>
                            <span class="shortcut-arrow">{!! $arrowIcon !!}</span>
                        </button>
                    </li>
                    <li data-search="tambah promo">
                        <button class="shortcut-item" type="button" data-soon="Tambah Promo">
                            <span class="shortcut-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.9 8.6a4 4 0 0 1 4.7-4.7 4 4 0 0 1 6.8 0 4 4 0 0 1 4.7 4.7 4 4 0 0 1 0 6.8 4 4 0 0 1-4.7 4.7 4 4 0 0 1-6.8 0 4 4 0 0 1-4.7-4.7 4 4 0 0 1 0-6.8Z"/><path d="m15 9-6 6"/><circle cx="9" cy="9" r=".9" fill="currentColor" stroke="none"/><circle cx="15" cy="15" r=".9" fill="currentColor" stroke="none"/></svg>
                            </span>
                            <span>Tambah Promo</span>
                            <span class="shortcut-arrow">{!! $arrowIcon !!}</span>
                        </button>
                    </li>
                </ul>
            </section>

            <article class="stat-card activity-card is-plain dash-searchable" data-search="aktivitas activity log">
                <div class="card-head">
                    <h2 class="stat-title">Aktivitas</h2>
                    <span class="card-badge">{!! $gridIcon !!}</span>
                </div>
                <p class="stat-value">{{ $stats['activities'] }}</p>
                <p class="stat-meta">
                    <span>{{ $stats['activities_today'] }} Hari Ini</span>
                    <i aria-hidden="true">|</i>
                    <span>{{ max(0, $stats['activities'] - $stats['activities_today']) }} Sebelumnya</span>
                </p>
            </article>
        </div>
    </div>
@endsection
