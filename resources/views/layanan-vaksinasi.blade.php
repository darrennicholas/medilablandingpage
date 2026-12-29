@php
    $accordion = [
        ['t' => 'Vaksin Meningitis', 'a' => 'Vaksin meningitis melindungi tubuh dari infeksi radang selaput otak dan sumsum tulang belakang yang disebabkan bakteri meningokokus. Vaksin ini direkomendasikan bagi calon jamaah haji dan umrah, pelaku perjalanan, serta tenaga kesehatan.'],
        ['t' => 'Vaksin Influenza', 'a' => 'Vaksin influenza membantu mencegah infeksi virus flu yang menyerang saluran pernapasan. Disarankan diberikan setiap tahun, terutama untuk anak-anak, lansia, ibu hamil, dan penderita penyakit kronis.'],
        ['t' => 'Vaksin Hepatitis B', 'a' => 'Vaksin Hepatitis B melindungi hati dari infeksi virus hepatitis B yang dapat menyebabkan peradangan hati kronis. Diberikan dalam beberapa dosis sesuai jadwal yang dianjurkan.'],
        ['t' => 'Vaksin Hepatitis A', 'a' => 'Vaksin Hepatitis A melindungi tubuh dari infeksi virus hepatitis A yang menyerang hati dan umumnya ditularkan melalui makanan atau minuman yang terkontaminasi.'],
        ['t' => 'Vaksin Polio', 'a' => 'Vaksin polio melindungi tubuh dari virus polio yang dapat menyebabkan kelumpuhan. Vaksin ini merupakan bagian penting dari imunisasi dasar anak.'],
    ];

    $doctors = [
        'kristiyono' => ['big' => 'dr. Kristiyono', 'sub' => '', 'full' => 'dr. Kristiyono', 'spec' => 'Dokter Umum & ICV', 'photo' => 'kristiyono.png', 'w' => 177, 'h' => 256],
        'ernest' => ['big' => 'dr. Ernest', 'sub' => 'Sumito Anggrek, Sp.PD', 'full' => 'dr. Ernest Sumito Anggrek, Sp.PD', 'spec' => 'Spesialis Penyakit Dalam', 'photo' => 'ernest.png', 'w' => 156, 'h' => 249],
        'andrina' => ['big' => 'dr. Andrina', 'sub' => 'Sophia, Sp.PD', 'full' => 'dr. Andrina Sophia, Sp.PD', 'spec' => 'Spesialis Penyakit Dalam', 'photo' => 'andrina.png', 'w' => 171, 'h' => 246],
        'komala' => ['big' => 'dr. Komala', 'sub' => 'Dewi, Sp. Rad.', 'full' => 'dr. Komala Dewi, Sp. Rad.', 'spec' => 'Spesialis Radiologi', 'photo' => 'komala.png', 'w' => 190, 'h' => 249],
    ];
    $docSlugs = ['kristiyono', 'ernest', 'andrina', 'komala'];

    $faqs = [
        ['q' => 'Apakah layanan vaksinasi di Medialys menerima pasien BPJS?', 'a' => 'Ya, layanan vaksinasi di Medialys menerima pasien BPJS sesuai dengan ketentuan dan prosedur yang berlaku.'],
        ['q' => 'Apakah tersedia ICV?', 'a' => 'Ya, tersedia International Certificate of Vaccination (ICV) atau buku kuning untuk kebutuhan perjalanan internasional, termasuk vaksin meningitis dan vaksin lain sesuai ketentuan negara tujuan.'],
        ['q' => 'Apakah tersedia vaksinasi di kantor?', 'a' => 'Ya. Medialys menyediakan layanan vaksinasi on-site di kantor perusahaan Anda dengan jadwal yang dapat disesuaikan dengan kebutuhan.'],
    ];

    $waKatalog = 'https://wa.me/6288817789981?text=' . rawurlencode('Halo Medilab, saya ingin melihat katalog layanan Vaksinasi.');
