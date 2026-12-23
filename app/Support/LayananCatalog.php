<?php

namespace App\Support;

class LayananCatalog
{
    /**
     * Data layanan publik (sumber: halaman Layanan & section Layanan Kami Beranda).
     * Dipakai oleh landing page dan CMS tanpa route admin sebagai sumber data.
     */
    public static function all(): array
    {
        $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt';

        return [
            [
                'slug' => 'hemodialisa',
                'name' => 'Hemodialisa',
                'img' => 'hemodialisa.webp',
                'tags' => ['Walk-In', '1 Layanan', '3 Tenaga Medis'],
                'desc' => 'Layanan cuci darah (hemodialisa) dengan peralatan modern dan tenaga medis berpengalaman.',
            ],
            [
                'slug' => 'mcu',
                'name' => 'Medical Check Up (MCU)',
                'img' => 'mcu.webp',
                'tags' => ['On-Site', 'Walk-In', '4 Layanan', '3 Tenaga Medis'],
                'desc' => 'Paket pemeriksaan kesehatan menyeluruh untuk individu, atlet, hingga kebutuhan perusahaan.',
                'landing_tags' => ['On-Site', 'Walk-In', '1 Layanan', '3 Tenaga Medis'],
                'landing_desc' => $lorem,
            ],
            [
                'slug' => 'laboratorium',
                'name' => 'Laboratorium',
                'img' => 'laboratorium.webp',
                'tags' => ['On-Site', 'Walk-In', '1 Layanan', '3 Tenaga Medis'],
                'desc' => 'Pemeriksaan laboratorium klinik dengan hasil akurat dan cepat untuk menunjang diagnosis.',
            ],
            [
                'slug' => 'homecare',
                'name' => 'Homecare Services',
                'img' => 'homecare.webp',
                'tags' => ['On-Site', '4 Layanan', '3 Tenaga Medis'],
                'desc' => 'Layanan perawatan di rumah oleh tenaga medis profesional untuk kenyamanan pasien.',
            ],
            [
                'slug' => 'corporate',
                'name' => 'Corporate Healthcare',
                'img' => 'corporate.webp',
                'tags' => ['On-Site', 'Walk-In', '4 Layanan', '3 Tenaga Medis'],
                'desc' => 'Solusi kesehatan karyawan dan perusahaan, mulai dari MCU hingga layanan klinik.',
            ],
            [
                'slug' => 'radiologi',
                'name' => 'Radiologi',
                'img' => 'radiologi.webp',
                'tags' => ['On-Site', 'Walk-In', '4 Layanan', '3 Tenaga Medis'],
                'desc' => 'Pemeriksaan pencitraan medis seperti Rontgen, USG, hingga CT Scan dengan teknologi terkini.',
                'landing_tags' => ['Walk-In', '4 Layanan', '3 Tenaga Medis'],
                'landing_desc' => $lorem,
            ],
            [
                'slug' => 'vaksinasi',
                'name' => 'Vaksinasi',
                'img' => 'vaksinasi.webp',
                'tags' => ['On-Site', 'Walk-In', '4 Vaksin', '3 Tenaga Medis'],
                'desc' => 'Berbagai jenis vaksinasi untuk anak hingga dewasa, termasuk vaksin perjalanan.',
            ],
            [
                'slug' => 'farmasi',
                'name' => 'Farmasi',
                'img' => 'farmasi.webp',
                'tags' => ['On-Site', 'Walk-In', '1 Layanan', '3 Tenaga Medis'],
                'desc' => 'Instalasi farmasi dengan obat-obatan lengkap dan pelayanan resep yang cepat.',
            ],
            [
                'slug' => 'konsultasi',
                'name' => 'Konsultasi Dokter & Spesialis',
                'img' => 'konsultasi.webp',
                'tags' => ['Walk-In', '1 Layanan', '3 Tenaga Medis'],
                'desc' => 'Konsultasi dengan dokter umum dan spesialis untuk penanganan kesehatan yang tepat.',
            ],
            [
                'slug' => 'elektromedis',
                'name' => 'Elektromedis',
                'img' => 'elektromedis.webp',
                'tags' => ['On-Site', 'Walk-In', '1 Layanan', '3 Tenaga Medis'],
                'desc' => 'Layanan elektromedis untuk pemeriksaan fungsi jantung dan pemantauan medis lainnya.',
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
