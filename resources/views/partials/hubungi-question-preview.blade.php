<div class="hq">
    <div class="hq-head">
        <span class="hq-label">KIRIM PERTANYAAN</span>
        <svg class="hq-spark" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c1 7 5 11 12 12-7 1-11 5-12 12-1-7-5-11-12-12C7 11 11 7 12 0z"/></svg>
    </div>
    <h2 class="hq-title" id="hqPreviewTitle" @if ($headingHtml === '') hidden @endif>{!! $headingHtml !!}</h2>
    <p class="hq-desc" id="hqPreviewDesc" @if ($subtitle === '') hidden @endif>{!! nl2br(e($subtitle)) !!}</p>
    <div class="hq-form" aria-hidden="true">
        <div class="hq-row">
            <div class="hq-field"><span class="hq-value">Rendy</span></div>
            <div class="hq-field"><span class="hq-value">rendy27@gmail.com</span></div>
        </div>
        <div class="hq-row">
            <div class="hq-field"><span class="hq-value">081214809617</span></div>
            <div class="hq-field"><span class="hq-value">PT Medika</span></div>
        </div>
        <div class="hq-row hq-row-1">
            <div class="hq-selectbox">
                <span>Layanan</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </div>
        </div>
        <div class="hq-row hq-row-1">
            <div class="hq-field hq-field-textarea">
                <span class="hq-value">Tuliskan pertanyaan, kebutuhan, atau peluang kerja sama Anda di sini...</span>
            </div>
        </div>
        <div class="hq-submit">Kirim</div>
    </div>
</div>