@endphp
@php
    $detailItem = $layananItem ?? \App\Http\Controllers\Admin\LayananCmsController::publicBySlug('vaksinasi');
    $detailJenis = \App\Http\Controllers\Admin\LayananCmsController::normalizeJenis($detailItem->jenis ?? []);
    $accordion = array_values(array_map(fn ($j) => ['t' => (string) ($j['name'] ?? ''), 'a' => (string) ($j['description'] ?? '')], $detailJenis));
    $jenisTitleHtml = \App\Http\Controllers\Admin\LayananCmsController::cleanHtml((string) ($detailItem->jenis_title ?? ''));
    $jenisSubtitle = trim((string) ($detailItem->jenis_subtitle ?? ''));
    $jenisImageUrl = ! empty($detailJenis[0]['image']) ? \App\Http\Controllers\Admin\LayananCmsController::imageUrl($detailJenis[0]['image']) : null;
    $jenisImageUrls = array_map(fn ($j) => \App\Http\Controllers\Admin\LayananCmsController::imageUrl($j['image'] ?? ''), $detailJenis);
    $supportTitleHtml = \App\Http\Controllers\Admin\LayananCmsController::cleanHtml((string) ($detailItem->support_title ?? ''));
    $supportSubtitle = trim((string) ($detailItem->support_subtitle ?? ''));
    $supportData = \App\Http\Controllers\Admin\LayananCmsController::normalizeSupport($detailItem->support ?? null);
    $supportImageUrls = array_map(fn ($p) => \App\Http\Controllers\Admin\LayananCmsController::imageUrl($p), $supportData['images']);
    $supportCards = $supportData['cards'];
    $detailDocs = \App\Http\Controllers\Admin\LayananCmsController::normalizeDoctors($detailItem->doctors ?? []);
    foreach (\App\Support\DokterCatalog::all() as $d) {
        if (! isset($doctors[$d['slug']])) {
            $doctors[$d['slug']] = ['big' => $d['big'], 'sub' => $d['sub'], 'full' => $d['full'], 'spec' => $d['spec'], 'photo' => basename((string) $d['image']), 'photo_url' => $d['image_url'], 'w' => $d['w'], 'h' => $d['h']];
        }
    }
    $docSlugs = array_values(array_filter(array_map(fn ($d) => (string) ($d['slug'] ?? ''), $detailDocs), fn ($s) => isset($doctors[$s])));
    $detailFaqs = \App\Http\Controllers\Admin\LayananCmsController::normalizeFaqs($detailItem->faqs ?? []);
    $faqs = array_map(fn ($f) => ['q' => (string) ($f['question'] ?? ''), 'a' => (string) ($f['answer'] ?? '')], $detailFaqs);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vaksinasi — Medilab</title>
    <meta name="description" content="Layanan Vaksinasi Medilab: Vaksin Meningitis, Vaksin Influenza, Vaksin Hepatitis B, Vaksin Hepatitis A, dan Vaksin Polio untuk perlindungan kesehatan Anda dan keluarga.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/css/vaksinasi.css', 'resources/js/vaksinasi.js', 'resources/css/dropdown.css', 'resources/js/dropdown.js'])
</head>
<body class="dokter-body vk-body">

