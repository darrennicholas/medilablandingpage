<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeoCmsController extends Controller
{
    public const PAGES = [
        'beranda' => [
            'name' => 'Beranda',
            'path' => '/',
            'title' => 'Medilab - Beranda',
            'description' => 'Medilab hadir dengan berbagai layanan kesehatan terpadu, mulai dari pemeriksaan laboratorium hingga layanan klinik, untuk mendukung kesehatan Anda dan keluarga.',
        ],
        'tentang' => [
            'name' => 'Tentang Kami',
            'path' => '/tentang',
            'title' => 'Tentang Kami — Medilab',
            'description' => 'Medilab menghadirkan layanan medis dasar, spesialistik, pemeriksaan penunjang, dan instalasi farmasi untuk pasien individu serta kebutuhan kesehatan perusahaan.',
        ],
        'layanan' => [
            'name' => 'Layanan',
            'path' => '/layanan',
            'title' => 'Layanan — Medilab',
            'description' => 'Beragam solusi kesehatan dalam satu tempat: hemodialisa, medical check up, laboratorium, homecare, corporate healthcare, radiologi, vaksinasi, farmasi, konsultasi dokter & spesialis, dan elektromedis.',
        ],
        'dokter' => [
            'name' => 'Dokter',
            'path' => '/dokter',
            'title' => 'Dokter — Medilab',
            'description' => 'Kenali dokter Medilab: dokter umum dan spesialis penyakit dalam, radiologi, patologi, hingga tenaga medis profesional yang siap mendampingi kebutuhan kesehatan Anda.',
        ],
        'artikel' => [
            'name' => 'Artikel & Berita',
            'path' => '/artikel',
            'title' => 'Artikel & Berita — Medilab',
            'description' => 'Cerita, info, dan inspirasi dari Medilab. Temukan artikel kesehatan, berita terbaru, dan informasi kegiatan Medilab serta Medialys.',
        ],
        'hubungi' => [
            'name' => 'Hubungi Kami',
            'path' => '/hubungi-kami',
            'title' => 'Hubungi Kami — Medilab',
            'description' => 'Hubungi Medilab untuk pertanyaan seputar layanan kesehatan, konsultasi, atau peluang kerja sama. Kirim pertanyaan Anda melalui formulir dan tim kami akan segera menghubungi Anda kembali.',
        ],
    ];

    public static function meta(string $key): array
    {
        $page = self::PAGES[$key] ?? self::PAGES['beranda'];
        $row = null;

        try {
            $row = SeoMeta::query()->where('page_key', $key)->first();
        } catch (\Throwable $e) {
            $row = null;
        }

        $title = $row ? trim((string) ($row->title ?? '')) : '';
        $description = $row ? trim((string) ($row->description ?? '')) : '';

        return [
            'title' => $title !== '' ? $title : $page['title'],
            'description' => $description !== '' ? $description : $page['description'],
            'canonical' => $row ? trim((string) ($row->canonical ?? '')) : '',
            'is_index' => $row ? (bool) $row->is_index : true,
        ];
    }

    public function index(Request $request): View
    {
        $rows = [];
        try {
            $rows = SeoMeta::query()->get()->keyBy('page_key');
        } catch (\Throwable $e) {
            $rows = collect();
        }

        $configs = [];
        foreach (self::PAGES as $key => $page) {
            $row = $rows->get($key);
            $configs[$key] = [
                'key' => $key,
                'name' => $page['name'],
                'path' => $page['path'],
                'url' => url($page['path'] === '/' ? '/' : $page['path']),
                'title' => $row ? (string) ($row->title ?? '') : $page['title'],
                'description' => $row ? (string) ($row->description ?? '') : $page['description'],
                'canonical' => $row ? (string) ($row->canonical ?? '') : '',
                'is_index' => $row ? (bool) $row->is_index : true,
            ];
        }

        $selectedKey = (string) $request->query('page', 'beranda');
        if (! isset($configs[$selectedKey])) {
            $selectedKey = 'beranda';
        }

        $stats = [
            'total' => count($configs),
            'index' => count(array_filter($configs, fn ($c) => $c['is_index'])),
            'complete' => count(array_filter($configs, fn ($c) => trim($c['title']) !== '' && trim($c['description']) !== '')),
        ];

        return view('admin.seo', [
            'configs' => $configs,
            'selectedKey' => $selectedKey,
            'selected' => $configs[$selectedKey],
            'stats' => $stats,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $request->validate([
            'page_key' => ['required', 'string', Rule::in(array_keys(self::PAGES))],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'canonical' => ['nullable', 'string', 'max:500'],
            'is_index' => ['nullable', 'boolean'],
        ], [
            'page_key.required' => 'Halaman wajib dipilih.',
            'page_key.in' => 'Halaman tidak terdaftar.',
            'title.max' => 'Judul meta maksimal 255 karakter.',
            'description.max' => 'Deskripsi meta maksimal 1000 karakter.',
            'canonical.max' => 'Canonical URL maksimal 500 karakter.',
        ]);

        $key = (string) $request->input('page_key');
        $canonical = trim((string) $request->input('canonical', ''));
        if ($canonical !== '') {
            if (preg_match('/^(?:javascript|data|vbscript):/i', $canonical)) {
                $canonical = '';
            } elseif (! preg_match('#^https?://#i', $canonical)) {
                $canonical = 'https://' . ltrim($canonical, '/');
            }
        }

        SeoMeta::query()->updateOrCreate(
            ['page_key' => $key],
            [
                'title' => trim((string) $request->input('title', '')),
                'description' => trim((string) $request->input('description', '')),
                'canonical' => $canonical !== '' ? $canonical : null,
                'is_index' => $request->boolean('is_index'),
            ]
        );

        return redirect()
            ->route('admin.seo', ['page' => $key])
            ->with('success', 'Pengaturan SEO halaman ' . self::PAGES[$key]['name'] . ' berhasil disimpan.');
    }
}
