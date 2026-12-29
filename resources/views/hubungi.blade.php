<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hubungi Kami — Medilab</title>
    <meta name="description" content="Hubungi Medilab untuk pertanyaan seputar layanan kesehatan, konsultasi, atau peluang kerja sama. Kirim pertanyaan Anda melalui formulir dan tim kami akan segera menghubungi Anda kembali.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/css/hubungi.css', 'resources/js/hubungi.js'])
</head>
<body class="hubungi-body">
@php
    $sent = $sent ?? session('sent', false);
    $hubungiHero = $hubungiHero ?? \App\Http\Controllers\Admin\HubungiCmsController::defaultHero();
    $hubungiContact = $hubungiContact ?? \App\Http\Controllers\Admin\HubungiCmsController::defaultContact();
    $cmsDefaults = \App\Http\Controllers\Admin\HubungiCmsController::contactDefaults();
    $heroDefaults = \App\Http\Controllers\Admin\HubungiCmsController::HERO_DEFAULTS;
    $heroImagePath = $hubungiHero->image ?: $heroDefaults['image'];
    $heroHasCustomImage = \App\Http\Controllers\Admin\HubungiCmsController::isCustomImage($heroImagePath);
    $heroImageUrl = \App\Http\Controllers\Admin\HubungiCmsController::imageUrl($heroImagePath);
    $heroTitle = \App\Http\Controllers\Admin\HubungiCmsController::plain((string) ($hubungiHero->title ?? '')) ?: $heroDefaults['title'];
    $heroPhone = \App\Http\Controllers\Admin\HubungiCmsController::plain((string) ($hubungiHero->phone ?? ''));
    $heroSubtitle = \App\Http\Controllers\Admin\HubungiCmsController::plain((string) ($hubungiHero->subtitle ?? ''));
    $heroButtonLabel = \App\Http\Controllers\Admin\HubungiCmsController::plain((string) ($hubungiHero->button_label ?? ''));
    $heroButtonUrl = \App\Http\Controllers\Admin\HubungiCmsController::safeUrl((string) ($hubungiHero->button_url ?? '')) ?: $heroDefaults['button_url'];
    $contactHeadingHtml = \App\Http\Controllers\Admin\HubungiCmsController::cleanHtml((string) ($hubungiContact->heading ?? $cmsDefaults['heading']));
    $contactDescription = trim((string) ($hubungiContact->description ?? $cmsDefaults['description']));
    $clinics = \App\Http\Controllers\Admin\HubungiCmsController::normalizeClinics(is_array($hubungiContact->clinics) ? $hubungiContact->clinics : $cmsDefaults['clinics']);
    $emails = is_array($hubungiContact->emails) ? array_values($hubungiContact->emails) : $cmsDefaults['emails'];
    $phones = \App\Http\Controllers\Admin\HubungiCmsController::normalizePhones(is_array($hubungiContact->phones) ? $hubungiContact->phones : $cmsDefaults['phones']);
    $socials = \App\Http\Controllers\Admin\HubungiCmsController::normalizeSocials(is_array($hubungiContact->socials) ? $hubungiContact->socials : $cmsDefaults['socials']);
@endphp

