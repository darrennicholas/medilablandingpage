<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokterItem;
use App\Models\LayananItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokterCmsController extends Controller
{
    public const LOCATIONS = ['Cempaka Putih', 'Lampung', 'Pekalongan'];

    public const DAYS = ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU', 'MINGGU'];

    public const DEFAULT_HERO_BG = 'linear-gradient(115deg, #dfe7e6 0%, #8a9a94 45%, #3f4a48 100%)';

    public static function defaultSchedules(): array
    {
        return [
            ['day' => 'SENIN', 'time' => '08.00 - 16.00 WIB'],
            ['day' => 'SELASA', 'time' => '08.00 - 16.00 WIB'],
            ['day' => 'RABU', 'time' => '08.00 - 16.00 WIB'],
            ['day' => 'KAMIS', 'time' => '08.00 - 16.00 WIB'],
            ['day' => 'JUMAT', 'time' => '08.00 - 16.00 WIB'],
            ['day' => 'SABTU', 'time' => '08.00 - 14.00 WIB'],
            ['day' => 'MINGGU', 'time' => 'LIBUR'],
        ];
    }

    public static function defaultTestimonials(): array
    {
        return [
            ['quote' => 'Penjelasan dari dokter mudah dipahami, jadi saya bisa lebih mengerti kondisi kesehatan saya.', 'name' => 'Reza Candika', 'service' => 'Rontgen Tulang Belakang'],
            ['quote' => 'Dokternya ramah dan komunikatif, jadi saya merasa lebih nyaman selama konsultasi.', 'name' => 'Mario', 'service' => 'Rontgen Ekstremitas'],
            ['quote' => 'Pelayanannya ramah dan saya merasa didengarkan saat menyampaikan keluhan.', 'name' => 'Abigail', 'service' => 'Rontgen Toraks'],
        ];
    }

    public static function defaultFaqs(): array
    {
        return [
            ['question' => 'Bagaimana cara membuat janji konsultasi dengan dokter?', 'answer' => 'Anda dapat menghubungi Medialys melalui WhatsApp atau telepon untuk membuat janji konsultasi dengan dokter pilihan Anda.'],
            ['question' => 'Apakah saya perlu membuat janji sebelum datang ke klinik?', 'answer' => 'Sebaiknya hubungi Medialys terlebih dahulu untuk memastikan jadwal praktik dokter dan ketersediaan layanan konsultasi.'],
            ['question' => 'Bagaimana cara mengetahui jadwal praktik dokter?', 'answer' => 'Jadwal praktik setiap dokter tercantum pada bagian jadwal di halaman profil dokter ini dan dapat berubah sesuai ketentuan klinik.'],
            ['question' => 'Apakah saya bisa berkonsultasi dengan dokter spesialis secara langsung?', 'answer' => 'Bisa. Konsultasi dengan dokter spesialis dapat dilakukan langsung di klinik sesuai jadwal praktik yang tersedia.'],
            ['question' => 'Apa yang perlu dipersiapkan sebelum konsultasi dengan dokter?', 'answer' => 'Siapkan kartu identitas, hasil pemeriksaan sebelumnya (bila ada), serta catatan keluhan atau pertanyaan yang ingin disampaikan kepada dokter.'],
            ['question' => 'Bagaimana jika saya ingin mengetahui biaya konsultasi?', 'answer' => 'Tim Medialys akan menjelaskan rincian biaya konsultasi dan pemeriksaan sebelum Anda memutuskan untuk melakukan kunjungan.'],
        ];
    }

    public static function legacyRecommendationSlugs(string $slug): array
    {
        if ($slug === 'kristiyono') {
            return ['dhiva', 'ernest', 'andrina', 'komala'];
        }

        $others = array_values(array_diff(['kristiyono', 'ernest', 'andrina', 'komala', 'dewi', 'dhiva'], [$slug]));

        return array_slice($others, 0, 4);
    }

    public static function defaultItems(): array
    {
        $base = [
            ['slug' => 'kristiyono', 'name' => 'dr. Kristiyono', 'specialization' => 'Dokter Umum & ICV', 'sip' => 'SK0000040064773', 'years' => '10 Tahun', 'image' => 'images/dokter/kristiyono.png', 'hero_image' => 'images/dokter/kristiyono-big.webp', 'hero_bg' => 'linear-gradient(115deg, #dfe7e6 0%, #8a9a94 45%, #3f4a48 100%)'],
            ['slug' => 'ernest', 'name' => 'dr. Ernest Sumito Anggrek, Sp.PD', 'specialization' => 'Spesialis Penyakit Dalam', 'sip' => 'SK0000040064774', 'years' => '8 Tahun', 'image' => 'images/dokter/ernest.png', 'hero_image' => null, 'hero_bg' => 'linear-gradient(115deg, #e6ecea 0%, #7d9590 45%, #2f3c3a 100%)'],
            ['slug' => 'andrina', 'name' => 'dr. Andrina Sophia, Sp.PD', 'specialization' => 'Spesialis Penyakit Dalam', 'sip' => 'SK0000040064775', 'years' => '8 Tahun', 'image' => 'images/dokter/andrina.png', 'hero_image' => null, 'hero_bg' => 'linear-gradient(115deg, #efe9e3 0%, #93857a 45%, #3d3632 100%)'],
            ['slug' => 'komala', 'name' => 'dr. Komala Dewi, Sp. Rad.', 'specialization' => 'Spesialis Radiologi', 'sip' => 'SK0000040064776', 'years' => '12 Tahun', 'image' => 'images/dokter/komala.png', 'hero_image' => null, 'hero_bg' => 'linear-gradient(115deg, #f3e9e6 0%, #a08580 45%, #42332f 100%)'],
            ['slug' => 'dewi', 'name' => 'dr. Dewi Yennita, Sp.PK', 'specialization' => 'Spesialis Patologi', 'sip' => 'SK0000040064777', 'years' => '9 Tahun', 'image' => 'images/dokter/dewi.png', 'hero_image' => null, 'hero_bg' => 'linear-gradient(115deg, #eceee7 0%, #8e9786 45%, #363b33 100%)'],
            ['slug' => 'dhiva', 'name' => 'dr. Dhiva Lathifa R.', 'specialization' => 'Dokter Umum & P3K', 'sip' => 'SK0000040064778', 'years' => '5 Tahun', 'image' => 'images/dokter/dhiva.png', 'hero_image' => null, 'hero_bg' => 'linear-gradient(115deg, #e7ebf0 0%, #7f8c9b 45%, #2f3742 100%)'],
        ];

        $out = [];
        foreach ($base as $i => $row) {
            $out[] = $row + [
                'locations' => ['Cempaka Putih'],
                'schedules' => self::defaultSchedules(),
                'testimonials' => self::defaultTestimonials(),
                'recommendations' => self::legacyRecommendationSlugs($row['slug']),
                'faqs' => self::defaultFaqs(),
                'sort' => $i + 1,
                'status' => 'published',
            ];
        }

        return $out;
    }

    public static function publicData(?array $orderSlugs = null)
    {
        $published = DokterItem::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        if ($orderSlugs !== null) {
            $map = $published->keyBy('slug');
            $ordered = collect();
            foreach ($orderSlugs as $slug) {
                if ($map->has($slug)) {
                    $ordered->push($map->get($slug));
                }
            }

            return $ordered->values();
        }

        return $published;
    }

    public static function publicBySlug(string $slug): ?DokterItem
    {
        return DokterItem::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->first();
    }

    public static function resolvedRecommendations(DokterItem $doctor): array
    {
        $published = self::publicData()->keyBy('slug');
        $selfSlug = (string) $doctor->slug;
        $rows = [];
        $seen = [$selfSlug => true];

        foreach (self::normalizeRecommendations($doctor->recommendations ?? []) as $slug) {
            if (isset($seen[$slug]) || ! $published->has($slug)) {
                continue;
            }
            $seen[$slug] = true;
            $rows[] = self::presentPublicDoctor($published->get($slug));
        }

        if (count($rows) === 0) {
            foreach ($published as $other) {
                if (isset($seen[$other->slug])) {
                    continue;
                }
                $seen[$other->slug] = true;
                $rows[] = self::presentPublicDoctor($other);
                if (count($rows) >= 4) {
                    break;
                }
            }
        }

        // shortcut: layout detail Figma hanya punya 4 slot rekomendasi; upgrade ke grid dinamis bila perlu lebih.
        return array_slice($rows, 0, 4);
    }

    public static function presentPublicDoctor(DokterItem $doctor): array
    {
        [$big, $sub] = self::splitName($doctor->name);

        return [
            'slug' => (string) $doctor->slug,
            'name' => (string) $doctor->name,
            'big' => $big,
            'sub' => $sub,
            'spec' => (string) ($doctor->specialization ?? ''),
            'image_url' => self::imageUrl($doctor->image),
            'locations' => is_array($doctor->locations) ? array_values($doctor->locations) : [],
            'url' => url('/dokter/' . $doctor->slug),
        ];
    }

    public static function splitName(?string $name): array
    {
        $name = trim(preg_replace('/\s+/', ' ', (string) $name) ?? '');
        if ($name === '') {
            return ['', ''];
        }

        $parts = explode(' ', $name);
        if (count($parts) <= 2) {
            return [$name, ''];
        }

        $big = $parts[0] . ' ' . rtrim($parts[1], ',');
        $sub = trim(implode(' ', array_slice($parts, 2)));

        return [$big, $sub];
    }

    public static function badgeSpec(?string $spec): string
    {
        $spec = trim((string) $spec);

        return trim(preg_replace('/^Dokter\s+/i', '', $spec) ?? $spec);
    }

    public static function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/dokter/' . basename($path));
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

    public static function normalizeSchedules($rows): array
    {
        $out = [];
        foreach ((is_array($rows) ? $rows : []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $day = strtoupper(trim((string) ($row['day'] ?? '')));
            $time = trim((string) ($row['time'] ?? ''));
            if ($day === '' && $time === '') {
                continue;
            }
            $out[] = ['day' => $day, 'time' => $time];
        }

        return $out;
    }

    public static function normalizeTestimonials($rows): array
    {
        $out = [];
        foreach ((is_array($rows) ? $rows : []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $quote = trim((string) ($row['quote'] ?? ''));
            $name = trim((string) ($row['name'] ?? ''));
            $service = trim((string) ($row['service'] ?? ''));
            if ($quote === '' && $name === '' && $service === '') {
                continue;
            }
            $out[] = ['quote' => $quote, 'name' => $name, 'service' => $service];
        }

        return $out;
    }

    public static function normalizeRecommendations($rows): array
    {
        $out = [];
        foreach ((is_array($rows) ? $rows : []) as $row) {
            $slug = is_array($row) ? trim((string) ($row['slug'] ?? '')) : trim((string) $row);
            if ($slug !== '' && ! in_array($slug, $out, true)) {
                $out[] = $slug;
            }
        }

        return $out;
    }

    public static function normalizeFaqs($rows): array
    {
        $out = [];
        foreach ((is_array($rows) ? $rows : []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $question = trim((string) ($row['question'] ?? ''));
            $answer = trim((string) ($row['answer'] ?? ''));
            if ($question === '' && $answer === '') {
                continue;
            }
            $out[] = ['question' => $question, 'answer' => $answer];
        }

        return $out;
    }

    public function index(): View
    {
        $items = DokterItem::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.dokter.index', [
            'itemsData' => $items->map(fn (DokterItem $item) => self::presentItem($item))->values(),
        ]);
    }

    public function create(): View
    {
        $item = new DokterItem([
            'locations' => [],
            'schedules' => [],
            'testimonials' => [],
            'recommendations' => [],
            'faqs' => [],
            'sort' => ((int) DokterItem::query()->max('sort')) + 1,
            'status' => 'draft',
        ]);

        return view('admin.dokter.form', $this->formData($item, false, null));
    }

    public function edit(DokterItem $dokter): View
    {
        return view('admin.dokter.form', $this->formData($dokter, true, self::imageUrl($dokter->image)));
    }

    public function store(Request $request): RedirectResponse
    {
        $item = new DokterItem();
        $this->validated($request, false);
        $this->fill($item, $request, false);
        $item->slug = self::uniqueSlug($item->name);
        if (! $item->sort) {
            $item->sort = ((int) DokterItem::query()->max('sort')) + 1;
        }
        $item->save();
        self::reindexSorts();
        DokterHeroController::appendSlug((string) $item->slug);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', $item->status === 'published'
                ? 'Dokter tersimpan & dipublikasikan ke website utama.'
                : 'Dokter tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function update(Request $request, DokterItem $dokter): RedirectResponse
    {
        $this->validated($request, true);
        $this->fill($dokter, $request, true);
        if (! $dokter->slug) {
            $dokter->slug = self::uniqueSlug($dokter->name, $dokter->id);
        }
        $dokter->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', $dokter->status === 'published'
                ? 'Dokter diperbarui & dipublikasikan ke website utama.'
                : 'Dokter diperbarui sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function destroy(DokterItem $dokter): JsonResponse
    {
        self::deleteUploadPath($dokter->image);
        self::deleteUploadPath($dokter->hero_image);
        $slug = (string) $dokter->slug;
        $dokter->delete();

        if ($slug !== '') {
            foreach (DokterItem::query()->get() as $other) {
                $recs = self::normalizeRecommendations($other->recommendations ?? []);
                $filtered = array_values(array_filter($recs, fn ($s) => $s !== $slug));
                if (count($filtered) !== count($recs)) {
                    $other->recommendations = $filtered;
                    $other->save();
                }
            }
        }
        self::reindexSorts();
        DokterHeroController::removeSlug($slug);

        return response()->json(['ok' => true, 'message' => 'Dokter berhasil dihapus.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $position = 1;
        foreach ($data['order'] as $id) {
            DB::table('dokter_items')->where('id', (int) $id)->update(['sort' => $position++]);
        }
        self::reindexSorts();
        DokterHeroController::syncOrderFromDokter();

        return response()->json(['ok' => true, 'message' => 'Urutan dokter berhasil diperbarui.']);
    }

    public static function presentItem(DokterItem $item): array
    {
        [$big, $sub] = self::splitName($item->name);

        return [
            'id' => (int) $item->id,
            'slug' => (string) ($item->slug ?? ''),
            'name' => (string) $item->name,
            'big' => $big,
            'sub' => $sub,
            'specialization' => (string) ($item->specialization ?? ''),
            'locations' => is_array($item->locations) ? array_values($item->locations) : [],
            'image_url' => self::imageUrl($item->image),
            'status' => $item->status === 'published' ? 'published' : 'draft',
            'status_label' => $item->status === 'published' ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
            'edit_url' => route('admin.dokter.edit', $item),
            'delete_url' => route('admin.dokter.destroy', $item),
        ];
    }

    public static function catalogData(?int $ignoreId = null): array
    {
        return DokterItem::query()
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->map(function (DokterItem $item) use ($ignoreId) {
                $row = self::presentItem($item);
                unset($row['delete_url'], $row['edit_url']);
                $row['is_self'] = $ignoreId !== null && (int) $item->id === $ignoreId;

                return $row;
            })
            ->values()
            ->all();
    }

    private function formData(DokterItem $item, bool $isEdit, ?string $imageUrl): array
    {
        $scheduleRows = self::normalizeSchedules(old('schedules', is_array($item->schedules) ? $item->schedules : []));
        $testimonialRows = self::normalizeTestimonials(old('testimonials', is_array($item->testimonials) ? $item->testimonials : []));
        $faqRows = self::normalizeFaqs(old('faqs', is_array($item->faqs) ? $item->faqs : []));

        if (! $isEdit && ! old('_token')) {
            if (count($scheduleRows) === 0) {
                $scheduleRows = [['day' => '', 'time' => '']];
            }
            if (count($testimonialRows) === 0) {
                $testimonialRows = [['quote' => '', 'name' => '', 'service' => '']];
            }
            if (count($faqRows) === 0) {
                $faqRows = [['question' => '', 'answer' => '']];
            }
        }

        $catalog = self::catalogData($isEdit ? (int) $item->id : null);
        $catalogBySlug = [];
        foreach ($catalog as $row) {
            $catalogBySlug[$row['slug']] = $row;
        }

        $recSlugs = self::normalizeRecommendations(old('recommendations', is_array($item->recommendations) ? $item->recommendations : []));
        $recommendationRows = [];
        foreach ($recSlugs as $slug) {
            if ($slug === (string) $item->slug || ! isset($catalogBySlug[$slug])) {
                continue;
            }
            $recommendationRows[] = $catalogBySlug[$slug];
        }

        $serviceOptions = LayananItem::query()->orderBy('sort')->pluck('name')->all();
        foreach (self::defaultTestimonials() as $t) {
            $serviceOptions[] = $t['service'];
        }
        foreach ($testimonialRows as $t) {
            if (($t['service'] ?? '') !== '') {
                $serviceOptions[] = $t['service'];
            }
        }
        $serviceOptions = array_values(array_unique(array_filter(array_map('trim', $serviceOptions), fn ($v) => $v !== '')));

        return [
            'doctor' => $item,
            'isEdit' => $isEdit,
            'imageUrl' => $imageUrl,
            'heroImageUrl' => self::imageUrl($item->hero_image),
            'heroBgValue' => (string) old('hero_bg', $item->hero_bg ?: self::DEFAULT_HERO_BG),
            'locationsSelected' => array_values(array_intersect(self::LOCATIONS, array_map('strval', (array) old('locations', $item->locations ?? [])))),
            'scheduleRows' => $scheduleRows,
            'testimonialRows' => $testimonialRows,
            'recommendationRows' => $recommendationRows,
            'faqRows' => $faqRows,
            'doctorCatalog' => $catalog,
            'serviceOptions' => $serviceOptions,
            'sortValue' => old('sort', $item->sort ?? ((int) DokterItem::query()->max('sort') + 1)),
        ];
    }

    private function validated(Request $request, bool $isEdit): void
    {
        $imageRule = $isEdit ? 'nullable' : 'required';

        $request->validate([
            'locations' => ['required', 'array', 'min:1'],
            'locations.*' => ['string', Rule::in(self::LOCATIONS)],
            'name' => ['required', 'string', 'max:160'],
            'years' => ['nullable', 'string', 'max:60'],
            'sip' => ['nullable', 'string', 'max:80'],
            'specialization' => ['required', 'string', 'max:120'],
            'sort' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'image' => [$imageRule, 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'schedules' => ['nullable', 'array'],
            'schedules.*.day' => ['nullable', 'string', 'max:20'],
            'schedules.*.time' => ['nullable', 'string', 'max:80'],
            'testimonials' => ['nullable', 'array'],
            'testimonials.*.quote' => ['nullable', 'string', 'max:1000'],
            'testimonials.*.name' => ['nullable', 'string', 'max:120'],
            'testimonials.*.service' => ['nullable', 'string', 'max:160'],
            'recommendations' => ['nullable', 'array'],
            'recommendations.*.slug' => ['nullable', 'string', 'max:160'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:500'],
            'faqs.*.answer' => ['nullable', 'string', 'max:3000'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'locations.required' => 'Pilih minimal satu lokasi praktik dokter.',
            'locations.min' => 'Pilih minimal satu lokasi praktik dokter.',
            'locations.*.in' => 'Lokasi praktik dokter tidak valid.',
            'name.required' => 'Nama dokter wajib diisi.',
            'name.max' => 'Nama dokter maksimal 160 karakter.',
            'years.max' => 'Masa praktik maksimal 60 karakter.',
            'sip.max' => 'No SIP maksimal 80 karakter.',
            'specialization.required' => 'Spesialisasi wajib diisi.',
            'specialization.max' => 'Spesialisasi maksimal 120 karakter.',
            'sort.integer' => 'Urutan harus berupa angka.',
            'sort.min' => 'Urutan minimal 1.',
            'image.required' => 'Gambar dokter wajib diunggah.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'hero_image.mimes' => 'Gambar banner detail harus berformat JPG, PNG, atau WEBP.',
            'hero_image.max' => 'Ukuran gambar banner detail maksimal 5 MB.',
            'hero_image.uploaded' => 'Gagal mengunggah gambar banner detail. Pastikan ukuran maksimal 5 MB.',
            'schedules.*.time.max' => 'Jam praktik maksimal 80 karakter.',
            'testimonials.*.quote.max' => 'Isi testimoni maksimal 1000 karakter.',
            'testimonials.*.name.max' => 'Nama pasien maksimal 120 karakter.',
            'testimonials.*.service.max' => 'Layanan yang diambil maksimal 160 karakter.',
            'faqs.*.question.max' => 'Pertanyaan maksimal 500 karakter.',
            'faqs.*.answer.max' => 'Jawaban maksimal 3000 karakter.',
        ]);
    }

    private function fill(DokterItem $item, Request $request, bool $isEdit): void
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        if ($request->hasFile('image')) {
            $newImage = self::storeUpload($request->file('image'), 'dokter');
            self::deleteUploadPath($item->image);
            $item->image = $newImage;
        } elseif (! $isEdit) {
            $item->image = null;
        }

        // Banner hero halaman detail hanya bisa diganti (tanpa hapus dari CMS).
        if ($request->hasFile('hero_image')) {
            $newHero = self::storeUpload($request->file('hero_image'), 'dokter-hero');
            self::deleteUploadPath($item->hero_image);
            $item->hero_image = $newHero;
        }

        $item->name = trim((string) $request->input('name', ''));
        $item->years = trim((string) $request->input('years', '')) ?: null;
        $item->sip = trim((string) $request->input('sip', '')) ?: null;
        $item->specialization = trim((string) $request->input('specialization', ''));
        $item->locations = array_values(array_unique(array_intersect(self::LOCATIONS, (array) $request->input('locations', []))));

        $sort = (int) $request->input('sort', 0);
        if ($sort > 0) {
            $item->sort = $sort;
        } elseif (! $item->sort) {
            $item->sort = ((int) DokterItem::query()->max('sort')) + 1;
        }

        // Latar hero mengikuti data landing detail (tidak diedit dari CMS).
        if (! $item->hero_bg) {
            $item->hero_bg = self::DEFAULT_HERO_BG;
        }

        $item->schedules = self::normalizeSchedules($request->input('schedules', []));
        $item->testimonials = self::normalizeTestimonials($request->input('testimonials', []));
        $item->faqs = self::normalizeFaqs($request->input('faqs', []));

        $validSlugs = DokterItem::query()
            ->when($item->exists, fn ($q) => $q->where('id', '!=', $item->id))
            ->pluck('slug')
            ->filter()
            ->all();
        $selfSlug = (string) ($item->slug ?? '');
        $recs = [];
        foreach (self::normalizeRecommendations($request->input('recommendations', [])) as $slug) {
            if ($slug === $selfSlug || ! in_array($slug, $validSlugs, true) || in_array($slug, $recs, true)) {
                continue;
            }
            $recs[] = $slug;
        }
        $item->recommendations = $recs;

        $item->status = $intent === 'publish' ? 'published' : 'draft';
        $item->published_at = $intent === 'publish' ? now() : null;
    }

    private static function storeUpload($file, string $prefix): string
    {
        $dir = public_path('uploads/dokter');
        File::ensureDirectoryExists($dir);
        $name = $prefix . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return $name;
    }

    private static function deleteUploadPath(?string $path): void
    {
        $path = trim((string) $path);
        if ($path === '' || str_starts_with($path, 'images/')) {
            return;
        }
        $file = public_path('uploads/dokter/' . basename($path));
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'dokter';
        $slug = $base;
        $i = 2;
        while (DokterItem::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private static function reindexSorts(): void
    {
        $rows = DokterItem::query()->orderBy('sort')->orderBy('id')->pluck('id');
        foreach ($rows as $index => $id) {
            DB::table('dokter_items')->where('id', $id)->update(['sort' => $index + 1]);
        }
    }
}
