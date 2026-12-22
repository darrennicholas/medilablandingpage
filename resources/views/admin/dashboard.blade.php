@extends('admin.layout')

@section('title', 'Dashboard')
@section('crumb', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['label' => 'Artikel', 'value' => $stats['articles'], 'note' => 'konten terpublikasi', 'href' => url('/artikel'), 'icon' => 'article', 'external' => true],
            ['label' => 'Layanan', 'value' => $stats['services'], 'note' => 'layanan kesehatan aktif', 'href' => url('/layanan'), 'icon' => 'service', 'external' => true],
            ['label' => 'Dokter', 'value' => $stats['doctors'], 'note' => 'dokter terdaftar', 'href' => url('/dokter'), 'icon' => 'doctor', 'external' => true],
            ['label' => 'Pesan Masuk', 'value' => $stats['messages'], 'note' => $stats['today'] . ' pesan hari ini', 'href' => route('admin.messages'), 'icon' => 'message', 'external' => false],
        ];
        $pages = [
            ['name' => 'Beranda', 'desc' => 'Hero, layanan, dokter, promo & artikel', 'href' => url('/')],
            ['name' => 'Tentang Kami', 'desc' => 'Profil, visi & misi, fasilitas, cabang', 'href' => url('/tentang')],
            ['name' => 'Layanan', 'desc' => '10 layanan & 10 halaman detail', 'href' => url('/layanan')],
            ['name' => 'Dokter', 'desc' => 'Daftar dokter & jadwal praktik', 'href' => url('/dokter')],
            ['name' => 'Artikel & Berita', 'desc' => 'Artikel sorotan, grid, detail artikel', 'href' => url('/artikel')],
            ['name' => 'Hubungi Kami', 'desc' => 'Form kontak & informasi klinik', 'href' => url('/hubungi-kami')],
        ];
    @endphp

    <section class="adm-hero">
        <div class="adm-hero-copy">
            <p class="adm-eyebrow">CMS Landing Page</p>
            <h2>Selamat datang, {{ auth()->user()->name ?? 'Admin' }}.</h2>
            <p>Pantau konten landing page dan pesan masuk dari pengunjung PT Prima Indo Medilab dalam satu tempat.</p>
        </div>
        <a class="adm-hero-btn" href="{{ url('/') }}" target="_blank" rel="noopener">
            <span>Buka Landing Page</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
        </a>
    </section>

    <section class="adm-stats" aria-label="Ringkasan konten">
        @foreach ($cards as $card)
            <a class="adm-stat" href="{{ $card['href'] }}" @if ($card['external']) target="_blank" rel="noopener" @endif>
                <span class="adm-stat-icon" aria-hidden="true">
                    @if ($card['icon'] === 'article')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3.5h9l3.5 3.5v13.5H6z"/><path d="M15 3.5V7h3.5M9 11.5h6M9 15h6M9 18.2h4"/></svg>
                    @elseif ($card['icon'] === 'service')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5v17M3.5 12h17"/><circle cx="12" cy="12" r="9"/></svg>
                    @elseif ($card['icon'] === 'doctor')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.3 8.8 8.8 0 0 1-3.4-.7L3.5 21l1.7-5A8 8 0 0 1 4 11.5 8.4 8.4 0 0 1 12.5 3.2 8.4 8.4 0 0 1 21 11.5Z"/><path d="M8.5 10.7h7M8.5 14h4.5"/></svg>
                    @endif
                </span>
                <span class="adm-stat-body">
                    <span class="adm-stat-label">{{ $card['label'] }}</span>
                    <strong class="adm-stat-value">{{ $card['value'] }}</strong>
                    <span class="adm-stat-note">{{ $card['note'] }}</span>
                </span>
                <svg class="adm-stat-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </a>
        @endforeach
    </section>

    <div class="adm-grid">
        <section class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h2>Pesan Masuk Terbaru</h2>
                    <p>Pertanyaan dan permintaan dari form Hubungi Kami.</p>
                </div>
                <a class="adm-link-more" href="{{ route('admin.messages') }}">Lihat semua
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>

            @if ($recent->isEmpty())
                <div class="adm-empty">
                    <span class="adm-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.3 8.8 8.8 0 0 1-3.4-.7L3.5 21l1.7-5A8 8 0 0 1 4 11.5 8.4 8.4 0 0 1 12.5 3.2 8.4 8.4 0 0 1 21 11.5Z"/></svg>
                    </span>
                    <h3>Belum ada pesan masuk</h3>
                    <p>Pesan yang dikirim pengunjung lewat halaman Hubungi Kami akan muncul di sini.</p>
                    <a class="adm-btn-soft" href="{{ url('/hubungi-kami') }}" target="_blank" rel="noopener">Buka Form Hubungi Kami</a>
                </div>
            @else
                <ul class="adm-recent">
                    @foreach ($recent as $m)
                        <li class="adm-recent-item">
                            <span class="adm-avatar adm-avatar-soft">{{ strtoupper(substr($m->nama, 0, 1)) }}</span>
                            <div class="adm-recent-main">
                                <div class="adm-recent-top">
                                    <strong>{{ $m->nama }}</strong>
                                    <span class="adm-badge">{{ $m->layanan }}</span>
                                    <time datetime="{{ $m->created_at->toIso8601String() }}">{{ $m->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</time>
                                </div>
                                <p class="adm-recent-contact">{{ $m->email }}@if ($m->perusahaan) · {{ $m->perusahaan }}@endif</p>
                                <p class="adm-recent-msg">{{ \Illuminate\Support\Str::limit($m->pesan, 140) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="adm-panel adm-panel-pages">
            <div class="adm-panel-head">
                <div>
                    <h2>Akses Cepat Halaman</h2>
                    <p>Pratinjau halaman publik landing page.</p>
                </div>
            </div>
            <ul class="adm-pages">
                @foreach ($pages as $p)
                    <li>
                        <a href="{{ $p['href'] }}" target="_blank" rel="noopener">
                            <span class="adm-page-dot" aria-hidden="true"></span>
                            <span class="adm-page-text"><strong>{{ $p['name'] }}</strong><small>{{ $p['desc'] }}</small></span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
