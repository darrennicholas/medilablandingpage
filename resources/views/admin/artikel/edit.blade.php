@extends('admin.layout')

@section('title', 'Edit Artikel dan Berita')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.artikel.hero') }}">Artikel &amp; Berita</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('admin.artikel.daftar') }}">Daftar Artikel dan Berita</a>
    <span aria-hidden="true">/</span>
    <span class="is-current" aria-current="page">Edit Artikel</span>
@endsection

@push('styles')
    @vite(['resources/css/admin-hero-banner.css'])
@endpush

@push('scripts')
    @vite(['resources/js/edit-artikel.js'])
@endpush

@section('content')
    @php
        $chevDown = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    @endphp

    <div class="hb-page artikel-cms-page artikel-sorotan-page artikel-edit-page" id="aePage" data-back-url="{{ route('admin.artikel.daftar') }}">
        <header class="hb-head">
            <div class="hb-head-copy">
                <p class="hb-eyebrow">ARTIKEL &amp; BERITA</p>
                <h1 class="hb-title">Edit Artikel dan Berita</h1>
                <p class="hb-subtitle">Kelola kartu artikel dan konten halaman detailnya.</p>
            </div>
            <div class="ae-head-actions">
                <a class="hb-preview-link" href="{{ url('/artikel/' . $artikel->slug) }}" target="_blank" rel="noopener">
                    <span>Pratinjau</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                </a>
                <a class="ae-back-btn" href="{{ route('admin.artikel.daftar') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                    <span>Kembali ke Daftar</span>
                </a>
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

        <div class="hb-layout">
            <div class="sj-left">
                <div class="sj-tabs" role="tablist" aria-label="Tab edit artikel dan berita">
                    <button type="button" class="sj-tab is-active" id="aeTabKartu" role="tab" aria-selected="true" aria-controls="aePanelKartu" data-ae-tab="kartu">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M3 9h18M8 14h8M8 17h5"/></svg>
                        <span>Kartu Berita dan Artikel</span>
                    </button>
                    <button type="button" class="sj-tab" id="aeTabDetail" role="tab" aria-selected="false" aria-controls="aePanelDetail" data-ae-tab="detail">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/></svg>
                        <span>Detail Halaman</span>
                    </button>
                </div>

                <form class="hb-panel ae-panel" id="aeForm" method="POST" action="{{ route('admin.artikel.daftar.update', $artikel) }}" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="sj-pane" id="aePanelKartu" role="tabpanel" aria-labelledby="aeTabKartu" data-ae-panel="kartu">
                        <section class="ae-section">
                            <div class="ae-section-head">
                                <div>
                                    <h2 class="ae-section-title">Informasi Kartu</h2>
                                    <p class="ae-section-sub">Informasi ini membentuk kartu artikel di halaman Artikel &amp; Berita.</p>
                                </div>
                                <span class="ly-badge{{ $statusVal === 'draft' ? ' is-draft' : '' }}" id="aeStatusBadge">{{ $statusVal === 'draft' ? 'Draft' : 'Published' }}</span>
                            </div>

                            <div class="ae-grid">
                                <label class="ae-field">
                                    <span class="ae-label">Kategori</span>
                                    <span class="ad-select-wrap">
                                        <select class="ae-input ae-select" id="aeCategory" name="category">
                                            <option value="Artikel" @selected($categoryVal === 'Artikel')>Artikel</option>
                                            <option value="Berita" @selected($categoryVal === 'Berita')>Berita</option>
                                        </select>
                                        <span class="ad-select-chevron">{!! $chevDown !!}</span>
                                    </span>
                                    <small class="ae-help">Label kategori pada kartu (Artikel / Berita).</small>
                                </label>

                                <label class="ae-field">
                                    <span class="ae-label">Tanggal</span>
                                    <input class="ae-input" type="text" id="aeDate" name="date" value="{{ $dateVal }}" placeholder="24 Juni 2026" maxlength="60" autocomplete="off">
                                    <small class="ae-help">Tampil di kartu dan halaman detail artikel.</small>
                                </label>

                                <label class="ae-field ae-field-full">
                                    <span class="ae-label">Judul</span>
                                    <textarea class="ae-input ae-textarea" id="aeTitle" name="title" rows="2" placeholder="Masukkan judul artikel atau berita" maxlength="500">{{ $titleVal }}</textarea>
                                    <small class="ae-help">Judul ini dipakai pada kartu, Sorotan, dan halaman detail.</small>
                                </label>
                            </div>
                        </section>

                        <section class="ae-section">
                            <h2 class="ae-section-title">Gambar Kartu</h2>
                            <p class="ae-section-sub">Gambar ini tampil pada kartu daftar artikel dan berita terkait.</p>

                            <div class="ae-images">
                                <div class="ae-image-field">
                                    <span class="ae-label">Gambar Kartu</span>
                                    <div class="lc-drop is-filled ae-drop" id="aeCardDrop">
                                        <input class="lc-file" type="file" id="aeCardImage" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar kartu">
                                        <label class="lc-drop-empty" for="aeCardImage">
                                            <span class="lc-drop-text">Tarik gambar ke sini atau klik untuk memilih</span>
                                            <span class="lc-drop-hint">JPG, PNG, WEBP · Maks. 5 MB</span>
                                            <span class="hb-drop-btn">+ Unggah Gambar</span>
                                        </label>
                                        <div class="lc-drop-filled">
                                            <img id="aeCardImg" src="{{ $imageUrl }}" alt="Pratinjau gambar kartu">
                                            <label class="hb-drop-btn" for="aeCardImage">Ganti Gambar</label>
                                        </div>
                                    </div>
                                    <p class="hb-error ae-image-error" id="aeCardError" @if (! $errors->has('image')) hidden @endif>{{ $errors->first('image') }}</p>
                                </div>

                                <div class="ae-image-field">
                                    <span class="ae-label">Gambar Sorotan <em>(opsional)</em></span>
                                    <div class="lc-drop is-filled ae-drop" id="aeFeaturedDrop">
                                        <input class="lc-file" type="file" id="aeFeaturedImage" name="featured_image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar sorotan">
                                        <label class="lc-drop-empty" for="aeFeaturedImage">
                                            <span class="lc-drop-text">Tarik gambar ke sini atau klik untuk memilih</span>
                                            <span class="lc-drop-hint">JPG, PNG, WEBP · Maks. 5 MB</span>
                                            <span class="hb-drop-btn">+ Unggah Gambar</span>
                                        </label>
                                        <div class="lc-drop-filled">
                                            <img id="aeFeaturedImg" src="{{ $featuredImageUrl }}" alt="Pratinjau gambar sorotan">
                                            <label class="hb-drop-btn" for="aeFeaturedImage">Ganti Gambar</label>
                                        </div>
                                    </div>
                                    <p class="hb-error ae-image-error" id="aeFeaturedError" @if (! $errors->has('featured_image')) hidden @endif>{{ $errors->first('featured_image') }}</p>
                                    <small class="ae-help">Dipakai saat artikel tampil sebagai kartu utama di bagian Sorotan.</small>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="sj-pane" id="aePanelDetail" role="tabpanel" aria-labelledby="aeTabDetail" data-ae-panel="detail" hidden>
                        <section class="ae-section">
                            <h2 class="ae-section-title">Informasi Detail Halaman</h2>
                            <p class="ae-section-sub">Konten ini tampil di halaman detail artikel.</p>

                            <div class="ae-grid">
                                <label class="ae-field">
                                    <span class="ae-label">Kategori</span>
                                    <input class="ae-input" type="text" id="aeDetailCategory" name="detail_category" value="{{ $detailCategoryVal }}" placeholder="Berita / Kolaborasi" maxlength="120" autocomplete="off">
                                    <small class="ae-help">Teks breadcrumb di atas judul artikel.</small>
                                </label>

                                <label class="ae-field">
                                    <span class="ae-label">Tanggal</span>
                                    <input class="ae-input" type="text" id="aeDetailDate" value="{{ $dateVal }}" placeholder="24 Juni 2026" maxlength="60" autocomplete="off">
                                    <small class="ae-help">Sama dengan tanggal pada kartu artikel.</small>
                                </label>

                                <label class="ae-field ae-field-full">
                                    <span class="ae-label">Judul Artikel</span>
                                    <textarea class="ae-input ae-textarea" id="aeDetailTitle" rows="2" placeholder="Masukkan judul artikel" maxlength="500">{{ $titleVal }}</textarea>
                                    <small class="ae-help">Sama dengan judul pada kartu artikel.</small>
                                </label>
                            </div>
                        </section>

                        <section class="ae-section">
                            <h2 class="ae-section-title">Gambar Hero</h2>
                            <p class="ae-section-sub">Tampil sebagai gambar utama di halaman detail artikel (JPG, PNG, WEBP, maks. 5 MB).</p>
                            <div class="lc-drop is-filled ae-drop ae-drop-hero" id="aeDetailDrop">
                                <input class="lc-file" type="file" id="aeDetailImage" name="detail_image" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar hero artikel">
                                <label class="lc-drop-empty" for="aeDetailImage">
                                    <span class="lc-drop-text">Tarik gambar ke sini atau klik untuk memilih</span>
                                    <span class="lc-drop-hint">JPG, PNG, WEBP · Maks. 5 MB</span>
                                    <span class="hb-drop-btn">+ Unggah Gambar</span>
                                </label>
                                <div class="lc-drop-filled">
                                    <img id="aeDetailImg" src="{{ $detailImageUrl }}" alt="Pratinjau gambar hero artikel">
                                    <label class="hb-drop-btn" for="aeDetailImage">Ganti Gambar</label>
                                </div>
                            </div>
                            <p class="hb-error ae-image-error" id="aeDetailError" @if (! $errors->has('detail_image')) hidden @endif>{{ $errors->first('detail_image') }}</p>
                        </section>

                        <section class="ae-section ae-section-last">
                            <h2 class="ae-section-title">Isi Artikel</h2>
                            <p class="ae-section-sub">Pisahkan setiap paragraf dengan baris kosong.</p>
                            <textarea class="ae-input ae-textarea ae-body-input" id="aeDetailBody" name="detail_body" rows="10" placeholder="Tulis isi artikel...">{{ $detailBodyVal }}</textarea>
                        </section>
                    </div>

                    <div class="hb-form-foot ae-foot">
                        <a class="hb-btn hb-btn-soft" href="{{ route('admin.artikel.daftar') }}">Batal</a>
                        <button type="submit" class="hb-btn hb-btn-draft" name="intent" value="draft">Draft</button>
                        <button type="submit" class="hb-btn hb-btn-publish" name="intent" value="publish" title="Simpan dan publikasikan ke website utama">Publish</button>
                    </div>
                </form>
            </div>

            <aside class="hb-preview-card ae-preview-card" aria-labelledby="aePreviewTitleLabel">
                <div class="hb-preview-head">
                    <h2 class="hb-preview-title" id="aePreviewTitleLabel">Pratinjau</h2>
                    <span class="ae-live"><i aria-hidden="true"></i> Sinkron Langsung</span>
                </div>
                <div class="hb-preview-stage is-filled" id="aePreviewStage">
                    <div class="hb-preview-viewport" id="aePreviewViewport">
                        <div class="sj-preview-canvas ae-preview-canvas" id="aePreviewKartu" data-ae-preview="kartu">
                            <article class="aep-card">
                                <div class="aep-media">
                                    <img id="aePreviewCardImg" src="{{ $imageUrl }}" alt="">
                                    <span class="aep-tag" id="aePreviewTag">{{ $categoryVal }}</span>
                                </div>
                                <p class="aep-date" id="aePreviewDate">{{ $dateVal }}</p>
                                <div class="aep-title" id="aePreviewTitle">{{ $titleVal }}</div>
                                <span class="aep-more">Baca Selengkapnya
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                            </article>
                        </div>

                        <div class="sj-preview-canvas sj-detail-canvas" id="aePreviewDetail" data-ae-preview="detail" hidden>
                            <figure class="sjpv-hero">
                                <img id="aePreviewDetailImg" src="{{ $detailImageUrl }}" alt="">
                            </figure>
                            <div class="sjpv-detail">
                                <article class="sjpv-detail-main">
                                    <p class="sjpv-detail-back">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                                        <span>Kembali ke Daftar Berita &amp; Artikel</span>
                                    </p>
                                    <p class="sjpv-detail-cat" id="aePreviewDetailCat">{{ $detailCategoryVal }}</p>
                                    <div class="sjpv-detail-title" id="aePreviewDetailTitle"></div>
                                    <p class="sjpv-detail-date" id="aePreviewDetailDate">{{ $dateVal }}</p>
                                    <div class="sjpv-detail-body" id="aePreviewDetailBody"></div>
                                </article>
                                <aside class="sjpv-detail-side">
                                    <h4 class="sjpv-detail-sidetitle">Berita Terkait</h4>
                                    <div class="sjpv-related" id="aePreviewRelated"></div>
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
                    <span id="aePreviewFootSub">Kartu Artikel</span>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="aeRelatedData">{!! json_encode($relatedData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
@endsection
