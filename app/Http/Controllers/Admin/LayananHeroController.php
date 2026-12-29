<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananHeroSection;
use App\Models\LayananItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class LayananHeroController extends Controller
{
    public const DEFAULTS = [
        'image' => 'images/layanan/hero.webp',
        'title' => '<span class="l-hero-line">Beragam Solusi Kesehatan</span><span class="l-hero-line">dalam Satu Tempat</span>',
        'subtitle' => "Jelajahi berbagai pilihan layanan kesehatan Medialys, mulai dari pemeriksaan laboratorium,\nradiologi, medical check up, hingga layanan medis lainnya sesuai kebutuhan Anda.",
    ];

    public static function defaultSlugs(): array
    {
        return array_column(LayananCmsController::defaultItems(), 'slug');
    }

    public static function normalizeSlugs($items): array
    {
        $out = [];
        foreach ((is_array($items) ? $items : []) as $row) {
            $slug = is_array($row) ? trim((string) ($row['slug'] ?? '')) : trim((string) $row);
            if ($slug !== '' && ! in_array($slug, $out, true)) {
                $out[] = $slug;
            }
        }

        return $out;
    }

    public static function defaultSection(): LayananHeroSection
    {
        return new LayananHeroSection([
            'image' => self::DEFAULTS['image'],
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'items' => self::defaultSlugs(),
            'status' => 'publish',
        ]);
    }

    public static function latestSection(): ?LayananHeroSection
    {
        return LayananHeroSection::query()->orderByDesc('id')->first();
    }

    public static function publicSection(): LayananHeroSection
    {
        $section = LayananHeroSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        if ($section) {
            return $section;
        }

        return new LayananHeroSection([
            'image' => self::DEFAULTS['image'],
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'items' => self::defaultSlugs(),
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }

    public static function ensureSection(): LayananHeroSection
    {
        $section = self::latestSection();
        if ($section) {
            return $section;
        }

        $section = new LayananHeroSection([
            'image' => self::DEFAULTS['image'],
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'items' => self::defaultSlugs(),
            'status' => 'publish',
            'published_at' => now(),
        ]);
        $section->save();

        return $section;
    }

    public static function appendSlug(string $slug): void
    {
        $section = self::ensureSection();
        $items = self::normalizeSlugs($section->items);
        if (! in_array($slug, $items, true)) {
            $items[] = $slug;
            $section->items = $items;
            $section->save();
        }
    }

    public static function removeSlug(string $slug): void
    {
        $section = self::latestSection();
        if (! $section) return;
        $items = array_values(array_filter(self::normalizeSlugs($section->items), fn ($s) => $s !== $slug));
        $section->items = $items;
        $section->save();
    }

    public static function syncOrderFromLayanan(): void
    {
        $section = self::latestSection();
        if (! $section) return;
        $orderedSlugs = LayananItem::query()->orderBy('sort')->orderBy('id')->pluck('slug')->filter()->values()->all();
        $current = self::normalizeSlugs($section->items);
        $existing = array_intersect($orderedSlugs, $current);
        $extra = array_values(array_diff($current, $existing));
        if (count($current)) {
            $section->items = array_values(array_unique(array_merge($existing, $extra)));
            $section->save();
        }
    }

    public static function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') return null;

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/layanan/' . basename($path));
    }

    public function edit(): View
    {
        $section = self::latestSection() ?? self::defaultSection();
        $allItems = LayananItem::query()->orderBy('sort')->orderBy('id')->get();
        $bySlug = $allItems->keyBy('slug');
        $rows = [];
        foreach (self::normalizeSlugs($section->items) as $slug) {
            $item = $bySlug->get($slug);
            if (! $item) continue;
            $rows[] = self::presentRow($item);
        }
        $options = $allItems->map(fn (LayananItem $it) => [
            'slug' => (string) $it->slug,
            'name' => (string) $it->name,
        ])->values();

        return view('admin.layanan.hero', [
            'section' => $section,
            'rows' => $rows,
            'options' => $options,
            'imageUrl' => self::imageUrl($section->image ?: self::DEFAULTS['image']),
            'titleValue' => LayananCmsController::cleanHtml((string) old('title', $section->title ?? self::DEFAULTS['title'])),
            'subtitleVal' => (string) old('subtitle', $section->subtitle ?? self::DEFAULTS['subtitle']),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'array'],
            'items.*.slug' => ['nullable', 'string', 'max:120'],
        ], [
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'title.max' => 'Judul maksimal 5000 karakter.',
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
        ]);

        $section = self::latestSection() ?? new LayananHeroSection(['image' => self::DEFAULTS['image']]);

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/layanan');
            File::ensureDirectoryExists($dir);
            $file = $request->file('image');
            $name = 'layanan-hero-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $old = $section->image;
            if ($old && ! str_starts_with($old, 'images/') && is_file($dir . DIRECTORY_SEPARATOR . basename($old))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($old));
            }
            $section->image = $name;
        }
        if (! $section->image) {
            $section->image = self::DEFAULTS['image'];
        }

        $section->title = LayananCmsController::cleanHtml((string) $request->input('title', ''));
        $section->subtitle = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('subtitle', '')));
        $validSlugs = LayananItem::query()->pluck('slug')->filter()->all();
        $slugs = array_values(array_filter(self::normalizeSlugs($request->input('items', [])), fn ($s) => in_array($s, $validSlugs, true)));
        $section->items = $slugs;
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        if ($intent === 'publish') {
            $position = 1;
            foreach ($slugs as $slug) {
                DB::table('layanan_items')->where('slug', $slug)->update(['sort' => $position++]);
            }
            $remaining = LayananItem::query()->whereNotIn('slug', $slugs ?: ['__none__'])->orderBy('sort')->orderBy('id')->pluck('id');
            foreach ($remaining as $id) {
                DB::table('layanan_items')->where('id', $id)->update(['sort' => $position++]);
            }
        }

        return redirect()
            ->route('admin.layanan.hero')
            ->with('success', $intent === 'publish'
                ? 'Hero Banner tersimpan & dipublikasikan ke website utama.'
                : 'Hero Banner tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public static function presentRow(LayananItem $item): array
    {
        $published = $item->status === 'published' && $item->published_at !== null;

        return [
            'slug' => (string) $item->slug,
            'name' => (string) $item->name,
            'status' => $published ? 'published' : 'draft',
            'status_label' => $published ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
        ];
    }

    public static function optionData(): array
    {
        return LayananItem::query()->orderBy('sort')->orderBy('id')->get()->map(fn (LayananItem $item) => [
            'slug' => (string) $item->slug,
            'name' => (string) $item->name,
            'status' => ($item->status === 'published' && $item->published_at !== null) ? 'published' : 'draft',
            'status_label' => ($item->status === 'published' && $item->published_at !== null) ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
        ])->values()->all();
    }
}
