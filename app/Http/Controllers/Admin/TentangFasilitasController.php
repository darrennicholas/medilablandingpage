<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentangFasilitas;
use App\Models\TentangFasilitasSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TentangFasilitasController extends Controller
{
    public const DEFAULTS = [
        'label' => 'FASILITAS KLINIK',
        'title' => 'Didukung <span class="g">Fasilitas</span> untuk<br><span class="g">Layanan Kesehatan</span> Terpadu',
        'description' => "Dari pemeriksaan hingga perawatan, fasilitas Medialys\nhadir untuk menunjang kebutuhan kesehatan Anda.",
    ];

    public static function defaultItems(): array
    {
        $now = now()->format('Y-m-d H:i:s');
        $items = [
            ['file' => 'fasilitas-1.webp', 'name' => 'Ruang Pendaftaran', 'alt' => 'Ruang pendaftaran pasien Klinik Utama Medialys'],
            ['file' => 'fasilitas-2.webp', 'name' => 'Ruang Tunggu Lt 1', 'alt' => 'Ruang tunggu lantai 1 Klinik Utama Medialys'],
            ['file' => 'fasilitas-3.webp', 'name' => 'Ruang Tunggu Lt 3', 'alt' => 'Ruang tunggu lantai 3 Klinik Utama Medialys'],
            ['file' => 'fasilitas-4.webp', 'name' => 'Ruang Radiologi', 'alt' => 'Ruang radiologi Klinik Utama Medialys'],
            ['file' => 'fasilitas-5.webp', 'name' => 'Ruang Laboratorium', 'alt' => 'Ruang laboratorium Klinik Utama Medialys'],
            ['file' => 'fasilitas-6.webp', 'name' => 'Ruang HD', 'alt' => 'Ruang hemodialisa Klinik Utama Medialys'],
        ];

        $rows = [];
        foreach ($items as $i => $item) {
            $rows[] = [
                'image' => 'images/tentang/' . $item['file'],
                'name' => $item['name'],
                'alt' => $item['alt'],
                'sort' => $i + 1,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    public static function defaultSection(): TentangFasilitasSection
    {
        return new TentangFasilitasSection([
            'label' => self::DEFAULTS['label'],
            'title' => self::DEFAULTS['title'],
            'description' => self::DEFAULTS['description'],
            'status' => 'publish',
        ]);
    }

    public static function publicData(): array
    {
        $section = TentangFasilitasSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        if ($section) {
            $items = TentangFasilitas::query()
                ->where('status', 'published')
                ->orderBy('sort')
                ->orderBy('id')
                ->get();

            return ['section' => $section, 'items' => $items];
        }

        $section = new TentangFasilitasSection([
            'label' => self::DEFAULTS['label'],
            'title' => self::DEFAULTS['title'],
            'description' => self::DEFAULTS['description'],
            'status' => 'publish',
            'published_at' => now(),
        ]);
        $items = collect(self::defaultItems())->map(fn (array $row) => new TentangFasilitas($row));

        return ['section' => $section, 'items' => $items];
    }

    public function index(): View
    {
        $section = TentangFasilitasSection::query()->orderByDesc('id')->first() ?? self::defaultSection();
        $items = TentangFasilitas::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.tentang-fasilitas.index', [
            'section' => $section,
            'itemsData' => $items->map(fn (TentangFasilitas $item) => self::presentItem($item))->values(),
            'labelValue' => (string) old('label', $section->label ?? self::DEFAULTS['label']),
            'titleValue' => self::cleanHtml((string) old('title', $section->title ?? self::DEFAULTS['title'])),
            'descValue' => (string) old('description', $section->description ?? self::DEFAULTS['description']),
        ]);
    }

    public function saveSection(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'label' => ['nullable', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:5000'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'label.max' => 'Label maksimal 100 karakter.',
            'title.max' => 'Judul maksimal 5000 karakter.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        $section = TentangFasilitasSection::query()->orderByDesc('id')->first() ?? static::defaultSection();
        $description = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('description', '')));
        $section->label = trim((string) $request->input('label', ''));
        $section->title = self::cleanHtml((string) $request->input('title', ''));
        $section->description = $description;
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.tentang.fasilitas')
            ->with('success', $intent === 'publish'
                ? 'Fasilitas tersimpan & dipublikasikan ke website utama.'
                : 'Fasilitas tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function create(): View
    {
        $nextSort = ((int) TentangFasilitas::query()->max('sort')) + 1;
        $section = TentangFasilitasSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-fasilitas.form', [
            'fasilitas' => new TentangFasilitas(['sort' => $nextSort, 'status' => 'draft']),
            'isEdit' => false,
            'section' => $section,
            'imageUrl' => null,
        ]);
    }

    public function edit(TentangFasilitas $fasilitas): View
    {
        $section = TentangFasilitasSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-fasilitas.form', [
            'fasilitas' => $fasilitas,
            'isEdit' => true,
            'section' => $section,
            'imageUrl' => self::imageUrl($fasilitas->image),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, false);
        $fasilitas = new TentangFasilitas();
        $this->fill($fasilitas, $request, $data);
        $fasilitas->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.fasilitas')
            ->with('success', $fasilitas->status === 'published'
                ? 'Fasilitas tersimpan & dipublikasikan ke website utama.'
                : 'Fasilitas tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function update(Request $request, TentangFasilitas $fasilitas): RedirectResponse
    {
        $data = $this->validated($request, true);
        $this->fill($fasilitas, $request, $data);
        $fasilitas->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.fasilitas')
            ->with('success', $fasilitas->status === 'published'
                ? 'Fasilitas diperbarui & dipublikasikan ke website utama.'
                : 'Fasilitas diperbarui sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function destroy(TentangFasilitas $fasilitas): JsonResponse
    {
        $this->deleteUploadedImage($fasilitas->image);
        $fasilitas->delete();
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Fasilitas berhasil dihapus.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $position = 1;
        foreach ($data['order'] as $id) {
            DB::table('tentang_fasilitas')->where('id', (int) $id)->update(['sort' => $position++]);
        }
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Urutan fasilitas berhasil diperbarui.']);
    }

    public static function presentItem(TentangFasilitas $item): array
    {
        return [
            'id' => (int) $item->id,
            'name' => (string) $item->name,
            'alt' => (string) ($item->alt ?? ''),
            'image' => (string) ($item->image ?? ''),
            'image_url' => self::imageUrl($item->image),
            'sort' => (int) $item->sort,
            'status' => $item->status === 'published' ? 'published' : 'draft',
            'status_label' => $item->status === 'published' ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
            'edit_url' => route('admin.tentang.fasilitas.edit', $item),
            'delete_url' => route('admin.tentang.fasilitas.destroy', $item),
        ];
    }

    private function validated(Request $request, bool $isEdit): array
    {
        $imageRule = $isEdit ? 'nullable' : 'required';

        $data = $request->validate([
            'image' => [$imageRule, 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'name' => ['required', 'string', 'max:150'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'integer', 'min:1', 'max:999'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'image.required' => 'Gambar fasilitas wajib diunggah.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas maksimal 150 karakter.',
            'alt.max' => 'Teks alternatif maksimal 255 karakter.',
            'sort.integer' => 'Urutan harus berupa angka.',
            'sort.min' => 'Urutan minimal 1.',
            'sort.max' => 'Urutan maksimal 999.',
        ]);

        return $data;
    }

    private function fill(TentangFasilitas $fasilitas, Request $request, array $data): void
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/tentang-fasilitas');
            File::ensureDirectoryExists($dir);

            $file = $request->file('image');
            $name = 'fasilitas-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $this->deleteUploadedImage($fasilitas->image);
            $fasilitas->image = $name;
        }

        $alt = trim((string) ($data['alt'] ?? ''));
        $fasilitas->name = trim((string) $data['name']);
        $fasilitas->alt = $alt !== '' ? $alt : null;
        $fasilitas->sort = isset($data['sort']) && $data['sort'] !== ''
            ? (int) $data['sort']
            : ((int) TentangFasilitas::query()->max('sort')) + 1;
        $fasilitas->status = $intent === 'publish' ? 'published' : 'draft';
    }

    private static function reindexSorts(): void
    {
        $rows = TentangFasilitas::query()->orderBy('sort')->orderBy('id')->pluck('id');
        foreach ($rows as $index => $id) {
            DB::table('tentang_fasilitas')->where('id', $id)->update(['sort' => $index + 1]);
        }
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/')) {
            return;
        }
        $file = public_path('uploads/tentang-fasilitas/' . basename($path));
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
            : asset('uploads/tentang-fasilitas/' . basename($path));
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
