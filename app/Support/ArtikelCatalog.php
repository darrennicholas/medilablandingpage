<?php

namespace App\Support;

use App\Models\ArtikelItem;

class ArtikelCatalog
{
    /**
     * Data bawaan artikel & berita (dipakai untuk seeding dan fallback bila master kosong).
     */
    public static function defaults(): array
    {
        $detailUrl = url('/artikel/beasiswa-perawat-2026');

        return [
            [
                'slug' => 'beasiswa-perawat-2026',
                'name' => 'PT Interskala Sehat Sejahtera dan STIKes Panti Rapih jalin kerja sama Beasiswa Perawat 2026',
                'category' => 'Artikel',
                'title' => 'PT Interskala Sehat Sejahtera dan STIKes Panti Rapih jalin kerja sama Beasiswa Perawat 2026',
                'date' => '24 Juni 2026',
                'image' => 'images/artikel/artikel-1.webp',
                'featured_image' => 'images/artikel/artikel-main.webp',
                'alt' => 'Penandatanganan perjanjian kerja sama Beasiswa Perawat 2026',
                'featured_alt' => 'Tim Medilab dan mitra berfoto bersama usai penandatanganan perjanjian kerja sama beasiswa perawat',
                'url' => $detailUrl,
            ],
            [
                'slug' => 'rsjpd-oputa-yi-koo',
                'name' => 'PT Interskala Sehat Sejahtera dan RSJPD Oputa Yi Koo jalin kerja sama',
                'category' => 'Artikel',
                'title' => 'PT Interskala Sehat Sejahtera dan RSJPD Oputa Yi Koo jalin kerja sama',
                'date' => '14 Juni 2026',
                'image' => 'images/artikel/artikel-2.webp',
                'featured_image' => 'images/artikel/artikel-2.webp',
                'alt' => 'Perwakilan PT Interskala Sehat Sejahtera dan RSJPD Oputa Yi Koo berfoto dengan sertifikat kerja sama',
                'featured_alt' => 'Perwakilan PT Interskala Sehat Sejahtera dan RSJPD Oputa Yi Koo berfoto dengan sertifikat kerja sama',
                'url' => $detailUrl,
            ],
            [
                'slug' => 'jnhc-2026',
                'name' => 'PT Interskala Sehat Sejahtera hadir di JNHC 2026 di Shangri-La, Jakarta',
                'category' => 'Artikel',
                'title' => 'PT Interskala Sehat Sejahtera hadir di JNHC 2026 di Shangri-La, Jakarta',
                'date' => '18 Juni 2026',
                'image' => 'images/artikel/artikel-3.webp',
                'featured_image' => 'images/artikel/artikel-3.webp',
                'alt' => 'Tim PT Interskala Sehat Sejahtera berfoto bersama dalam acara JNHC 2026',
                'featured_alt' => 'Tim PT Interskala Sehat Sejahtera berfoto bersama dalam acara JNHC 2026',
                'url' => $detailUrl,
            ],
        ];
    }

    /**
     * Sumber data artikel & berita publik (halaman /artikel).
     * Diambil dari master `artikel_items` (menu Daftar Artikel dan Berita) agar sinkron dengan Sorotan.
     */
    public static function all(): array
    {
        try {
            $rows = ArtikelItem::query()
                ->where('status', 'published')
                ->orderBy('sort')
                ->orderBy('id')
                ->get();
        } catch (\Throwable $e) {
            $rows = collect();
        }

        if ($rows->isEmpty()) {
            return self::defaults();
        }

        return $rows->map(function (ArtikelItem $item) {
            $title = trim(preg_replace('/\s+/', ' ', (string) $item->title) ?? (string) $item->title);
            $image = $item->image ?: 'images/artikel/artikel-1.webp';
            $featured = $item->featured_image ?: $image;

            return [
                'id' => $item->id,
                'slug' => (string) $item->slug,
                'name' => $title,
                'category' => $item->category ?: 'Artikel',
                'title' => $title,
                'date' => (string) ($item->date ?? ''),
                'image' => $image,
                'featured_image' => $featured,
                'alt' => $item->alt ?: $title,
                'featured_alt' => $item->featured_alt ?: ($item->alt ?: $title),
                'url' => url('/artikel/' . $item->slug),
            ];
        })->values()->all();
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
