<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Kami — Medilab</title>
    <meta name="description" content="Medilab menghadirkan layanan medis dasar, spesialistik, pemeriksaan penunjang, dan instalasi farmasi untuk pasien individu serta kebutuhan kesehatan perusahaan.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/css/tentang.css', 'resources/js/tentang.js'])
</head>
<body class="tentang-body">
@php
    $mitraLogos = [
        ['file' => 'mitra-tirta.png', 'h' => 58, 'name' => 'Tirta Medical Centre'],
        ['file' => 'mitra-platinum.png', 'h' => 40, 'name' => 'Laboratorium Klinik Platinum'],
        ['file' => 'mitra-kurnia.png', 'h' => 42, 'name' => 'Kurnia Farma Laboratorium & Klinik'],
        ['file' => 'mitra-fortuna.png', 'h' => 44, 'name' => 'Fortuna Lab'],
        ['file' => 'mitra-cho.png', 'h' => 46, 'name' => 'CHO'],
        ['file' => 'mitra-cakra.png', 'h' => 44, 'name' => 'Cakra Medika'],
        ['file' => 'mitra-maxima.png', 'h' => 44, 'name' => 'Maxima Laboratorium Klinik'],
        ['file' => 'mitra-myu.png', 'h' => 44, 'name' => 'MYU'],
        ['file' => 'mitra-bumn.png', 'h' => 48, 'name' => 'BUMN'],
        ['file' => 'mitra-tobelo.png', 'h' => 46, 'name' => 'RSUD Tobelo'],
        ['file' => 'mitra-permata.png', 'h' => 40, 'name' => 'RSU Permata Medika Kebumen'],
        ['file' => 'mitra-kualita.png', 'h' => 44, 'name' => 'Laboratorium Klinik Kualita Medica'],
        ['file' => 'mitra-leader.png', 'h' => 44, 'name' => 'Leader Lab'],
        ['file' => 'mitra-malingping.png', 'h' => 58, 'name' => 'RSUD Malingping'],
        ['file' => 'mitra-alinda.png', 'h' => 58, 'name' => 'Rumah Sakit Alinda Husada'],
        ['file' => 'mitra-safari.png', 'h' => 48, 'name' => 'Safari'],
    ];
    $waSchedule = 'https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20membuat%20janji%20konsultasi';
@endphp

