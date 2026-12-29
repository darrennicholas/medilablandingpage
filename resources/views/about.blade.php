<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Kami | Medilab</title>
    <meta name="description" content="Kenali Medialys: layanan kesehatan terpadu, fasilitas klinik, jaringan klinik, dan komitmen kami terhadap standar kualitas.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dropdown.css', 'resources/js/dropdown.js'])
</head>
<body class="about-page">
@include('partials.navbar', ['activeNav' => 'about'])

<main id="tentang" class="about-main">
    <section class="about-intro" aria-labelledby="about-headline">
        <h1 id="about-headline">Kamu menyediakan pelayanan <span>medis dasar</span>, pelayanan <span>spesialistik</span>, <span>pemeriksaan penunjang</span>, dan instalasi <span>farmasi</span> bagi pasien individu serta kebutuhan pemeriksaan kesehatan perusahaan.</h1>
        <div class="about-stats" aria-label="Fakta tentang Medialys">
            <article><strong data-count="40">00<span>+</span></strong><p>tahun melayani klien</p></article>
            <article><strong data-count="40">00<span>+</span></strong><p>klien aktif mempercayai kami</p></article>
            <article><strong data-count="40">00<span>+</span></strong><p>kepuasan karyawan</p></article>
        </div>
    </section>

    <section class="about-partners" aria-labelledby="partners-title">
        <div class="section-kicker">Mitra Kami</div>
        <h2 id="partners-title"><span>Kepercayaan</span> yang<br><span>tumbuh</span> bersama</h2>
        <p>Didukung kolaborasi dengan berbagai mitra dan provider, Medialys terus berupaya memberikan layanan kesehatan yang terintegrasi untuk memenuhi kebutuhan masyarakat.</p>
        <div class="partner-list" aria-label="Mitra dan provider kesehatan"><span class="partner-logo partner-blue">LIRA</span><span class="partner-logo partner-navy">RS PELITA NUSANTARA</span><span class="partner-logo partner-teal">â—ˆ Kimia Farma</span><span class="partner-logo partner-blue">â—‰ Fortuna Lab</span><span class="partner-logo partner-red">âœš</span><span class="partner-logo partner-purple">âœ¿ Cakra Medika</span><span class="partner-logo partner-aqua">maxima</span><span class="partner-logo partner-red">â—‰ YIU</span><span class="partner-logo partner-green">âœš</span><span class="partner-logo partner-blue">RSUD TOBELO</span><span class="partner-logo partner-green">âœš RSU PERMATA MEDIKA</span></div>
    </section>

    <section class="about-mission" aria-label="Visi dan misi kami">
        <div class="mission-vision">
            <div class="section-kicker">Visi &amp; Misi Kami</div>
            <h2>Menjadi fasilitas kesehatan yang memberikan solusi, mengedepankan mutu, terintegrasi, dan terpercaya dalam meningkatkan derajat kesehatan masyarakat.</h2>
            <div class="mission-collage"><img src="{{ asset('images/about-pill-1.webp') }}" alt="Tenaga medis memberikan layanan kesehatan" loading="lazy"><img src="{{ asset('images/about-pill-2.webp') }}" alt="Pemeriksaan kesehatan pasien" loading="lazy"><img src="{{ asset('images/about-pill-3.webp') }}" alt="Pelayanan klinik Medialys" loading="lazy"></div>
        </div>
        <ol class="mission-list"><li><span>01</span><p>Menyediakan layanan kesehatan yang komprehensif dan tersebar di seluruh Indonesia.</p></li><li><span>02</span><p>Melakukan pengelolaan secara profesional, efektif, efisien, dan inovatif.</p></li><li><span>03</span><p>Memberikan standar pelayanan yang prima dengan mengedepankan unsur kemanusiaan.</p></li></ol>
    </section>

    <section class="about-facilities" aria-labelledby="facilities-title">
        <div class="section-kicker">Fasilitas Klinik</div>
        <div class="facilities-heading"><h2 id="facilities-title">Didukung <span>Fasilitas</span> untuk<br><span>Layanan Kesehatan</span> Terpadu</h2><p>Dari pemeriksaan hingga perawatan, fasilitas Medialys hadir untuk menunjang kebutuhan kesehatan Anda.</p></div>
        <div class="facility-layout"><div class="facility-tabs" role="tablist" aria-label="Pilih fasilitas klinik">
            <button class="facility-tab is-selected" type="button" role="tab" id="facility-tab-1" aria-selected="true" aria-controls="facility-panel" data-image="about-pill-1.webp" data-alt="Area pelayanan pendaftaran pasien" data-title="Ruang Pendaftaran"><span>01</span>Ruang Pendaftaran</button>
            <button class="facility-tab" type="button" role="tab" id="facility-tab-2" aria-selected="false" aria-controls="facility-panel" data-image="about-pill-2.webp" data-alt="Area pemeriksaan pasien klinik" data-title="Ruang Tunggu Lt 1"><span>02</span>Ruang Tunggu Lt 1</button>
            <button class="facility-tab" type="button" role="tab" id="facility-tab-3" aria-selected="false" aria-controls="facility-panel" data-image="about-pill-3.webp" data-alt="Ruang tunggu klinik Medialys" data-title="Ruang Tunggu Lt 3"><span>03</span>Ruang Tunggu Lt 3</button>
            <button class="facility-tab" type="button" role="tab" id="facility-tab-4" aria-selected="false" aria-controls="facility-panel" data-image="about-pill-1.webp" data-alt="Fasilitas radiologi Medialys" data-title="Ruang Radiologi"><span>04</span>Ruang Radiologi</button>
            <button class="facility-tab" type="button" role="tab" id="facility-tab-5" aria-selected="false" aria-controls="facility-panel" data-image="about-pill-2.webp" data-alt="Fasilitas pemeriksaan laboratorium" data-title="Ruang Laboratorium"><span>05</span>Ruang Laboratorium</button>
            <button class="facility-tab" type="button" role="tab" id="facility-tab-6" aria-selected="false" aria-controls="facility-panel" data-image="about-pill-3.webp" data-alt="Fasilitas hemodialisa" data-title="Ruang HD"><span>06</span>Ruang HD</button>
        </div><div class="facility-visual" id="facility-panel" role="tabpanel" aria-labelledby="facility-tab-1"><img id="facility-image" src="{{ asset('images/about-pill-1.webp') }}" alt="Area pelayanan pendaftaran pasien" loading="lazy"><span id="facility-name">Ruang Pendaftaran</span></div></div>
    </section>

    <section class="about-clinics" aria-labelledby="clinics-title">
        <div class="clinics-heading"><div><div class="section-kicker">Cabang Klinik</div><h2 id="clinics-title">Lebih Dekat dengan<br>Layanan Kesehatan</h2></div><p>Jangkau layanan kesehatan Medilab melalui jaringan cabang kami yang tersedia di berbagai lokasi untuk mendukung kebutuhan kesehatan Anda.</p></div>
        <div class="clinic-cards">
            <article class="clinic-card"><img src="{{ asset('images/hero.webp') }}" alt="Gedung layanan kesehatan Medialys" loading="lazy"><h3>Klinik Utama Medialys</h3><a href="https://maps.google.com/?q=504D+Jl+Letjen+Suprapto+Jakarta+Pusat" target="_blank" rel="noopener">Lihat Lokasi <span aria-hidden="true">â†—</span></a></article>
            <article class="clinic-card"><img src="{{ asset('images/article-2.webp') }}" alt="Suasana perkotaan di area cabang klinik" loading="lazy"><h3>Klinik Utama Medialys Cempaka</h3><a href="https://maps.google.com/?q=Klinik+Medialys+Cempaka+Putih" target="_blank" rel="noopener">Lihat Lokasi <span aria-hidden="true">â†—</span></a></article>
            <article class="clinic-card"><img src="{{ asset('images/article-3.webp') }}" alt="Gedung fasilitas rumah sakit Medialys" loading="lazy"><h3>Klinik Utama Medialys Lampung</h3><a href="https://maps.google.com/?q=Klinik+Medialys+Lampung" target="_blank" rel="noopener">Lihat Lokasi <span aria-hidden="true">â†—</span></a></article>
        </div>
    </section>

    <section class="about-certificates" aria-labelledby="certificates-title">
        <div class="section-kicker">Sertifikasi Klinik</div>
        <div class="certificates-heading"><h2 id="certificates-title">Komitmen terhadap<br><span>Standar Kualitas</span></h2><p>Sertifikasi dan pengakuan yang kami miliki menjadi bagian dari komitmen Medilab dalam menjaga kualitas layanan dan memenuhi standar yang berlaku.</p></div>
        <div class="certificate-cards"><div class="certificate-placeholder" role="img" aria-label="Sertifikat ISO 9001:2015 Medilab"><span class="certificate-stamp">ISO<br><b>9001</b></span><p>Sertifikat of Registration</p><h3>PT PRIMA INDO MEDILAB</h3><span>ISO 9001:2015</span><i>Quality Management System</i><p class="certificate-fineprint">Sistem manajemen mutu terakreditasi untuk pelayanan laboratorium yang berkualitas.</p></div><div class="certificate-placeholder certificate-government" role="img" aria-label="Sertifikat Kementerian Kesehatan"><span class="certificate-seal">âœ³<br>KEMENKES</span><p>Kementerian Kesehatan Republik Indonesia</p><h3>SERTIFIKAT AKREDITASI</h3><span>Pelayanan Kesehatan</span><i>Nomor Registrasi Fasilitas</i></div><div class="certificate-placeholder certificate-government" role="img" aria-label="Sertifikat standar kualitas pelayanan kesehatan"><span class="certificate-seal">âœš<br>INDONESIA</span><p>Komisi Akreditasi Rumah Sakit</p><h3>SERTIFIKAT PENGAKUAN</h3><span>Standar Kualitas Pelayanan</span><i>Pelayanan terbaik untuk Anda</i></div></div>
    </section>

    <section class="about-cta"><div class="cta-copy"><span>Medilab Â· Medialys</span><h2>Peduli kesehatan Anda</h2><div class="cta-heart" aria-hidden="true">âœš</div><a class="cta-phone" href="https://wa.me/6288817789981">+62 888 1778 9981</a><p>atau Buat Janji Konsultasi</p><a class="cta-schedule" href="https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20membuat%20janji%20konsultasi" target="_blank" rel="noopener">â—· &nbsp; Atur Jadwal Konsultasi</a></div></section>