<div class="vkpage" id="vaksinasi-page">

    @include('partials.navbar', ['activeNav' => 'layanan'])

    {{-- ================= HERO ================= --}}
    <section class="vk-hero" aria-labelledby="vk-title">
        <img class="vk-hero-img" src="{{ asset('images/vaksinasi/hero.webp') }}" alt="Petugas medis memberikan vaksinasi di lengan pasien" width="1888" height="912" fetchpriority="high">
        <span class="vk-hero-shade" aria-hidden="true"></span>
        <h1 class="vk-hero-title" id="vk-title">Vaksinasi</h1>
    </section>

    {{-- ================= SOLUSI KESEHATAN ================= --}}
    <section class="vk-s1" aria-labelledby="vk-s1-title">
        <p class="vk-label vk-s1-label">JENIS VAKSIN</p>
        <h2 class="vk-heading vk-s1-title" id="vk-s1-title">{!! $jenisTitleHtml !!}</h2>
        <p class="vk-desc vk-s1-desc">{!! nl2br(e($jenisSubtitle)) !!}</p>

        <figure class="vk-xray">
            <img src="{{ asset('images/vaksinasi/xray.webp') }}" alt="Hasil foto rontgen pemeriksaan kesehatan" width="323" height="625" loading="lazy">
        </figure>

        <div class="vk-acc" id="vk-acc">
            @foreach ($accordion as $i => $item)
                <div class="vk-acc-item" data-open-img="{{ $jenisImageUrls[$i] ?? '' }}">
                    <button class="vk-acc-head" type="button" id="vk-acc-h-{{ $i }}" aria-expanded="false" aria-controls="vk-acc-b-{{ $i }}">
                        <span class="vk-acc-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="vk-acc-title">{{ $item['t'] }}</span>
                        <svg class="vk-acc-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="vk-acc-body" id="vk-acc-b-{{ $i }}" role="region" aria-labelledby="vk-acc-h-{{ $i }}" hidden>
                        <p>{{ $item['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= BENTO ================= --}}
    <section class="vk-exp" aria-labelledby="vk-exp-title">
        <p class="vk-label vk-exp-label">LOREM IPSUM</p>
        <h2 class="vk-heading vk-exp-title" id="vk-exp-title">{!! $supportTitleHtml !!}</h2>

        <div class="vk-bento" data-reveal>
            <figure class="vk-tile vk-tile-a">
                <img src="{{ $supportImageUrls[0] ?: asset('images/vaksinasi/tenaga.webp') }}" alt="Tenaga medis Medilab menyiapkan peralatan vaksinasi" width="269" height="356" loading="lazy">
            </figure>
            <div class="vk-tile vk-tile-b">
                <h3>{!! nl2br(e($supportCards[0]['title'] ?? '')) !!}</h3>
                <p>{{ $supportCards[0]['subtitle'] ?? '' }}</p>
            </div>
            <figure class="vk-tile vk-tile-c">
                <img src="{{ $supportImageUrls[1] ?: asset('images/vaksinasi/suntik.webp') }}" alt="Petugas medis memberikan suntikan vaksin kepada pasien" width="269" height="617" loading="lazy">
            </figure>
            <div class="vk-tile vk-tile-d">
                <h3>{!! nl2br(e($supportCards[1]['title'] ?? '')) !!}</h3>
                <p>{{ $supportCards[1]['subtitle'] ?? '' }}</p>
            </div>
            <figure class="vk-tile vk-tile-e">
                <img src="{{ $supportImageUrls[2] ?: asset('images/vaksinasi/vaksin.webp') }}" alt="Dokter memberikan vaksinasi di lengan pasien" width="269" height="356" loading="lazy">
            </figure>
        </div>
    </section>

    {{-- ================= TENAGA PROFESIONAL ================= --}}
    <section class="vk-doc" aria-labelledby="vk-doc-title">
        <p class="vk-label vk-doc-label">TENAGA PROFESIONAL VAKSINASI</p>
        <h2 class="vk-heading vk-doc-title" id="vk-doc-title">Didukung Dokter Spesialis<br>untuk Perawatan yang Lebih<br>Terarah</h2>
        <p class="vk-desc vk-doc-desc">Kenali dokter spesialis kami yang mendukung kebutuhan<br>konsultasi dan perawatan pasien Vaksinasi di Medialys.</p>

        <div class="vk-docs" data-reveal>
            @foreach ($docSlugs as $ds)
                @php($r = $doctors[$ds])
                <a class="vk-dcard" href="{{ url('/dokter/' . $ds) }}" aria-label="Lihat profil {{ $r['full'] }} — {{ $r['spec'] }}">
                    <span class="vk-dcard-fade" aria-hidden="true"></span>
                    <img class="vk-dcard-photo" src="{{ $r['photo_url'] ?? asset('images/dokter/' . $r['photo']) }}" alt="Foto {{ $r['full'] }}" width="{{ $r['w'] }}" height="{{ $r['h'] }}" loading="lazy">
                    <span class="vk-dcard-body">
                        <span class="vk-dcard-name">{{ $r['big'] }}@if ($r['sub'] !== '')<small>{{ $r['sub'] }}</small>@endif</span>
                        <span class="vk-dcard-spec">{{ $r['spec'] }}</span>
                    </span>
                    <span class="vk-dcard-btn" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= FAQ ================= --}}
    <section class="vk-faq" aria-labelledby="vk-faq-title">
        <p class="vk-label vk-faq-label">FAQ</p>
        <h2 class="vk-heading vk-faq-title" id="vk-faq-title">Ada yang Ingin<br>Anda <span class="g">Ketahui?</span></h2>

        <div class="vk-faq-list" id="vk-faq-list" data-reveal>
            @foreach ($faqs as $i => $f)
                <div class="vk-faq-item">
                    <button class="vk-faq-q" type="button" id="vk-faq-q-{{ $i }}" aria-expanded="false" aria-controls="vk-faq-a-{{ $i }}">
                        <span class="vk-faq-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="vk-faq-txt">{{ $f['q'] }}</span>
                    </button>
                    <div class="vk-faq-a" id="vk-faq-a-{{ $i }}" role="region" aria-labelledby="vk-faq-q-{{ $i }}" hidden>
                        <p>{{ $f['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= CTA BANNER (varian Vaksinasi) ================= --}}
    <section class="vk-cta" aria-label="Peduli kesehatan Anda — +62 888 1778 9981 — Katalog Vaksinasi" data-reveal>
        <img src="{{ asset('images/vaksinasi/cta.webp') }}" alt="Peduli kesehatan Anda. +62 888 1778 9981 atau lihat katalog vaksinasi. Katalog Vaksinasi." width="1680" height="712" loading="lazy">
        <a class="vk-cta-btn" href="{{ $waKatalog }}" target="_blank" rel="noopener" aria-label="Katalog Vaksinasi"></a>
    </section>

{{-- ================= FOOTER ================= --}}
    <footer class="t-footer mc-footer">
        <i class="t-fdiv t-fdiv-1" aria-hidden="true"></i>
        <i class="t-fdiv t-fdiv-2" aria-hidden="true"></i>
        <i class="t-fdiv t-fdiv-3" aria-hidden="true"></i>

        <a class="t-flogo" href="{{ url('/') }}" aria-label="Medilab & Medialys">
            <img src="{{ asset('images/logo-footer.png') }}" alt="Medilab — Laboratorium Klinik & Medialys" width="273" height="40" loading="lazy">
        </a>
        <p class="t-f-about">Klinik Utama Medialys menyediakan layanan kesehatan dasar dan spesialistik<br>yang mengutamakan mutu, kualitas, dan kepercayaan untuk Anda dan<br>keluarga.</p>

        <div class="t-f-row t-f-email">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="m3.5 7 8.5 6.2L20.5 7"/></svg>
            <div>
                <a href="mailto:sales1@medilab.co.id">sales1@medilab.co.id</a><br>
                <a href="mailto:salesmanager@medilab.co.id">salesmanager@medilab.co.id</a>
            </div>
        </div>
        <div class="t-f-row t-f-phone1">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <a href="tel:0214249758">(021) 4249 758, 4205 680</a>
        </div>
        <div class="t-f-row t-f-phone2">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.95L2 22l5.2-1.5A9.9 9.9 0 1 0 12.04 2zm0 1.9a8 8 0 1 1-4.06 14.9l-.3-.18-3.05.88.86-2.98-.2-.32A8 8 0 0 1 12.04 3.9zm-3.3 3.9c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.43 1.03 2.6c.13.17 1.76 2.8 4.34 3.8 2.14.85 2.58.68 3.04.64.47-.04 1.5-.61 1.71-1.2.21-.6.21-1.1.15-1.21-.06-.1-.23-.17-.48-.29-.25-.13-1.5-.74-1.73-.82-.23-.09-.4-.13-.57.12-.17.25-.65.82-.8.99-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.39.11-.51.11-.11.25-.29.38-.44.12-.14.17-.25.25-.41.09-.17.04-.31-.02-.44-.06-.12-.56-1.37-.78-1.87-.2-.49-.41-.42-.56-.43h-.5z"/></svg>
            <a href="https://wa.me/6281110529402" target="_blank" rel="noopener">(+62) 811 1052 9402</a>
        </div>

        <div class="t-socials">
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

        <ul class="t-f-list">
            <li><a href="{{ url('/layanan/radiologi') }}">Radiologi</a></li>
            <li><a href="{{ url('/layanan/mcu') }}">MCU</a></li>
            <li><a href="{{ url('/layanan/hemodialisa') }}">Hemodialisa</a></li>
            <li><a href="{{ url('/layanan/laboratorium') }}">Laboratorium</a></li>
            <li><a href="{{ url('/layanan/vaksinasi') }}">Vaksinasi</a></li>
            <li><a href="{{ url('/layanan/farmasi') }}">Farmasi</a></li>
            <li><a href="{{ url('/layanan/konsultasi') }}">Konsul Dokter Umum &amp; Spesialis</a></li>
            <li><a href="{{ url('/layanan/elektromedis') }}">Elektromedis</a></li>
        </ul>

        <p class="t-ftitle t-fcol3-title">Klinik Utama Medialys Cempaka</p>
        <p class="t-faddr t-faddr-3a">504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota<br>Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530</p>
        <p class="t-faddr t-faddr-3b">Senin - Jum'at: 08.00 - 16.00 WIB<br>Sabtu: 08.00 - 18.00 WIB<br>Minggu &amp; Hari Libur Nasional: Tutup</p>
        <div class="t-fmap t-fmap-1">
            <img src="{{ asset('images/map-1.webp') }}" alt="Peta lokasi Klinik Utama Medialys Cempaka, Jl. Letjen Suprapto, Johar Baru, Jakarta Pusat" width="288" height="185" loading="lazy">
        </div>

        <p class="t-ftitle t-fcol4-title">Klinik Utama Medialys Lampung</p>
        <p class="t-faddr t-faddr-4a">504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota<br>Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530</p>
        <p class="t-faddr t-faddr-4b">Senin - Jum'at: 08.00 - 16.00 WIB<br>Sabtu: 08.00 - 18.00 WIB<br>Minggu &amp; Hari Libur Nasional: Tutup</p>
        <div class="t-fmap t-fmap-2">
            <img src="{{ asset('images/map-2.webp') }}" alt="Peta lokasi Klinik Utama Medialys Lampung" width="288" height="185" loading="lazy">
        </div>

        <div class="t-wordmark" aria-hidden="true">Medilab</div>
        <p class="t-copyright">© 2024. Privacy — Terms.</p>
    </footer>
</div>

</body>
</html>
