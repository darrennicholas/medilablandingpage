<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HeroBannerController extends Controller
{
    public const DEFAULTS = [
        'image' => 'images/hero-background.webp',
        'title' => 'Solusi Kesehatan<br>Terpadu untuk Anda',
        'subtitle' => 'Medilab hadir dengan berbagai layanan kesehatan terpadu, mulai dari pemeriksaan laboratorium hingga layanan klinik, untuk mendukung kesehatan Anda dan keluarga.',
        'actions' => [
            ['label' => 'Hubungi Kami', 'url' => '/hubungi-kami'],
            ['label' => 'Jelajahi Layanan', 'url' => '#layanan'],
        ],
        'achievements' => [
            ['title' => '40+', 'subtitle' => 'Tahun Melayani', 'icon' => 'tahun'],
            ['title' => '40+', 'subtitle' => 'Customer', 'icon' => 'klien'],
            ['title' => 'ISO', 'subtitle' => '9001:2015', 'icon' => 'kepuasan'],
        ],
    ];

    public const ICONS = [
        'tahun' => 'Tahun Melayani',
        'klien' => 'Klien Aktif',
        'kepuasan' => 'Kepuasan Pasien',
        'dokter' => 'Tenaga Medis',
        'klinik' => 'Cabang Klinik',
        'jam' => 'Jam Layanan',
    ];

    public function edit(): View
    {
        $hero = self::withDefaults(HeroBanner::query()->orderByDesc('id')->first());

        $actions = old('actions', $hero->actions ?? []);
        $actions = is_array($actions) ? array_values($actions) : [];

        $storedAchievements = old('achievements', $hero->achievements ?? []);
        $storedAchievements = is_array($storedAchievements) ? array_values($storedAchievements) : [];
        $achievements = [];
        for ($i = 0; $i < 3; $i++) {
            $row = is_array($storedAchievements[$i] ?? null) ? $storedAchievements[$i] : [];
            $achievements[] = [
                'title' => (string) ($row['title'] ?? ''),
                'subtitle' => (string) ($row['subtitle'] ?? ''),
                'icon' => (string) ($row['icon'] ?? ''),
            ];
        }

        return view('admin.hero-banner', [
            'hero' => $hero,
            'imageUrl' => $hero->image
                ? (str_starts_with($hero->image, 'images/') ? asset($hero->image === 'images/hero.webp' ? 'images/hero-background.webp' : $hero->image) : asset('uploads/hero-banner/' . basename($hero->image)))
                : null,
            'actions' => $actions,
            'achievements' => $achievements,
            'titleHtml' => self::cleanHtml(old('title', $hero->title ?? '')),
            'icons' => self::ICONS,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';
        $hero = self::withDefaults(HeroBanner::query()->orderByDesc('id')->first());
        if ($hero->image === 'images/hero.webp') {
            $hero->image = 'images/hero-background.webp';
        }

        $request->validate([
            'image' => [Rule::requiredIf($intent === 'publish' && ! $hero->image), 'nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'actions' => ['nullable', 'array'],
            'actions.*.label' => ['nullable', 'string', 'max:100'],
            'actions.*.url' => ['nullable', 'string', 'max:500'],
            'achievements' => ['nullable', 'array', 'max:3'],
            'achievements.*.title' => ['nullable', 'string', 'max:120'],
            'achievements.*.subtitle' => ['nullable', 'string', 'max:120'],
            'achievements.*.icon' => ['nullable', 'string', 'max:40'],
        ], [
            'image.mimes' => 'Gambar harus berformat JPG atau PNG.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'image.required' => 'Unggah gambar hero sebelum memublikasikan konten.',
            'actions.*.label.max' => 'Label tombol maksimal 100 karakter.',
            'actions.*.url.max' => 'URL tombol maksimal 500 karakter.',
            'achievements.*.title.max' => 'Judul capaian maksimal 120 karakter.',
            'achievements.*.subtitle.max' => 'Subjudul capaian maksimal 120 karakter.',
        ]);

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/hero-banner');
            File::ensureDirectoryExists($dir);

            $file = $request->file('image');
            $name = 'hero-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);

            if ($hero->image && ! str_starts_with($hero->image, 'images/') && is_file($dir . DIRECTORY_SEPARATOR . basename($hero->image))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($hero->image));
            }
            $hero->image = $name;
        } elseif ($request->boolean('remove_image') && $hero->image) {
            if (! str_starts_with($hero->image, 'images/')) {
                $old = public_path('uploads/hero-banner/' . basename($hero->image));
                if (is_file($old)) {
                    @unlink($old);
                }
            }
            $hero->image = null;
        }

        $hero->title = self::cleanHtml((string) $request->input('title', ''));
        $hero->subtitle = trim((string) $request->input('subtitle', ''));

        $actions = collect($request->input('actions', []))
            ->map(function ($action) {
                if (! is_array($action)) {
                    return null;
                }

                return [
                    'label' => trim((string) ($action['label'] ?? '')),
                    'url' => trim((string) ($action['url'] ?? '')),
                ];
            })
            ->filter(fn ($action) => $action !== null && $action['label'] !== '')
            ->values()
            ->all();
        $hero->actions = $actions;

        $rawAchievements = $request->input('achievements', []);
        $rawAchievements = is_array($rawAchievements) ? array_values($rawAchievements) : [];
        $achievements = [];
        for ($i = 0; $i < 3; $i++) {
            $row = is_array($rawAchievements[$i] ?? null) ? $rawAchievements[$i] : [];
            $achievements[] = [
                'title' => trim((string) ($row['title'] ?? '')),
                'subtitle' => trim((string) ($row['subtitle'] ?? '')),
                'icon' => trim((string) ($row['icon'] ?? '')),
            ];
        }
        $hero->achievements = $achievements;

        $hero->status = $intent;
        $hero->published_at = $intent === 'publish' ? now() : null;
        $hero->save();

        return redirect()
            ->route('admin.hero-banner')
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

    public static function withDefaults(?HeroBanner $hero): HeroBanner
    {
        $hero ??= new HeroBanner();

        if (blank($hero->image)) {
            $hero->image = self::DEFAULTS['image'];
        } elseif ($hero->image === 'images/hero.webp') {
            $hero->image = self::DEFAULTS['image'];
        }

        if (trim(strip_tags((string) $hero->title)) === '') {
            $hero->title = self::DEFAULTS['title'];
        }
        if (trim((string) $hero->subtitle) === '') {
            $hero->subtitle = self::DEFAULTS['subtitle'];
        }

        $actions = is_array($hero->actions) ? $hero->actions : [];
        if (! collect($actions)->contains(fn ($row) => is_array($row) && trim((string) ($row['label'] ?? '')) !== '')) {
            $hero->actions = self::DEFAULTS['actions'];
        }

        $achievements = is_array($hero->achievements) ? $hero->achievements : [];
        if (! collect($achievements)->contains(fn ($row) => is_array($row) && (trim((string) ($row['title'] ?? '')) !== '' || trim((string) ($row['subtitle'] ?? '')) !== ''))) {
            $hero->achievements = self::DEFAULTS['achievements'];
        }

        return $hero;
    }
}
