<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HeroBannerController extends Controller
{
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
        $hero = HeroBanner::query()->orderByDesc('id')->first() ?? new HeroBanner;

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
            'actions' => $actions,
            'achievements' => $achievements,
            'titleHtml' => self::cleanHtml(old('title', $hero->title ?? '')),
            'icons' => self::ICONS,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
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
            'actions.*.label.max' => 'Label tombol maksimal 100 karakter.',
            'actions.*.url.max' => 'URL tombol maksimal 500 karakter.',
            'achievements.*.title.max' => 'Judul capaian maksimal 120 karakter.',
            'achievements.*.subtitle.max' => 'Subjudul capaian maksimal 120 karakter.',
        ]);

        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';
        $hero = HeroBanner::query()->orderByDesc('id')->first() ?? new HeroBanner;

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/hero-banner');
            File::ensureDirectoryExists($dir);

            $file = $request->file('image');
            $name = 'hero-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);

            if ($hero->image && is_file($dir . DIRECTORY_SEPARATOR . basename($hero->image))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($hero->image));
            }
            $hero->image = $name;
        } elseif ($request->boolean('remove_image') && $hero->image) {
            $old = public_path('uploads/hero-banner/' . basename($hero->image));
            if (is_file($old)) {
                @unlink($old);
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
                ? 'Hero banner berhasil dipublikasikan.'
                : 'Hero banner berhasil disimpan sebagai draft.');
    }

    public static function cleanHtml(?string $html): string
    {
        $clean = strip_tags((string) $html, '<b><strong><i><em><u><ul><ol><li><a><br><p><span>');
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';

        return trim(preg_replace('/javascript\s*:/i', '', $clean) ?? '');
    }
}
