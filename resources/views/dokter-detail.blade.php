@php
    $doctors = [
        'kristiyono' => [
            'big' => 'dr. Kristiyono', 'sub' => '', 'full' => 'dr. Kristiyono',
            'spec' => 'Umum & ICV', 'spec_long' => 'Dokter Umum & ICV',
            'str' => 'SK0000040064773', 'years' => '10 Tahun',
            'photo' => 'kristiyono.png', 'w' => 177, 'h' => 256,
            'hero' => 'kristiyono-big.webp',
            'bg' => 'linear-gradient(115deg, #dfe7e6 0%, #8a9a94 45%, #3f4a48 100%)',
        ],
        'ernest' => [
            'big' => 'dr. Ernest', 'sub' => 'Sumito Anggrek, Sp.PD', 'full' => 'dr. Ernest Sumito Anggrek, Sp.PD',
            'spec' => 'Spesialis Penyakit Dalam', 'spec_long' => 'Spesialis Penyakit Dalam',
            'str' => 'SK0000040064774', 'years' => '8 Tahun',
            'photo' => 'ernest.png', 'w' => 156, 'h' => 249,
            'hero' => null,
            'bg' => 'linear-gradient(115deg, #e6ecea 0%, #7d9590 45%, #2f3c3a 100%)',
        ],
        'andrina' => [
            'big' => 'dr. Andrina', 'sub' => 'Sophia, Sp.PD', 'full' => 'dr. Andrina Sophia, Sp.PD',
            'spec' => 'Spesialis Penyakit Dalam', 'spec_long' => 'Spesialis Penyakit Dalam',
            'str' => 'SK0000040064775', 'years' => '8 Tahun',
            'photo' => 'andrina.png', 'w' => 171, 'h' => 246,
            'hero' => null,
            'bg' => 'linear-gradient(115deg, #efe9e3 0%, #93857a 45%, #3d3632 100%)',
        ],
        'komala' => [
            'big' => 'dr. Komala', 'sub' => 'Dewi, Sp. Rad.', 'full' => 'dr. Komala Dewi, Sp. Rad.',
            'spec' => 'Spesialis Radiologi', 'spec_long' => 'Spesialis Radiologi',
            'str' => 'SK0000040064776', 'years' => '12 Tahun',
            'photo' => 'komala.png', 'w' => 190, 'h' => 249,
            'hero' => null,
            'bg' => 'linear-gradient(115deg, #f3e9e6 0%, #a08580 45%, #42332f 100%)',
        ],
        'dewi' => [
            'big' => 'dr. Dewi', 'sub' => 'Yennita, Sp.PK', 'full' => 'dr. Dewi Yennita, Sp.PK',
            'spec' => 'Spesialis Patologi', 'spec_long' => 'Spesialis Patologi',
            'str' => 'SK0000040064777', 'years' => '9 Tahun',
            'photo' => 'dewi.png', 'w' => 158, 'h' => 251,
            'hero' => null,
            'bg' => 'linear-gradient(115deg, #eceee7 0%, #8e9786 45%, #363b33 100%)',
        ],
        'dhiva' => [
            'big' => 'dr. Dhiva', 'sub' => 'Lathifa R.', 'full' => 'dr. Dhiva Lathifa R.',
            'spec' => 'Dokter Umum & P3K', 'spec_long' => 'Dokter Umum & P3K',
            'str' => 'SK0000040064778', 'years' => '5 Tahun',
            'photo' => 'dhiva.png', 'w' => 154, 'h' => 250,
            'hero' => null,
            'bg' => 'linear-gradient(115deg, #e7ebf0 0%, #7f8c9b 45%, #2f3742 100%)',
        ],
    ];

    $slug = request()->route('slug');
    abort_unless(isset($doctors[$slug]), 404);
    $doc = $doctors[$slug];

    $recSlugs = $slug === 'kristiyono'
        ? ['dhiva', 'ernest', 'andrina', 'komala']
        : array_slice(array_values(array_diff(['kristiyono', 'ernest', 'andrina', 'komala', 'dewi', 'dhiva'], [$slug])), 0, 4);

    $schedule = [
        ['SENIN', '08.00 - 16.00 WIB'],
        ['SELASA', '08.00 - 16.00 WIB'],
        ['RABU', '08.00 - 16.00 WIB'],
        ['KAMIS', '08.00 - 16.00 WIB'],
        ['JUMAT', '08.00 - 16.00 WIB'],
        ['SABTU', '08.00 - 14.00 WIB'],
        ['MINGGU', 'LIBUR'],
    ];

    $testimonials = [
        ['quote' => 'Penjelasan dari dokter mudah dipahami, jadi saya bisa lebih mengerti kondisi kesehatan saya.', 'name' => 'Reza Candika', 'case' => 'Rontgen Tulang Belakang'],
        ['quote' => 'Dokternya ramah dan komunikatif, jadi saya merasa lebih nyaman selama konsultasi.', 'name' => 'Mario', 'case' => 'Rontgen Ekstremitas'],
        ['quote' => 'Pelayanannya ramah dan saya merasa didengarkan saat menyampaikan keluhan.', 'name' => 'Abigail', 'case' => 'Rontgen Toraks'],
    ];

    $faqs = [
        ['q' => 'Bagaimana cara membuat janji konsultasi dengan dokter?', 'a' => 'Anda dapat menghubungi Medialys melalui WhatsApp atau telepon untuk membuat janji konsultasi dengan dokter pilihan Anda.'],
        ['q' => 'Apakah saya perlu membuat janji sebelum datang ke klinik?', 'a' => 'Sebaiknya hubungi Medialys terlebih dahulu untuk memastikan jadwal praktik dokter dan ketersediaan layanan konsultasi.'],
        ['q' => 'Bagaimana cara mengetahui jadwal praktik dokter?', 'a' => 'Jadwal praktik setiap dokter tercantum pada bagian jadwal di halaman profil dokter ini dan dapat berubah sesuai ketentuan klinik.'],
        ['q' => 'Apakah saya bisa berkonsultasi dengan dokter spesialis secara langsung?', 'a' => 'Bisa. Konsultasi dengan dokter spesialis dapat dilakukan langsung di klinik sesuai jadwal praktik yang tersedia.'],
        ['q' => 'Apa yang perlu dipersiapkan sebelum konsultasi dengan dokter?', 'a' => 'Siapkan kartu identitas, hasil pemeriksaan sebelumnya (bila ada), serta catatan keluhan atau pertanyaan yang ingin disampaikan kepada dokter.'],
        ['q' => 'Bagaimana jika saya ingin mengetahui biaya konsultasi?', 'a' => 'Tim Medialys akan menjelaskan rincian biaya konsultasi dan pemeriksaan sebelum Anda memutuskan untuk melakukan kunjungan.'],
    ];

    $waSchedule = 'https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20membuat%20janji%20konsultasi';
    $waConsult = 'https://wa.me/6288817789981?text=' . rawurlencode('Halo Medilab, saya ingin membuat janji konsultasi dengan ' . $doc['full'] . '.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $doc['full'] }} — Medilab</title>
    <meta name="description" content="Profil {{ $doc['full'] }} — {{ $doc['spec_long'] }} di Medilab. Lihat jadwal praktik, ulasan pasien, dan dokter spesialis lainnya.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/css/dokter-detail.css', 'resources/js/dokter-detail.js'])
</head>
<body class="dokter-body dd-body">

<div class="ddpage" id="dokter-detail-page">

    @include('partials.navbar', ['activeNav' => 'dokter'])

    {{-- ================= HERO DOKTER ================= --}}
    <section class="dd-hero{{ $doc['hero'] ? ' has-photo' : ' is-cutout' }}" aria-labelledby="dd-name" style="--hero-bg: {{ $doc['bg'] }};">
        @if ($doc['hero'])
            <img class="dd-hero-img" src="{{ asset('images/dokter/' . $doc['hero']) }}" alt="Foto {{ $doc['full'] }}, {{ $doc['spec_long'] }} Medilab" width="1888" height="912" fetchpriority="high">
        @else
            <span class="dd-hero-bg" aria-hidden="true"></span>
            <img class="dd-hero-cutout" src="{{ asset('images/dokter/' . $doc['photo']) }}" alt="Foto {{ $doc['full'] }}, {{ $doc['spec_long'] }} Medilab" width="{{ $doc['w'] }}" height="{{ $doc['h'] }}" fetchpriority="high">
        @endif
        <span class="dd-hero-shade" aria-hidden="true"></span>

        <a class="dd-back" href="{{ url('/dokter') }}" aria-label="Kembali ke halaman Dokter">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
            <span>Kembali</span>
        </a>

        <div class="dd-badges">
            <span class="dd-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="3"/><circle cx="8.2" cy="11" r="2.1"/><path d="M5.2 16.4c.5-1.3 1.6-2 3-2s2.5.7 3 2M14 10h4.5M14 13.5h3"/></svg>
                <span>{{ $doc['str'] }}</span>
            </span>
            <span class="dd-badge-row">
                <span class="dd-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 3v5.5a4 4 0 0 0 8 0V3M8.5 3v4M12.5 3v4M8.5 12.5v1.5a5.5 5.5 0 0 0 11 0v-1.8"/><circle cx="19.5" cy="10.2" r="2"/></svg>
                    <span>{{ $doc['spec'] }}</span>
                </span>
                <span class="dd-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7.5" width="18" height="12.5" rx="2.5"/><path d="M8.5 7.5V6a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v1.5M3 12.5h18"/></svg>
                    <span>{{ $doc['years'] }}</span>
                </span>
            </span>
        </div>

        <h1 class="dd-name" id="dd-name">{{ $doc['big'] }}@if ($doc['sub'] !== '')<small>{{ $doc['sub'] }}</small>@endif</h1>
    </section>

    {{-- ================= JADWAL PRAKTIK ================= --}}
    <section class="dd-sched" aria-labelledby="dd-sched-title">
        <p class="dd-label dd-sched-label">JADWAL PRAKTIK</p>
        <h2 class="dd-sched-title" id="dd-sched-title">Lihat jadwal<br>praktik dokter<br>dan pilih waktu<br>konsultasi<br>Anda</h2>
        <ul class="dd-sched-table" aria-label="Jadwal praktik {{ $doc['full'] }}">
            @foreach ($schedule as [$day, $time])
                <li><span class="dd-day">{{ $day }}</span><span class="dd-time">{{ $time }}</span></li>
            @endforeach
        </ul>
    </section>

    {{-- ================= TESTIMONI PASIEN ================= --}}
    <section class="dd-testi" aria-labelledby="dd-testi-title">
        <p class="dd-label dd-testi-label">TESTIMONI PASIEN</p>
        <h2 class="dd-heading dd-testi-title" id="dd-testi-title">Apa Kata <span class="g">Pasien</span> tentang<br><span class="g">Pengalaman</span> Mereka?</h2>
        <p class="dd-desc dd-testi-desc">Simak pengalaman dan ulasan pasien setelah<br>mendapatkan layanan konsultasi bersama dokter kami.</p>
        <div class="dd-testi-cards" data-reveal>
            @foreach ($testimonials as $t)
                <figure class="dd-testi-card">
                    <svg class="dd-quote" viewBox="0 0 46 34" fill="currentColor" aria-hidden="true"><path d="M0 34V19.6C0 8.2 5.4 1.7 16.2 0l2 5.6c-5 1.6-7.6 5-7.8 10.2H19V34H0zm27 0V19.6C27 8.2 32.4 1.7 43.2 0l2 5.6c-5 1.6-7.6 5-7.8 10.2H46V34H27z"/></svg>
                    <blockquote>{{ $t['quote'] }}</blockquote>
                    <figcaption>
                        <span class="dd-testi-name">{{ $t['name'] }}</span>
                        <span class="dd-testi-case">{{ $t['case'] }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- ================= REKOMENDASI TENAGA PROFESIONAL ================= --}}
    <section class="dd-rec" aria-labelledby="dd-rec-title">
        <p class="dd-label dd-rec-label">REKOMENDASI TENAGA PROFESIONAL</p>
        <h2 class="dd-heading dd-rec-title" id="dd-rec-title">Temukan <span class="g">Dokter</span><br><span class="g">Spesialis Lainnya</span></h2>
        <p class="dd-desc dd-rec-desc">Kenali dokter Medialys lainnya dengan bidang<br>spesialisasi serupa untuk menemukan pilihan konsultasi<br>yang sesuai dengan kebutuhan Anda.</p>
        <div class="dd-rec-grid" data-reveal>
            @foreach ($recSlugs as $rs)
                @php($r = $doctors[$rs])
                <a class="dd-rec-card" href="{{ url('/dokter/' . $rs) }}" aria-label="Lihat profil {{ $r['full'] }} — {{ $r['spec_long'] }}">
                    <span class="dd-rec-fade" aria-hidden="true"></span>
                    <img class="dd-rec-photo" src="{{ asset('images/dokter/' . $r['photo']) }}" alt="Foto {{ $r['full'] }}" width="{{ $r['w'] }}" height="{{ $r['h'] }}" loading="lazy">
                    <span class="dd-rec-body">
                        <span class="dd-rec-name">{{ $r['big'] }}@if ($r['sub'] !== '')<small>{{ $r['sub'] }}</small>@endif</span>
                        <span class="dd-rec-spec">{{ $r['spec_long'] }}</span>
                    </span>
                    <span class="dd-rec-btn" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= FAQ ================= --}}
    <section class="dd-faq" aria-labelledby="dd-faq-title">
        <p class="dd-label dd-faq-label">FAQ</p>
        <h2 class="dd-heading dd-faq-title" id="dd-faq-title">Ada yang Ingin<br>Anda <span class="g">Ketahui?</span></h2>
        <p class="dd-desc dd-faq-desc">Temukan berbagai layanan kesehatan Medialys yang dirancang untuk mendukung kebutuhan pemeriksaan, konsultasi, hingga perawatan Anda.</p>

        <div class="dd-faq-list" id="dd-faq-list" data-reveal>
            @foreach ($faqs as $i => $f)
                @php($open = $i === 1)
                <div class="dd-faq-item{{ $open ? ' is-open' : '' }}">
                    <button class="dd-faq-q" type="button" id="dd-faq-q-{{ $i + 1 }}" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="dd-faq-a-{{ $i + 1 }}">
                        <span class="dd-faq-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="dd-faq-txt">{{ $f['q'] }}</span>
                    </button>
                    <div class="dd-faq-a" id="dd-faq-a-{{ $i + 1 }}" role="region" aria-labelledby="dd-faq-q-{{ $i + 1 }}" @if (!$open) hidden @endif>
                        <p>{{ $f['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= CTA BANNER ================= --}}
    <section class="dd-cta" aria-label="Peduli kesehatan Anda — +62 888 1778 9981" data-reveal>
        <img src="{{ asset('images/cta.webp') }}" alt="Peduli kesehatan Anda. +62 888 1778 9981 atau Buat Janji Konsultasi. Atur Jadwal Konsultasi." width="1684" height="719" loading="lazy">
        <a class="dd-cta-btn" href="{{ $waSchedule }}" target="_blank" rel="noopener" aria-label="Atur Jadwal Konsultasi"></a>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="t-footer dd-footer">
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
