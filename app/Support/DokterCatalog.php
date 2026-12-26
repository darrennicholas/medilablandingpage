<?php

namespace App\Support;

class DokterCatalog
{
    /**
     * Data dokter publik (sumber: halaman Dokter & section Dokter Kami Beranda).
     */
    public static function all(): array
    {
        return [
            [
                'slug' => 'kristiyono',
                'image' => 'kristiyono.png',
                'w' => 177,
                'h' => 256,
                'full' => 'dr. Kristiyono',
                'spec' => 'Dokter Umum & ICV',
                'baked' => 'doctor-1.webp',
                'loc' => ['Cempaka Putih'],
            ],
            [
                'slug' => 'ernest',
                'image' => 'ernest.png',
                'w' => 156,
                'h' => 249,
                'full' => 'dr. Ernest Sumito Anggrek, Sp.PD',
                'spec' => 'Spesialis Penyakit Dalam',
                'baked' => 'doctor-2.webp',
                'loc' => ['Cempaka Putih'],
            ],
            [
                'slug' => 'andrina',
                'image' => 'andrina.png',
                'w' => 171,
                'h' => 246,
                'full' => 'dr. Andrina Sophia, Sp.PD',
                'spec' => 'Spesialis Penyakit Dalam',
                'baked' => 'doctor-3.webp',
                'loc' => ['Cempaka Putih'],
            ],
            [
                'slug' => 'komala',
                'image' => 'komala.png',
                'w' => 190,
                'h' => 249,
                'full' => 'dr. Komala Dewi, Sp. Rad.',
                'spec' => 'Spesialis Radiologi',
                'baked' => 'doctor-4.webp',
                'loc' => ['Cempaka Putih'],
            ],
            [
                'slug' => 'dewi',
                'image' => 'dewi.png',
                'w' => 158,
                'h' => 251,
                'full' => 'dr. Dewi Yennita, Sp.PK',
                'spec' => 'Spesialis Patologi',
                'baked' => null,
                'loc' => ['Cempaka Putih'],
            ],
            [
                'slug' => 'dhiva',
                'image' => 'dhiva.png',
                'w' => 154,
                'h' => 250,
                'full' => 'dr. Dhiva Lathifa R.',
                'spec' => 'Dokter Umum & P3K',
                'baked' => null,
                'loc' => ['Cempaka Putih'],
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
