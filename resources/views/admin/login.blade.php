<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login CMS | PT Prima Indo Medilab</title>
    <meta name="description" content="Masuk ke Admin Panel CMS Landing PT Prima Indo Medilab untuk mengelola konten landing page company profile.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>
        document.documentElement.classList.add('js');
        (function () {
            var fit = function () {
                var w = document.documentElement.clientWidth;
                var h = window.innerHeight;
                var scale = Math.min(w / 1920, (h - 28) / 752, 1);
                document.documentElement.style.setProperty('--lm-scale', w <= 860 ? 1 : scale);
            };
            fit();
            window.addEventListener('resize', fit);
        })();
    </script>
    @vite(['resources/css/admin-login.css', 'resources/js/admin-login.js'])
</head>
<body class="lm-body">
<main class="lm-shell">
    <section class="lm-card" aria-labelledby="lm-title">
        <div class="lm-brand">
            <span class="lm-blob lm-blob-1" aria-hidden="true"></span>
            <span class="lm-blob lm-blob-2" aria-hidden="true"></span>

            <div class="lm-brand-top">
                <span class="lm-tile">
                    <img src="{{ asset('images/admin/medilab-mark.png') }}" alt="Logo Medilab" width="56" height="56">
                </span>
                <div class="lm-brand-text">
                    <p class="lm-brand-name">CMS Landing</p>
                    <p class="lm-brand-sub">PT Prima Indo Medilab</p>
                </div>
            </div>

            <div class="lm-statement">
                <span class="lm-line">Kelola konten</span>
                <span class="lm-line lm-hl">website</span>
                <span class="lm-line lm-hl">perusahaan.</span>
            </div>
        </div>

        <div class="lm-panel">
            <div class="lm-form-wrap">
                <h1 class="lm-title" id="lm-title">Masuk ke Admin Panel</h1>
                <p class="lm-sub">Kelola konten landing page company profile.</p>

                @if (session('status'))
                    <div class="lm-status" role="status">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.2 2.4 2.4 4.6-4.8"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form class="lm-form" method="POST" action="{{ route('admin.login.submit') }}" novalidate>
                    @csrf

                    <div class="lm-field @error('email') has-error @enderror">
                        <label class="lm-label" for="email">Alamat Email <span class="lm-req" aria-hidden="true">*</span></label>
                        <div class="lm-control">
                            <svg class="lm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="m3.5 7 8.5 6.2L20.5 7"/></svg>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@perusahaan.co.id" autocomplete="username" inputmode="email" spellcheck="false" required autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        </div>
                        @error('email')
                            <p class="lm-error" id="email-error">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.2M12 16.2v.2"/></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="lm-field lm-field-pass @error('password') has-error @enderror">
                        <label class="lm-label" for="password">Kata Sandi <span class="lm-req" aria-hidden="true">*</span></label>
                        <div class="lm-control">
                            <svg class="lm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/><path d="M12 14.6v2.2"/></svg>
                            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            <button class="lm-eye" type="button" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <svg class="lm-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.2 12s3.6-6.3 9.8-6.3S21.8 12 21.8 12s-3.6 6.3-9.8 6.3S2.2 12 2.2 12Z"/><circle cx="12" cy="12" r="2.9"/></svg>
                                <svg class="lm-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 6a10.8 10.8 0 0 1 1.4-.1c6.2 0 9.8 6.1 9.8 6.1a17.4 17.4 0 0 1-2.7 3.5M6.4 6.7A17 17 0 0 0 2.2 12s3.6 6.3 9.8 6.3c1.6 0 3-.4 4.2-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="lm-error" id="password-error">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.2M12 16.2v.2"/></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <button class="lm-submit" type="submit">
                        <span>Masuk</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 12h14.5M13 6l6 6-6 6"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
</body>
</html>
