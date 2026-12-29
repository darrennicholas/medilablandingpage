@php
    $platform = $row['platform'] ?? '';
    $logoUrl = ! empty($row['logo']) ? \App\Http\Controllers\Admin\HubungiCmsController::socialLogoUrl($row['logo']) : null;
@endphp
<div class="hk-card" data-hk-social data-logo-url="{{ $logoUrl }}" data-logo-platform="{{ $logoUrl ? $platform : '' }}">
    <div class="hk-card-head">
        <span class="hk-card-title">Sosial Media <b data-hk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="hk-remove" data-hk-remove aria-label="Hapus sosial media" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <div class="hk-social-row">
        <div class="hk-social-logo">
            <div class="hk-social-logo-preview">
                <span class="hk-social-default" data-hk-social-icon @if ($logoUrl) hidden @endif>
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
                        @default
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="15" rx="2.5"/><circle cx="8.5" cy="9.5" r="1.6"/><path d="m4.5 17 4.8-4.2 3 2.6 2.4-2.2 4.8 3.8"/></svg>
                    @endswitch
                </span>
                <img data-hk-social-img src="{{ $logoUrl }}" alt="Logo sosial media" @if (! $logoUrl) hidden @endif>
            </div>
            <div class="hk-social-logo-actions">
                <label class="hk-upload-btn" for="hkSocialLogo{{ $i }}"><span data-hk-upload-label>{{ $logoUrl ? 'Ganti Logo' : 'Unggah Logo' }}</span></label>
                <input class="hk-file" type="file" id="hkSocialLogo{{ $i }}" name="social_logos[{{ $i }}]" accept="image/jpeg,image/png,image/webp" data-hk-social-file>
                <button type="button" class="hk-logo-remove" data-hk-social-logo-remove @if (! $logoUrl) hidden @endif>Hapus Logo</button>
            </div>
        </div>
        <div class="hk-social-fields">
            <label class="hk-field hk-field-select">
                <span>Ikon Sosial Media</span>
                <select name="socials_rows[{{ $i }}][platform]">
                    <option value="">Pilih ikon sosial media</option>
                    @foreach (['instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'facebook' => 'Facebook'] as $key => $label)
                        <option value="{{ $key }}" @selected($platform === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <svg class="hk-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </label>
            <label class="hk-field">
                <span>Tautan URL Tujuan</span>
                <input type="text" name="socials_rows[{{ $i }}][url]" value="{{ $row['url'] ?? '' }}" placeholder="Masukkan tautan URL tujuan" maxlength="255">
            </label>
        </div>
    </div>
    <input type="hidden" name="socials_rows[{{ $i }}][keep_logo]" value="{{ $logoUrl ? '1' : '0' }}" data-hk-keep-logo>
</div>
