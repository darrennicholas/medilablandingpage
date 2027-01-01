@php $seo = \App\Http\Controllers\Admin\SeoCmsController::meta('beranda'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="robots" content="{{ $seo['is_index'] ? 'index, follow' : 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ $seo['canonical'] !== '' ? $seo['canonical'] : url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dropdown.css', 'resources/js/dropdown.js'])
</head>
<body>
<div class="page" id="beranda">
    @include('partials.navbar', ['activeNav' => 'home'])
    <div class="top-band" aria-hidden="true"></div>

    <main>
        {{-- ================= HERO ================= --}}
        @php
            $heroModel = $hero ?? new \App\Models\HeroBanner(\App\Http\Controllers\Admin\HeroBannerController::DEFAULTS);
            $heroImageFile = $heroModel->image ?: 'images/hero-background.webp';
            if ($heroImageFile === 'images/hero.webp') {
                $heroImageFile = 'images/hero-background.webp';
            }
            $heroImageUrl = str_starts_with($heroImageFile, 'images/')
                ? asset($heroImageFile)
                : asset('uploads/hero-banner/' . basename($heroImageFile));
            $heroTitleHtml = \App\Http\Controllers\Admin\HeroBannerController::cleanHtml($heroModel->title ?? '');
            $heroSubtitle = trim((string) ($heroModel->subtitle ?? ''));
            $heroActions = array_values(array_filter($heroModel->actions ?? [], function ($a) {
                return is_array($a)
                    && trim((string) ($a['label'] ?? '')) !== ''
                    && trim((string) ($a['url'] ?? '')) !== ''
                    && ! preg_match('/^\s*javascript:/i', (string) $a['url']);
            }));
            $heroAchievements = array_values(array_filter($heroModel->achievements ?? [], function ($a) {
                return is_array($a)
                    && (trim((string) ($a['title'] ?? '')) !== '' || trim((string) ($a['subtitle'] ?? '')) !== '');
            }));
            $heroAlt = trim(strip_tags($heroTitleHtml)) ?: 'Solusi Kesehatan Terpadu untuk Anda';
        @endphp

        <section class="hero hero-cms" aria-label="{{ $heroAlt }}">
            <img class="hero-img" src="{{ $heroImageUrl }}" alt="{{ $heroAlt }} — Medilab" width="1888" height="880" fetchpriority="high">
            <div class="hero-overlay" aria-hidden="true"></div>

            <div class="hero-cms-content">
                @if ($heroTitleHtml !== '')
                    <h1 class="hero-cms-title">{!! $heroTitleHtml !!}</h1>
                @endif

                @if ($heroSubtitle !== '')
                    <p class="hero-cms-sub">{{ $heroSubtitle }}</p>
                @endif

                @if (count($heroActions))
                    <div class="hero-cms-actions">
                        @foreach ($heroActions as $i => $action)
                            @php $isPrimary = $i === 0; @endphp
                            <a class="hero-cms-btn {{ $isPrimary ? 'is-primary' : 'is-secondary' }}" href="{{ $action['url'] }}">
                                @if ($isPrimary)
                                    <svg class="hero-cms-btn-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span>{{ $action['label'] }}</span>
                                @else
                                    <span>{{ $action['label'] }}</span>
                                    <svg class="hero-cms-btn-ic is-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif

                @if (count($heroAchievements))
                    <ul class="hero-cms-stats" aria-label="Pencapaian Medilab">
                        @foreach ($heroAchievements as $achievement)
                            @php $iconKey = $achievement['icon'] ?? 'tahun'; @endphp
                            <li>
                                <span class="hero-stat-ic" aria-hidden="true">
                                    @if (in_array($iconKey, ['klien', 'dokter'], true))
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M2.8 19a6.2 6.2 0 0 1 12.4 0"/><path d="M16 5.3a2.8 2.8 0 0 1 0 5.4M17.4 13.2a5 5 0 0 1 3.8 4.8"/></svg>
                                    @elseif ($iconKey === 'klinik')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V6.5A1.5 1.5 0 0 1 5.5 5h9A1.5 1.5 0 0 1 16 6.5V20"/><path d="M2.5 20h19M16 10h2.2a1.3 1.3 0 0 1 1.3 1.3V20"/><path d="M8 9h4M8 13h4M8 17h4"/></svg>
                                    @elseif ($iconKey === 'jam')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 1.8"/></svg>
                                    @elseif ($iconKey === 'kepuasan')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.6 4.4 4.4L19 6.8"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3.6 2.57 5.2 5.74.84-4.15 4.04.98 5.72L12 16.7l-5.14 2.7.98-5.72L3.69 9.64l5.74-.84L12 3.6Z"/></svg>
                                    @endif
                                </span>
                                <div class="hero-stat-text">
                                    @if (trim((string) ($achievement['title'] ?? '')) !== '')
                                        <strong>{{ $achievement['title'] }}</strong>
                                    @endif
                                    @if (trim((string) ($achievement['subtitle'] ?? '')) !== '')
                                        <small>{{ $achievement['subtitle'] }}</small>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        {{-- ================= TENTANG KAMI / DESKRIPSI SINGKAT ================= --}}
        @php
            $tentangModel = $tentangDeskripsi ?? \App\Http\Controllers\Admin\TentangDeskripsiController::defaultSection();
            $tentangDescHtml = \App\Http\Controllers\Admin\TentangDeskripsiController::cleanHtml($tentangModel->description ?? '');
            $tentangStats = \App\Http\Controllers\Admin\TentangDeskripsiController::resolvedStats(is_array($tentangModel->stats ?? null) ? $tentangModel->stats : []);
        @endphp
        <section id="tentang" aria-labelledby="tentang-title">
            @if ($tentangDescHtml !== '')
                <h2 class="about-lines tentang-desc" id="tentang-title">{!! $tentangDescHtml !!}</h2>
            @endif
            <div class="tentang-stats" aria-label="Pencapaian Medilab">
                @foreach ($tentangStats as $stat)
                    @php $statParts = \App\Http\Controllers\Admin\TentangDeskripsiController::statParts((string) ($stat['value'] ?? '')); @endphp
                    <article>
                        <strong>
                            @if ($statParts['number'] !== null)
                                {{ $statParts['number'] }}@if ($statParts['suffix'] !== '')<span>{{ $statParts['suffix'] }}</span>@endif
                            @else
                                {{ $statParts['plain'] }}
                            @endif
                        </strong>
                        <p>{{ $stat['label'] ?? '' }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ================= LAYANAN KAMI ================= --}}
        @php
            $layananModel = $layananKami ?? \App\Http\Controllers\Admin\LayananKamiController::defaultSection();
            $layananTitleHtml = \App\Http\Controllers\Admin\LayananKamiController::cleanHtml($layananModel->title ?? '');
            $layananSubtitle = trim((string) ($layananModel->subtitle ?? ''));
            $layananCards = \App\Http\Controllers\Admin\LayananKamiController::resolvedItems(is_array($layananModel->items) ? $layananModel->items : []);
        @endphp
        <section id="layanan" aria-labelledby="layanan-title">
            <p class="label layanan-label">Layanan Kami</p>
            <h2 class="heading layanan-title" id="layanan-title">{!! $layananTitleHtml !!}</h2>
            <p class="layanan-desc">{!! nl2br(e($layananSubtitle)) !!}</p>

            @if (count($layananCards))
                <div class="arrows layanan-arrows">
                    <button class="circ gray" type="button" data-svc-prev aria-label="Layanan sebelumnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                    </button>
                    <button class="circ green" type="button" data-svc-next aria-label="Layanan berikutnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </div>

                <div class="svc-slides" data-svc-slides>
                    @foreach (array_chunk($layananCards, 2) as $slideIndex => $pair)
                        <div class="svc-slide{{ $slideIndex === 0 ? ' is-active' : '' }}" data-svc-slide>
                            @foreach ($pair as $cardIndex => $card)
                                <a class="svc svc-{{ $cardIndex + 1 }} svc-dynamic" href="{{ $card['url'] }}" aria-label="{{ $card['name'] }} — {{ implode(', ', $card['tags']) }}">
                                    <img src="{{ $card['image'] }}" alt="{{ $card['name'] }}" width="760" height="570" loading="lazy">
                                    <span class="svc-shade" aria-hidden="true"></span>
                                    <span class="svc-tags">
                                        @foreach ($card['tags'] as $tag)
                                            <span>{{ $tag }}</span>
                                        @endforeach
                                    </span>
                                    <span class="svc-body">
                                        <strong class="svc-name">{{ $card['name'] }}</strong>
                                        <span class="svc-desc">{{ $card['desc'] }}</span>
                                    </span>
                                    <span class="svc-go" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- ================= TENAGA PROFESIONAL / DOKTER ================= --}}
        @php
            $dokterModel = $dokterKami ?? \App\Http\Controllers\Admin\DokterKamiController::defaultSection();
            $dokterTitleHtml = \App\Http\Controllers\Admin\DokterKamiController::cleanHtml($dokterModel->title ?? '');
            $dokterSubtitle = trim((string) ($dokterModel->subtitle ?? ''));
            $dokterCards = \App\Http\Controllers\Admin\DokterKamiController::resolvedItems(is_array($dokterModel->items) ? $dokterModel->items : []);
        @endphp
        <section id="dokter" aria-labelledby="dokter-title">
            <p class="label dokter-label">Tenaga Profesional Kami</p>
            <h2 class="heading dokter-title" id="dokter-title">{!! $dokterTitleHtml !!}</h2>
            <p class="dokter-desc">{!! nl2br(e($dokterSubtitle)) !!}</p>

            @if (count($dokterCards))
                <div class="arrows dokter-arrows">
                    <button class="circ gray" type="button" data-doc-prev aria-label="Dokter sebelumnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                    </button>
                    <button class="circ green" type="button" data-doc-next aria-label="Dokter berikutnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </div>

                <div class="doc-slides" data-doc-slides>
                    @foreach (array_chunk($dokterCards, 4) as $slideIndex => $group)
                        <div class="doc-slide{{ $slideIndex === 0 ? ' is-active' : '' }}" data-doc-slide>
                            @foreach ($group as $j => $doctor)
                                @if ($doctor['baked'])
                                    <a class="doc doc-{{ $j + 1 }}" href="{{ $doctor['url'] }}" aria-label="{{ $doctor['name'] }} — {{ $doctor['spec'] }}">
                                        <img src="{{ $doctor['image'] }}" alt="{{ $doctor['name'] }} — {{ $doctor['spec'] }}" width="307" height="419" loading="lazy">
                                    </a>
                                @else
                                    <a class="doc doc-{{ $j + 1 }} doc-dynamic" href="{{ $doctor['url'] }}" aria-label="{{ $doctor['name'] }} — {{ $doctor['spec'] }}">
                                        <img class="doc-photo" src="{{ $doctor['portrait'] }}" alt="{{ $doctor['name'] }}" loading="lazy">
                                        <span class="doc-info">
                                            <strong>{{ $doctor['name'] }}</strong>
                                            <small>{{ $doctor['spec'] }}</small>
                                        </span>
                                        <span class="doc-go" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- ================= PAKET PROMO ================= --}}
        @php
            $promoModel = $promoSection ?? new \App\Models\PromoSection(\App\Http\Controllers\Admin\PaketPromoController::DEFAULTS);
            $promoTitleHtml = \App\Http\Controllers\Admin\PaketPromoController::cleanHtml($promoModel->title ?? '');
            $promoSubtitle = trim((string) ($promoModel->subtitle ?? ''));
            $promoItems = $promos ?? collect();
        @endphp
        <section id="promo" aria-labelledby="promo-title">
            <p class="label promo-label">Paket Promo</p>
            <h2 class="heading promo-title" id="promo-title">{!! $promoTitleHtml !!}</h2>
            @if ($promoSubtitle !== '')
                <p class="promo-desc">{!! nl2br(e($promoSubtitle)) !!}</p>
            @endif

            @if ($promoItems->count())
                @if ($promoItems->count() > 3)
                    <div class="arrows promo-arrows">
                        <button class="circ gray" type="button" data-promo-prev aria-label="Paket promo sebelumnya">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                        </button>
                        <button class="circ green" type="button" data-promo-next aria-label="Paket promo berikutnya">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </button>
                    </div>
                @endif

                <div class="promo-slides" data-promo-slides>
                    @foreach ($promoItems->chunk(3) as $slideIndex => $group)
                        <div class="promo-slide{{ $slideIndex === 0 ? ' is-active' : '' }}" data-promo-slide>
                            @foreach ($group as $cardIndex => $promo)
                                @php
                                    $promoTitle = trim((string) ($promo->title ?? '')) ?: 'Promo Medilab';
                                    $promoImage = \App\Http\Controllers\Admin\PaketPromoController::imageUrl($promo->image);
                                    $promoBaked = \App\Http\Controllers\Admin\PaketPromoController::isBaked((string) ($promo->image ?? ''));
                                    $promoNormal = $promo->normal_price !== null ? \App\Http\Controllers\Admin\PaketPromoController::rupiah((int) $promo->normal_price) : null;
                                    $promoPrice = $promo->promo_price !== null ? \App\Http\Controllers\Admin\PaketPromoController::rupiah((int) $promo->promo_price) : null;
                                    $promoStart = $promo->start_date?->format('d/m/Y');
                                    $promoEnd = $promo->end_date?->format('d/m/Y');
                                    $promoDesc = trim((string) ($promo->description ?? ''));
                                    $promoWa = \App\Http\Controllers\Admin\PaketPromoController::whatsappUrl($promoTitle);
                                    $promoAria = $promoTitle . ($promoPrice ? ' — ' . $promoPrice : '') . ($promoNormal ? ' (harga normal ' . $promoNormal . ')' : '') . '. Tanya Detail Promo';
                                    $promoAlt = $promoTitle . ($promoPrice ? ' — ' . $promoPrice : '') . ($promoDesc !== '' ? '. ' . $promoDesc : '') . '. Tanya Detail Promo.';
                                @endphp
                                @php
                                    $promoDescLines = preg_split('/\r\n|\r|\n/', $promoDesc) ?: [];
                                    $promoSubtitle = trim((string) array_shift($promoDescLines));
                                    $promoChecklist = array_values(array_filter(array_map('trim', $promoDescLines), fn ($line) => $line !== ''));
                                @endphp
                                <a class="promo promo-{{ $cardIndex + 1 }} promo-dynamic{{ $promoBaked ? ' is-baked' : ' has-info' }}" href="{{ $promoWa }}" target="_blank" rel="noopener" aria-label="{{ $promoAria }}">
                                    @if ($promoBaked)
                                        <img src="{{ $promoImage }}" alt="{{ $promoAlt }}" width="395" height="548" loading="lazy">
                                    @else
                                        <span class="promo-card">
                                            @if ($promoImage)
                                                <img class="promo-card-photo" src="{{ $promoImage }}" alt="{{ $promoTitle }}" width="395" height="548" loading="lazy">
                                            @endif
                                            <span class="promo-card-top">
                                                <strong class="promo-card-title">{{ $promoTitle }}</strong>
                                                @if ($promoSubtitle !== '')
                                                    <span class="promo-card-sub">{{ $promoSubtitle }}</span>
                                                @endif
                                                @if ($promoNormal || $promoPrice)
                                                    <span class="promo-card-prices">
                                                        @if ($promoNormal)
                                                            <span class="promo-card-old"><small>Rp</small><s>{{ number_format((int) $promo->normal_price, 0, ',', '.') }}</s></span>
                                                        @endif
                                                        @if ($promoPrice)
                                                            <span class="promo-card-new"><small>Rp</small><b>{{ number_format((int) $promo->promo_price, 0, ',', '.') }}</b></span>
                                                        @endif
                                                    </span>
                                                @endif
                                                @if (count($promoChecklist))
                                                    <span class="promo-card-list">
                                                        @foreach ($promoChecklist as $item)
                                                            <span class="promo-card-item">
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 6.8"/></svg>
                                                                <span>{{ $item }}</span>
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                @endif
                                            </span>
                                            @if ($promo->location || $promoStart || $promoEnd)
                                                <span class="promo-card-meta">
                                                    @if ($promo->location)
                                                        <span>{{ $promo->location }}</span>
                                                    @endif
                                                    @if ($promoStart || $promoEnd)
                                                        <span>{{ $promoStart ?: '—' }} — {{ $promoEnd ?: '—' }}</span>
                                                    @endif
                                                </span>
                                            @endif
                                            <span class="promo-card-btn">
                                                <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16.04 3.2c-7.06 0-12.8 5.73-12.8 12.78 0 2.25.59 4.45 1.71 6.39L3.2 28.8l6.6-1.73a12.8 12.8 0 0 0 6.24 1.6h.01c7.05 0 12.79-5.73 12.79-12.78 0-3.42-1.33-6.63-3.75-9.05a12.7 12.7 0 0 0-9.05-3.64Zm0 23.04h-.01a10.63 10.63 0 0 1-5.42-1.49l-.39-.23-4.03 1.06 1.08-3.93-.25-.4a10.63 10.63 0 0 1-1.63-5.67c0-5.88 4.78-10.66 10.66-10.66 2.85 0 5.52 1.11 7.53 3.13a10.57 10.57 0 0 1 3.12 7.54c0 5.88-4.78 10.65-10.66 10.65Zm5.84-7.98c-.32-.16-1.9-.94-2.19-1.04-.29-.11-.51-.16-.72.16-.21.32-.83 1.04-1.02 1.25-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.58-1.59-.95-.85-1.6-1.9-1.79-2.22-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.74-.99-2.38-.26-.62-.53-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.67 0 1.57 1.15 3.09 1.31 3.3.16.21 2.26 3.45 5.48 4.84.77.33 1.36.53 1.83.68.77.24 1.47.21 2.02.13.62-.09 1.9-.78 2.17-1.53.27-.75.27-1.4.19-1.53-.08-.13-.29-.21-.61-.37Z"/></svg>
                                                <span>Tanya Detail Promo</span>
                                            </span>
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- ================= BERITA & ARTIKEL (layout seperti halaman /artikel) ================= --}}
        @php
            $artikelModel = $artikelKami ?? \App\Http\Controllers\Admin\ArtikelBeritaController::defaultSection();
            $artikelTitleHtml = \App\Http\Controllers\Admin\ArtikelBeritaController::cleanHtml($artikelModel->title ?? '');
            $artikelSubtitle = trim((string) ($artikelModel->subtitle ?? ''));
            $artikelSorotan = \App\Http\Controllers\Admin\ArtikelSorotanController::publicSection();
            $sorotanItems = \App\Http\Controllers\Admin\ArtikelSorotanController::publicItems($artikelSorotan);
            $mainSorotan = $sorotanItems[0] ?? null;
            $sideSorotan = array_slice($sorotanItems, 1, 2);
            $artikelAll = \App\Support\ArtikelCatalog::all();
        @endphp
        <section id="artikel" aria-labelledby="artikel-title">
            <div class="la-inner">
                <div class="la-featured">
                    <p class="la-label">ARTIKEL SOROTAN</p>
                    <h2 class="la-heading">{!! $artikelSorotan->title !!}</h2>
                    <p class="la-desc">{!! nl2br(e($artikelSorotan->subtitle)) !!}</p>

                    @if ($mainSorotan)
                        <div class="la-feat-grid">
                            <article class="la-feat-main">
                                <a class="la-feat-media" href="{{ $mainSorotan['url'] }}" aria-label="Baca selengkapnya: {{ $mainSorotan['title'] }}">
                                    <img src="{{ $mainSorotan['featured_image_url'] }}" alt="{{ $mainSorotan['featured_alt'] }}" width="726" height="350" loading="lazy">
                                    <span class="la-tag">{{ $mainSorotan['category'] }}</span>
                                </a>
                                <p class="la-date la-feat-date">{{ $mainSorotan['date'] }}</p>
                                <h3 class="la-feat-title"><a href="{{ $mainSorotan['url'] }}">{{ $mainSorotan['title'] }}</a></h3>
                                <a class="la-more" href="{{ $mainSorotan['url'] }}">Baca Selengkapnya
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </article>

                            <div class="la-feat-side">
                                @foreach ($sideSorotan as $s)
                                    <article class="la-side-item">
                                        <a class="la-side-media" href="{{ $s['url'] }}" aria-label="Baca selengkapnya: {{ $s['title'] }}">
                                            <img src="{{ $s['image_url'] }}" alt="{{ $s['alt'] }}" width="242" height="242" loading="lazy">
                                            <span class="la-tag">{{ $s['category'] }}</span>
                                        </a>
                                        <div class="la-side-body">
                                            <p class="la-date la-side-date">{{ $s['date'] }}</p>
                                            <h3 class="la-side-title"><a href="{{ $s['url'] }}">{{ $s['title'] }}</a></h3>
                                            <a class="la-more" href="{{ $s['url'] }}">Baca Selengkapnya
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="la-grid-sec">
                    <p class="la-label">BERITA &amp; ARTIKEL</p>
                    <h2 class="la-heading" id="artikel-title">{!! $artikelTitleHtml !!}</h2>
                    @if ($artikelSubtitle !== '')
                        <p class="la-desc">{!! nl2br(e($artikelSubtitle)) !!}</p>
                    @endif

                    <div class="la-toolbar">
                        <div class="la-tabs" role="tablist" aria-label="Kategori bacaan">
                            <button class="la-tab is-active" type="button" role="tab" aria-selected="true" data-la-filter="Semua">Semua</button>
                            <button class="la-tab" type="button" role="tab" aria-selected="false" data-la-filter="Artikel">Artikel</button>
                            <button class="la-tab" type="button" role="tab" aria-selected="false" data-la-filter="Berita">Berita</button>
                        </div>
                        <form class="la-search" id="la-search" role="search">
                            <svg class="la-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <input class="la-search-input" id="la-q" type="search" placeholder="Cari bacaan yang Anda minati di sini..." aria-label="Cari bacaan" autocomplete="off">
                            <button class="la-search-btn" type="submit">Cari</button>
                        </form>
                    </div>

                    <div class="la-grid" id="la-grid">
                        @foreach ($artikelAll as $item)
                            <article class="la-card" data-category="{{ $item['category'] }}" data-title="{{ strtolower($item['title']) }}" data-date="{{ strtolower($item['date']) }}">
                                <a class="la-card-media" href="{{ $item['url'] }}" aria-label="Baca selengkapnya: {{ $item['title'] }}" tabindex="-1">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}" width="390" height="232" loading="lazy">
                                    <span class="la-tag">{{ $item['category'] }}</span>
                                </a>
                                <p class="la-date la-card-date">{{ $item['date'] }}</p>
                                <h3 class="la-card-title"><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></h3>
                                <a class="la-more" href="{{ $item['url'] }}">Baca Selengkapnya
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </article>
                        @endforeach
                    </div>
                    <p class="la-empty" id="la-empty" role="status" hidden>Belum ada bacaan yang sesuai. Coba kata kunci lain atau pilih kategori Semua.</p>
                </div>
            </div>
        </section>

        {{-- ================= CTA BANNER ================= --}}
        <section class="cta" aria-label="Peduli kesehatan Anda â€” +62 888 1778 9981">
            <img src="{{ asset('images/cta.webp') }}"
                 alt="Peduli kesehatan Anda. +62 888 1778 9981 atau Buat Janji Konsultasi. Atur Jadwal Konsultasi."
                 width="1684" height="719" loading="lazy">
            <a class="cta-btn" href="https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20membuat%20janji%20konsultasi" target="_blank" rel="noopener" aria-label="Atur Jadwal Konsultasi"></a>
        </section>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer>
        <div class="fdiv fdiv-1" aria-hidden="true"></div>
        <div class="fdiv fdiv-2" aria-hidden="true"></div>
        <div class="fdiv fdiv-3" aria-hidden="true"></div>

        <a class="flogo" href="#beranda" aria-label="Medilab & Medialys">
            <img src="{{ asset('images/logo-footer.png') }}" alt="Medilab â€” Laboratorium Klinik & Medialys" width="273" height="40" loading="lazy">
        </a>
        <p class="f-about">Klinik Utama Medialys menyediakan layanan kesehatan dasar dan spesialistik<br>yang mengutamakan mutu, kualitas, dan kepercayaan untuk Anda dan<br>keluarga.</p>

        <div class="f-row f-email">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="m3.5 7 8.5 6.2L20.5 7"/></svg>
            <div>
                <a href="mailto:sales1@medilab.co.id">sales1@medilab.co.id</a><br>
                <a href="mailto:salesmanager@medilab.co.id">salesmanager@medilab.co.id</a>
            </div>
        </div>
        <div class="f-row f-phone1">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <a href="tel:0214249758">(021) 4249 758, 4205 680</a>
        </div>
        <div class="f-row f-phone2">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.95L2 22l5.2-1.5A9.9 9.9 0 1 0 12.04 2zm0 1.9a8 8 0 1 1-4.06 14.9l-.3-.18-3.05.88.86-2.98-.2-.32A8 8 0 0 1 12.04 3.9zm-3.3 3.9c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.43 1.03 2.6c.13.17 1.76 2.8 4.34 3.8 2.14.85 2.58.68 3.04.64.47-.04 1.5-.61 1.71-1.2.21-.6.21-1.1.15-1.21-.06-.1-.23-.17-.48-.29-.25-.13-1.5-.74-1.73-.82-.23-.09-.4-.13-.57.12-.17.25-.65.82-.8.99-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.39.11-.51.11-.11.25-.29.38-.44.12-.14.17-.25.25-.41.09-.17.04-.31-.02-.44-.06-.12-.56-1.37-.78-1.87-.2-.49-.41-.42-.56-.43h-.5z"/></svg>
            <a href="https://wa.me/6281110529402" target="_blank" rel="noopener">(+62) 811 1052 9402</a>
        </div>

        <div class="socials">
            <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/></svg>
            </a>
            <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.83.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.83-.43a2.5 2.5 0 0 0 1.77-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/></svg>
            </a>
            <a href="https://tiktok.com" target="_blank" rel="noopener" aria-label="TikTok">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-1.59-2.4V9.9a5.9 5.9 0 1 0 4.16 5.64V8.87a7.35 7.35 0 0 0 4.3 1.38V7.16a4.3 4.3 0 0 1-2.72-1.34z"/></svg>
            </a>
            <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5h1.65V3.6c-.3-.04-1.3-.13-2.45-.13-2.4 0-4.05 1.47-4.05 4.17V9.9H7.5V13h2.7v8h3.3z"/></svg>
            </a>
        </div>

        <ul class="f-list">
            <li><a href="{{ url('/layanan/radiologi') }}">Radiologi</a></li>
            <li><a href="{{ url('/layanan/mcu') }}">MCU</a></li>
            <li><a href="{{ url('/layanan/hemodialisa') }}">Hemodialisa</a></li>
            <li><a href="{{ url('/layanan/laboratorium') }}">Laboratorium</a></li>
            <li><a href="{{ url('/layanan/vaksinasi') }}">Vaksinasi</a></li>
            <li><a href="{{ url('/layanan/farmasi') }}">Farmasi</a></li>
            <li><a href="{{ url('/layanan/konsultasi') }}">Konsul Dokter Umum &amp; Spesialis</a></li>
            <li><a href="{{ url('/layanan/elektromedis') }}">Elektromedis</a></li>
        </ul>

        <p class="f-title f-col3-title">Klinik Utama Medialys</p>
        <p class="f-addr f-addr-3a">504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota<br>Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530</p>
        <p class="f-addr f-addr-3b">Senin - Jum'at: 08.00 - 16.00 WIB<br>Sabtu: 08.00 - 18.00 WIB<br>Minggu &amp; Hari Libur Nasional: Tutup</p>
        <div class="fmap fmap-1">
            <img src="{{ asset('images/map-1.webp') }}" alt="Peta lokasi Klinik Utama Medialys, Jl. Letjen Suprapto, Johar Baru, Jakarta Pusat" width="293" height="172" loading="lazy">
        </div>

        <p class="f-title f-col4-title">Klinik Utama Medialys Lampung</p>
        <p class="f-addr f-addr-4a">Lorem ipsum dolor sit amet Lorem ipsum dolor sit amet Lorem ipsum dolor sit<br>amet Lorem ipsum dolor sit amet</p>
        <p class="f-addr f-addr-4b">Lorem ipsum dolor sit amet<br>Lorem ipsum dolor sit amet<br>Lorem ipsum dolor sit amet</p>
        <div class="fmap fmap-2">
            <img src="{{ asset('images/map-2.webp') }}" alt="Peta lokasi Klinik Utama Medialys Lampung" width="293" height="172" loading="lazy">
        </div>

        <div class="wordmark" aria-hidden="true">Medilab</div>
        <p class="copyright">Â© 2024. Privacy â€” Terms.</p>
    </footer>
</div>
</body>
</html>
