@extends('admin.layout')

@section('title', 'Daftar Artikel dan Berita')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.artikel.hero') }}">Artikel &amp; Berita</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Daftar Artikel dan Berita</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/daftar-artikel.js'])
@endpush

@section('content')
    @php
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $editSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z"/><path d="m13.5 6.5 4 4"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
        $firstKey = $articlesData[0]['key'] ?? '';
        $firstDetailImage = $articlesData[0]['detail_image_url'] ?? asset('images/artikel/artikel-hero.webp');

        $toolbar = '<div class="hb-toolbar" role="toolbar" aria-label="Format judul">'
            . '<button type="button" class="hb-tool" data-ad-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>'
            . '<button type="button" class="hb-tool" data-ad-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>'
            . '<button type="button" class="hb-tool" data-ad-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>'
            . '<button type="button" class="hb-tool" data-ad-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>'
            . '<button type="button" class="hb-tool" data-ad-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>'
            . '</div>';
    @endphp

    <div class="hb-page artikel-cms-page artikel-sorotan-page artikel-daftar-page" id="adPage" data-default-image="{{ asset('images/artikel/artikel-1.webp') }}" data-default-detail-image="{{ asset('images/artikel/artikel-hero.webp') }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">ARTIKEL &amp; BERITA</p>
                <h1 class="hb-title">Daftar Artikel dan Berita</h1>
                <p class="hb-subtitle">Kelola profil perusahaan, mitra, dan informasi fasilitas.</p>
            </div>
            <a class="hb-preview-link" href="{{ url('/artikel') }}" target="_blank" rel="noopener">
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
            <div class="sj-left">
                <div class="sj-tabs" role="tablist" aria-label="Tab konten daftar artikel dan berita">
                    <button type="button" class="sj-tab is-active" id="adTabKartu" role="tab" aria-selected="true" aria-controls="adPanelKartu" data-ad-tab="kartu">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M3 9h18M8 14h8M8 17h5"/></svg>
                        <span>Kartu Berita dan Artikel</span>
                    </button>
                    <button type="button" class="sj-tab" id="adTabDetail" role="tab" aria-selected="false" aria-controls="adPanelDetail" data-ad-tab="detail">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/></svg>
                        <span>Detail Halaman</span>
                    </button>
                </div>

                <form class="hb-panel sj-panel" id="adForm" method="POST" action="{{ route('admin.artikel.daftar.save') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="items_present" value="1">
                    <input type="hidden" name="details_json" id="adDetailsJson" value="">
                    <input type="hidden" name="detail_target" id="adDetailTarget" value="{{ $firstKey }}">

                    <div class="sj-pane" id="adPanelKartu" role="tabpanel" aria-labelledby="adTabKartu" data-ad-panel="kartu">
                        <div class="hb-row">
                            <section class="hb-section hb-section-half">
                                <h2 class="hb-section-title">Judul</h2>
                                <div class="hb-editor">
                                    {!! $toolbar !!}
                                    <div class="hb-editor-area" id="adTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Daftar Artikel dan Berita" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                                </div>
                                <input type="hidden" name="title" id="adTitleInput" value="{{ $titleValue }}">
                                @error('title')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>

                            <section class="hb-section hb-section-half">
                                <h2 class="hb-section-title">Subjudul</h2>
                                <textarea class="hb-textarea" id="adSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                                @error('subtitle')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>
                        </div>

                        <section class="hb-section ab-list-section sj-list-section">
                            <div class="hb-section-head hb-section-head-row">
                                <h2 class="hb-section-title">Artikel dan Berita</h2>
                                <button type="button" class="hb-add-action" id="adAdd">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                    <span>Tambah Artikel dan Berita</span>
                                </button>
                            </div>

                            <div class="ly-body">
                                <div class="ly-empty" id="adEmpty" @if (count($items) > 0) hidden @endif>
                                    <p class="ly-empty-title">Belum ada artikel dan berita</p>
                                    <p class="ly-empty-sub">Tambahkan artikel dan berita.</p>
                                </div>

                                <div class="ab-table-wrap" id="adTableWrap" @if (count($items) === 0) hidden @endif>
                                    <div class="ly-toolbar ab-toolbar">
                                        <label class="ly-search">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                            <input type="search" id="adSearch" placeholder="Cari judul artikel atau berita" aria-label="Cari judul artikel atau berita" autocomplete="off">
                                        </label>
                                        <button type="button" class="ly-status-btn" id="adStatusBtn" aria-pressed="false">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                            <span>Status</span>
                                        </button>
                                    </div>

                                    <div class="ab-table ad-table" role="table" aria-label="Daftar artikel dan berita">
                                        <div class="sj-head ad-head" role="row">
                                            <span role="columnheader">Aksi</span>
                                            <span role="columnheader">Urutan</span>
                                            <span role="columnheader">Kategori</span>
                                            <span role="columnheader">Berita</span>
                                            <span role="columnheader">Status</span>
                                            <span role="columnheader">Tanggal</span>
                                        </div>
                                        <div class="ab-rows" id="adRows">
                                            @foreach ($items as $idx => $it)
                                                <div class="ab-row ad-row" data-ad-row data-key="id:{{ $it->id }}" role="row">
                                                    <div class="ab-cell ab-aksi">
                                                        <a class="ly-edit" href="{{ route('admin.artikel.daftar.edit', $it) }}" aria-label="Edit artikel dan berita" title="Edit artikel dan berita">{!! $editSvg !!}</a>
                                                        <button type="button" class="ly-del" data-action="delete" aria-label="Hapus artikel dan berita" title="Hapus artikel dan berita">{!! $trashSvg !!}</button>
                                                    </div>
                                                    <div class="ab-cell ly-urutan ab-urutan">
                                                        <button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan">{!! $chevDown !!}</button>
                                                        <span class="ly-order-num">{{ $idx + 1 }}</span>
                                                        <button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan">{!! $chevUp !!}</button>
                                                    </div>
                                                    <div class="ab-cell ad-cat-cell">
                                                        <span class="ad-select-wrap">
                                                            <select class="ly-select ad-cat-select" name="items[{{ $idx }}][category]" aria-label="Kategori artikel atau berita">
                                                                <option value="Artikel" @selected(($it->category ?: 'Artikel') === 'Artikel')>Artikel</option>
                                                                <option value="Berita" @selected($it->category === 'Berita')>Berita</option>
                                                            </select>
                                                            <span class="ly-select-chevron">{!! $chevDown !!}</span>
                                                        </span>
                                                    </div>
                                                    <div class="ab-cell ad-title-cell">
                                                        <input type="text" class="ad-title-input" name="items[{{ $idx }}][title]" value="{{ $it->title }}" placeholder="Masukkan judul artikel atau berita" aria-label="Judul artikel atau berita" autocomplete="off">
                                                        <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $it->id }}">
                                                        <input type="hidden" name="items[{{ $idx }}][key]" value="id:{{ $it->id }}">
                                                        <input type="hidden" class="ab-item-status" name="items[{{ $idx }}][status]" value="{{ $it->status === 'draft' ? 'draft' : 'published' }}">
                                                    </div>
                                                    <div class="ab-cell ab-status-cell"><span class="ly-badge{{ $it->status === 'draft' ? ' is-draft' : '' }}">{{ $it->status === 'draft' ? 'Draft' : 'Published' }}</span></div>
                                                    <div class="ab-cell ab-meta">
                                                        <small class="ab-created-text">Dibuat: {{ $it->created_at?->format('d/m/Y H:i') ?? '—' }}</small>
                                                        <small class="ab-updated-text">Diperbarui: {{ $it->updated_at?->format('d/m/Y H:i') ?? '—' }}</small>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <p class="ly-noresult" id="adNoResult" hidden>Tidak ada artikel dan berita yang cocok.</p>

                                    <div class="ly-pagination" id="adPagination">
                                        <div class="ly-pager-btns" id="adPagerBtns"></div>
                                        <p class="ly-pager-info" id="adPagerInfo"></p>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="sj-pane" id="adPanelDetail" role="tabpanel" aria-labelledby="adTabDetail" data-ad-panel="detail" hidden>
                        <section class="hb-section sj-detail-card">
                            <h2 class="hb-section-title">Pilih Artikel dan Berita</h2>
                            <span class="ad-select-wrap">
                                <select class="sj-input ad-detail-select" id="adDetailSelect" aria-label="Pilih artikel dan berita">
                                    @foreach ($articlesData as $art)
                                        <option value="{{ $art['key'] }}">{{ $art['title'] }}</option>
                                    @endforeach
                                </select>
                                <span class="ad-select-chevron">{!! $chevDown !!}</span>
                            </span>
                            <p class="sj-help">Data detail di bawah mengikuti artikel yang dipilih dan tersimpan otomatis per artikel.</p>
                        </section>

                        <div class="hb-row">
                            <section class="hb-section hb-section-half sj-detail-card">
                                <h2 class="hb-section-title">Kategori</h2>
                                <input class="sj-input" type="text" id="adDetailCategory" value="{{ $articlesData[0]['detail_category'] ?? '' }}" placeholder="Berita / Kolaborasi" maxlength="120" autocomplete="off">
                            </section>
                            <section class="hb-section hb-section-half sj-detail-card">
                                <h2 class="hb-section-title">Tanggal</h2>
                                <input class="sj-input" type="text" id="adDetailDate" value="{{ $articlesData[0]['date'] ?? '' }}" placeholder="24 Juni 2026" maxlength="60" autocomplete="off">
                            </section>
                        </div>

                        <section class="hb-section sj-detail-card">
                            <h2 class="hb-section-title">Judul Artikel</h2>
                            <textarea class="hb-textarea sj-detail-title" id="adDetailTitle" rows="3" placeholder="Masukkan judul artikel">{{ $articlesData[0]['title'] ?? '' }}</textarea>
                            <p class="sj-help">Judul ini juga dipakai pada kartu artikel dan berita.</p>
                        </section>

                        <section class="hb-section sj-detail-card">
                            <div class="sj-detail-head">
                                <h2 class="hb-section-title">Gambar Hero</h2>
                                <p class="sj-help">Tampil sebagai gambar utama di halaman detail artikel (JPG, PNG, WEBP, maks. 5 MB).</p>
                            </div>
                            <div class="lc-drop is-filled" id="adDrop">
                                <input class="lc-file" type="file" id="adImage" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar hero artikel">
                                <label class="lc-drop-empty" for="adImage">
                                    <span class="lc-drop-text">Tarik gambar ke sini atau klik untuk memilih</span>
                                    <span class="lc-drop-hint">JPG, PNG, WEBP · Maks. 5 MB</span>
                                    <span class="hb-drop-btn">+ Unggah Gambar</span>
                                </label>
                                <div class="lc-drop-filled">
                                    <img id="adDropImg" src="{{ $firstDetailImage }}" alt="Pratinjau gambar hero artikel">
                                    <label class="hb-drop-btn" for="adImage">Ganti Gambar</label>
                                </div>
                            </div>
                            <p class="hb-error" id="adImageError" hidden></p>
                        </section>

                        <section class="hb-section sj-detail-card">
                            <h2 class="hb-section-title">Isi Artikel</h2>
                            <textarea class="hb-textarea sj-detail-body" id="adDetailBody" rows="10" placeholder="Tulis isi artikel...">{{ $articlesData[0]['detail_body'] ?? '' }}</textarea>
                            <p class="sj-help">Pisahkan setiap paragraf dengan baris kosong.</p>
                        </section>
                    </div>

                    <div class="hb-form-foot sj-foot">
                        <button type="button" class="hb-btn hb-btn-soft" id="adCancel">Batal</button>
                        <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                        <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                    </div>
                </form>
            </div>

            <aside class="hb-preview-card sj-preview-card" aria-labelledby="adPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="adPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage is-filled" id="adPreviewStage">
                    <div class="hb-preview-viewport" id="adPreviewViewport">
                        <div class="sj-preview-canvas" id="adPreviewKartu" data-ad-preview="kartu">
                            <div class="sjpv-head">
                                <p class="sjpv-label">BERITA &amp; ARTIKEL</p>
                                <div class="sjpv-title" id="adPreviewTitle"></div>
                                <p class="sjpv-desc" id="adPreviewDesc"></p>
                            </div>
                            <div class="adpv-toolbar">
                                <div class="adpv-tabs"><span class="is-active">Semua</span><span>Artikel</span><span>Berita</span></div>
                                <div class="adpv-search"><span>Cari bacaan yang Anda minati di sini...</span><b>Cari</b></div>
                            </div>
                            <div class="adpv-grid" id="adPreviewGrid"></div>
                        </div>

                        <div class="sj-preview-canvas sj-detail-canvas" id="adPreviewDetail" data-ad-preview="detail" hidden>
                            <figure class="sjpv-hero">
                                <img id="adPreviewDetailImg" src="{{ $firstDetailImage }}" alt="">
                            </figure>
                            <div class="sjpv-detail">
                                <article class="sjpv-detail-main">
                                    <p class="sjpv-detail-back">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                                        <span>Kembali ke Daftar Berita &amp; Artikel</span>
                                    </p>
                                    <p class="sjpv-detail-cat" id="adPreviewDetailCat"></p>
                                    <div class="sjpv-detail-title" id="adPreviewDetailTitle"></div>
                                    <p class="sjpv-detail-date" id="adPreviewDetailDate"></p>
                                    <div class="sjpv-detail-body" id="adPreviewDetailBody"></div>
                                </article>
                                <aside class="sjpv-detail-side">
                                    <h4 class="sjpv-detail-sidetitle">Berita Terkait</h4>
                                    <div class="sjpv-related" id="adPreviewRelated"></div>
                                    <h4 class="sjpv-detail-sidetitle sjpv-soc-title">Sosial Media Kami</h4>
                                    <div class="sjpv-soc" aria-hidden="true">
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/></svg></span>
                                        <span><svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.83.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.83-.43a2.5 2.5 0 0 0 1.77-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/></svg></span>
                                        <span><svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-1.59-2.4V9.9a5.9 5.9 0 1 0 4.16 5.64V8.87a7.35 7.35 0 0 0 4.3 1.38V7.16a4.3 4.3 0 0 1-2.72-1.34z"/></svg></span>
                                        <span><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5h1.65V3.6c-.3-.04-1.3-.13-2.45-.13-2.4 0-4.05 1.47-4.05 4.17V9.9H7.5V13h2.7v8h3.3z"/></svg></span>
                                    </div>
                                </aside>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hb-preview-foot">
                    <span>Halaman Artikel &amp; Berita</span>
                    <span id="adPreviewFootSub">Bagian Artikel &amp; Berita</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="adArticlesData">{!! json_encode($articlesData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
