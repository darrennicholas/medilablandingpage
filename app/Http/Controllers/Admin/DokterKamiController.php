<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokterSection;
use App\Support\DokterCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DokterKamiController extends Controller
{
    public const DEFAULTS = [
        'title' => 'Kenali <span class="g">Dokter</span> yang Siap<br><span class="g">Mendampingi</span> Anda',
        'subtitle' => 'Temui tim dokter Medialys dari berbagai bidang spesialisasi yang siap membantu memenuhi kebutuhan konsultasi kesehatan Anda.',
    ];

    public static function defaultItems(): array
    {
        $now = now()->format('Y-m-d H:i:s');
        $items = [];
        foreach (['kristiyono', 'ernest', 'andrina', 'komala'] as $i => $slug) {
            $items[] = [
                'slug' => $slug,
                'sort' => $i + 1,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $items;
    }

    public static function defaultSection(): DokterSection
    {
        return new DokterSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'items' => self::defaultItems(),
            'status' => 'publish',
        ]);
    }

    public function edit(): View
    {
        $section = DokterSection::query()->orderByDesc('id')->first();
        $fallbackItems = self::defaultItems();

        if (! $section) {
            $section = new DokterSection([
                'title' => self::DEFAULTS['title'],
                'subtitle' => self::DEFAULTS['subtitle'],
                'items' => $fallbackItems,
            ]);
        }

        $rawItems = old('items', $section->items ?? $fallbackItems);
        $items = self::normalizeItems(is_array($rawItems) ? $rawItems : []);

        $titleValue = self::cleanHtml((string) old('title', $section->title ?? self::DEFAULTS['title']));
        $subtitleVal = (string) old('subtitle', $section->subtitle ?? self::DEFAULTS['subtitle']);

        $catalog = array_map(function ($doctor) {
            $doctor['portrait'] = asset('images/dokter/' . $doctor['image']);
            $doctor['card_image'] = $doctor['baked'] ? asset('images/' . $doctor['baked']) : null;
            $doctor['url'] = url('/dokter/' . $doctor['slug']);
            $doctor['name'] = $doctor['full'];

            return $doctor;
        }, DokterCatalog::all());

        return view('admin.dokter-kami', [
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
            'items.*.status' => ['nullable', 'string', 'max:50'],
        ], [
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
            'items.array' => 'Format daftar dokter tidak valid.',
            'items.*.slug.max' => 'Label dokter maksimal 100 karakter.',
        ]);

        $section = DokterSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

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
            ->route('admin.dokter-kami')
            ->with('success', $intent === 'publish'
                ? 'Dokter Kami tersimpan & dipublikasikan ke website utama.'
                : 'Dokter Kami tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public static function normalizeItems(array $items): array
    {
        $catalog = DokterCatalog::bySlug();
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
        $catalog = DokterCatalog::bySlug();
        $resolved = [];

        foreach (self::normalizeItems($items) as $row) {
            $slug = $row['slug'];
            if ($slug === '' || ! isset($catalog[$slug])) {
                continue;
            }
            $doctor = $catalog[$slug];
            $resolved[] = [
                'slug' => $slug,
                'name' => $doctor['full'],
                'spec' => $doctor['spec'],
                'image' => $doctor['baked'] ? asset('images/' . $doctor['baked']) : asset('images/dokter/' . $doctor['image']),
                'portrait' => asset('images/dokter/' . $doctor['image']),
                'baked' => (bool) $doctor['baked'],
                'url' => url('/dokter/' . $slug),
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
