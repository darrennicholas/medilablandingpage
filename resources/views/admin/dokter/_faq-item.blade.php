<div class="lc-repeat-item lc-faq-item" data-dk-faq>
    <div class="lc-repeat-head">
        <span class="lc-repeat-title">FAQ <b data-dk-num>{{ $i + 1 }}</b></span>
        <button type="button" class="lc-trash" data-dk-remove aria-label="Hapus FAQ" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7h15M9.5 7V4.5h5V7M6.8 7l.9 12.2h8.6L17.2 7M10 11v4.5M14 11v4.5"/></svg>
        </button>
    </div>
    <div class="lc-faq-grid">
        <label class="hb-field">
            <span>Pertanyaan</span>
            <input type="text" name="faqs[{{ $i }}][question]" value="{{ $row['question'] ?? '' }}" placeholder="Masukkan pertanyaan" maxlength="500">
        </label>
        <label class="hb-field">
            <span>Jawaban</span>
            <textarea class="hb-textarea lc-textarea-sm" name="faqs[{{ $i }}][answer]" rows="2" placeholder="Masukkan jawaban">{{ $row['answer'] ?? '' }}</textarea>
        </label>
    </div>
</div>
