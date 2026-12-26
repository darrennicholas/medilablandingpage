<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentangMitra;
use App\Models\TentangMitraSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TentangMitraController extends Controller
{
    public const DEFAULTS = [
        'title' => '<span class="g">Kepercayaan</span> yang<br><span class="g">tumbuh</span> bersama',
        'subtitle' => "Didukung kolaborasi dengan berbagai mitra dan provider, Medialys terus berupaya memberikan\nlayanan kesehatan yang terintegrasi untuk memenuhi kebutuhan masyarakat.",
    ];

    public static function defaultItems(): array
    {
        $now = now()->format('Y-m-d H:i:s');
        $logos = [
            ['file' => 'mitra-tirta.png', 'h' => 58, 'name' => 'Tirta Medical Centre'],
            ['file' => 'mitra-platinum.png', 'h' => 40, 'name' => 'Laboratorium Klinik Platinum'],
            ['file' => 'mitra-kurnia.png', 'h' => 42, 'name' => 'Kurnia Farma Laboratorium & Klinik'],
            ['file' => 'mitra-fortuna.png', 'h' => 44, 'name' => 'Fortuna Lab'],
            ['file' => 'mitra-cho.png', 'h' => 46, 'name' => 'CHO'],
            ['file' => 'mitra-cakra.png', 'h' => 44, 'name' => 'Cakra Medika'],
            ['file' => 'mitra-maxima.png', 'h' => 44, 'name' => 'Maxima Laboratorium Klinik'],
            ['file' => 'mitra-myu.png', 'h' => 44, 'name' => 'MYU'],
            ['file' => 'mitra-bumn.png', 'h' => 48, 'name' => 'BUMN'],
            ['file' => 'mitra-tobelo.png', 'h' => 46, 'name' => 'RSUD Tobelo'],
            ['file' => 'mitra-permata.png', 'h' => 40, 'name' => 'RSU Permata Medika Kebumen'],
            ['file' => 'mitra-kualita.png', 'h' => 44, 'name' => 'Laboratorium Klinik Kualita Medica'],
            ['file' => 'mitra-leader.png', 'h' => 44, 'name' => 'Leader Lab'],
            ['file' => 'mitra-malingping.png', 'h' => 58, 'name' => 'RSUD Malingping'],
            ['file' => 'mitra-alinda.png', 'h' => 58, 'name' => 'Rumah Sakit Alinda Husada'],
            ['file' => 'mitra-safari.png', 'h' => 48, 'name' => 'Safari'],
        ];

        $rows = [];
        foreach ($logos as $i => $logo) {
            $rows[] = [
                'logo' => 'images/tentang/' . $logo['file'],
                'name' => $logo['name'],
                'website' => null,
                'height' => $logo['h'],
                'sort' => $i + 1,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    public static function defaultSection(): TentangMitraSection
    {
        return new TentangMitraSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'status' => 'publish',
        ]);
    }

    public static function publicData(): array
    {
        $section = TentangMitraSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        if ($section) {
            $items = TentangMitra::query()
                ->where('status', 'published')
                ->orderBy('sort')
                ->orderBy('id')
                ->get();

            return ['section' => $section, 'items' => $items];
        }

        $now = now();
        $section = new TentangMitraSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'status' => 'publish',
            'published_at' => $now,
        ]);
        $items = collect(self::defaultItems())->map(fn (array $row) => new TentangMitra($row));

        return ['section' => $section, 'items' => $items];
    }

    public function index(): View
    {
        $section = TentangMitraSection::query()->orderByDesc('id')->first() ?? self::defaultSection();
        $items = TentangMitra::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.tentang-mitra.index', [
            'section' => $section,
            'itemsData' => $items->map(fn (TentangMitra $item) => self::presentItem($item))->values(),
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
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
        ]);

        $section = TentangMitraSection::query()->orderByDesc('id')->first() ?? static::defaultSection();
        $section->title = self::cleanHtml((string) $request->input('title', ''));
        $section->subtitle = trim((string) $request->input('subtitle', ''));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.tentang.mitra')
            ->with('success', $intent === 'publish'
                ? 'Mitra tersimpan & dipublikasikan ke website utama.'
                : 'Mitra tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function create(): View
    {
        $nextSort = ((int) TentangMitra::query()->max('sort')) + 1;
        $section = TentangMitraSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-mitra.form', [
            'mitra' => new TentangMitra(['sort' => $nextSort, 'status' => 'draft']),
            'isEdit' => false,
            'section' => $section,
            'logoUrl' => null,
        ]);
    }

    public function edit(TentangMitra $mitra): View
    {
        $section = TentangMitraSection::query()->orderByDesc('id')->first() ?? self::defaultSection();

        return view('admin.tentang-mitra.form', [
            'mitra' => $mitra,
            'isEdit' => true,
            'section' => $section,
            'logoUrl' => self::logoUrl($mitra->logo),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $mitra = new TentangMitra();
        $this->fill($mitra, $request, $data);
        $mitra->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.mitra')
            ->with('success', $mitra->status === 'published'
                ? 'Mitra tersimpan & dipublikasikan ke website utama.'
                : 'Mitra tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function update(Request $request, TentangMitra $mitra): RedirectResponse
    {
        $data = $this->validated($request);
        $this->fill($mitra, $request, $data);
        $mitra->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.tentang.mitra')
            ->with('success', $mitra->status === 'published'
                ? 'Mitra diperbarui & dipublikasikan ke website utama.'
                : 'Mitra diperbarui sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function destroy(TentangMitra $mitra): JsonResponse
    {
        $this->deleteUploadedLogo($mitra->logo);
        $mitra->delete();
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Mitra berhasil dihapus.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $position = 1;
        foreach ($data['order'] as $id) {
            DB::table('tentang_mitra')->where('id', (int) $id)->update(['sort' => $position++]);
        }
        self::reindexSorts();

        return response()->json(['ok' => true, 'message' => 'Urutan mitra berhasil diperbarui.']);
    }

    public static function presentItem(TentangMitra $item): array
    {
        return [
            'id' => (int) $item->id,
            'name' => (string) $item->name,
            'website' => (string) ($item->website ?? ''),
            'logo' => (string) ($item->logo ?? ''),
            'logo_url' => self::logoUrl($item->logo),
            'height' => $item->height,
            'sort' => (int) $item->sort,
            'status' => $item->status === 'published' ? 'published' : 'draft',
            'status_label' => $item->status === 'published' ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
            'edit_url' => route('admin.tentang.mitra.edit', $item),
            'delete_url' => route('admin.tentang.mitra.destroy', $item),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'name' => ['required', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'integer', 'min:1', 'max:999'],
            'intent' => ['nullable', 'in:draft,publish'],
            'remove_logo' => ['nullable', 'boolean'],
        ], [
            'logo.mimes' => 'Logo harus berformat JPG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 5 MB.',
            'logo.uploaded' => 'Gagal mengunggah logo. Pastikan ukuran maksimal 5 MB.',
            'name.required' => 'Nama mitra wajib diisi.',
            'name.max' => 'Nama mitra maksimal 150 karakter.',
            'website.max' => 'Tautan website maksimal 255 karakter.',
            'sort.integer' => 'Urutan harus berupa angka.',
            'sort.min' => 'Urutan minimal 1.',
            'sort.max' => 'Urutan maksimal 999.',
        ]);

        $website = trim((string) ($data['website'] ?? ''));
        if ($website !== '' && ! preg_match('#^https?://#i', $website) && ! str_starts_with($website, '/')) {
            $website = 'https://' . $website;
        }
        if (preg_match('/^\s*javascript:/i', $website)) {
            $website = '';
        }
        $data['website'] = $website;

        return $data;
    }

    private function fill(TentangMitra $mitra, Request $request, array $data): void
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        if ($request->hasFile('logo')) {
            $dir = public_path('uploads/tentang-mitra');
            File::ensureDirectoryExists($dir);

            $file = $request->file('logo');
            $name = 'mitra-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $this->deleteUploadedLogo($mitra->logo);
            $mitra->logo = $name;
            $mitra->height = null;
        } elseif ($request->boolean('remove_logo')) {
            $this->deleteUploadedLogo($mitra->logo);
            $mitra->logo = null;
            $mitra->height = null;
        }

        $mitra->name = trim((string) $data['name']);
        $mitra->website = $data['website'] !== '' ? $data['website'] : null;
        $mitra->sort = isset($data['sort']) && $data['sort'] !== ''
            ? (int) $data['sort']
            : ((int) TentangMitra::query()->max('sort')) + 1;
        $mitra->status = $intent === 'publish' ? 'published' : 'draft';
    }

    private static function reindexSorts(): void
    {
        $rows = TentangMitra::query()->orderBy('sort')->orderBy('id')->pluck('id');
        foreach ($rows as $index => $id) {
            DB::table('tentang_mitra')->where('id', $id)->update(['sort' => $index + 1]);
        }
    }

    private function deleteUploadedLogo(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/')) {
            return;
        }
        $file = public_path('uploads/tentang-mitra/' . basename($path));
        if (is_file($file)) {
            @unlink($file);
        }
    }

    public static function logoUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/tentang-mitra/' . basename($path));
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