<div class="cpage" id="hubungi-page">

    @include('partials.navbar', ['activeNav' => 'contact'])

    {{-- ================= JUDUL ================= --}}
    <h1 class="c-title">Hubungi Kami</h1>
    <p class="c-sub">Punya pertanyaan seputar layanan, ingin berkonsultasi, atau tertarik bekerja sama dengan Medilab? Kami siap<br>membantu Anda menemukan informasi dan solusi yang dibutuhkan.</p>

    {{-- ================= INFORMASI KONTAK ================= --}}
    <section class="c-info" aria-labelledby="c-info-title">
        <p class="c-label">INFORMASI KONTAK</p>
        <h2 class="c-info-title" id="c-info-title">{!! $contactHeadingHtml !!}</h2>
        <p class="c-info-desc">{{ $contactDescription }}</p>

        <div class="c-info-grid">
            <div class="c-clinics">
                <h3>Lokasi Klinik</h3>
                @foreach ($clinics as $clinic)
                    <div class="c-clinic">
                        <strong>{{ $clinic['name'] }}</strong>
                        <p>{{ $clinic['address'] }}</p>
                        <p>{!! nl2br(e($clinic['hours'])) !!}</p>
                    </div>
                @endforeach
            </div>

            <div class="c-col2">
                <h3>Email</h3>
                <div class="c-lines">
                    @foreach ($emails as $email)
                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                    @endforeach
                </div>

                <h3>Pusat Informasi</h3>
                <div class="c-lines">
                    @foreach ($phones as $phone)
                        <a href="{{ $phone['url'] }}">{{ $phone['label'] }}</a>
                    @endforeach
                </div>

                <h3>Social Media</h3>
                <div class="c-socials">
                    @foreach ($socials as $platform => $url)
                        @continue($url === '')
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($platform) }}">
                            @switch($platform)
                                @case('instagram')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/></svg>
                                    @break
                                @case('youtube')
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.83.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.83-.43a2.5 2.5 0 0 0 1.77-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/></svg>
                                    @break
                                @case('tiktok')
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-1.59-2.4V9.9a5.9 5.9 0 1 0 4.16 5.64V8.87a7.35 7.35 0 0 0 4.3 1.38V7.16a4.3 4.3 0 0 1-2.72-1.34z"/></svg>
                                    @break
                                @case('facebook')
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5h1.65V3.6c-.3-.04-1.3-.13-2.45-.13-2.4 0-4.05 1.47-4.05 4.17V9.9H7.5V13h2.7v8h3.3z"/></svg>
                                    @break
                            @endswitch
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FORM KIRIM PERTANYAAN ================= --}}
    <section class="c-card" aria-labelledby="c-form-title">
        <svg class="c-card-spark" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c1 7 5 11 12 12-7 1-11 5-12 12-1-7-5-11-12-12C7 11 11 7 12 0z"/></svg>
        <p class="c-label">KIRIM PERTANYAAN</p>
        <h2 class="c-card-title" id="c-form-title">Mari Terhubung<br>dengan Medilab</h2>
        <p class="c-card-desc">Sampaikan pertanyaan, kebutuhan, atau peluang kerja sama<br>Anda melalui formulir berikut. Kami akan segera<br>menghubungi Anda.</p>

        <form class="c-form" id="contact-form" action="{{ route('hubungi.store') }}" method="POST" autocomplete="on">
            @csrf
            <div class="c-row">
                <label class="c-field">
                    <span class="sr-only">Nama</span>
                    <input type="text" name="nama" id="c-nama" placeholder="Rendy" autocomplete="name" maxlength="120" required>
                    <i class="c-err" data-err="nama" role="alert"></i>
                </label>
                <label class="c-field">
                    <span class="sr-only">Email</span>
                    <input type="email" name="email" id="c-email" placeholder="rendy27@gmail.com" autocomplete="email" maxlength="190" required>
                    <i class="c-err" data-err="email" role="alert"></i>
                </label>
            </div>
            <div class="c-row">
                <label class="c-field">
                    <span class="sr-only">Nomor telepon / HP</span>
                    <input type="tel" name="telepon" id="c-telepon" placeholder="081214809617" autocomplete="tel" maxlength="40" inputmode="tel" required>
                    <i class="c-err" data-err="telepon" role="alert"></i>
                </label>
                <label class="c-field">
                    <span class="sr-only">Perusahaan / instansi</span>
                    <input type="text" name="perusahaan" id="c-perusahaan" placeholder="PT Medika" autocomplete="organization" maxlength="150">
                    <i class="c-err" data-err="perusahaan" role="alert"></i>
                </label>
            </div>
            <div class="c-row c-row-1">
                <label class="c-field c-field-select">
                    <span class="sr-only">Layanan yang ditanyakan</span>
                    <select name="layanan" id="c-layanan" required>
                        <option value="" selected disabled>Layanan</option>
                        @foreach ($layananOptions as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                    <svg class="c-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    <i class="c-err" data-err="layanan" role="alert"></i>
                </label>
            </div>
            <div class="c-row c-row-1">
                <label class="c-field">
                    <span class="sr-only">Pesan / pertanyaan</span>
                    <textarea name="pesan" id="c-pesan" rows="2" placeholder="Tuliskan pertanyaan, kebutuhan, atau peluang kerja sama Anda di sini..." maxlength="2000" required></textarea>
                    <i class="c-err" data-err="pesan" role="alert"></i>
                </label>
            </div>
            <p class="c-form-msg" id="c-form-msg" role="alert"></p>
            <button class="c-submit" type="submit"><span>Kirim</span></button>
        </form>
    </section>

    {{-- ================= CTA BANNER ================= --}}
    <section class="hbn c-cta{{ $heroHasCustomImage ? ' is-custom-bg' : '' }}" aria-label="{{ $heroTitle }}{{ $heroPhone !== '' ? ' — ' . $heroPhone : '' }}">
        <img class="hbn-bg" src="{{ $heroImageUrl }}" alt="" width="1680" height="712" loading="lazy">
        <span class="hbn-gradient" aria-hidden="true"></span>
        @if ($heroTitle !== '')<p class="hbn-title">{{ $heroTitle }}</p>@endif
        @if ($heroPhone !== '')<p class="hbn-phone">{{ $heroPhone }}</p>@endif
        @if ($heroSubtitle !== '')<p class="hbn-sub">{{ $heroSubtitle }}</p>@endif
        @if ($heroButtonLabel !== '')
            <a class="hbn-btn" href="{{ $heroButtonUrl }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.95L2 22l5.2-1.5A9.9 9.9 0 1 0 12.04 2zm0 1.9a8 8 0 1 1-4.06 14.9l-.3-.18-3.05.88.86-2.98-.2-.32A8 8 0 0 1 12.04 3.9zm-3.3 3.9c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.43 1.03 2.6c.13.17 1.76 2.8 4.34 3.8 2.14.85 2.58.68 3.04.64.47-.04 1.5-.61 1.71-1.2.21-.6.21-1.1.15-1.21-.06-.1-.23-.17-.48-.29-.25-.13-1.5-.74-1.73-.82-.23-.09-.4-.13-.57.12-.17.25-.65.82-.8.99-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.39.11-.51.11-.11.25-.29.38-.44.12-.14.17-.25.25-.41.09-.17.04-.31-.02-.44-.06-.12-.56-1.37-.78-1.87-.2-.49-.41-.42-.56-.43h-.5z"/></svg>
                <span>{{ $heroButtonLabel }}</span>
            </a>
        @endif
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="t-footer c-footer">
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

{{-- ================= MODAL SUKSES ================= --}}
<div class="c-modal{{ $sent ? ' is-open' : '' }}" id="contact-modal" role="dialog" aria-modal="true" aria-labelledby="c-modal-title" aria-hidden="{{ $sent ? 'false' : 'true' }}">
    <div class="c-modal-card" tabindex="-1" role="document">
        <span class="c-modal-check" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.6 4.3 4.3L19 7.2"/></svg>
        </span>
        <h2 id="c-modal-title">Pertanyaan Berhasil<br>Dikirim!</h2>
        <p>Terima kasih telah menghubungi kami. Tim Medilab akan segera menanggapi pertanyaan Anda dan menghubungi Anda kembali.</p>
    </div>
</div>

</body>
</html>
