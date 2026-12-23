@extends('admin.layout')

@section('title', 'Pesan Masuk')

@section('content')
    <section class="dash-welcome inbox-welcome">
        <div class="dash-greeting">
            <p class="dash-hello">Hubungi Kami</p>
            <h1 class="dash-title inbox-title">Pesan Masuk</h1>
            <p class="dash-sub">{{ $messages->total() }} pesan tercatat dari form Hubungi Kami.</p>
        </div>
        <a class="btn-site btn-back" href="{{ route('admin.dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19.5 12h-15M10.5 6l-6 6 6 6"/></svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </section>

    @if ($messages->isEmpty())
        <section class="card empty-state">
            <span class="empty-ic" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.3 8.8 8.8 0 0 1-3.4-.7L3.5 21l1.7-5A8 8 0 0 1 4 11.5 8.4 8.4 0 0 1 12.5 3.2 8.4 8.4 0 0 1 21 11.5Z"/></svg>
            </span>
            <h2>Belum ada pesan masuk</h2>
            <p>Pesan dari pengunjung akan otomatis tampil di sini setelah formulir Hubungi Kami dikirim.</p>
            <a class="btn-site" href="{{ url('/hubungi-kami') }}" target="_blank" rel="noopener">Buka Form Hubungi Kami</a>
        </section>
    @else
        <div class="msg-list">
            @foreach ($messages as $m)
                <article class="card msg-item">
                    <header class="msg-head">
                        <span class="msg-avatar">{{ strtoupper(substr($m->nama, 0, 1)) }}</span>
                        <div class="msg-meta">
                            <h2 class="msg-name">{{ $m->nama }} <span class="msg-badge">{{ $m->layanan }}</span></h2>
                            <p class="msg-contact">
                                <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>
                                <i aria-hidden="true">•</i>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $m->telepon) }}">{{ $m->telepon }}</a>
                                @if ($m->perusahaan)
                                    <i aria-hidden="true">•</i>
                                    <span>{{ $m->perusahaan }}</span>
                                @endif
                            </p>
                        </div>
                        <time class="msg-time" datetime="{{ $m->created_at->toIso8601String() }}">
                            {{ $m->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}
                            <small>{{ $m->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</small>
                        </time>
                    </header>
                    <p class="msg-body">{{ $m->pesan }}</p>
                </article>
            @endforeach
        </div>

        @if ($messages->hasPages())
            <nav class="pager" aria-label="Navigasi halaman pesan">
                @if ($messages->onFirstPage())
                    <span class="is-disabled">← Sebelumnya</span>
                @else
                    <a href="{{ $messages->previousPageUrl() }}">← Sebelumnya</a>
                @endif
                <span class="pager-info">Halaman {{ $messages->currentPage() }} dari {{ $messages->lastPage() }}</span>
                @if ($messages->hasMorePages())
                    <a href="{{ $messages->nextPageUrl() }}">Berikutnya →</a>
                @else
                    <span class="is-disabled">Berikutnya →</span>
                @endif
            </nav>
        @endif
    @endif
@endsection
