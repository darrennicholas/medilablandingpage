@extends('admin.layout')

@section('title', 'Manajemen Dokter')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.dokter.index') }}">Dokter</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Manajemen Dokter</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/dokter-cms.js'])
@endpush

@section('content')
    @php
        $editSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4.2L19 9.2 14.8 5 4 15.8V20Z"/><path d="m12.8 7 4.2 4.2"/></svg>';
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
        $pinSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>';
    @endphp

    <div class="hb-page layanan-cms-page dokter-cms-page dokter-manage-page" id="dkPage" data-reorder-url="{{ route('admin.dokter.reorder') }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">DOKTER</p>
                <h1 class="hb-title">Manajemen Dokter</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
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

        <div class="hb-panel lc-panel">
            <div class="lc-panel-head">
                <h2 class="hb-section-title">Daftar Dokter</h2>
                <a class="hb-add-action" id="dkAdd" href="{{ route('admin.dokter.create') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    <span>Tambah Dokter</span>
                </a>
            </div>

            <div class="ly-body lc-body">
                <div class="ly-empty" id="dkEmpty" @if (count($itemsData) > 0) hidden @endif>
                    <p class="ly-empty-title">Belum ada dokter</p>
                    <p class="ly-empty-sub">Tambahkan dokter.</p>
                </div>

                <div class="lc-table-wrap" id="dkTableWrap" @if (count($itemsData) === 0) hidden @endif>
                    <div class="ly-toolbar lc-toolbar">
                        <label class="ly-search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                            <input type="search" id="dkSearch" placeholder="Cari nama dokter" aria-label="Cari nama dokter" autocomplete="off">
                        </label>
                        <button type="button" class="ly-status-btn" id="dkStatusBtn" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                            <span>Status</span>
                        </button>
                    </div>

                    <div class="lc-table" role="table" aria-label="Daftar dokter">
                        <div class="lc-thead" role="row">
                            <span role="columnheader">Aksi</span>
                            <span role="columnheader">Urutan</span>
                            <span role="columnheader">Gambar</span>
                            <span role="columnheader">Lokasi</span>
                            <span role="columnheader">Nama Dokter</span>
                            <span role="columnheader">Status</span>
                            <span role="columnheader">Tanggal</span>
                        </div>
                        <div class="lc-rows" id="dkRows">
                            @foreach ($itemsData as $it)
                                <div class="lc-row" data-row role="row" data-id="{{ $it['id'] }}" data-search="{{ strtolower($it['name'] . ' ' . $it['specialization'] . ' ' . implode(' ', $it['locations'])) }}" data-status="{{ $it['status'] }}">
                                    <div class="lc-cell lc-actions">
                                        <a class="lc-icon-btn is-edit" href="{{ $it['edit_url'] }}" aria-label="Edit {{ $it['name'] }}" title="Edit">{!! $editSvg !!}</a>
                                        <button type="button" class="lc-icon-btn is-delete" data-dk-delete="{{ $it['delete_url'] }}" data-name="{{ $it['name'] }}" aria-label="Hapus {{ $it['name'] }}" title="Hapus">{!! $trashSvg !!}</button>
                                    </div>
                                    <div class="lc-cell lc-order ly-urutan">
                                        <button type="button" class="ly-move" data-dk-move="1" aria-label="Turunkan urutan {{ $it['name'] }}" title="Turunkan">{!! $chevDown !!}</button>
                                        <span class="ly-order-num">{{ $loop->iteration }}</span>
                                        <button type="button" class="ly-move" data-dk-move="-1" aria-label="Naikkan urutan {{ $it['name'] }}" title="Naikkan">{!! $chevUp !!}</button>
                                    </div>
                                    <div class="lc-cell lc-thumb">
                                        @if ($it['image_url'])
                                            <img src="{{ $it['image_url'] }}" alt="" loading="lazy">
                                        @else
                                            <span class="lc-thumb-empty" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></span>
                                        @endif
                                    </div>
                                    <div class="lc-cell lc-loc" role="cell">
                                        @if (count($it['locations']))
                                            {!! $pinSvg !!}<span>{{ implode(', ', $it['locations']) }}</span>
                                        @else
                                            <span class="lc-muted">—</span>
                                        @endif
                                    </div>
                                    <div class="lc-cell lc-name" role="cell">
                                        <strong>{{ $it['name'] }}</strong>
                                        @if ($it['specialization'] !== '')
                                            <small class="dk-list-spec">{{ $it['specialization'] }}</small>
                                        @endif
                                    </div>
                                    <div class="lc-cell lc-badge" role="cell"><span class="ly-badge{{ $it['status'] === 'published' ? '' : ' is-draft' }}">{{ $it['status_label'] }}</span></div>
                                    <div class="lc-cell lc-meta" role="cell">
                                        <small>Dibuat: {{ $it['created_text'] }}</small>
                                        <small>Diperbarui: {{ $it['updated_text'] }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <p class="ly-noresult" id="dkNoResult" hidden>Tidak ada dokter yang cocok.</p>

                    <div class="ly-pagination" id="dkPagination">
                        <div class="ly-pager-btns" id="dkPagerBtns"></div>
                        <p class="ly-pager-info" id="dkPagerInfo"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
