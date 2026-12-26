<?php

namespace App\Support;

class ArtikelCatalog
{
    /**
     * Sumber data artikel & berita publik (halaman /artikel).
     * Dipakai oleh halaman Artikel & Berita publik dan dropdown CMS Beranda.
     * Saat ini ada 3 artikel unik: 1 sorotan utama + 2 artikel samping
     * (8 kartu di bagian "Jelajahi Berita & Artikel Kami" memakai artikel utama).
     */
    public static function all(): array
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

    public static function bySlug(): array
    {
        $out = [];
        foreach (self::all() as $item) {
            $out[$item['slug']] = $item;
        }

        return $out;
    }
}
