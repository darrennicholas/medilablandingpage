<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentangVisiMisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TentangVisiMisiController extends Controller
{
    public const DEFAULTS = [
        'image_1' => 'images/tentang/visi-1.webp',
        'image_2' => 'images/tentang/visi-2.webp',
        'image_3' => 'images/tentang/visi-3.webp',
        'visi' => 'Menjadi fasilitas kesehatan yang memberikan solusi, mengedepankan mutu, terintegrasi, dan terpercaya dalam meningkatkan derajat kesehatan masyarakat.',
        'misi' => [
            'Menyediakan layanan kesehatan yang komprehensif dan tersebar di seluruh Indonesia.',
            'Melakukan pengelolaan secara profesional, efektif, efisien, dan inovatif.',
            'Memberikan standar pelayanan yang prima dengan mengedepankan unsur kemanusiaan.',
        ],
    ];

    public static function normalizeMisi($misi): array
    {
        $misi = is_array($misi) ? array_values($misi) : [];
        $defaults = self::DEFAULTS['misi'];
        $out = [];

        for ($i = 0; $i < 3; $i++) {
            $out[] = array_key_exists($i, $misi)
                ? trim((string) $misi[$i])
                : $defaults[$i];
        }

        return $out;
    }

    public static function defaultSection(): TentangVisiMisi
    {
        return new TentangVisiMisi([
            'image_1' => self::DEFAULTS['image_1'],
            'image_2' => self::DEFAULTS['image_2'],
            'image_3' => self::DEFAULTS['image_3'],
            'visi' => self::DEFAULTS['visi'],
            'misi' => self::DEFAULTS['misi'],
            'status' => 'publish',
        ]);
    }

    public static function publishedSection(): TentangVisiMisi
    {
        return TentangVisiMisi::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first() ?? self::defaultSection();
    }

    public function edit(): View
    {
        $section = TentangVisiMisi::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-visi-misi', [
            'section' => $section,
            'images' => [
                1 => self::imageUrl($section->image_1 ?: self::DEFAULTS['image_1']),
                2 => self::imageUrl($section->image_2 ?: self::DEFAULTS['image_2']),
                3 => self::imageUrl($section->image_3 ?: self::DEFAULTS['image_3']),
            ],
            'visiVal' => trim((string) old('visi', $section->visi ?? self::DEFAULTS['visi'])),
            'misiVal' => self::normalizeMisi(old('misi', is_array($section->misi) ? $section->misi : self::DEFAULTS['misi'])),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'image_1' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_2' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_3' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'visi' => ['nullable', 'string', 'max:2000'],
            'misi' => ['nullable', 'array'],
            'misi.*' => ['nullable', 'string', 'max:1000'],
        ], [
            'image_1.mimes' => 'Gambar 1 harus berformat JPG, PNG, atau WEBP.',
            'image_2.mimes' => 'Gambar 2 harus berformat JPG, PNG, atau WEBP.',
            'image_3.mimes' => 'Gambar 3 harus berformat JPG, PNG, atau WEBP.',
            'image_1.max' => 'Ukuran Gambar 1 maksimal 5 MB.',
            'image_2.max' => 'Ukuran Gambar 2 maksimal 5 MB.',
            'image_3.max' => 'Ukuran Gambar 3 maksimal 5 MB.',
            'image_1.uploaded' => 'Gagal mengunggah Gambar 1. Pastikan ukuran maksimal 5 MB.',
            'image_2.uploaded' => 'Gagal mengunggah Gambar 2. Pastikan ukuran maksimal 5 MB.',
            'image_3.uploaded' => 'Gagal mengunggah Gambar 3. Pastikan ukuran maksimal 5 MB.',
            'visi.max' => 'Visi maksimal 2000 karakter.',
            'misi.array' => 'Format misi tidak valid.',
            'misi.*.max' => 'Misi maksimal 1000 karakter.',
        ]);

        $section = TentangVisiMisi::query()->orderByDesc('id')->first() ?? new TentangVisiMisi();
        $dir = public_path('uploads/tentang-visi');
        File::ensureDirectoryExists($dir);

        foreach ([1, 2, 3] as $slot) {
            $field = 'image_' . $slot;
            if (! $request->hasFile($field)) {
                continue;
            }
            $file = $request->file($field);
            $name = 'visi-' . $slot . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $old = $section->{$field};
            if ($old && ! str_starts_with($old, 'images/') && is_file($dir . DIRECTORY_SEPARATOR . basename($old))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($old));
            }
            $section->{$field} = $name;
        }
        foreach ([1, 2, 3] as $slot) {
            $field = 'image_' . $slot;
            if (! $section->{$field}) {
                $section->{$field} = self::DEFAULTS[$field];
            }
        }

        $section->visi = trim((string) $request->input('visi', ''));
        $section->misi = self::normalizeMisi($request->input('misi', []));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.tentang.visi-misi')
            ->with('success', $intent === 'publish'
                ? 'Visi & Misi tersimpan & dipublikasikan ke website utama.'
                : 'Visi & Misi tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public static function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/tentang-visi/' . basename($path));
    }
}
