<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentangCabang;
use App\Models\TentangCabangSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TentangCabangController extends Controller
{
    public const DEFAULTS = [
        'title' => 'Lebih Dekat dengan<br>Layanan Kesehatan',
        'subtitle' => "Jangkau layanan kesehatan Medilab melalui jaringan cabang kami yang\ntersebar di berbagai lokasi untuk mendukung kebutuhan kesehatan Anda.",
    ];

    public static function defaultItems(): array
    {
        $now = now()->format('Y-m-d H:i:s');
        $items = [
            [
                'file' => 'cabang-1.webp',
                'name' => 'Klinik Utama Medialys',
                'link' => 'https://www.google.com/maps/search/?api=1&query=Klinik+Utama+Medialys+Jl.+Letjen+Suprapto+No.504C+Jakarta+Pusat',
            ],
            [
                'file' => 'cabang-2.webp',
                'name' => 'Klinik Utama Medialys',
                'link' => 'https://www.google.com/maps/search/?api=1&query=Rochester+Methodist+Hospital',
            ],
            [
                'file' => 'cabang-3.webp',
                'name' => 'Klinik Utama Medialys',
                'link' => 'https://www.google.com/maps/search/?api=1&query=Cambridge+Hospital',
            ],
        ];

        $rows = [];
        foreach ($items as $i => $item) {
            $rows[] = [
                'image' => 'images/tentang/' . $item['file'],
                'name' => $item['name'],
                'link' => $item['link'],
                'sort' => $i + 1,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    public static function defaultSection(): TentangCabangSection
    {
        return new TentangCabangSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'status' => 'publish',
        ]);
    }

    public static function publicData(): array
    {
        $section = TentangCabangSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        if ($section) {
            $items = TentangCabang::query()
                ->where('status', 'published')
                ->orderBy('sort')
                ->orderBy('id')
                ->get();

            return ['section' => $section, 'items' => $items];
        }

        $section = new TentangCabangSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'status' => 'publish',
            'published_at' => now(),
        ]);
        $items = collect(self::defaultItems())->map(fn (array $row) => new TentangCabang($row));

        return ['section' => $section, 'items' => $items];
    }

    public function index(): View
    {
        $section = TentangCabangSection::query()->orderByDesc('id')->first() ?? self::defaultSection();
        $items = TentangCabang::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.tentang-cabang.index', [
            'section' => $section,
            'itemsData' => $items->map(fn (TentangCabang $item) => self::presentItem($item))->values(),
            'titleValue' => self::cleanHtml((string) old('title', $section->title ?? self::DEFAULTS['title'])),
            'subtitleVal' => (string) old('subtitle', $section->subtitle ?? self::DEFAULTS['subtitle']),
        ]);
    }

    public function saveSection(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
        ], [
            'title.max' => 'Judul maksimal 5000 karakter.',
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
        ]);

        $section = TentangCabangSection::query()->orderByDesc('id')->first() ?? static::defaultSection();
        $section->title = self::cleanHtml((string) $request->input('title', ''));
        $section->subtitle = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('subtitle', '')));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.tentang.cabang')
            ->with('success', $intent === 'publish'
                ? 'Cabang Klinik tersimpan & dipublikasikan ke website utama.'
                : 'Cabang Klinik tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function create(): View
    {
        $nextSort = ((int) TentangCabang::query()->max('sort')) + 1;
        $section = TentangCabangSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-cabang.form', [
            'cabang' => new TentangCabang(['sort' => $nextSort, 'status' => 'draft']),
            'isEdit' => false,
            'section' => $section,
            'imageUrl' => null,
        ]);
    }

    public function edit(TentangCabang $cabang): View
    {
        $section = TentangCabangSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-cabang.form', [
            'cabang' => $cabang,
            'isEdit' => true,
            'section' => $section,
            'imageUrl' => self::imageUrl($cabang->image),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, false);
        $cabang = new TentangCabang();
        $this->fill($cabang, $request, $data);
        $cabang->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.cabang')
            ->with('success', $cabang->status === 'published'
                ? 'Cabang Klinik tersimpan & dipublikasikan ke website utama.'
                : 'Cabang Klinik tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function update(Request $request, TentangCabang $cabang): RedirectResponse
    {
        $data = $this->validated($request, true);
        $this->fill($cabang, $request, $data);
        $cabang->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.cabang')
            ->with('success', $cabang->status === 'published'
                ? 'Cabang Klinik diperbarui & dipublikasikan ke website utama.'
                : 'Cabang Klinik diperbarui sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function destroy(TentangCabang $cabang): JsonResponse
    {
        $this->deleteUploadedImage($cabang->image);
        $cabang->delete();
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Cabang klinik berhasil dihapus.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $position = 1;
        foreach ($data['order'] as $id) {
            DB::table('tentang_cabang')->where('id', (int) $id)->update(['sort' => $position++]);
        }
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Urutan cabang klinik berhasil diperbarui.']);
    }

    public static function presentItem(TentangCabang $item): array
    {
        return [
            'id' => (int) $item->id,
            'name' => (string) $item->name,
            'link' => (string) ($item->link ?? ''),
            'image' => (string) ($item->image ?? ''),
            'image_url' => self::imageUrl($item->image),
            'sort' => (int) $item->sort,
            'status' => $item->status === 'published' ? 'published' : 'draft',
            'status_label' => $item->status === 'published' ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
            'edit_url' => route('admin.tentang.cabang.edit', $item),
            'delete_url' => route('admin.tentang.cabang.destroy', $item),
        ];
    }

    private function validated(Request $request, bool $isEdit): array
    {
        $imageRule = $isEdit ? 'nullable' : 'required';

        $data = $request->validate([
            'image' => [$imageRule, 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'name' => ['required', 'string', 'max:150'],
            'link' => ['nullable', 'string', 'max:500'],
            'sort' => ['nullable', 'integer', 'min:1', 'max:999'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'image.required' => 'Gambar cabang klinik wajib diunggah.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'name.required' => 'Nama cabang klinik wajib diisi.',
            'name.max' => 'Nama cabang klinik maksimal 150 karakter.',
            'link.max' => 'Tautan lokasi maksimal 500 karakter.',
            'sort.integer' => 'Urutan harus berupa angka.',
            'sort.min' => 'Urutan minimal 1.',
            'sort.max' => 'Urutan maksimal 999.',
        ]);

        $link = trim((string) ($data['link'] ?? ''));
        if (preg_match('/^\s*javascript:/i', $link)) {
            $link = '';
        } elseif ($link !== '' && ! preg_match('#^(https?://|mailto:|tel:)#i', $link) && ! str_starts_with($link, '/') && ! str_starts_with($link, '#')) {
            $link = 'https://' . $link;
        }
        $data['link'] = $link;

        return $data;
    }

    private function fill(TentangCabang $cabang, Request $request, array $data): void
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/tentang-cabang');
            File::ensureDirectoryExists($dir);

            $file = $request->file('image');
            $name = 'cabang-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $this->deleteUploadedImage($cabang->image);
            $cabang->image = $name;
        }

        $cabang->name = trim((string) $data['name']);
        $cabang->link = $data['link'] !== '' ? $data['link'] : null;
        $cabang->sort = isset($data['sort']) && $data['sort'] !== ''
            ? (int) $data['sort']
            : ((int) TentangCabang::query()->max('sort')) + 1;
        $cabang->status = $intent === 'publish' ? 'published' : 'draft';
    }

    private static function reindexSorts(): void
    {
        $rows = TentangCabang::query()->orderBy('sort')->orderBy('id')->pluck('id');
        foreach ($rows as $index => $id) {
            DB::table('tentang_cabang')->where('id', $id)->update(['sort' => $index + 1]);
        }
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/')) {
            return;
        }
        $file = public_path('uploads/tentang-cabang/' . basename($path));
        if (is_file($file)) {
            @unlink($file);
        }
    }

    public static function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/tentang-cabang/' . basename($path));
    }

    public static function cleanHtml(?string $html): string
    {
        $raw = (string) $html;
        $raw = str_replace(["\r\n", "\r", "\n"], '<br>', $raw);
        $raw = preg_replace('#</(?:div|p)>#i', '<br>', $raw) ?? $raw;
        $raw = preg_replace('#<(?:div|p)(?:\s[^>]*)?>#i', '', $raw) ?? $raw;
        $clean = strip_tags($raw, '<b><strong><i><em><u><ul><ol><li><a><br><p><span>');
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/javascript\s*:/i', '', $clean) ?? '';
        $clean = preg_replace('#(?:<br\s*/?>\s*){3,}#i', '<br><br>', $clean) ?? $clean;
        $clean = preg_replace('#^(?:\s*<br\s*/?>)+|(?:<br\s*/?>\s*)+$#i', '', $clean) ?? $clean;

        return trim($clean);
    }
}