</main>

<footer class="about-footer">
    <div class="footer-grid"><div class="footer-company"><a href="{{ url('/') }}"><img src="{{ asset('images/logo-footer.png') }}" alt="Medilab dan Medialys" loading="lazy"></a><p>Klinik Utama Medialys menyediakan layanan kesehatan dasar dan spesialistik dengan mengutamakan mutu, kualitas, dan kepercayaan untuk Anda dan keluarga.</p><a href="mailto:sales1@medilab.co.id">âœ‰ &nbsp; sales1@medilab.co.id</a><a href="tel:0214249758">â˜ &nbsp; (021) 4249 758, 4205 680</a><a href="https://wa.me/6281110529402">â—‰ &nbsp; (+62) 811 1052 9402</a></div><div><h3>Layanan</h3><a href="{{ url('/#layanan') }}">Radiologi</a><a href="{{ url('/#layanan') }}">Medical Check Up</a><a href="{{ url('/#layanan') }}">Hemodialisa</a><a href="{{ url('/#layanan') }}">Laboratorium</a><a href="{{ url('/#layanan') }}">Vaksinasi</a><a href="{{ url('/#layanan') }}">Farmasi</a></div><div class="footer-address"><h3>Klinik Utama Medialys</h3><p>504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530</p><p>Seninâ€“Jumat: 08.00â€“16.00 WIB<br>Sabtu: 08.00â€“18.00 WIB<br>Minggu &amp; hari libur: Tutup</p><a href="https://maps.google.com/?q=504D+Jl+Letjen+Suprapto+Jakarta+Pusat" target="_blank" rel="noopener">Lihat peta â†—</a></div><div class="footer-address"><h3>Klinik Utama Medialys Lampung</h3><p>Lampung, Indonesia</p><p>Hubungi kami untuk informasi alamat dan jadwal layanan klinik.</p><a href="https://maps.google.com/?q=Medialys+Lampung" target="_blank" rel="noopener">Lihat peta â†—</a></div></div>
    <div class="footer-bottom"><span>Medilab</span><p>Â© 2026 Â· Privasi Â· Syarat dan Ketentuan</p></div>
</footer>
</body>
</html>
