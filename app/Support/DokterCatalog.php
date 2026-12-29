<?php

namespace App\Support;

use App\Http\Controllers\Admin\DokterCmsController;
use App\Models\DokterItem;

class DokterCatalog
{
    public const BAKED = [
        'kristiyono' => 'doctor-1.webp',
        'ernest' => 'doctor-2.webp',
        'andrina' => 'doctor-3.webp',
        'komala' => 'doctor-4.webp',
    ];

    /**
     * Data dokter publik (sumber: CMS Dokter, fallback ke data landing lama).
     */
    public static function all(): array
    {
        try {
            $items = DokterItem::query()
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->orderBy('sort')
                ->orderBy('id')
                ->get();
        } catch (\Throwable $e) {
            $items = collect();
        }

        if ($items->count()) {
            return $items->map(function (DokterItem $item) {
                [$big, $sub] = DokterCmsController::splitName($item->name);
                $baked = isset(self::BAKED[$item->slug]) && $item->image === 'images/dokter/' . $item->slug . '.png'
                    ? self::BAKED[$item->slug]
                    : null;

                return [
                    'slug' => (string) $item->slug,
                    'image' => (string) $item->image,
                    'image_url' => DokterCmsController::imageUrl($item->image),
                    'w' => 177,
                    'h' => 256,
                    'full' => (string) $item->name,
                    'big' => $big,
                    'sub' => $sub,
                    'spec' => (string) ($item->specialization ?? ''),
                    'baked' => $baked,
                    'baked_url' => $baked ? asset('images/' . $baked) : null,
                    'loc' => is_array($item->locations) ? array_values($item->locations) : [],
                ];
            })->all();
        }

        $out = [];
        foreach (DokterCmsController::defaultItems() as $row) {
            [$big, $sub] = DokterCmsController::splitName($row['name']);
            $baked = self::BAKED[$row['slug']] ?? null;
            $out[] = [
                'slug' => $row['slug'],
                'image' => $row['image'],
                'image_url' => DokterCmsController::imageUrl($row['image']),
                'w' => 177,
                'h' => 256,
                'full' => $row['name'],
                'big' => $big,
                'sub' => $sub,
                'spec' => $row['specialization'],
                'baked' => $baked,
                'baked_url' => $baked ? asset('images/' . $baked) : null,
                'loc' => $row['locations'],
            ];
        }

        return $out;
    }

    public static function bySlug(): array
    {
        $out = [];
        foreach (self::all() as $item) {
            $out[$item['slug']] = $item;
        }

        return $out;
    }
}
