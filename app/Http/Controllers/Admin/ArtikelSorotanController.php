<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtikelItem;
use App\Models\ArtikelSorotanSection;
use App\Support\ArtikelCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class ArtikelSorotanController extends Controller
{
    public static function defaultBody(): string
    {
        return implode("\n\n", [
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
            'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
            'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
        ]);
    }

    public static function defaults(): array
    {
        return [
            'title' => 'Sedang Jadi <span class="g">Sorotan</span>',
            'subtitle' => 'Temukan artikel dan informasi pilihan dari Medilab yang sayang untuk dilewatkan.',
            'detail_category' => 'Berita / Kolaborasi',
            'detail_title' => "PT Interskala Sehat Sejahtera dan\nSTIKes Panti Rapih jalin kerja\nsama Beasiswa Perawat 2026",
            'detail_date' => '24 Juni 2026',
            'detail_body' => self::defaultBody(),
            'detail_image' => 'images/artikel/artikel-hero.webp',
        ];
    }

    public static function defaultItems(): array
    {
        $now = now()->format('Y-m-d H:i:s');
        $out = [];
        foreach (ArtikelCatalog::all() as $i => $art) {
            $out[] = [
                'slug' => $art['slug'],
                'sort' => $i + 1,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $out;
    }

    public static function defaultSection(): ArtikelSorotanSection
    {
        return new ArtikelSorotanSection(self::defaults() + [
            'items' => self::defaultItems(),
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }

    public static function latestSection(): ?ArtikelSorotanSection
    {
        return ArtikelSorotanSection::query()->orderByDesc('id')->first();
    }

    public static function publicSection(): ArtikelSorotanSection
    {
        $section = ArtikelSorotanSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        return $section ?? self::defaultSection();
    }

    public static function publicItems(ArtikelSorotanSection $section): array
    {
        return self::resolveItems($section->items ?? self::defaultItems());
    }

    public static function publicRelatedItems(): array
    {
        return array_slice(self::resolveItems(self::defaultItems()), 0, 3);
    }

    public static function resolveItems($items): array
    {
        $catalog = ArtikelCatalog::bySlug();
        $out = [];

        foreach (self::normalizeItems(is_array($items) ? $items : []) as $row) {
            $slug = $row['slug'];
            if ($slug === '' || ! isset($catalog[$slug])) {
                continue;
            }
            $art = $catalog[$slug];
            $out[] = [
                'slug' => $slug,
                'name' => $art['name'],
                'category' => $art['category'],
                'title' => $art['title'],
                'date' => $art['date'],
                'image' => $art['image'],
                'image_url' => asset($art['image']),
                'featured_image' => $art['featured_image'] ?? $art['image'],
                'featured_image_url' => asset($art['featured_image'] ?? $art['image']),
                'alt' => $art['alt'],
                'featured_alt' => $art['featured_alt'] ?? $art['alt'],
                'url' => url('/artikel/' . $slug),
            ];
        }

        return $out;
    }

    public static function catalogData(): array
    {
        return array_map(function ($art) {
            $art['image_url'] = asset($art['image']);
            $art['featured_image_url'] = asset($art['featured_image'] ?? $art['image']);
            $art['url'] = url('/artikel/' . $art['slug']);

            return $art;
        }, ArtikelCatalog::all());
    }

    public static function normalizeItems(array $items): array
    {
        $catalog = ArtikelCatalog::bySlug();
        $now = now()->format('Y-m-d H:i:s');
        $out = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $slug = trim((string) ($item['slug'] ?? ''));
            if ($slug !== '' && ! isset($catalog[$slug])) {
                $slug = '';
            }
            $created = trim((string) ($item['created_at'] ?? '')) ?: $now;
            $updated = trim((string) ($item['updated_at'] ?? '')) ?: $created;

            $out[] = [
                'slug' => $slug,
                'sort' => (int) ($item['sort'] ?? count($out) + 1),
                'status' => ($item['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
                'created_at' => $created,
                'updated_at' => $updated,
            ];
        }

        usort($out, fn ($a, $b) => [$a['sort'], $a['created_at']] <=> [$b['sort'], $b['created_at']]);
        foreach ($out as $i => &$row) {
            $row['sort'] = $i + 1;
        }
        unset($row);

        return $out;
    }

    public static function detailImageUrl(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            $path = self::defaults()['detail_image'];
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/artikel/' . basename($path));
    }

    /** Artikel master (Daftar Artikel dan Berita) untuk sorotan pertama yang dipilih. */
    public static function mainMasterItem(array $items): ?ArtikelItem
    {
        foreach ($items as $row) {
            $slug = is_array($row) ? trim((string) ($row['slug'] ?? '')) : '';
            if ($slug === '') {
                continue;
            }
            try {
                $item = ArtikelItem::query()->where('slug', $slug)->first();
            } catch (\Throwable $e) {
                return null;
            }
            if ($item) {
                return $item;
            }
        }

        return null;
    }

    public function edit(): View
    {
        $section = self::latestSection() ?? self::defaultSection();
        $defaults = self::defaults();
        $fallbackItems = self::defaultItems();

        $rawItems = old('items', $section->items ?? $fallbackItems);
        $items = self::normalizeItems(is_array($rawItems) ? $rawItems : []);
        $master = self::mainMasterItem($items);

        $detailCategory = $master ? (string) ($master->detail_category ?: $defaults['detail_category']) : (string) ($section->detail_category ?? $defaults['detail_category']);
        $detailTitle = $master ? (string) ($master->title ?: $defaults['detail_title']) : (string) ($section->detail_title ?? $defaults['detail_title']);
        $detailDate = $master ? (string) ($master->date ?: $defaults['detail_date']) : (string) ($section->detail_date ?? $defaults['detail_date']);
        $detailBody = $master ? (string) ($master->detail_body ?: $defaults['detail_body']) : (string) ($section->detail_body ?? $defaults['detail_body']);
        $detailImage = $master ? (string) ($master->detail_image ?: $defaults['detail_image']) : (string) ($section->detail_image ?: $defaults['detail_image']);

        return view('admin.artikel.sorotan', [
            'section' => $section,
            'items' => $items,
            'catalog' => self::catalogData(),
            'titleValue' => self::cleanHtml((string) old('title', $section->title ?? $defaults['title'])),
            'subtitleVal' => (string) old('subtitle', $section->subtitle ?? $defaults['subtitle']),
            'detailCategoryVal' => (string) old('detail_category', $detailCategory),
            'detailTitleVal' => (string) old('detail_title', $detailTitle),
            'detailDateVal' => (string) old('detail_date', $detailDate),
            'detailBodyVal' => (string) old('detail_body', $detailBody),
            'detailImageUrl' => self::detailImageUrl($detailImage),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';
        $defaults = self::defaults();

        $request->validate([
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'array'],
            'items.*.slug' => ['nullable', 'string', 'max:100'],
            'items.*.created_at' => ['nullable', 'string', 'max:40'],
            'items.*.updated_at' => ['nullable', 'string', 'max:40'],
            'items.*.status' => ['nullable', 'string', 'max:20'],
            'detail_category' => ['nullable', 'string', 'max:120'],
            'detail_title' => ['nullable', 'string', 'max:500'],
            'detail_date' => ['nullable', 'string', 'max:60'],
            'detail_body' => ['nullable', 'string', 'max:100000'],
            'detail_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
            'items.array' => 'Format daftar sorotan tidak valid.',
            'items.*.slug.max' => 'Label sorotan maksimal 100 karakter.',
            'detail_category.max' => 'Kategori maksimal 120 karakter.',
            'detail_title.max' => 'Judul artikel maksimal 500 karakter.',
            'detail_date.max' => 'Tanggal maksimal 60 karakter.',
            'detail_body.max' => 'Isi artikel maksimal 100000 karakter.',
            'detail_image.mimes' => 'Gambar hero harus berformat JPG, PNG, atau WEBP.',
            'detail_image.max' => 'Ukuran gambar hero maksimal 5 MB.',
            'detail_image.uploaded' => 'Gagal mengunggah gambar hero. Pastikan ukuran maksimal 5 MB.',
        ]);

        $section = self::latestSection() ?? new ArtikelSorotanSection();

        $rawItems = $request->input('items', []);
        $items = self::normalizeItems(is_array($rawItems) ? $rawItems : []);
        $now = now()->format('Y-m-d H:i:s');
        foreach ($items as &$row) {
            $row['updated_at'] = $now;
        }
        unset($row);

        $title = self::cleanHtml((string) $request->input('title', ''));
        if (trim(strip_tags($title)) === '') {
            $title = $defaults['title'];
        }
        $detailTitle = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('detail_title', '')));
        if ($detailTitle === '') {
            $detailTitle = $defaults['detail_title'];
        }
        $detailCategory = trim((string) $request->input('detail_category', ''));
        $detailDate = trim((string) $request->input('detail_date', ''));
        $detailBody = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('detail_body', '')));
        $master = self::mainMasterItem($items);

        $detailImage = $section->detail_image;
        if ($request->hasFile('detail_image')) {
            $dir = public_path('uploads/artikel');
            File::ensureDirectoryExists($dir);
            $file = $request->file('detail_image');
            $name = 'sorotan-hero-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $old = $section->detail_image;
            if ($old && ! str_starts_with($old, 'images/') && is_file($dir . DIRECTORY_SEPARATOR . basename($old))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($old));
            }
            $detailImage = $name;
        } elseif ($master && $master->detail_image && ! old('detail_image')) {
            $detailImage = $master->detail_image;
        }
        if (! $detailImage) {
            $detailImage = $defaults['detail_image'];
        }

        $section->title = $title;
        $section->subtitle = trim((string) $request->input('subtitle', ''));
        $section->items = $items;
        $section->detail_category = $detailCategory;
        $section->detail_title = $detailTitle;
        $section->detail_date = $detailDate;
        $section->detail_body = $detailBody;
        $section->detail_image = $detailImage;
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        // Sinkronkan detail halaman ke artikel master sorotan utama (menu Daftar Artikel dan Berita).
        if ($master && $intent === 'publish') {
            $master->title = mb_substr($detailTitle, 0, 500);
            if ($detailDate !== '') {
                $master->date = mb_substr($detailDate, 0, 60);
            }
            $master->detail_category = mb_substr($detailCategory, 0, 120);
            $master->detail_body = $detailBody;
            $master->detail_image = $detailImage;
            $master->save();
        }

        return redirect()
            ->route('admin.artikel.sorotan')
            ->with('success', $intent === 'publish'
                ? 'Sorotan tersimpan & dipublikasikan ke website utama.'
                : 'Sorotan tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public static function cleanHtml(?string $html): string
    {
        $raw = (string) $html;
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
