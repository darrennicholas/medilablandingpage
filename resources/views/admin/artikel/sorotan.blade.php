@extends('admin.layout')

@section('title', 'Sorotan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.artikel.hero') }}">Artikel &amp; Berita</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Sorotan</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css', 'resources/css/dropdown.css'])
@endpush

@push('scripts')
    @vite(['resources/js/dropdown.js', 'resources/js/sorotan.js'])
@endpush

@section('content')
    @php
        $trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>';
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        $chevUp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';

        $toolbar = '<div class="hb-toolbar" role="toolbar" aria-label="Format judul">'
            . '<button type="button" class="hb-tool" data-sj-cmd="bold" aria-label="Tebal" title="Tebal"><b>B</b></button>'
            . '<button type="button" class="hb-tool" data-sj-cmd="italic" aria-label="Miring" title="Miring"><i>I</i></button>'
            . '<button type="button" class="hb-tool" data-sj-cmd="insertUnorderedList" aria-label="Daftar poin" title="Daftar poin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.2" fill="currentColor" stroke="none"/></svg></button>'
            . '<button type="button" class="hb-tool" data-sj-cmd="createLink" aria-label="Sisipkan tautan" title="Sisipkan tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13.5a4.3 4.3 0 0 0 6.1 0l2.7-2.7a4.3 4.3 0 0 0-6.1-6.1l-1.4 1.4"/><path d="M14 10.5a4.3 4.3 0 0 0-6.1 0l-2.7 2.7a4.3 4.3 0 0 0 6.1 6.1l1.4-1.4"/></svg></button>'
            . '<button type="button" class="hb-tool" data-sj-cmd="insertImage" aria-label="Sisipkan gambar" title="Sisipkan gambar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.2"/><circle cx="8.3" cy="9.4" r="1.5"/><path d="m4 17 5-4.5 3.2 2.8 2.5-2.3 5.3 4"/></svg></button>'
            . '</div>';
    @endphp

    <div class="hb-page artikel-cms-page artikel-sorotan-page" id="sjPage" data-detail-image="{{ $detailImageUrl }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">ARTIKEL &amp; BERITA</p>
                <h1 class="hb-title">Sorotan</h1>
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
                <div class="sj-tabs" role="tablist" aria-label="Tab konten sorotan">
                    <button type="button" class="sj-tab is-active" id="sjTabKartu" role="tab" aria-selected="true" aria-controls="sjPanelKartu" data-sj-tab="kartu">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M3 9h18M8 14h8M8 17h5"/></svg>
                        <span>Kartu Sorotan</span>
                    </button>
                    <button type="button" class="sj-tab" id="sjTabDetail" role="tab" aria-selected="false" aria-controls="sjPanelDetail" data-sj-tab="detail">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/></svg>
                        <span>Detail Halaman</span>
                    </button>
                </div>

                <form class="hb-panel sj-panel" id="sjForm" method="POST" action="{{ route('admin.artikel.sorotan.save') }}" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="sj-pane" id="sjPanelKartu" role="tabpanel" aria-labelledby="sjTabKartu" data-sj-panel="kartu">
                        <div class="hb-row">
                            <section class="hb-section hb-section-half">
                                <h2 class="hb-section-title">Judul</h2>
                                <div class="hb-editor">
                                    {!! $toolbar !!}
                                    <div class="hb-editor-area" id="sjTitleEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Judul Sorotan" data-placeholder="Masukkan judul">{!! $titleValue !!}</div>
                                </div>
                                <input type="hidden" name="title" id="sjTitleInput" value="{{ $titleValue }}">
                                @error('title')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>

                            <section class="hb-section hb-section-half">
                                <h2 class="hb-section-title">Subjudul</h2>
                                <textarea class="hb-textarea" id="sjSubtitle" name="subtitle" rows="4" placeholder="Masukkan subjudul">{{ $subtitleVal }}</textarea>
                                @error('subtitle')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>
                        </div>

                        <section class="hb-section ab-list-section sj-list-section">
                            <div class="hb-section-head hb-section-head-row">
                                <h2 class="hb-section-title">Sorotan</h2>
                                <button type="button" class="hb-add-action" id="sjAdd">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                    <span>Tambah Sorotan</span>
                                </button>
                            </div>

                            <div class="ly-body">
                                <div class="ly-empty" id="sjEmpty" @if (count($items) > 0) hidden @endif>
                                    <p class="ly-empty-title">Belum ada sorotan</p>
                                    <p class="ly-empty-sub">Tambahkan sorotan.</p>
                                </div>

                                <div class="ab-table-wrap" id="sjTableWrap" @if (count($items) === 0) hidden @endif>
                                    <div class="ly-toolbar ab-toolbar">
                                        <label class="ly-search">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                                            <input type="search" id="sjSearch" placeholder="Cari nama sorotan" aria-label="Cari nama sorotan" autocomplete="off">
                                        </label>
                                        <button type="button" class="ly-status-btn" id="sjStatusBtn" aria-pressed="false">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                            <span>Status</span>
                                        </button>
                                    </div>

                                    <div class="ab-table sj-table" role="table" aria-label="Daftar sorotan">
                                        <div class="sj-head" role="row">
                                            <span role="columnheader">Aksi</span>
                                            <span role="columnheader">Urutan</span>
                                            <span role="columnheader">Kategori</span>
                                            <span role="columnheader">Sorotan</span>
                                            <span role="columnheader">Status</span>
                                            <span role="columnheader">Tanggal</span>
                                        </div>
                                        <div class="ab-rows" id="sjRows">
                                            @foreach ($items as $idx => $it)
                                                <div class="ab-row" data-sj-row role="row">
                                                    <div class="ab-cell ab-aksi">
                                                        <button type="button" class="ly-del" data-action="delete" aria-label="Hapus sorotan" title="Hapus sorotan">{!! $trashSvg !!}</button>
                                                    </div>
                                                    <div class="ab-cell ly-urutan ab-urutan">
                                                        <button type="button" class="ly-move" data-move="1" aria-label="Turunkan urutan" title="Turunkan">{!! $chevDown !!}</button>
                                                        <span class="ly-order-num">{{ $idx + 1 }}</span>
                                                        <button type="button" class="ly-move" data-move="-1" aria-label="Naikkan urutan" title="Naikkan">{!! $chevUp !!}</button>
                                                    </div>
                                                    <div class="ab-cell ab-kategori-label" role="cell">Kategori</div>
                                                    <div class="ab-cell ab-label">
                                                        <select class="ly-select ab-select{{ $it['slug'] === '' ? ' is-placeholder' : '' }}" name="items[{{ $idx }}][slug]" aria-label="Pilih sorotan yang ingin ditampilkan">
                                                            <option value="">Pilih sorotan yang ingin ditampilkan</option>
                                                            @foreach ($catalog as $art)
                                                                <option value="{{ $art['slug'] }}" data-image="{{ $art['image_url'] }}" data-meta="{{ trim($art['date'] . ' · ' . $art['category'], ' ·') }}" @selected($it['slug'] === $art['slug'])>{{ $art['name'] }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" class="ab-created" name="items[{{ $idx }}][created_at]" value="{{ $it['created_at'] }}">
                                                        <input type="hidden" class="ab-updated" name="items[{{ $idx }}][updated_at]" value="{{ $it['updated_at'] }}">
                                                        <input type="hidden" class="ab-item-status" name="items[{{ $idx }}][status]" value="{{ $it['status'] }}">
                                                    </div>
                                                    <div class="ab-cell ab-status-cell"><span class="ly-badge">Published</span></div>
                                                    <div class="ab-cell ab-meta">
                                                        <small class="ab-created-text">Dibuat: {{ date('d/m/Y H:i', strtotime($it['created_at'])) }}</small>
                                                        <small class="ab-updated-text">Diperbarui: {{ date('d/m/Y H:i', strtotime($it['updated_at'])) }}</small>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <p class="ly-noresult" id="sjNoResult" hidden>Tidak ada sorotan yang cocok.</p>

                                    <div class="ly-pagination" id="sjPagination">
                                        <div class="ly-pager-btns" id="sjPagerBtns"></div>
                                        <p class="ly-pager-info" id="sjPagerInfo"></p>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="sj-pane" id="sjPanelDetail" role="tabpanel" aria-labelledby="sjTabDetail" data-sj-panel="detail" hidden>
                        <div class="hb-row">
                            <section class="hb-section hb-section-half sj-detail-card">
                                <h2 class="hb-section-title">Kategori</h2>
                                <input class="sj-input" type="text" id="sjDetailCategory" name="detail_category" value="{{ $detailCategoryVal }}" placeholder="Berita / Kolaborasi" maxlength="120" autocomplete="off">
                                @error('detail_category')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>
                            <section class="hb-section hb-section-half sj-detail-card">
                                <h2 class="hb-section-title">Tanggal</h2>
                                <input class="sj-input" type="text" id="sjDetailDate" name="detail_date" value="{{ $detailDateVal }}" placeholder="24 Juni 2026" maxlength="60" autocomplete="off">
                                @error('detail_date')
                                    <p class="hb-error">{{ $message }}</p>
                                @enderror
                            </section>
                        </div>

                        <section class="hb-section sj-detail-card">
                            <h2 class="hb-section-title">Judul Artikel</h2>
                            <textarea class="hb-textarea sj-detail-title" id="sjDetailTitle" name="detail_title" rows="3" placeholder="Masukkan judul artikel">{{ $detailTitleVal }}</textarea>
                            <p class="sj-help">Gunakan Enter untuk memisahkan baris judul di halaman detail.</p>
                            @error('detail_title')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>

                        <section class="hb-section sj-detail-card">
                            <div class="sj-detail-head">
                                <h2 class="hb-section-title">Gambar Hero</h2>
                                <p class="sj-help">Tampil sebagai gambar utama di halaman detail artikel (JPG, PNG, WEBP, maks. 5 MB).</p>
                            </div>
                            <div class="lc-drop is-filled" id="sjDrop">
                                <input class="lc-file" type="file" id="sjImage" name="detail_image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar hero artikel">
                                <label class="lc-drop-empty" for="sjImage">
                                    <span class="lc-drop-text">Tarik gambar ke sini atau klik untuk memilih</span>
                                    <span class="lc-drop-hint">JPG, PNG, WEBP · Maks. 5 MB</span>
                                    <span class="hb-drop-btn">+ Unggah Gambar</span>
                                </label>
                                <div class="lc-drop-filled">
                                    <img id="sjDropImg" src="{{ $detailImageUrl }}" alt="Pratinjau gambar hero artikel">
                                    <label class="hb-drop-btn" for="sjImage">Ganti Gambar</label>
                                </div>
                            </div>
                            <p class="hb-error" id="sjImageError" @if (! $errors->has('detail_image')) hidden @endif>{{ $errors->first('detail_image') }}</p>
                        </section>

                        <section class="hb-section sj-detail-card">
                            <h2 class="hb-section-title">Isi Artikel</h2>
                            <textarea class="hb-textarea sj-detail-body" id="sjDetailBody" name="detail_body" rows="10" placeholder="Tulis isi artikel...">{{ $detailBodyVal }}</textarea>
                            <p class="sj-help">Pisahkan setiap paragraf dengan baris kosong.</p>
                            @error('detail_body')
                                <p class="hb-error">{{ $message }}</p>
                            @enderror
                        </section>
                    </div>

                    <div class="hb-form-foot sj-foot">
                        <button type="button" class="hb-btn hb-btn-soft" id="sjCancel">Batal</button>
                        <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                        <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                    </div>
                </form>
            </div>

            <aside class="hb-preview-card sj-preview-card" aria-labelledby="sjPreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="sjPreviewTitleLabel">Preview</h2>
                    <span class="hb-preview-live"><i aria-hidden="true"></i>Live</span>
                </div>
                <div class="hb-preview-stage is-filled" id="sjPreviewStage">
                    <div class="hb-preview-viewport" id="sjPreviewViewport">
                        <div class="sj-preview-canvas" id="sjPreviewKartu" data-sj-preview="kartu">
                            <div class="sjpv-head">
                                <p class="sjpv-label">ARTIKEL SOROTAN</p>
                                <div class="sjpv-title" id="sjPreviewTitle"></div>
                                <p class="sjpv-desc" id="sjPreviewDesc"></p>
                            </div>
                            <div class="sjpv-feature">
                                <div class="sjpv-main" id="sjPreviewMain"></div>
                                <div class="sjpv-side" id="sjPreviewSide"></div>
                            </div>
                        </div>
                        <div class="sj-preview-canvas sj-detail-canvas" id="sjPreviewDetail" data-sj-preview="detail" hidden>
                            <figure class="sjpv-hero">
                                <img id="sjPreviewDetailImg" src="{{ $detailImageUrl }}" alt="">
                            </figure>
                            <div class="sjpv-detail">
                                <article class="sjpv-detail-main">
                                    <p class="sjpv-detail-back">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                                        <span>Kembali ke Daftar Berita &amp; Artikel</span>
                                    </p>
                                    <p class="sjpv-detail-cat" id="sjPreviewDetailCat"></p>
                                    <div class="sjpv-detail-title" id="sjPreviewDetailTitle"></div>
                                    <p class="sjpv-detail-date" id="sjPreviewDetailDate"></p>
                                    <div class="sjpv-detail-body" id="sjPreviewDetailBody"></div>
                                </article>
                                <aside class="sjpv-detail-side">
                                    <h4 class="sjpv-detail-sidetitle">Berita Terkait</h4>
                                    <div class="sjpv-related" id="sjPreviewRelated"></div>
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
                    <span id="sjPreviewFootSub">Bagian Sorotan</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="sjCatalogData">{!! json_encode($catalog, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
