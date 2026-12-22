@extends('admin.layout')

@section('title', 'Pesan Masuk')
@section('crumb', 'Pesan Masuk')
@section('heading', 'Pesan Masuk')

@section('content')
    <section class="adm-inbox-head">
        <div>
            <p class="adm-eyebrow">Form Hubungi Kami</p>
            <h2>{{ $messages->total() }} pesan tercatat</h2>
            <p>Semua pertanyaan dan permintaan kerja sama yang dikirim pengunjung melalui halaman Hubungi Kami.</p>
        </div>
        <a class="adm-btn-soft" href="{{ route('admin.dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </section>

    @if ($messages->isEmpty())
        <section class="adm-panel">
            <div class="adm-empty adm-empty-lg">
                <span class="adm-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.3 8.8 8.8 0 0 1-3.4-.7L3.5 21l1.7-5A8 8 0 0 1 4 11.5 8.4 8.4 0 0 1 12.5 3.2 8.4 8.4 0 0 1 21 11.5Z"/></svg>
                </span>
                <h3>Belum ada pesan masuk</h3>
                <p>Pesan dari pengunjung akan otomatis tampil di halaman ini setelah formulir Hubungi Kami dikirim.</p>
                <a class="adm-btn-soft" href="{{ url('/hubungi-kami') }}" target="_blank" rel="noopener">Buka Form Hubungi Kami</a>
            </div>
        </section>
    @else
        <section class="adm-msgs" aria-label="Daftar pesan masuk">
            @foreach ($messages as $m)
                <article class="adm-msg">
                    <header class="adm-msg-head">
                        <span class="adm-avatar adm-avatar-lg">{{ strtoupper(substr($m->nama, 0, 1)) }}</span>
                        <div class="adm-msg-meta">
                            <h3>{{ $m->nama }} <span class="adm-badge">{{ $m->layanan }}</span></h3>
                            <p class="adm-msg-contact">
                                <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>
                                <span aria-hidden="true">•</span>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $m->telepon) }}">{{ $m->telepon }}</a>
                                @if ($m->perusahaan)
                                    <span aria-hidden="true">•</span>
                                    <span>{{ $m->perusahaan }}</span>
                                @endif
                            </p>
                        </div>
                        <time datetime="{{ $m->created_at->toIso8601String() }}">{{ $m->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}<br><span>{{ $m->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</span></time>
                    </header>
                    <p class="adm-msg-body">{{ $m->pesan }}</p>
                </article>
            @endforeach
        </section>

        @if ($messages->hasPages())
            <nav class="adm-pager" aria-label="Navigasi halaman pesan">
                @if ($messages->onFirstPage())
                    <span class="is-disabled">← Sebelumnya</span>
                @else
                    <a href="{{ $messages->previousPageUrl() }}">← Sebelumnya</a>
                @endif
                <span class="adm-pager-info">Halaman {{ $messages->currentPage() }} dari {{ $messages->lastPage() }}</span>
                @if ($messages->hasMorePages())
                    <a href="{{ $messages->nextPageUrl() }}">Berikutnya →</a>
                @else
                    <span class="is-disabled">Berikutnya →</span>
                @endif
            </nav>
        @endif
    @endif
@endsection
