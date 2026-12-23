<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medilab - Beranda</title>
    <meta name="description" content="Medilab hadir dengan berbagai layanan kesehatan terpadu, mulai dari pemeriksaan laboratorium hingga layanan klinik, untuk mendukung kesehatan Anda dan keluarga.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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

        {{-- ================= TENTANG KAMI ================= --}}
        @php
            $aboutModel = $about ?? new \App\Models\AboutSection(\App\Http\Controllers\Admin\TentangKamiController::DEFAULTS);
            $aboutLabel = trim((string) ($aboutModel->subtitle ?? '')) ?: 'Tentang Kami';
            $aboutTitleHtml = \App\Http\Controllers\Admin\TentangKamiController::renderTitle($aboutModel->title ?? '', $aboutModel);
        @endphp
        <section id="tentang" aria-labelledby="about-title">
            <p class="label about-label">{{ $aboutLabel }}</p>
            <h2 class="about-lines" id="about-title">{!! $aboutTitleHtml !!}</h2>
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
        <section id="dokter" aria-labelledby="dokter-title">
            <p class="label dokter-label">Tenaga Profesional Kami</p>
            <h2 class="heading dokter-title" id="dokter-title">Kenali <span class="g">Dokter</span> yang Siap<br><span class="g">Mendampingi</span> Anda</h2>
            <p class="dokter-desc">Temui tim dokter Medialys dari berbagai bidang spesialisasi yang siap membantu memenuhi kebutuhan konsultasi kesehatan Anda.</p>

            <div class="arrows dokter-arrows">
                <button class="circ gray" type="button" aria-label="Dokter sebelumnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                </button>
                <button class="circ green" type="button" aria-label="Dokter berikutnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </div>

            <a class="doc doc-1" href="#dokter" aria-label="dr. Kristiyono â€” Dokter Umum &amp; ICV">
                <img src="{{ asset('images/doctor-1.webp') }}" alt="dr. Kristiyono â€” Dokter Umum &amp; ICV" width="307" height="419" loading="lazy">
            </a>
            <a class="doc doc-2" href="#dokter" aria-label="dr. Ernest Sunito Anggrek, Sp.PD â€” Spesialis Penyakit Dalam">
                <img src="{{ asset('images/doctor-2.webp') }}" alt="dr. Ernest Sunito Anggrek, Sp.PD â€” Spesialis Penyakit Dalam" width="307" height="419" loading="lazy">
            </a>
            <a class="doc doc-3" href="#dokter" aria-label="dr. Andrina Sophia, Sp.PD â€” Spesialis Penyakit Dalam">
                <img src="{{ asset('images/doctor-3.webp') }}" alt="dr. Andrina Sophia, Sp.PD â€” Spesialis Penyakit Dalam" width="307" height="419" loading="lazy">
            </a>
            <a class="doc doc-4" href="#dokter" aria-label="dr. Komala Dewi, Sp, Rad. â€” Spesialis Radiologi">
                <img src="{{ asset('images/doctor-4.webp') }}" alt="dr. Komala Dewi, Sp, Rad. â€” Spesialis Radiologi" width="307" height="419" loading="lazy">
            </a>
        </section>

        {{-- ================= PAKET PROMO ================= --}}
        <section id="promo" aria-labelledby="promo-title">
            <p class="label promo-label">Paket Promo</p>
            <h2 class="heading promo-title" id="promo-title"><span class="g">Promo Spesial</span> Paket Medical Check Up</h2>
            <p class="promo-desc">Dapatkan penawaran menarik untuk berbagai pilihan paket pemeriksaan kesehatan dari Medilab.<br>Pilih paket MCU yang sesuai dengan kebutuhan Anda dan manfaatkan promo spesial yang tersedia.</p>

            <a class="promo promo-1" href="https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20tanya%20detail%20Promo%20MCU%20Atlet" target="_blank" rel="noopener" aria-label="Promo MCU Atlet â€” Rp 1.775.000 (harga normal Rp 2.015.000). Tanya Detail Promo">
                <img src="{{ asset('images/promo-1.webp') }}" alt="Promo MCU Atlet â€” Rp 1.775.000. Konsultasi dokter, Radiologi (Rontgen Thorax), EKG, Hematologi (darah lengkap), Panel Diabetes, Profil lemak, Ureum &amp; Creatinine, SGOT &amp; SGPT, Faeces, Elektrolit. Tanya Detail Promo." width="395" height="548" loading="lazy">
            </a>
            <a class="promo promo-2" href="https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20tanya%20detail%20Promo%20MCU%20Corporate" target="_blank" rel="noopener" aria-label="Promo MCU Corporate â€” Rp 475.000 (harga normal Rp 555.000). Tanya Detail Promo">
                <img src="{{ asset('images/promo-2.webp') }}" alt="Promo MCU Corporate â€” Rp 475.000. Konsultasi dokter, Radiologi (Rontgen Thorax), Hematologi (darah lengkap), Urinalysis, Profil lemak (Cholesterol total), Fungsi Ginjal, Panel Diabetes (Glukosa Puasa). Tanya Detail Promo." width="395" height="548" loading="lazy">
            </a>
            <a class="promo promo-3" href="https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20tanya%20detail%20Promo%20MCU%20Perjalanan%20Haji" target="_blank" rel="noopener" aria-label="Promo MCU Perjalanan Haji â€” Rp 950.000 (harga normal Rp 1.095.000). Tanya Detail Promo">
                <img src="{{ asset('images/promo-3.webp') }}" alt="Promo MCU Perjalanan Haji â€” Rp 950.000. Konsultasi dokter, EKG, Radiologi (Rontgen Thorax), Hematologi, Profil lemak (Triglycerides, Cholesterol Total, HDL-Cholesterol, LDL-Cholesterol), Urinalisis (urine lengkap), Panel Diabetes, Fungsi Hati, Fungsi Ginjal. Tanya Detail Promo." width="395" height="548" loading="lazy">
            </a>
        </section>

        {{-- ================= BERITA & ARTIKEL ================= --}}
        <section id="artikel" aria-labelledby="artikel-title">
            <p class="label artikel-label">Berita &amp; Artikel</p>
            <h2 class="heading artikel-title" id="artikel-title">Jangan Lewatkan<br><span class="g">Berita Terbaru</span> Kami!</h2>
            <p class="artikel-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit,<br>sed do eiusmod tempor incididunt</p>

            <a class="art art-1" href="#artikel" aria-label="Artikel: PT Interskala Sehat Sejahtera dan STIKes Panti Rapih jalin kerja sama Beasiswa Perawat 2026">
                <img src="{{ asset('images/article-1.webp') }}" alt="Penandatanganan perjanjian kerja sama Beasiswa Perawat 2026" width="395" height="241" loading="lazy">
            </a>
            <a class="art art-2" href="#artikel" aria-label="Artikel: PT Interskala Sehat Sejahtera dan STIKes Panti Rapih jalin kerja sama Beasiswa Perawat 2026">
                <img src="{{ asset('images/article-2.webp') }}" alt="Penandatanganan perjanjian kerja sama Beasiswa Perawat 2026" width="395" height="241" loading="lazy">
            </a>
            <a class="art art-3" href="#artikel" aria-label="Artikel: PT Interskala Sehat Sejahtera dan STIKes Panti Rapih jalin kerja sama Beasiswa Perawat 2026">
                <img src="{{ asset('images/article-3.webp') }}" alt="Penandatanganan perjanjian kerja sama Beasiswa Perawat 2026" width="395" height="241" loading="lazy">
            </a>

            <p class="art-date art-date-1">24 Juni 2026</p>
            <h3 class="art-title art-title-1">PT Interskala Sehat Sejahtera dan STIKes Panti<br>Rapih jalin kerja sama Beasiswa Perawat 2026</h3>
            <a class="art-link art-link-1" href="#artikel">Baca Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>

            <p class="art-date art-date-2">24 Juni 2026</p>
            <h3 class="art-title art-title-2">PT Interskala Sehat Sejahtera dan STIKes Panti<br>Rapih jalin kerja sama Beasiswa Perawat 2026</h3>
            <a class="art-link art-link-2" href="#artikel">Baca Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>

            <p class="art-date art-date-3">24 Juni 2026</p>
            <h3 class="art-title art-title-3">PT Interskala Sehat Sejahtera dan STIKes Panti<br>Rapih jalin kerja sama Beasiswa Perawat 2026</h3>
            <a class="art-link art-link-3" href="#artikel">Baca Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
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
