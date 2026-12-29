@php
    $headingHtml = $headingHtml ?? '';
    $description = $description ?? '';
    $clinics = $clinics ?? [];
    $emails = $emails ?? [];
    $phones = $phones ?? [];
    $socials = $socials ?? [];
    $socialLogos = $socialLogos ?? [];
    $preview = $preview ?? false;
    $titleId = $titleId ?? ($preview ? 'hkPreviewTitle' : null);
@endphp
<div class="hci">
    <h2 class="hci-title" @if ($titleId) id="{{ $titleId }}" @endif @if ($headingHtml === '') hidden @endif>{!! $headingHtml !!}</h2>
    <p class="hci-desc" @if ($preview) id="hkPreviewDesc" @endif @if ($description === '') hidden @endif>{{ $description }}</p>
    <div class="hci-grid">
        <div class="hci-col">
            <h3>Lokasi Klinik</h3>
            <div class="hci-clinics" @if ($preview) id="hkPreviewClinics" @endif>
                @foreach ($clinics as $clinic)
                    <div class="hci-clinic">
                        @if (($clinic['name'] ?? '') !== '')<strong>{{ $clinic['name'] }}</strong>@endif
                        @if (($clinic['detail'] ?? '') !== '')<p>{!! nl2br(e($clinic['detail'])) !!}</p>@endif
                    </div>
                @endforeach
            </div>
        </div>
        <div class="hci-col hci-col2">
            <h3>Email</h3>
            <div class="hci-lines" @if ($preview) id="hkPreviewEmails" @endif>
                @foreach ($emails as $email)
                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                @endforeach
            </div>

            <h3>Pusat Informasi</h3>
            <div class="hci-lines" @if ($preview) id="hkPreviewPhones" @endif>
                @foreach ($phones as $phone)
                    <a href="{{ $phone['url'] ?? '' }}">{{ $phone['label'] ?? '' }}</a>
                @endforeach
            </div>

            <h3>Social Media</h3>
            <div class="hci-socials" @if ($preview) id="hkPreviewSocials" @endif>
                @foreach ($socials as $platform => $url)
                    @continue($url === '')
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($platform) }}"@if (! empty($socialLogos[$platform])) class="has-logo"@endif>
                        @if (! empty($socialLogos[$platform]))
                            <img src="{{ $socialLogos[$platform] }}" alt="Logo {{ ucfirst($platform) }}">
                        @else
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
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
