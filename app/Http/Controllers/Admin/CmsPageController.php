<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CmsPageController extends Controller
{
    public const BERANDA_PAGES = [
        'tentang-kami' => [
            'title' => 'Tentang Kami',
            'subtitle' => 'Kelola profil perusahaan, visi & misi, fasilitas, dan mitra Medilab.',
            'public' => '/tentang',
        ],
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
