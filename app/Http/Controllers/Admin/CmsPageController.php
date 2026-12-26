<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CmsPageController extends Controller
{
    public const BERANDA_PAGES = [
        'layanan-kami' => [
            'title' => 'Layanan Kami',
            'subtitle' => 'Kelola daftar layanan kesehatan dan halaman detailnya.',
            'public' => '/layanan',
        ],
        'dokter-kami' => [
            'title' => 'Dokter Kami',
            'subtitle' => 'Kelola profil dokter, jadwal praktik, dan halaman detail dokter.',
            'public' => '/dokter',
        ],
        'paket-promo' => [
            'title' => 'Paket Promo',
            'subtitle' => 'Kelola informasi paket promosi dan penawaran pemeriksaan kesehatan.',
            'public' => '/#promo',
        ],
        'artikel-berita' => [
            'title' => 'Artikel & Berita',
            'subtitle' => 'Kelola artikel, berita, dan konten inspirasi kesehatan Medilab.',
            'public' => '/artikel',
        ],
    ];

    public const TENTANG_PAGES = [
        'deskripsi-singkat' => [
            'title' => 'Deskripsi Singkat',
            'subtitle' => 'Deskripsi singkat yang menggambarkan Medilab.',
            'public' => '/tentang',
        ],
        'mitra' => [
            'title' => 'Mitra',
            'subtitle' => 'Kelola daftar mitra dan provider yang bekerja sama dengan Medilab.',
            'public' => '/tentang',
        ],
        'visi-misi' => [
            'title' => 'Visi & Misi',
            'subtitle' => 'Kelola visi dan misi perusahaan Medilab.',
            'public' => '/tentang',
        ],
        'fasilitas' => [
            'title' => 'Fasilitas',
            'subtitle' => 'Kelola daftar fasilitas klinik Medilab.',
            'public' => '/tentang#fasilitas',
        ],
        'cabang-klinik' => [
            'title' => 'Cabang Klinik',
            'subtitle' => 'Kelola daftar cabang klinik Medilab.',
            'public' => '/tentang#cabang-klinik',
        ],
        'sertifikat' => [
            'title' => 'Sertifikat',
            'subtitle' => 'Kelola daftar sertifikat dan legalitas Medilab.',
            'public' => '/tentang#sertifikat',
        ],
    ];

    public const MODULES = [
        'tentang' => [
            'title' => 'Tentang',
            'subtitle' => 'Kelola konten halaman Tentang Medilab.',
            'public' => '/tentang',
        ],
        'layanan' => [
            'title' => 'Layanan',
            'subtitle' => 'Kelola konten halaman Layanan Medilab.',
            'public' => '/layanan',
        ],
        'dokter' => [
            'title' => 'Dokter',
            'subtitle' => 'Kelola konten halaman Dokter Medilab.',
            'public' => '/dokter',
        ],
        'artikel' => [
            'title' => 'Artikel & Berita',
            'subtitle' => 'Kelola konten halaman Artikel & Berita Medilab.',
            'public' => '/artikel',
        ],
    ];

    public function beranda(string $page): View
    {
        $meta = self::BERANDA_PAGES[$page] ?? abort(404);

        return view('admin.cms-page', [
            'eyebrow' => 'BERANDA',
            'title' => $meta['title'],
            'subtitle' => $meta['subtitle'],
            'crumbParent' => 'Beranda',
            'crumbParentUrl' => route('admin.hero-banner'),
            'publicUrl' => url($meta['public']),
        ]);
    }

    public function tentangSection(string $section): View
    {
        $meta = self::TENTANG_PAGES[$section] ?? abort(404);

        return view('admin.cms-page', [
            'eyebrow' => 'TENTANG',
            'title' => $meta['title'],
            'subtitle' => $meta['subtitle'],
            'crumbParent' => 'Tentang',
            'crumbParentUrl' => route('admin.tentang.deskripsi'),
            'publicUrl' => url($meta['public']),
        ]);
    }

    public function module(string $module): View
    {
        $meta = self::MODULES[$module] ?? abort(404);

        return view('admin.cms-page', [
            'eyebrow' => 'HALAMAN',
            'title' => $meta['title'],
            'subtitle' => $meta['subtitle'],
            'crumbParent' => null,
            'crumbParentUrl' => null,
            'publicUrl' => url($meta['public']),
        ]);
    }
}
