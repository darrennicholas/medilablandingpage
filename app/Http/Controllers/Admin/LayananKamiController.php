<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananSection;
use App\Support\LayananCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananKamiController extends Controller
{
    public const DEFAULTS = [
        'title' => '<span class="g">Solusi Kesehatan</span> untuk<br>Setiap <span class="g">Kebutuhan</span> Anda',
        'subtitle' => 'Temukan berbagai layanan kesehatan Medialys yang dirancang untuk mendukung kebutuhan pemeriksaan, konsultasi, hingga perawatan Anda.',
    ];

    public static function defaultItems(): array
    {
        $now = now()->format('Y-m-d H:i:s');

        return [
            ['slug' => 'radiologi', 'sort' => 1, 'status' => 'published', 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'mcu', 'sort' => 2, 'status' => 'published', 'created_at' => $now, 'updated_at' => $now],
        ];
    }

    public static function defaultSection(): LayananSection
    {
        return new LayananSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'items' => self::defaultItems(),
            'status' => 'publish',
        ]);
    }

    public function edit(): View
    {
        $section = LayananSection::query()->orderByDesc('id')->first();
        $fallbackItems = self::defaultItems();

        if (! $section) {
            $section = new LayananSection([
                'title' => self::DEFAULTS['title'],
                'subtitle' => self::DEFAULTS['subtitle'],
                'items' => $fallbackItems,
            ]);
        }

        $rawItems = old('items', $section->items ?? $fallbackItems);
        $items = self::normalizeItems(is_array($rawItems) ? $rawItems : []);

        $titleValue = self::cleanHtml((string) old('title', $section->title ?? self::DEFAULTS['title']));
        $subtitleVal = (string) old('subtitle', $section->subtitle ?? self::DEFAULTS['subtitle']);

        $catalog = array_map(function ($item) {
            $item['image'] = asset('images/layanan/' . $item['img']);
            $item['url'] = url('/layanan/' . $item['slug']);
            $item['landing_tags'] = $item['landing_tags'] ?? $item['tags'];
            $item['landing_desc'] = $item['landing_desc'] ?? $item['desc'];

            return $item;
        }, LayananCatalog::all());

        return view('admin.layanan-kami', [
            'section' => $section,
            'items' => $items,
            'catalog' => $catalog,
            'titleValue' => $titleValue,
            'subtitleVal' => $subtitleVal,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'array'],
            'items.*.slug' => ['nullable', 'string', 'max:100'],
            'items.*.created_at' => ['nullable', 'string', 'max:40'],
            'items.*.updated_at' => ['nullable', 'string', 'max:40'],
            'items.*.status' => ['nullable', 'string', 'max:20'],
        ], [
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
            'items.array' => 'Format daftar layanan tidak valid.',
            'items.*.slug.max' => 'Label layanan maksimal 100 karakter.',
        ]);

        $section = LayananSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        $rawItems = $request->input('items', []);
        $items = self::normalizeItems(is_array($rawItems) ? $rawItems : []);
        $now = now()->format('Y-m-d H:i:s');
        foreach ($items as &$row) {
            $row['updated_at'] = $now;
        }
        unset($row);

        $section->title = self::cleanHtml((string) $request->input('title', ''));
        $section->subtitle = trim((string) $request->input('subtitle', ''));
        $section->items = $items;
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.layanan-kami')
            ->with('success', $intent === 'publish'
                ? 'Layanan Kami tersimpan & dipublikasikan ke website utama.'
                : 'Layanan Kami tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public static function normalizeItems(array $items): array
    {
        $catalog = LayananCatalog::bySlug();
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

    public static function resolvedItems(array $items): array
    {
        $catalog = LayananCatalog::bySlug();
        $resolved = [];

        foreach (self::normalizeItems($items) as $row) {
            $slug = $row['slug'];
            if ($slug === '' || ! isset($catalog[$slug])) {
                continue;
            }
            $service = $catalog[$slug];
            $resolved[] = [
                'slug' => $slug,
                'name' => $service['name'],
                'image' => asset('images/layanan/' . $service['img']),
                'tags' => $service['landing_tags'] ?? $service['tags'],
                'desc' => $service['landing_desc'] ?? $service['desc'],
                'url' => url('/layanan/' . $slug),
            ];
        }

        return $resolved;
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
