@php $seo = \App\Http\Controllers\Admin\SeoCmsController::meta('tentang'); @endphp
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
    @vite(['resources/css/app.css', 'resources/css/tentang.css', 'resources/js/tentang.js', 'resources/css/dropdown.css', 'resources/js/dropdown.js'])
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
        @php
            $tentangModel = $tentangDeskripsi ?? \App\Http\Controllers\Admin\TentangDeskripsiController::defaultSection();
            $tentangDescHtml = \App\Http\Controllers\Admin\TentangDeskripsiController::cleanHtml($tentangModel->description ?? '');
            $tentangStats = \App\Http\Controllers\Admin\TentangDeskripsiController::resolvedStats(is_array($tentangModel->stats ?? null) ? $tentangModel->stats : []);
        @endphp
        <h1 class="t-hero-title" id="t-hero-title">{!! $tentangDescHtml !!}</h1>
    </section>

    {{-- ================= STATISTIK ================= --}}
    <section class="t-stats" aria-label="Pencapaian Medilab">
        @foreach ($tentangStats as $si => $stat)
            @php
                $statParts = \App\Http\Controllers\Admin\TentangDeskripsiController::statParts((string) ($stat['value'] ?? ''));
                $isNumericValue = $statParts['number'] !== null && ctype_digit((string) $statParts['number']);
            @endphp
            <div class="t-stat t-stat-{{ $si + 1 }}">
                <p class="t-num">
                    @if ($isNumericValue)
                        <span class="t-count" data-target="{{ $statParts['number'] }}">{{ str_repeat('0', strlen((string) $statParts['number'])) }}</span>@if ($statParts['suffix'] !== '')<span class="t-plus">{{ $statParts['suffix'] }}</span>@endif
                    @else
                        <span class="t-count-static">{{ $statParts['plain'] }}</span>
                    @endif
                </p>
                <p class="t-cap">{{ $stat['label'] ?? '' }}</p>
            </div>
        @endforeach
        <i class="t-stat-div t-stat-div-1" aria-hidden="true"></i>
        <i class="t-stat-div t-stat-div-2" aria-hidden="true"></i>
    </section>

    {{-- ================= MITRA KAMI ================= --}}
    @php
        $mitraData = $tentangMitra ?? \App\Http\Controllers\Admin\TentangMitraController::publicData();
        $mitraSection = $mitraData['section'];
        $mitraItems = $mitraData['items'];
        $mitraTitleHtml = \App\Http\Controllers\Admin\TentangMitraController::cleanHtml((string) ($mitraSection->title ?? ''));
        $mitraSubtitle = trim((string) ($mitraSection->subtitle ?? ''));
        $mitraNames = $mitraItems->pluck('name')->filter()->implode(', ');
    @endphp
    <section class="t-mitra" id="mitra" aria-labelledby="mitra-title">
        <p class="t-label t-mitra-label">MITRA KAMI</p>
        <h2 class="t-h t-mitra-title" id="mitra-title">{!! $mitraTitleHtml !!}</h2>
        @if ($mitraSubtitle !== '')
            <p class="t-desc t-mitra-desc">{!! nl2br(e($mitraSubtitle)) !!}</p>
        @endif
        @if ($mitraItems->count())
            <div class="t-marquee" role="img" aria-label="Mitra dan provider Medialys: {{ $mitraNames }}">
                <div class="t-marquee-track">
                    @for ($set = 0; $set < 2; $set++)
                        <div class="t-marquee-set" @if ($set === 1) aria-hidden="true" @endif>
                            @foreach ($mitraItems as $item)
                                @php $logoUrl = \App\Http\Controllers\Admin\TentangMitraController::logoUrl($item->logo); @endphp
                                @if ($logoUrl)
                                    @if ($item->website)
                                        <a href="{{ $item->website }}" target="_blank" rel="noopener">
                                            <img src="{{ $logoUrl }}" alt="{{ $item->name }}" style="height: {{ $item->height ?: 46 }}px" draggable="false">
                                        </a>
                                    @else
                                        <img src="{{ $logoUrl }}" alt="{{ $item->name }}" style="height: {{ $item->height ?: 46 }}px" draggable="false">
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        @endif
    </section>

    {{-- ================= VISI & MISI ================= --}}
    @php
        $visiModel = $tentangVisiMisi ?? \App\Http\Controllers\Admin\TentangVisiMisiController::publishedSection();
        $visiText = trim((string) ($visiModel->visi ?? ''));
        $visiImages = [
            1 => \App\Http\Controllers\Admin\TentangVisiMisiController::imageUrl($visiModel->image_1 ?: \App\Http\Controllers\Admin\TentangVisiMisiController::DEFAULTS['image_1']),
            2 => \App\Http\Controllers\Admin\TentangVisiMisiController::imageUrl($visiModel->image_2 ?: \App\Http\Controllers\Admin\TentangVisiMisiController::DEFAULTS['image_2']),
            3 => \App\Http\Controllers\Admin\TentangVisiMisiController::imageUrl($visiModel->image_3 ?: \App\Http\Controllers\Admin\TentangVisiMisiController::DEFAULTS['image_3']),
        ];
        $visiMisiItems = \App\Http\Controllers\Admin\TentangVisiMisiController::normalizeMisi(is_array($visiModel->misi) ? $visiModel->misi : []);
    @endphp
    <section class="t-visi" id="visi-misi" aria-labelledby="visi-title" data-reveal>
        <p class="t-label t-visi-label">VISI &amp; MISI KAMI</p>
        <h2 class="t-visi-title" id="visi-title">{!! nl2br(e($visiText)) !!}</h2>
        <div class="t-collage" aria-hidden="true">
            <img class="t-photo t-photo-l" src="{{ $visiImages[1] }}" alt="" width="192" height="304" loading="lazy">
            <img class="t-photo t-photo-c" src="{{ $visiImages[2] }}" alt="" width="208" height="310" loading="lazy">
            <img class="t-photo t-photo-r" src="{{ $visiImages[3] }}" alt="" width="192" height="304" loading="lazy">
        </div>
        <div class="t-misi">
            @foreach ($visiMisiItems as $i => $misi)
                <div class="t-misi-item">
                    <span class="t-misi-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <p>{{ $misi }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= FASILITAS KLINIK ================= --}}
    @php
        $fasData = $tentangFasilitas ?? \App\Http\Controllers\Admin\TentangFasilitasController::publicData();
        $fasSection = $fasData['section'];
        $fasItems = collect($fasData['items'])->values();
        $fasLabel = trim((string) ($fasSection->label ?? ''));
        $fasTitleHtml = \App\Http\Controllers\Admin\TentangFasilitasController::cleanHtml((string) ($fasSection->title ?? ''));
        $fasDesc = trim(str_replace(["\r\n", "\r"], "\n", (string) ($fasSection->description ?? '')));
        $fasFirst = $fasItems->first();
        $fasFirstUrl = $fasFirst ? \App\Http\Controllers\Admin\TentangFasilitasController::imageUrl($fasFirst->image) : null;
        $fasFirstAlt = $fasFirst
            ? (trim((string) ($fasFirst->alt ?? '')) !== '' ? trim((string) $fasFirst->alt) : 'Fasilitas ' . $fasFirst->name . ' Klinik Utama Medialys')
            : '';
    @endphp
    <section class="t-fas" id="fasilitas" aria-labelledby="fas-title" data-reveal>
        @if ($fasLabel !== '')
            <p class="t-label t-fas-label">{{ $fasLabel }}</p>
        @endif
        <h2 class="t-h t-fas-title" id="fas-title">{!! $fasTitleHtml !!}</h2>
        @if ($fasDesc !== '')
            <p class="t-desc t-fas-desc">{!! nl2br(e($fasDesc)) !!}</p>
        @endif

        @if ($fasItems->count())
            <div class="t-tabs" role="tablist" aria-label="Fasilitas Klinik Medialys" aria-orientation="vertical">
                @foreach ($fasItems as $i => $f)
                    @php
                        $fUrl = \App\Http\Controllers\Admin\TentangFasilitasController::imageUrl($f->image);
                        $fAlt = trim((string) ($f->alt ?? '')) !== '' ? trim((string) $f->alt) : 'Fasilitas ' . $f->name . ' Klinik Utama Medialys';
                    @endphp
                    <button class="t-tab{{ $i === 0 ? ' is-active' : '' }}" type="button" role="tab" id="t-tab-{{ $i + 1 }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="t-fas-panel" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                            data-img="{{ $fUrl }}" data-alt="{{ $fAlt }}">
                        <span class="t-tab-no">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span><span class="t-tab-label">{{ $f->name }}</span>
                    </button>
                @endforeach
            </div>

            <figure class="t-fas-photo" id="t-fas-panel" role="tabpanel" aria-labelledby="t-tab-1">
                <img class="t-fas-img is-on" src="{{ $fasFirstUrl }}" alt="{{ $fasFirstAlt }}" width="657" height="499">
                <img class="t-fas-img" src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="" width="657" height="499" aria-hidden="true">
            </figure>
        @endif
    </section>

    {{-- ================= CABANG KLINIK ================= --}}
    @php
        $cabangData = $tentangCabang ?? \App\Http\Controllers\Admin\TentangCabangController::publicData();
        $cabangSection = $cabangData['section'];
        $cabangItems = collect($cabangData['items'])->values();
        $cabangTitleHtml = \App\Http\Controllers\Admin\TentangCabangController::cleanHtml((string) ($cabangSection->title ?? ''));
        $cabangSubtitle = trim(str_replace(["\r\n", "\r"], "\n", (string) ($cabangSection->subtitle ?? '')));
    @endphp
    <section class="t-cabang" id="cabang-klinik" aria-labelledby="cabang-title" data-reveal>
        <p class="t-label t-cabang-label">CABANG KLINIK</p>
        <h2 class="t-cabang-title" id="cabang-title">{!! $cabangTitleHtml !!}</h2>
        @if ($cabangSubtitle !== '')
            <p class="t-cabang-desc">{!! nl2br(e($cabangSubtitle)) !!}</p>
        @endif
        @if ($cabangItems->count())
            <div class="t-branches">
                @foreach ($cabangItems as $b)
                    @php
                        $bUrl = \App\Http\Controllers\Admin\TentangCabangController::imageUrl($b->image);
                        $bLink = trim((string) ($b->link ?? ''));
                    @endphp
                    <a class="t-branch" href="{{ $bLink !== '' ? $bLink : '#' }}" @if ($bLink !== '') target="_blank" rel="noopener" @else aria-disabled="true" @endif>
                        <img src="{{ $bUrl }}" alt="Gedung {{ $b->name }}" width="464" height="348" loading="lazy">
                        <h3>{{ $b->name }}</h3>
                        <span class="t-branch-link">Lihat Lokasi
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ================= SERTIFIKASI KLINIK ================= --}}
    @php
        $sertData = $tentangSertifikat ?? \App\Http\Controllers\Admin\TentangSertifikatController::publicData();
        $sertSection = $sertData['section'];
        $sertItems = collect($sertData['items'])->values();
        $sertTitleHtml = \App\Http\Controllers\Admin\TentangSertifikatController::cleanHtml((string) ($sertSection->title ?? ''));
        $sertSubtitle = trim(str_replace(["\r\n", "\r"], "\n", (string) ($sertSection->subtitle ?? '')));
    @endphp
    <section class="t-sertif" id="sertifikat" aria-labelledby="sertif-title" data-reveal>
        <p class="t-label t-sertif-label">SERTIFIKASI KLINIK</p>
        <h2 class="t-h t-sertif-title" id="sertif-title">{!! $sertTitleHtml !!}</h2>
        @if ($sertSubtitle !== '')
            <p class="t-desc t-sertif-desc">{!! nl2br(e($sertSubtitle)) !!}</p>
        @endif
        @if ($sertItems->count())
            <div class="t-certs">
                @foreach ($sertItems as $c)
                    @php $cUrl = \App\Http\Controllers\Admin\TentangSertifikatController::imageUrl($c->image); @endphp
                    <figure class="t-cert" tabindex="0">
                        <img src="{{ $cUrl }}" alt="{{ $c->name }}" width="390" height="480" loading="lazy">
                        <figcaption>{{ $c->name }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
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
