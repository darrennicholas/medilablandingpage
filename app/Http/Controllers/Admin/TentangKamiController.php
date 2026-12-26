<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TentangKamiController extends Controller
{
    public const DEFAULTS = [
        'image_1' => 'images/about-pill-1.webp',
        'image_2' => 'images/about-pill-2.webp',
        'image_3' => 'images/about-pill-3.webp',
        'title' => 'Kami menyediakan layanan kesehatan<br>{gambar1}dasar dan spesialistik yang<br>mengutamakan mutu, {gambar2}kepercayaan,<br>dan kenyamanan pasien {gambar3}',
        'subtitle' => 'Tentang Kami',
    ];

    public function edit(): View
    {
        $about = AboutSection::query()->orderByDesc('id')->first() ?? new AboutSection(self::DEFAULTS);

        $images = [
            1 => self::imageUrl($about->image_1),
            2 => self::imageUrl($about->image_2),
            3 => self::imageUrl($about->image_3),
        ];

        $titleValue = (string) old('title', $about->title ?? self::DEFAULTS['title']);
        $titleValue = self::cleanHtml($titleValue);
        $subtitleVal = (string) old('subtitle', $about->subtitle ?? self::DEFAULTS['subtitle']);

        return view('admin.tentang-kami', [
            'about' => $about,
            'images' => $images,
            'titleValue' => $titleValue,
            'titleEditorHtml' => self::editorHtml($titleValue, $images),
            'subtitleVal' => $subtitleVal,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';
        $about = AboutSection::query()->orderByDesc('id')->first() ?? new AboutSection(self::DEFAULTS);

        $request->validate([
            'image_1' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'image_2' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'image_3' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:500'],
        ], [
            'image_1.mimes' => 'Gambar 1 harus berformat JPG atau PNG.',
            'image_2.mimes' => 'Gambar 2 harus berformat JPG atau PNG.',
            'image_3.mimes' => 'Gambar 3 harus berformat JPG atau PNG.',
            'image_1.max' => 'Ukuran Gambar 1 maksimal 5 MB.',
            'image_2.max' => 'Ukuran Gambar 2 maksimal 5 MB.',
            'image_3.max' => 'Ukuran Gambar 3 maksimal 5 MB.',
            'image_1.uploaded' => 'Gagal mengunggah Gambar 1. Pastikan ukuran maksimal 5 MB.',
            'image_2.uploaded' => 'Gagal mengunggah Gambar 2. Pastikan ukuran maksimal 5 MB.',
            'image_3.uploaded' => 'Gagal mengunggah Gambar 3. Pastikan ukuran maksimal 5 MB.',
            'subtitle.max' => 'Subjudul maksimal 500 karakter.',
        ]);

        $dir = public_path('uploads/tentang-kami');
        File::ensureDirectoryExists($dir);

        foreach ([1, 2, 3] as $slot) {
            $field = 'image_' . $slot;
            if (! $request->hasFile($field)) {
                continue;
            }

            $file = $request->file($field);
            $name = 'tentang-' . $slot . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);

            $oldPath = $about->{$field};
            if ($oldPath && ! str_starts_with($oldPath, 'images/') && is_file($dir . DIRECTORY_SEPARATOR . basename($oldPath))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($oldPath));
            }

            $about->{$field} = $name;
        }

        $about->title = self::cleanHtml((string) $request->input('title', ''));
        $about->subtitle = trim((string) $request->input('subtitle', ''));
        $about->status = $intent;
        $about->published_at = $intent === 'publish' ? now() : null;
        $about->save();

        return redirect()
            ->route('admin.tentang-kami')
            ->with('success', $intent === 'publish'
                ? 'Tentang Kami tersimpan & dipublikasikan ke website utama.'
                : 'Tentang Kami tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public static function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/tentang-kami/' . basename($path));
    }

    public static function editorHtml(?string $html, array $images): string
    {
        $clean = self::cleanHtml($html);

        return preg_replace_callback('/\{\s*gambar\s*([123])\s*\}/i', function ($m) use ($images) {
            $slot = (int) $m[1];
            $src = $images[$slot] ?? null;
            if (! $src) {
                return '';
            }

            return '<img class="about-token" data-slot="' . $slot . '" src="' . e($src) . '" alt="Gambar ' . $slot . '" contenteditable="false">';
        }, $clean) ?? $clean;
    }

    public static function renderTitle(?string $html, ?AboutSection $about): string
    {
        $clean = self::cleanHtml($html);
        if ($clean === '') {
            return '';
        }

        $clean = preg_replace_callback('/\{\s*gambar\s*([123])\s*\}/i', function ($m) use ($about) {
            $slot = (int) $m[1];
            $field = 'image_' . $slot;
            $path = $about?->{$field} ?? self::DEFAULTS[$field];
            $url = self::imageUrl($path);
            if (! $url) {
                return '';
            }

            $dims = [1 => '184" height="85', 2 => '179" height="83', 3 => '179" height="80'];

            return '<img class="pill p' . $slot . '" src="' . e($url) . '" alt="" width="' . $dims[$slot] . '">';
        }, $clean) ?? $clean;

        $lines = preg_split('#(?:<br\s*/?>)+#i', $clean) ?: [];
        $out = '';
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $out .= '<span class="about-line">' . $line . '</span>';
        }

        return $out;
    }

    public static function cleanHtml(?string $html): string
    {
        $raw = (string) $html;
        $raw = str_replace(["\r\n", "\r", "\n"], '<br>', $raw);
        $raw = preg_replace('#</(?:div|p)>#i', '<br>', $raw) ?? $raw;
        $raw = preg_replace('#<(?:div|p)(?:\s[^>]*)?>#i', '', $raw) ?? $raw;
        $raw = preg_replace('#<img\b[^>]*class="[^"]*about-token[^"]*"[^>]*>#i', '', $raw) ?? $raw;
        $clean = strip_tags($raw, '<b><strong><i><em><u><ul><ol><li><a><br><p><span>');
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/javascript\s*:/i', '', $clean) ?? '';
        $clean = preg_replace('#(?:<br\s*/?>\s*){3,}#i', '<br><br>', $clean) ?? $clean;
        $clean = preg_replace('#^(?:\s*<br\s*/?>)+|(?:<br\s*/?>\s*)+$#i', '', $clean) ?? $clean;

        return trim($clean);
    }
}
