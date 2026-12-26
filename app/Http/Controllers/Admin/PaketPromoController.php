<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\PromoSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaketPromoController extends Controller
{
    public const WHATSAPP_NUMBER = '6288817789981';

    public const DEFAULTS = [
        'title' => '<span class="g">Promo Spesial</span> Paket Medical Check Up',
        'subtitle' => "Dapatkan penawaran menarik untuk berbagai pilihan paket pemeriksaan kesehatan dari Medilab.\nPilih paket MCU yang sesuai dengan kebutuhan Anda dan manfaatkan promo spesial yang tersedia.",
    ];

    public static function defaultPromos(): array
    {
        $start = now()->startOfMonth()->toDateString();
        $end = now()->endOfMonth()->toDateString();

        return [
            [
                'image' => 'images/promo-1.webp',
                'title' => 'Promo MCU Atlet',
                'location' => 'Klinik Utama Medialys',
                'normal_price' => 2015000,
                'promo_price' => 1775000,
                'start_date' => $start,
                'end_date' => $end,
                'description' => 'Lorem ipsum dolor sit amet',
                'sort' => 1,
                'status' => 'published',
            ],
            [
                'image' => 'images/promo-2.webp',
                'title' => 'Promo MCU Corporate',
                'location' => 'Klinik Utama Medialys',
                'normal_price' => 555000,
                'promo_price' => 475000,
                'start_date' => $start,
                'end_date' => $end,
                'description' => 'Lorem ipsum dolor sit amet',
                'sort' => 2,
                'status' => 'published',
            ],
            [
                'image' => 'images/promo-3.webp',
                'title' => 'Promo MCU Perjalanan Haji',
                'location' => 'Klinik Utama Medialys',
                'normal_price' => 1095000,
                'promo_price' => 950000,
                'start_date' => $start,
                'end_date' => $end,
                'description' => 'Lorem ipsum dolor sit amet',
                'sort' => 3,
                'status' => 'published',
            ],
        ];
    }

    /** Data publik: section publish + promo publish berurutan; fallback default jika DB masih kosong. */
    public static function publicData(): array
    {
        $section = PromoSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        if ($section) {
            $promos = Promo::query()
                ->where('status', 'published')
                ->orderBy('sort')
                ->orderBy('id')
                ->get();

            return ['section' => $section, 'promos' => $promos];
        }

        $now = now();
        $section = new PromoSection([
            'title' => self::DEFAULTS['title'],
            'subtitle' => self::DEFAULTS['subtitle'],
            'status' => 'publish',
            'published_at' => $now,
        ]);
        $promos = collect(self::defaultPromos())->map(fn (array $row) => new Promo($row + [
            'created_at' => $now,
            'updated_at' => $now,
        ]));

        return ['section' => $section, 'promos' => $promos];
    }

    public function index(): View
    {
        $section = PromoSection::query()->orderByDesc('id')->first() ?? new PromoSection(self::DEFAULTS);
        $promos = Promo::query()->orderBy('sort')->orderBy('id')->get();

        $titleValue = self::cleanHtml((string) old('title', $section->title ?? self::DEFAULTS['title']));
        $subtitleVal = (string) old('subtitle', $section->subtitle ?? self::DEFAULTS['subtitle']);

        return view('admin.paket-promo.index', [
            'section' => $section,
            'promos' => $promos,
            'promosData' => $promos->map(fn (Promo $promo) => self::presentPromo($promo))->values(),
            'titleValue' => $titleValue,
            'subtitleVal' => $subtitleVal,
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

        $section = PromoSection::query()->orderByDesc('id')->first() ?? new PromoSection(self::DEFAULTS);
        $section->title = self::cleanHtml((string) $request->input('title', ''));
        $section->subtitle = trim((string) $request->input('subtitle', ''));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.paket-promo')
            ->with('success', $intent === 'publish'
                ? 'Paket Promo tersimpan & dipublikasikan ke website utama.'
                : 'Paket Promo tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function create(): View
    {
        $nextSort = ((int) Promo::query()->max('sort')) + 1;

        return view('admin.paket-promo.form', [
            'promo' => new Promo(['sort' => $nextSort, 'status' => 'draft']),
            'isEdit' => false,
            'section' => PromoSection::query()->orderByDesc('id')->first() ?? new PromoSection(self::DEFAULTS),
        ]);
    }

    public function edit(Promo $promo): View
    {
        return view('admin.paket-promo.form', [
            'promo' => $promo,
            'isEdit' => true,
            'section' => PromoSection::query()->orderByDesc('id')->first() ?? new PromoSection(self::DEFAULTS),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $promo = new Promo();
        $this->fill($promo, $request, $data);
        $promo->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.paket-promo')
            ->with('success', $promo->status === 'published'
                ? 'Paket promo tersimpan & dipublikasikan ke website utama.'
                : 'Paket promo tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $data = $this->validated($request);
        $this->fill($promo, $request, $data);
        $promo->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.paket-promo')
            ->with('success', $promo->status === 'published'
                ? 'Paket promo diperbarui & dipublikasikan ke website utama.'
                : 'Paket promo diperbarui sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function destroy(Promo $promo): JsonResponse
    {
        $this->deleteUploadedImage($promo->image);
        $promo->delete();
        self::reindexSorts();

        return response()->json(['ok' => true]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $validIds = Promo::query()->whereIn('id', $data['order'])->pluck('id')->all();
        $position = 1;
        foreach ($data['order'] as $id) {
            if (! in_array((int) $id, $validIds, true)) {
                continue;
            }
            DB::table('promos')->where('id', (int) $id)->update(['sort' => $position++]);
        }
        self::reindexSorts();

        return response()->json(['ok' => true]);
    }

    public static function presentPromo(Promo $promo): array
    {
        $image = trim((string) $promo->image);
        $normal = $promo->normal_price;
        $promoPrice = $promo->promo_price;

        return [
            'id' => (int) $promo->id,
            'title' => (string) $promo->title,
            'location' => (string) ($promo->location ?? ''),
            'normal_price' => $normal,
            'promo_price' => $promoPrice,
            'normal_price_text' => $normal !== null ? self::rupiah((int) $normal) : '—',
            'promo_price_text' => $promoPrice !== null ? self::rupiah((int) $promoPrice) : '—',
            'start_date' => $promo->start_date?->format('Y-m-d'),
            'end_date' => $promo->end_date?->format('Y-m-d'),
            'start_date_text' => $promo->start_date?->format('d/m/Y') ?? '—',
            'end_date_text' => $promo->end_date?->format('d/m/Y') ?? '—',
            'description' => (string) ($promo->description ?? ''),
            'image' => $image,
            'image_url' => self::imageUrl($image),
            'baked' => self::isBaked($image),
            'sort' => (int) $promo->sort,
            'status' => $promo->status === 'published' ? 'published' : 'draft',
            'status_label' => $promo->status === 'published' ? 'Published' : 'Draft',
            'created_text' => $promo->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $promo->updated_at?->format('d/m/Y H:i') ?? '—',
            'edit_url' => route('admin.paket-promo.edit', $promo),
            'delete_url' => route('admin.paket-promo.destroy', $promo),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'normal_price' => ['nullable', 'string', 'max:30'],
            'promo_price' => ['nullable', 'string', 'max:30'],
            'start_date' => ['nullable', 'string', 'max:20'],
            'end_date' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort' => ['nullable', 'integer', 'min:1', 'max:999'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'title.required' => 'Judul promo wajib diisi.',
            'title.max' => 'Judul promo maksimal 150 karakter.',
            'location.max' => 'Lokasi promo maksimal 150 karakter.',
            'description.max' => 'Deskripsi maksimal 2000 karakter.',
            'sort.integer' => 'Urutan harus berupa angka.',
            'sort.min' => 'Urutan minimal 1.',
            'sort.max' => 'Urutan maksimal 999.',
        ]);

        $errors = [];
        $normal = self::parsePrice($request->input('normal_price'));
        if (trim((string) $request->input('normal_price')) !== '' && $normal === null) {
            $errors['normal_price'] = 'Harga normal harus berupa angka.';
        }
        $promoPrice = self::parsePrice($request->input('promo_price'));
        if (trim((string) $request->input('promo_price')) !== '' && $promoPrice === null) {
            $errors['promo_price'] = 'Harga promo harus berupa angka.';
        }
        $start = self::parseDate($request->input('start_date'));
        if (trim((string) $request->input('start_date')) !== '' && $start === null) {
            $errors['start_date'] = 'Format tanggal mulai harus DD/MM/YY.';
        }
        $end = self::parseDate($request->input('end_date'));
        if (trim((string) $request->input('end_date')) !== '' && $end === null) {
            $errors['end_date'] = 'Format tanggal berakhir harus DD/MM/YY.';
        }
        if ($start && $end && $end < $start) {
            $errors['end_date'] = 'Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.';
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        return array_merge($data, [
            'normal_price' => $normal,
            'promo_price' => $promoPrice,
            'start_date' => $start,
            'end_date' => $end,
        ]);
    }

    private function fill(Promo $promo, Request $request, array $data): void
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/paket-promo');
            File::ensureDirectoryExists($dir);

            $file = $request->file('image');
            $name = 'promo-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $this->deleteUploadedImage($promo->image);
            $promo->image = $name;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($promo->image);
            $promo->image = null;
        }

        $promo->title = trim((string) $data['title']);
        $promo->location = trim((string) ($data['location'] ?? ''));
        $promo->normal_price = $data['normal_price'];
        $promo->promo_price = $data['promo_price'];
        $promo->start_date = $data['start_date'];
        $promo->end_date = $data['end_date'];
        $promo->description = trim((string) ($data['description'] ?? ''));
        $promo->sort = isset($data['sort']) && $data['sort'] !== ''
            ? (int) $data['sort']
            : ((int) Promo::query()->max('sort')) + 1;
        $promo->status = $intent === 'publish' ? 'published' : 'draft';
    }

    private static function reindexSorts(): void
    {
        $rows = Promo::query()->orderBy('sort')->orderBy('id')->pluck('id');
        foreach ($rows as $index => $id) {
            DB::table('promos')->where('id', $id)->update(['sort' => $index + 1]);
        }
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/')) {
            return;
        }
        $file = public_path('uploads/paket-promo/' . basename($path));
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
            : asset('uploads/paket-promo/' . basename($path));
    }

    public static function isBaked(string $path): bool
    {
        return str_starts_with(trim($path), 'images/');
    }

    public static function whatsappUrl(string $title): string
    {
        $title = trim($title) !== '' ? trim($title) : 'Promo Medilab';

        return 'https://wa.me/' . self::WHATSAPP_NUMBER . '?text=' . rawurlencode('Halo Medilab, saya ingin tanya detail ' . $title);
    }

    public static function rupiah(?int $amount): string
    {
        return 'Rp ' . number_format((int) $amount, 0, ',', '.');
    }

    public static function parsePrice(?string $value): ?int
    {
        $digits = preg_replace('/\D+/', '', (string) $value) ?? '';
        return $digits === '' ? null : (int) $digits;
    }

    public static function parseDate(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        foreach (['d/m/Y', 'd/m/y', 'Y-m-d'] as $format) {
            $date = \DateTime::createFromFormat('!' . $format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }

        return null;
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
        $clean = preg_replace('#(?:<br\s*/>\s*){3,}#i', '<br><br>', $clean) ?? $clean;
        $clean = preg_replace('#^(?:\s*<br\s*/?>)+|(?:<br\s*/?>\s*)+$#i', '', $clean) ?? $clean;

        return trim($clean);
    }
}