<div class="tpage" id="tentang-page">

    @include('partials.navbar', ['activeNav' => 'about'])

    {{-- ================= HERO ================= --}}
    <section class="t-hero" aria-labelledby="t-hero-title">
        <h1 class="t-hero-title" id="t-hero-title">
            <span class="t-hero-line">Kamu menyediakan pelayanan <span class="g">medis dasar</span>, pelayanan</span>
            <span class="t-hero-line"><span class="g">spesialistik</span>, <span class="g">pemeriksaan&nbsp; penunjang</span>, dan <span class="g">instalasi farmasi</span></span>
            <span class="t-hero-line">bagi pasien individu serta kebutuhan pemeriksaan</span>
            <span class="t-hero-line">kesehatan perusahaan.</span>
        </h1>
    </section>

    {{-- ================= STATISTIK ================= --}}
    <section class="t-stats" aria-label="Pencapaian Medilab">
        <div class="t-stat t-stat-1">
            <p class="t-num"><span class="t-count" data-target="40">00</span><span class="t-plus">+</span></p>
            <p class="t-cap">tahun melayani klien</p>
        </div>
        <div class="t-stat t-stat-2">
            <p class="t-num"><span class="t-count" data-target="40">00</span><span class="t-plus">+</span></p>
            <p class="t-cap">klien aktif mempercayai kami</p>
        </div>
        <div class="t-stat t-stat-3">
            <p class="t-num"><span class="t-count" data-target="40">00</span><span class="t-plus">+</span></p>
            <p class="t-cap">kepuasan karyawan</p>
        </div>
        <i class="t-stat-div t-stat-div-1" aria-hidden="true"></i>
        <i class="t-stat-div t-stat-div-2" aria-hidden="true"></i>
    </section>

    {{-- ================= MITRA KAMI ================= --}}
    <section class="t-mitra" aria-labelledby="mitra-title">
        <p class="t-label t-mitra-label">MITRA KAMI</p>
        <h2 class="t-h t-mitra-title" id="mitra-title"><span class="g">Kepercayaan</span> yang<br><span class="g">tumbuh</span> bersama</h2>
        <p class="t-desc t-mitra-desc">Didukung kolaborasi dengan berbagai mitra dan provider, Medialys terus berupaya memberikan<br>layanan kesehatan yang terintegrasi untuk memenuhi kebutuhan masyarakat.</p>
        <div class="t-marquee" role="img" aria-label="Mitra dan provider Medialys: {{ implode(', ', array_column($mitraLogos, 'name')) }}">
            <div class="t-marquee-track">
                @for ($set = 0; $set < 2; $set++)
                    <div class="t-marquee-set" @if($set === 1) aria-hidden="true" @endif>
                        @foreach ($mitraLogos as $logo)
                            <img src="{{ asset('images/tentang/' . $logo['file']) }}" alt="" style="height: {{ $logo['h'] }}px" draggable="false" @if($set === 1) aria-hidden="true" @endif>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- ================= VISI & MISI ================= --}}
    <section class="t-visi" aria-labelledby="visi-title" data-reveal>
        <p class="t-label t-visi-label">VISI &amp; MISI KAMI</p>
        <h2 class="t-visi-title" id="visi-title">Menjadi fasilitas kesehatan yang<br>memberikan solusi, mengedepankan mutu,<br>terintegrasi, dan&nbsp; terpercaya dalam<br>meningkatkan derajat kesehatan<br>masyarakat.</h2>
        <div class="t-collage" aria-hidden="true">
            <img class="t-photo t-photo-l" src="{{ asset('images/tentang/visi-1.webp') }}" alt="" width="192" height="304" loading="lazy">
            <img class="t-photo t-photo-r" src="{{ asset('images/tentang/visi-3.webp') }}" alt="" width="192" height="304" loading="lazy">
            <img class="t-photo t-photo-c" src="{{ asset('images/tentang/visi-2.webp') }}" alt="" width="208" height="310" loading="lazy">
        </div>
        <div class="t-misi">
            <div class="t-misi-item">
                <span class="t-misi-no">01</span>
                <p>Menyediakan layanan kesehatan yang<br>komprehensif dan tersebar di seluruh Indonesia.</p>
            </div>
            <div class="t-misi-item">
                <span class="t-misi-no">02</span>
                <p>Melakukan pengelolaan secara profesional,<br>efektif, efisien, dan inovatif.</p>
            </div>
            <div class="t-misi-item">
                <span class="t-misi-no">03</span>
                <p>Memberikan standar pelayanan yang prima<br>dengan mengedepankan unsur kemanusiaan.</p>
            </div>
        </div>
    </section>

    {{-- ================= FASILITAS KLINIK ================= --}}
    <section class="t-fas" aria-labelledby="fas-title" data-reveal>
        <p class="t-label t-fas-label">FASILITAS KLINIK</p>
        <h2 class="t-h t-fas-title" id="fas-title">Didukung <span class="g">Fasilitas</span> untuk<br><span class="g">Layanan Kesehatan</span> Terpadu</h2>
        <p class="t-desc t-fas-desc">Dari pemeriksaan hingga perawatan, fasilitas Medialys<br>hadir untuk menunjang kebutuhan kesehatan Anda.</p>

        <div class="t-tabs" role="tablist" aria-label="Fasilitas Klinik Medialys" aria-orientation="vertical">
            @php
                $fasilitas = [
                    ['no' => '01', 'title' => 'Ruang Pendaftaran', 'img' => 'fasilitas-1.webp', 'alt' => 'Ruang pendaftaran pasien Klinik Utama Medialys'],
                    ['no' => '02', 'title' => 'Ruang Tunggu Lt 1', 'img' => 'fasilitas-2.webp', 'alt' => 'Ruang tunggu lantai 1 Klinik Utama Medialys'],
                    ['no' => '03', 'title' => 'Ruang Tunggu Lt 3', 'img' => 'fasilitas-3.webp', 'alt' => 'Ruang tunggu lantai 3 Klinik Utama Medialys'],
                    ['no' => '04', 'title' => 'Ruang Radiologi', 'img' => 'fasilitas-4.webp', 'alt' => 'Ruang radiologi Klinik Utama Medialys'],
                    ['no' => '05', 'title' => 'Ruang Laboratorium', 'img' => 'fasilitas-5.webp', 'alt' => 'Ruang laboratorium Klinik Utama Medialys'],
                    ['no' => '06', 'title' => 'Ruang HD', 'img' => 'fasilitas-6.webp', 'alt' => 'Ruang hemodialisa Klinik Utama Medialys'],
                ];
            @endphp
            @foreach ($fasilitas as $i => $f)
                <button class="t-tab{{ $i === 0 ? ' is-active' : '' }}" type="button" role="tab" id="t-tab-{{ $i + 1 }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="t-fas-panel" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                        data-img="{{ asset('images/tentang/' . $f['img']) }}" data-alt="{{ $f['alt'] }}">
                    <span class="t-tab-no">{{ $f['no'] }}</span><span class="t-tab-label">{{ $f['title'] }}</span>
                </button>
            @endforeach
        </div>

        <figure class="t-fas-photo" id="t-fas-panel" role="tabpanel" aria-labelledby="t-tab-1">
            <img class="t-fas-img is-on" src="{{ asset('images/tentang/fasilitas-1.webp') }}" alt="Ruang pendaftaran pasien Klinik Utama Medialys" width="657" height="499">
            <img class="t-fas-img" src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="" width="657" height="499" aria-hidden="true">
        </figure>
    </section>

    {{-- ================= CABANG KLINIK ================= --}}
    <section class="t-cabang" aria-labelledby="cabang-title" data-reveal>
        <p class="t-label t-cabang-label">CABANG KLINIK</p>
        <h2 class="t-cabang-title" id="cabang-title">Lebih Dekat dengan<br>Layanan Kesehatan</h2>
        <p class="t-cabang-desc">Jangkau layanan kesehatan Medilab melalui jaringan cabang kami yang<br>tersebar di berbagai lokasi untuk mendukung kebutuhan kesehatan Anda.</p>
        <div class="t-branches">
            <a class="t-branch" href="https://www.google.com/maps/search/?api=1&amp;query=Klinik+Utama+Medialys+Jl.+Letjen+Suprapto+No.504C+Jakarta+Pusat" target="_blank" rel="noopener">
                <img src="{{ asset('images/tentang/cabang-1.webp') }}" alt="Gedung Klinik Utama Medialys" width="464" height="348" loading="lazy">
                <h3>Klinik Utama Medialys</h3>
                <span class="t-branch-link">Lihat Lokasi
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </span>
            </a>
            <a class="t-branch" href="https://www.google.com/maps/search/?api=1&amp;query=Rochester+Methodist+Hospital" target="_blank" rel="noopener">
                <img src="{{ asset('images/tentang/cabang-2.webp') }}" alt="Gedung Rochester Methodist Hospital" width="464" height="348" loading="lazy">
                <h3>Klinik Utama Medialys</h3>
                <span class="t-branch-link">Lihat Lokasi
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </span>
            </a>
            <a class="t-branch" href="https://www.google.com/maps/search/?api=1&amp;query=Cambridge+Hospital" target="_blank" rel="noopener">
                <img src="{{ asset('images/tentang/cabang-3.webp') }}" alt="Gedung Cambridge Hospital" width="464" height="348" loading="lazy">
                <h3>Klinik Utama Medialys</h3>
                <span class="t-branch-link">Lihat Lokasi
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </span>
            </a>
        </div>
    </section>

    {{-- ================= SERTIFIKASI KLINIK ================= --}}
    <section class="t-sertif" aria-labelledby="sertif-title" data-reveal>
        <p class="t-label t-sertif-label">SERTIFIKASI KLINIK</p>
        <h2 class="t-h t-sertif-title" id="sertif-title">Komitmen terhadap<br><span class="g">Standar Kualitas</span></h2>
        <p class="t-desc t-sertif-desc">Sertifikasi dan pengakuan yang kami miliki menjadi<br>bagian dari komitmen Medilab dalam menjaga kualitas<br>layanan dan memenuhi standar yang berlaku.</p>

        <figure class="t-cert t-cert-1" tabindex="0">
            <img src="{{ asset('images/tentang/sertifikat-1.webp') }}" alt="Sertifikat ISO 9001:2015 Quality Management System — PT Prima Indo Medilab" width="390" height="550" loading="lazy">
            <figcaption>Sertifikat ISO 9001:2015<br>Manajemen Mutu</figcaption>
        </figure>
        <figure class="t-cert t-cert-2" tabindex="0">
            <img src="{{ asset('images/tentang/sertifikat-2.webp') }}" alt="Sertifikat Vaksin Internasional Kementerian Kesehatan Republik Indonesia" width="376" height="550" loading="lazy">
            <figcaption>Sertifikat Vaksin<br>Internasional</figcaption>
        </figure>
        <figure class="t-cert t-cert-3" tabindex="0">
            <img src="{{ asset('images/tentang/sertifikat-3.webp') }}" alt="Surat izin operasional klinik dari Kementerian Kesehatan Republik Indonesia" width="394" height="550" loading="lazy">
            <figcaption>Izin Operasional Klinik<br>Kementerian Kesehatan RI</figcaption>
        </figure>
    </section>

    {{-- ================= CTA BANNER ================= --}}
    <section class="t-cta" aria-label="Peduli kesehatan Anda — +62 888 1778 9981" data-reveal>
        <img src="{{ asset('images/cta.webp') }}" alt="Peduli kesehatan Anda. +62 888 1778 9981 atau Buat Janji Konsultasi. Atur Jadwal Konsultasi." width="1684" height="719" loading="lazy">
        <a class="t-cta-btn" href="{{ $waSchedule }}" target="_blank" rel="noopener" aria-label="Atur Jadwal Konsultasi"></a>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="t-footer">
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
