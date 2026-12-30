<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtikelHeroSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtikelHeroController extends Controller
{
    public const DEFAULTS = [
        'title' => 'Cerita, Info, dan Inspirasi<br>dari Medilab',
        'subtitle' => "Temukan berbagai informasi, cerita, dan kabar terbaru dari Medilab.\nIkuti perkembangan serta berbagai hal menarik melalui artikel dan berita kami.",
        'email_placeholder' => 'Ketik email Anda di sini...',
    ];

    public static function defaultSection(): ArtikelHeroSection
    {
        return new ArtikelHeroSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'email_placeholder' => self::DEFAULTS['email_placeholder'],
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }

    public static function latestSection(): ?ArtikelHeroSection
    {
        return ArtikelHeroSection::query()->orderByDesc('id')->first();
    }

    public static function publicSection(): ArtikelHeroSection
    {
        $section = ArtikelHeroSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        return $section ?? self::defaultSection();
    }

    public function edit(): View
    {
        $section = self::latestSection() ?? self::defaultSection();

        return view('admin.artikel.hero', [
            'section' => $section,
            'titleValue' => self::cleanHtml((string) old('title', $section->title ?? self::DEFAULTS['title'])),
            'subtitleVal' => (string) old('subtitle', $section->subtitle ?? self::DEFAULTS['subtitle']),
            'emailPlaceholderVal' => (string) old('email_placeholder', $section->email_placeholder ?? self::DEFAULTS['email_placeholder']),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'email_placeholder' => ['nullable', 'string', 'max:120'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'title.max' => 'Judul maksimal 5000 karakter.',
            'subtitle.max' => 'Deskripsi maksimal 1000 karakter.',
            'email_placeholder.max' => 'Placeholder email maksimal 120 karakter.',
        ]);

        $section = self::latestSection() ?? new ArtikelHeroSection();

        $title = self::cleanHtml((string) $request->input('title', ''));
        if (trim(strip_tags($title)) === '') {
            $title = self::DEFAULTS['title'];
        }

        $section->title = $title;
        $section->subtitle = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('subtitle', '')));
        $section->email_placeholder = trim((string) $request->input('email_placeholder', ''));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.artikel.hero')
            ->with('success', $intent === 'publish'
                ? 'Hero Banner tersimpan & dipublikasikan ke website utama.'
                : 'Hero Banner tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public static function cleanHtml(?string $html): string
    {
        $raw = (string) $html;
        // Baris baru dari contenteditable (newline / div / p) dinormalkan menjadi <br> agar tidak menyatu saat tampil.
        $raw = str_replace(["\r\n", "\r", "\n"], '<br>', $raw);
        $raw = preg_replace('#</(?:div|p)>#i', '<br>', $raw) ?? $raw;
        $raw = preg_replace('#<(?:div|p)(?:\s[^>]*)?>#i', '', $raw) ?? $raw;
        $clean = strip_tags($raw, '<b><strong><i><em><u><ul><ol><li><a><br><p><span>');
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/javascript\s*:/i', '', $clean) ?? '';
        $clean = preg_replace('#(?:<br\s*/?>\s*){3,}#i', '<br><br>', $clean) ?? $clean;
        $clean = preg_replace('#^(?:\s*<br\s*/?>)+|(?:<br\s*/?>\s*)+$#i', '', $clean) ?? $clean;

        return trim($clean);
    }
}
