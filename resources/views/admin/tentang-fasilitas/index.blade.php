@extends('admin.layout')

@section('title', 'Fasilitas')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.tentang.deskripsi') }}">Tentang</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Fasilitas</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/tentang-fasilitas.js'])
@endpush

@section('content')
    @php
        $editSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4.2L19 9.2 14.8 5 4 15.8V20Z"/><path d="m12.8 7 4.2 4.2"/></svg>';
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    @endphp

    <div class="hb-page tentang-fasilitas-cms-page" id="tfPage" data-reorder-url="{{ route('admin.tentang.fasilitas.reorder') }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">TENTANG</p>
                <h1 class="hb-title">Fasilitas</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/tentang') }}#fasilitas" target="_blank" rel="noopener">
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

        <div class="hb-layout">
            <form class="hb-panel" id="tfForm" method="POST" action="{{ route('admin.tentang.fasilitas.save') }}" novalidate>
                @csrf

                <div class="hb-sections">
                    <div class="tf-sec-grid">
                        <section class="hb-section tf-sec-title">
                            <h2 class="hb-section-title">Judul</h2>
                            <div class="hb-editor">
                                <div class="hb-toolbar" role="toolbar" aria-label="Format judul fasilitas">
                                    <button type="button" class="hb-tool" data-tf-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>
                                    <button type="button" class="hb-tool" data-tf-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>
                                    <button type="button" class="hb-tool" data-tf-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>
                                    <button type="button" class="hb-tool" data-tf-cmd="green" aria-label="Teks hijau" title="Teks hijau"><span class="tf-tool-green" aria-hidden="true">G</span></button>
                                    <button type="button" class="hb-tool" data-tf-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>
                                </div>
                                <div class="hb-editor-area tf-editor-area" id="tfTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Fasilitas" data-placeholder="Masukkan judul fasilitas">{!! $titleValue !!}</div>
                            </div>
                            <input type="hidden" name="title" id="tfTitleInput" value="{{ $titleValue }}">
                            <p class="tf-editor-hint">Pilih teks lalu klik tombol <strong>G</strong> untuk memberi warna hijau.</p>
                            @error('title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <div class="tf-sec-aside">
                            <section class="hb-section">
                                <h2 class="hb-section-title">Label</h2>
                                <input class="tf-input" type="text" id="tfLabel" name="label" value="{{ $labelValue }}" placeholder="FASILITAS KLINIK" maxlength="100">
                                @error('label')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>
                            <section class="hb-section">
                                <h2 class="hb-section-title">Deskripsi</h2>
                                <textarea class="hb-textarea tf-desc" id="tfDesc" name="description" rows="4" placeholder="Masukkan deskripsi fasilitas">{{ $descValue }}</textarea>
                                @error('description')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>
                        </div>
                    </div>

                    <section class="hb-section tf-list-section">
                        <div class="hb-section-head hb-section-head-row">
                            <h2 class="hb-section-title">Fasilitas</h2>
                            <a class="hb-add-action" id="tfAdd" href="{{ route('admin.tentang.fasilitas.create') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                <span>Tambah Fasilitas</span>
                            </a>
                        </div>

                        <div class="ly-body">
                            <div class="ly-empty" id="tfEmpty" @if (count($itemsData) > 0) hidden @endif>
                                <p class="ly-empty-title">Belum ada fasilitas</p>
                                <p class="ly-empty-sub">Tambahkan fasilitas.</p>
                            </div>

                            <div class="tf-table-wrap" id="tfTableWrap" @if (count($itemsData) === 0) hidden @endif>
                                <div class="ly-toolbar tf-toolbar">
                                    <label class="ly-search">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                        <input type="search" id="tfSearch" placeholder="Cari nama fasilitas" aria-label="Cari nama fasilitas" autocomplete="off">
                                    </label>
                                    <button type="button" class="ly-status-btn" id="tfStatusBtn" aria-pressed="false">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                        <span>Status</span>
                                    </button>
                                </div>

                                <div class="tf-table" role="table" aria-label="Daftar fasilitas">
                                    <div class="tf-thead" role="row">
                                        <span role="columnheader">Aksi</span>
                                        <span role="columnheader">Urutan</span>
                                        <span role="columnheader">Gambar</span>
                                        <span role="columnheader">Fasilitas</span>
                                        <span role="columnheader">Status</span>
                                        <span role="columnheader">Tanggal</span>
                                    </div>
                                    <div class="tf-rows" id="tfRows">
                                        @foreach ($itemsData as $it)
                                            <div class="tf-row" data-row role="row" data-id="{{ $it['id'] }}" data-search="{{ strtolower($it['name'] . ' ' . $it['alt']) }}" data-status="{{ $it['status'] }}">
                                                <div class="tf-cell tf-actions">
                                                    <a class="tf-icon-btn is-edit" href="{{ $it['edit_url'] }}" aria-label="Edit {{ $it['name'] }}" title="Edit">{!! $editSvg !!}</a>
                                                    <button type="button" class="tf-icon-btn is-delete" data-tf-delete="{{ $it['delete_url'] }}" data-name="{{ $it['name'] }}" aria-label="Hapus {{ $it['name'] }}" title="Hapus">{!! $trashSvg !!}</button>
                                                </div>
                                                <div class="tf-cell tf-order ly-urutan">
                                                    <button type="button" class="ly-move" data-tf-move="1" aria-label="Turunkan urutan {{ $it['name'] }}" title="Turunkan">{!! $chevDown !!}</button>
                                                    <span class="ly-order-num">{{ $loop->iteration }}</span>
                                                    <button type="button" class="ly-move" data-tf-move="-1" aria-label="Naikkan urutan {{ $it['name'] }}" title="Naikkan">{!! $chevUp !!}</button>
                                                </div>
                                                <div class="tf-cell tf-thumb">
                                                    @if ($it['image_url'])
                                                        <img src="{{ $it['image_url'] }}" alt="" loading="lazy">
                                                    @else
                                                        <span class="tf-thumb-empty" aria-hidden="true">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg>
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="tf-cell tf-name" role="cell">
                                                    <strong>{{ $it['name'] }}</strong>
                                                    <small class="{{ $it['alt'] === '' ? 'is-empty' : '' }}">{{ $it['alt'] !== '' ? $it['alt'] : 'Belum ada teks alternatif' }}</small>
                                                </div>
                                                <div class="tf-cell tf-badge" role="cell"><span class="ly-badge{{ $it['status'] === 'published' ? '' : ' is-draft' }}">{{ $it['status_label'] }}</span></div>
                                                <div class="tf-cell tf-meta" role="cell">
                                                    <small>Dibuat: {{ $it['created_text'] }}</small>
                                                    <small>Diperbarui: {{ $it['updated_text'] }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <p class="ly-noresult" id="tfNoResult" hidden>Tidak ada fasilitas yang cocok.</p>

                                <div class="ly-pagination" id="tfPagination">
                                    <div class="ly-pager-btns" id="tfPagerBtns"></div>
                                    <p class="ly-pager-info" id="tfPagerInfo"></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="hb-form-foot">
                    <button type="button" class="hb-btn hb-btn-soft" id="tfCancel">Batal</button>
                    <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                    <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                </div>
            </form>

            <aside class="hb-preview-card tf-preview-card" aria-labelledby="tfPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="tfPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage" id="tfPreviewStage">
                    <div class="hb-preview-viewport" id="tfPreviewViewport">
                        <div class="hb-preview-canvas tf-preview-canvas" id="tfPreviewCanvas">
                            <div class="tfp-wrap">
                                <div class="tfp-head">
                                    <div class="tfp-heading">
                                        <p class="tfp-label" id="tfPreviewLabel"></p>
                                        <div class="tfp-title" id="tfPreviewTitle"></div>
                                    </div>
                                    <p class="tfp-desc" id="tfPreviewDesc"></p>
                                </div>
                                <div class="tfp-body">
                                    <div class="tfp-tabs" id="tfPreviewTabs" role="tablist" aria-label="Preview fasilitas"></div>
                                    <figure class="tfp-photo" id="tfPreviewPhoto">
                                        <img id="tfPreviewImg" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Tentang</span>
                    <span>Bagian Fasilitas Klinik</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="tfFasilitasData">{!! json_encode($itemsData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
