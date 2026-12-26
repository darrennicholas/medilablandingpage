<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentangSertifikat;
use App\Models\TentangSertifikatSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TentangSertifikatController extends Controller
{
    public const DEFAULTS = [
        'title' => 'Komitmen terhadap<br><span class="g">Standar Kualitas</span>',
        'subtitle' => "Sertifikasi dan pengakuan yang kami miliki menjadi\nbagian dari komitmen Medilab dalam menjaga kualitas\nlayanan dan memenuhi standar yang berlaku.",
    ];

    public static function defaultItems(): array
    {
        $now = now()->format('Y-m-d H:i:s');
        $items = [
            ['file' => 'sertifikat-1.webp', 'name' => 'Sertifikat ISO 9001:2015 Manajemen Mutu'],
            ['file' => 'sertifikat-2.webp', 'name' => 'Sertifikat Vaksin Internasional'],
            ['file' => 'sertifikat-3.webp', 'name' => 'Izin Operasional Klinik Kementerian Kesehatan RI'],
        ];

        $rows = [];
        foreach ($items as $i => $item) {
            $rows[] = [
                'image' => 'images/tentang/' . $item['file'],
                'name' => $item['name'],
                'sort' => $i + 1,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    public static function defaultSection(): TentangSertifikatSection
    {
        return new TentangSertifikatSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'status' => 'publish',
        ]);
    }

    public static function publicData(): array
    {
        $section = TentangSertifikatSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        if ($section) {
            $items = TentangSertifikat::query()
                ->where('status', 'published')
                ->orderBy('sort')
                ->orderBy('id')
                ->get();

            return ['section' => $section, 'items' => $items];
        }

        $section = new TentangSertifikatSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'status' => 'publish',
            'published_at' => now(),
        ]);
        $items = collect(self::defaultItems())->map(fn (array $row) => new TentangSertifikat($row));

        return ['section' => $section, 'items' => $items];
    }

    public function index(): View
    {
        $section = TentangSertifikatSection::query()->orderByDesc('id')->first() ?? self::defaultSection();
        $items = TentangSertifikat::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.tentang-sertifikat.index', [
            'section' => $section,
            'itemsData' => $items->map(fn (TentangSertifikat $item) => self::presentItem($item))->values(),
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

        $section = TentangSertifikatSection::query()->orderByDesc('id')->first() ?? static::defaultSection();
        $section->title = self::cleanHtml((string) $request->input('title', ''));
        $section->subtitle = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('subtitle', '')));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.tentang.sertifikat')
            ->with('success', $intent === 'publish'
                ? 'Sertifikat tersimpan & dipublikasikan ke website utama.'
                : 'Sertifikat tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function create(): View
    {
        $nextSort = ((int) TentangSertifikat::query()->max('sort')) + 1;
        $section = TentangSertifikatSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-sertifikat.form', [
            'sertifikat' => new TentangSertifikat(['sort' => $nextSort, 'status' => 'draft']),
            'isEdit' => false,
            'section' => $section,
            'imageUrl' => null,
        ]);
    }

    public function edit(TentangSertifikat $sertifikat): View
    {
        $section = TentangSertifikatSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-sertifikat.form', [
            'sertifikat' => $sertifikat,
            'isEdit' => true,
            'section' => $section,
            'imageUrl' => self::imageUrl($sertifikat->image),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, false);
        $sertifikat = new TentangSertifikat();
        $this->fill($sertifikat, $request, $data);
        $sertifikat->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.sertifikat')
            ->with('success', $sertifikat->status === 'published'
                ? 'Sertifikat tersimpan & dipublikasikan ke website utama.'
                : 'Sertifikat tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function update(Request $request, TentangSertifikat $sertifikat): RedirectResponse
    {
        $data = $this->validated($request, true);
        $this->fill($sertifikat, $request, $data);
        $sertifikat->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.sertifikat')
            ->with('success', $sertifikat->status === 'published'
                ? 'Sertifikat diperbarui & dipublikasikan ke website utama.'
                : 'Sertifikat diperbarui sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function destroy(TentangSertifikat $sertifikat): JsonResponse
    {
        $this->deleteUploadedImage($sertifikat->image);
        $sertifikat->delete();
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Sertifikat berhasil dihapus.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $position = 1;
        foreach ($data['order'] as $id) {
            DB::table('tentang_sertifikat')->where('id', (int) $id)->update(['sort' => $position++]);
        }
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Urutan sertifikat berhasil diperbarui.']);
    }

    public static function presentItem(TentangSertifikat $item): array
    {
        return [
            'id' => (int) $item->id,
            'name' => (string) $item->name,
            'image' => (string) ($item->image ?? ''),
            'image_url' => self::imageUrl($item->image),
            'sort' => (int) $item->sort,
            'status' => $item->status === 'published' ? 'published' : 'draft',
            'status_label' => $item->status === 'published' ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
            'edit_url' => route('admin.tentang.sertifikat.edit', $item),
            'delete_url' => route('admin.tentang.sertifikat.destroy', $item),
        ];
    }

    private function validated(Request $request, bool $isEdit): array
    {
        $imageRule = $isEdit ? 'nullable' : 'required';

        $data = $request->validate([
            'image' => [$imageRule, 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'name' => ['required', 'string', 'max:180'],
            'sort' => ['nullable', 'integer', 'min:1', 'max:999'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'image.required' => 'Gambar sertifikat wajib diunggah.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'name.required' => 'Nama sertifikat wajib diisi.',
            'name.max' => 'Nama sertifikat maksimal 180 karakter.',
            'sort.integer' => 'Urutan harus berupa angka.',
            'sort.min' => 'Urutan minimal 1.',
            'sort.max' => 'Urutan maksimal 999.',
        ]);

        return $data;
    }

    private function fill(TentangSertifikat $sertifikat, Request $request, array $data): void
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/tentang-sertifikat');
            File::ensureDirectoryExists($dir);

            $file = $request->file('image');
            $name = 'sertifikat-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $this->deleteUploadedImage($sertifikat->image);
            $sertifikat->image = $name;
        }

        $sertifikat->name = trim((string) $data['name']);
        $sertifikat->sort = isset($data['sort']) && $data['sort'] !== ''
            ? (int) $data['sort']
            : ((int) TentangSertifikat::query()->max('sort')) + 1;
        $sertifikat->status = $intent === 'publish' ? 'published' : 'draft';
    }

    private static function reindexSorts(): void
    {
        $rows = TentangSertifikat::query()->orderBy('sort')->orderBy('id')->pluck('id');
        foreach ($rows as $index => $id) {
            DB::table('tentang_sertifikat')->where('id', $id)->update(['sort' => $index + 1]);
        }
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/')) {
            return;
        }
        $file = public_path('uploads/tentang-sertifikat/' . basename($path));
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
            : asset('uploads/tentang-sertifikat/' . basename($path));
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
