<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananItem;
use App\Support\DokterCatalog;
use App\Support\LayananDetailDefaults;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LayananCmsController extends Controller
{
    public const LOCATIONS = ['Cempaka Putih', 'Lampung', 'Pekalongan'];

    public static function defaultItems(): array
    {
        $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt';
        $items = [
            ['hemodialisa', 'Hemodialisa', 'hemodialisa.webp', ['Walk-In', '1 Layanan', '3 Tenaga Medis'], 'Layanan cuci darah (hemodialisa) dengan peralatan modern dan tenaga medis berpengalaman.', ['Cempaka Putih', 'Lampung', 'Pekalongan'], '128, 172, 186'],
            ['mcu', 'Medical Check Up (MCU)', 'mcu.webp', ['On-Site', 'Walk-In', '4 Layanan', '3 Tenaga Medis'], 'Paket pemeriksaan kesehatan menyeluruh untuk individu, atlet, hingga kebutuhan perusahaan.', ['Cempaka Putih', 'Lampung', 'Pekalongan'], '72, 49, 33'],
            ['laboratorium', 'Laboratorium', 'laboratorium.webp', ['On-Site', 'Walk-In', '1 Layanan', '3 Tenaga Medis'], 'Pemeriksaan laboratorium klinik dengan hasil akurat dan cepat untuk menunjang diagnosis.', ['Cempaka Putih', 'Pekalongan'], '12, 127, 157'],
            ['homecare', 'Homecare Services', 'homecare.webp', ['On-Site', '4 Layanan', '3 Tenaga Medis'], 'Layanan perawatan di rumah oleh tenaga medis profesional untuk kenyamanan pasien.', ['Cempaka Putih', 'Lampung', 'Pekalongan'], '149, 165, 173'],
            ['corporate', 'Corporate Healthcare', 'corporate.webp', ['On-Site', 'Walk-In', '4 Layanan', '3 Tenaga Medis'], 'Solusi kesehatan karyawan dan perusahaan, mulai dari MCU hingga layanan klinik.', ['Cempaka Putih'], '25, 15, 13'],
            ['radiologi', 'Radiologi', 'radiologi.webp', ['On-Site', 'Walk-In', '4 Layanan', '3 Tenaga Medis'], 'Pemeriksaan pencitraan medis seperti Rontgen, USG, hingga CT Scan dengan teknologi terkini.', ['Cempaka Putih', 'Pekalongan'], '178, 125, 67'],
            ['vaksinasi', 'Vaksinasi', 'vaksinasi.webp', ['On-Site', 'Walk-In', '4 Vaksin', '3 Tenaga Medis'], 'Berbagai jenis vaksinasi untuk anak hingga dewasa, termasuk vaksin perjalanan.', ['Cempaka Putih', 'Lampung', 'Pekalongan'], '90, 34, 28'],
            ['farmasi', 'Farmasi', 'farmasi.webp', ['On-Site', 'Walk-In', '1 Layanan', '3 Tenaga Medis'], 'Instalasi farmasi dengan obat-obatan lengkap dan pelayanan resep yang cepat.', ['Cempaka Putih', 'Lampung', 'Pekalongan'], '153, 101, 58'],
            ['konsultasi', 'Konsultasi Dokter & Spesialis', 'konsultasi.webp', ['Walk-In', '1 Layanan', '3 Tenaga Medis'], 'Konsultasi dengan dokter umum dan spesialis untuk penanganan kesehatan yang tepat.', ['Cempaka Putih', 'Lampung', 'Pekalongan'], '74, 139, 150'],
            ['elektromedis', 'Elektromedis', 'elektromedis.webp', ['On-Site', 'Walk-In', '1 Layanan', '3 Tenaga Medis'], 'Layanan elektromedis untuk pemeriksaan fungsi jantung dan pemantauan medis lainnya.', ['Cempaka Putih'], '121, 117, 104'],
        ];

        $rows = [];
        $now = now()->format('Y-m-d H:i:s');
        foreach ($items as $i => $row) {
            [$slug, $name, $file, $tags, $desc, $locs, $tint] = $row;
            $detail = LayananDetailDefaults::forSlug($slug) ?? [];
            $doctorRows = [];
            foreach (($detail['doctors'] ?? []) as $docSlug) {
                $doctorRows[] = ['slug' => (string) $docSlug, 'status' => 'published', 'created_at' => $now, 'updated_at' => $now];
            }
            $rows[] = [
                'slug' => $slug,
                'name' => $name,
                'description' => $desc,
                'tags' => $tags,
                'locations' => $locs,
                'tint' => $tint,
                'image' => 'images/layanan/' . $file,
                'jenis_title' => $detail['jenis_title'] ?? '',
                'jenis_subtitle' => $detail['jenis_subtitle'] ?? '',
                'jenis' => $detail['jenis'] ?? [],
                'support_title' => $detail['support_title'] ?? '',
                'support_subtitle' => $detail['support_subtitle'] ?? '',
                'support' => $detail['support'] ?? ['images' => [], 'cards' => [['title' => '', 'subtitle' => ''], ['title' => '', 'subtitle' => '']]],
                'doctors' => $doctorRows,
                'faqs' => $detail['faqs'] ?? [],
                'sort' => $i + 1,
                'status' => 'published',
            ];
        }

        return $rows;
    }

    public static function defaultItemForSlug(string $slug): LayananItem
    {
        foreach (self::defaultItems() as $row) {
            if ($row['slug'] === $slug) {
                $row['published_at'] = now();

                return new LayananItem($row);
            }
        }

        return new LayananItem(['slug' => $slug, 'name' => ucfirst($slug)]);
    }

    public static function publicBySlug(string $slug): LayananItem
    {
        $item = LayananItem::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->first();

        return $item ?? self::defaultItemForSlug($slug);
    }

    public static function publicData(?array $orderSlugs = null)
    {
        $published = LayananItem::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        if ($published->count()) {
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

        return collect(self::defaultItems())->map(function (array $row) {
            $row['published_at'] = now();

            return new LayananItem($row);
        });
    }

    public function index(): View
    {
        $items = LayananItem::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.layanan.index', [
            'itemsData' => $items->map(fn (LayananItem $item) => self::presentItem($item))->values(),
        ]);
    }

    public function create(): View
    {
        $item = new LayananItem([
            'locations' => [],
            'tags' => [],
            'support' => self::normalizeSupport(null),
            'doctors' => [],
            'faqs' => [],
            'sort' => ((int) LayananItem::query()->max('sort')) + 1,
        ]);

        return view('admin.layanan.form', $this->formData($item, false, null));
    }

    public function edit(string $layanan): View|RedirectResponse
    {
        $item = $this->resolveItem($layanan);
        if (! $item) {
            return redirect()->route('admin.layanan.index')->with('error', 'Layanan tidak ditemukan.');
        }
        if ((string) $item->id !== (string) $layanan) {
            return redirect()->route('admin.layanan.edit', $item);
        }

        return view('admin.layanan.form', $this->formData($item, true, self::imageUrl($item->image)));
    }

    private function resolveItem(string $key): ?LayananItem
    {
        $item = LayananItem::query()
            ->where('id', ctype_digit($key) ? (int) $key : 0)
            ->orWhere('slug', $key)
            ->first();

        if ($item) {
            return $item;
        }

        // Fallback tautan lama: ID default pernah bergeser setelah reset berulang (mis. /63/edit).
        if (ctype_digit($key)) {
            $items = LayananItem::query()->orderBy('sort')->orderBy('id')->get()->values();
            $count = $items->count();
            if ($count > 0) {
                // Tautan lama dari grup ID 63–72 (sebelum reset pertama) tetap diarahkan ke layanan yang benar.
                if ((int) $key >= 63 && (int) $key < 63 + $count) {
                    return $items[(int) $key - 63];
                }
                $firstId = (int) $items->first()->id;
                $offset = ((((int) $key - $firstId) % $count) + $count) % $count;

                return $items[$offset];
            }
        }

        return null;
    }

    public function store(Request $request): RedirectResponse
    {
        $item = new LayananItem();
        $this->validated($request, false);
        $this->fill($item, $request, false);
        $item->slug = self::uniqueSlug($item->name);
        $item->sort = ((int) LayananItem::query()->max('sort')) + 1;
        $item->save();
        self::reindexSorts();
        LayananHeroController::appendSlug((string) $item->slug);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', $item->status === 'published'
                ? 'Layanan tersimpan & dipublikasikan ke website utama.'
                : 'Layanan tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function update(Request $request, LayananItem $layanan): RedirectResponse
    {
        $this->validated($request, true);
        $this->fill($layanan, $request, true);
        if (! $layanan->slug) {
            $layanan->slug = self::uniqueSlug($layanan->name, $layanan->id);
        }
        $layanan->save();
        self::reindexSorts();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', $layanan->status === 'published'
                ? 'Layanan diperbarui & dipublikasikan ke website utama.'
                : 'Layanan diperbarui sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function destroy(LayananItem $layanan): JsonResponse
    {
        $this->deleteItemUploads($layanan);
        $slug = (string) $layanan->slug;
        $layanan->delete();
        self::reindexSorts();
        LayananHeroController::removeSlug($slug);

        return response()->json(['ok' => true, 'message' => 'Layanan berhasil dihapus.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $position = 1;
        foreach ($data['order'] as $id) {
            DB::table('layanan_items')->where('id', (int) $id)->update(['sort' => $position++]);
        }
        self::reindexSorts();
        LayananHeroController::syncOrderFromLayanan();

        return response()->json(['ok' => true, 'message' => 'Urutan layanan berhasil diperbarui.']);
    }

    public static function presentItem(LayananItem $item): array
    {
        return [
            'id' => (int) $item->id,
            'slug' => (string) ($item->slug ?? ''),
            'name' => (string) $item->name,
            'description' => (string) ($item->description ?? ''),
            'tags' => is_array($item->tags) ? array_values($item->tags) : [],
            'locations' => is_array($item->locations) ? array_values($item->locations) : [],
            'tint' => (string) ($item->tint ?: '11, 107, 56'),
            'image' => (string) ($item->image ?? ''),
            'image_url' => self::imageUrl($item->image),
            'status' => $item->status === 'published' ? 'published' : 'draft',
            'status_label' => $item->status === 'published' ? 'Published' : 'Draft',
            'created_text' => $item->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_text' => $item->updated_at?->format('d/m/Y H:i') ?? '—',
            'edit_url' => route('admin.layanan.edit', $item),
            'delete_url' => route('admin.layanan.destroy', $item),
        ];
    }

    public static function normalizeSupport($support): array
    {
        $support = is_array($support) ? $support : [];
        $images = is_array($support['images'] ?? null) ? array_values($support['images']) : [];
        $images = array_pad(array_slice($images, 0, 3), 3, null);
        $cards = is_array($support['cards'] ?? null) ? array_values($support['cards']) : [];
        $outCards = [];
        foreach ($cards as $card) {
            if (! is_array($card)) continue;
            $outCards[] = ['title' => (string) ($card['title'] ?? ''), 'subtitle' => (string) ($card['subtitle'] ?? '')];
        }
        while (count($outCards) < 2) {
            $outCards[] = ['title' => '', 'subtitle' => ''];
        }

        return ['images' => $images, 'cards' => $outCards];
    }

    public static function normalizeJenis($jenis): array
    {
        $out = [];
        foreach ((is_array($jenis) ? $jenis : []) as $row) {
            if (! is_array($row)) continue;
            $out[] = [
                'image' => (string) ($row['image'] ?? ''),
                'name' => (string) ($row['name'] ?? ''),
                'description' => (string) ($row['description'] ?? ''),
            ];
        }

        return $out;
    }

    public static function normalizeDoctors($doctors): array
    {
        $out = [];
        foreach ((is_array($doctors) ? $doctors : []) as $row) {
            if (! is_array($row) || empty($row['slug'])) continue;
            $out[] = [
                'slug' => (string) $row['slug'],
                'status' => (($row['status'] ?? 'published') === 'draft') ? 'draft' : 'published',
                'created_at' => (string) ($row['created_at'] ?? ''),
                'updated_at' => (string) ($row['updated_at'] ?? ''),
            ];
        }

        return $out;
    }

    public static function normalizeFaqs($faqs): array
    {
        $out = [];
        foreach ((is_array($faqs) ? $faqs : []) as $row) {
            if (! is_array($row)) continue;
            $q = trim((string) ($row['question'] ?? ''));
            $a = trim((string) ($row['answer'] ?? ''));
            if ($q === '' && $a === '') continue;
            $out[] = ['question' => $q, 'answer' => $a];
        }

        return $out;
    }

    private function formData(LayananItem $item, bool $isEdit, ?string $imageUrl): array
    {
        $doctorRows = [];
        $catalog = DokterCatalog::bySlug();
        foreach (self::normalizeDoctors($item->doctors) as $row) {
            $entry = $catalog[$row['slug']] ?? null;
            $doctorRows[] = [
                'slug' => $row['slug'],
                'name' => $entry ? ($entry['full'] . ' — ' . $entry['spec']) : $row['slug'],
                'status' => $row['status'],
                'created_at' => $row['created_at'] ?: now()->format('d/m/Y H:i'),
                'updated_at' => $row['updated_at'] ?: now()->format('d/m/Y H:i'),
            ];
        }

        return [
            'layanan' => $item,
            'isEdit' => $isEdit,
            'imageUrl' => $imageUrl,
            'locationsSelected' => is_array(old('locations', $item->locations ?? [])) ? old('locations', $item->locations ?? []) : [],
            'tagsValue' => is_array($item->tags) ? implode(', ', $item->tags) : (string) ($item->tags ?? ''),
            'jenisRows' => self::normalizeJenis(old('jenis', is_array($item->jenis) ? $item->jenis : [])),
            'support' => self::normalizeSupport(old('support', is_array($item->support) ? $item->support : null)),
            'doctorRows' => $doctorRows,
            'doctorCatalog' => $catalog,
            'faqRows' => self::normalizeFaqs(old('faqs', is_array($item->faqs) ? $item->faqs : [])),
            'titleJenisValue' => \App\Http\Controllers\Admin\TentangMitraController::cleanHtml((string) old('jenis_title', $item->jenis_title ?? '')),
            'titleSupportValue' => \App\Http\Controllers\Admin\TentangMitraController::cleanHtml((string) old('support_title', $item->support_title ?? '')),
        ];
    }

    private function validated(Request $request, bool $isEdit): void
    {
        $imageRule = $isEdit ? 'nullable' : 'required';

        $request->validate([
            'locations' => ['required', 'array', 'min:1'],
            'locations.*' => ['string', Rule::in(self::LOCATIONS)],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1200'],
            'tags' => ['nullable', 'string', 'max:255'],
            'image' => [$imageRule, 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'jenis_title' => ['nullable', 'string', 'max:5000'],
            'jenis_subtitle' => ['nullable', 'string', 'max:1000'],
            'jenis' => ['nullable', 'array'],
            'jenis.*.name' => ['nullable', 'string', 'max:160'],
            'jenis.*.description' => ['nullable', 'string', 'max:1000'],
            'jenis.*.image' => ['nullable', 'string', 'max:255'],
            'jenis_images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'support_title' => ['nullable', 'string', 'max:5000'],
            'support_subtitle' => ['nullable', 'string', 'max:1000'],
            'support' => ['nullable', 'array'],
            'support.images' => ['nullable', 'array'],
            'support.images.*' => ['nullable', 'string', 'max:255'],
            'support_image_files.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'support.cards' => ['nullable', 'array'],
            'support.cards.*.title' => ['nullable', 'string', 'max:200'],
            'support.cards.*.subtitle' => ['nullable', 'string', 'max:500'],
            'doctors' => ['nullable', 'array'],
            'doctors.*.slug' => ['nullable', 'string', 'max:80'],
            'doctors.*.created_at' => ['nullable', 'string', 'max:60'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:500'],
            'faqs.*.answer' => ['nullable', 'string', 'max:3000'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'locations.required' => 'Pilih minimal satu lokasi layanan.',
            'locations.min' => 'Pilih minimal satu lokasi layanan.',
            'locations.*.in' => 'Lokasi layanan tidak valid.',
            'name.required' => 'Nama layanan wajib diisi.',
            'name.max' => 'Nama layanan maksimal 160 karakter.',
            'description.max' => 'Deskripsi maksimal 1200 karakter.',
            'tags.max' => 'Tag layanan maksimal 255 karakter.',
            'image.required' => 'Gambar hero banner wajib diunggah.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran maksimal 5 MB.',
            'jenis_title.max' => 'Judul jenis layanan maksimal 5000 karakter.',
            'jenis_subtitle.max' => 'Subjudul jenis layanan maksimal 1000 karakter.',
            'jenis.*.name.max' => 'Nama jenis layanan maksimal 160 karakter.',
            'jenis.*.description.max' => 'Deskripsi jenis layanan maksimal 1000 karakter.',
            'jenis_images.*.mimes' => 'Gambar jenis layanan harus berformat JPG, PNG, atau WEBP.',
            'jenis_images.*.max' => 'Ukuran gambar jenis layanan maksimal 5 MB.',
            'support_title.max' => 'Judul informasi pendukung maksimal 5000 karakter.',
            'support_subtitle.max' => 'Subjudul informasi pendukung maksimal 1000 karakter.',
            'support_image_files.*.mimes' => 'Gambar informasi pendukung harus berformat JPG, PNG, atau WEBP.',
            'support_image_files.*.max' => 'Ukuran gambar informasi pendukung maksimal 5 MB.',
            'support.cards.*.title.max' => 'Judul kartu maksimal 200 karakter.',
            'support.cards.*.subtitle.max' => 'Subjudul kartu maksimal 500 karakter.',
            'faqs.*.question.max' => 'Pertanyaan maksimal 500 karakter.',
            'faqs.*.answer.max' => 'Jawaban maksimal 3000 karakter.',
        ]);
    }

    private function fill(LayananItem $item, Request $request, bool $isEdit): void
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        if ($request->hasFile('image')) {
            $newImage = self::storeUpload($request->file('image'), 'layanan');
            self::deleteUploadPath($item->image);
            $item->image = $newImage;
        } elseif (! $isEdit) {
            $item->image = null;
        }

        $item->name = trim((string) $request->input('name', ''));
        $item->description = trim((string) $request->input('description', '')) ?: null;
        $rawTags = trim((string) $request->input('tags', ''));
        $item->tags = $rawTags === '' ? [] : array_values(array_unique(array_filter(array_map('trim', explode(',', $rawTags)), fn ($t) => $t !== '')));
        $item->locations = array_values(array_unique(array_intersect(self::LOCATIONS, (array) $request->input('locations', []))));
        if (! $item->tint) {
            $item->tint = '11, 107, 56';
        }

        $item->jenis_title = \App\Http\Controllers\Admin\TentangMitraController::cleanHtml((string) $request->input('jenis_title', ''));
        $item->jenis_subtitle = trim((string) $request->input('jenis_subtitle', ''));

        $jenisInput = is_array($request->input('jenis', [])) ? $request->input('jenis', []) : [];
        $jenisRows = [];
        foreach ($jenisInput as $i => $row) {
            if (! is_array($row)) continue;
            $existing = trim((string) ($row['image'] ?? ''));
            if ($request->hasFile("jenis_images.$i")) {
                $newPath = self::storeUpload($request->file("jenis_images.$i"), 'layanan-jenis');
                self::deleteUploadPath($existing);
                $existing = $newPath;
            }
            $name = trim((string) ($row['name'] ?? ''));
            $desc = trim((string) ($row['description'] ?? ''));
            if ($name === '' && $desc === '' && $existing === '') continue;
            $jenisRows[] = ['image' => $existing, 'name' => $name, 'description' => $desc];
        }
        $item->jenis = $jenisRows;

        $item->support_title = \App\Http\Controllers\Admin\TentangMitraController::cleanHtml((string) $request->input('support_title', ''));
        $item->support_subtitle = trim((string) $request->input('support_subtitle', ''));

        $supportInput = is_array($request->input('support', [])) ? $request->input('support', []) : [];
        $supportImagesIn = is_array($supportInput['images'] ?? null) ? $supportInput['images'] : [];
        $supportImages = [];
        for ($i = 0; $i < 3; $i++) {
            $existing = trim((string) ($supportImagesIn[$i] ?? ''));
            if ($request->hasFile("support_image_files.$i")) {
                $newPath = self::storeUpload($request->file("support_image_files.$i"), 'layanan-info');
                self::deleteUploadPath($existing);
                $existing = $newPath;
            }
            $supportImages[$i] = $existing !== '' ? $existing : null;
        }
        $cardsIn = is_array($supportInput['cards'] ?? null) ? $supportInput['cards'] : [];
        $cards = [];
        foreach ($cardsIn as $card) {
            if (! is_array($card)) continue;
            $cards[] = ['title' => trim((string) ($card['title'] ?? '')), 'subtitle' => trim((string) ($card['subtitle'] ?? ''))];
        }
        while (count($cards) < 2) {
            $cards[] = ['title' => '', 'subtitle' => ''];
        }
        $item->support = ['images' => $supportImages, 'cards' => array_values($cards)];

        $catalog = DokterCatalog::bySlug();
        $existingDoctors = [];
        foreach (self::normalizeDoctors($item->doctors) as $row) {
            $existingDoctors[$row['slug']] = $row;
        }
        $doctorsIn = is_array($request->input('doctors', [])) ? $request->input('doctors', []) : [];
        $doctors = [];
        $seen = [];
        foreach ($doctorsIn as $row) {
            $slug = trim((string) (is_array($row) ? ($row['slug'] ?? '') : ''));
            if ($slug === '' || ! isset($catalog[$slug]) || isset($seen[$slug])) continue;
            $seen[$slug] = true;
            $created = $existingDoctors[$slug]['created_at'] ?? '';
            if ($created === '') $created = now()->format('d/m/Y H:i');
            $doctors[] = [
                'slug' => $slug,
                'status' => 'published',
                'created_at' => (string) (is_array($row) && ! empty($row['created_at']) ? $row['created_at'] : $created),
                'updated_at' => now()->format('d/m/Y H:i'),
            ];
        }
        $item->doctors = $doctors;

        $faqsIn = is_array($request->input('faqs', [])) ? $request->input('faqs', []) : [];
        $faqs = [];
        foreach ($faqsIn as $row) {
            if (! is_array($row)) continue;
            $q = trim((string) ($row['question'] ?? ''));
            $a = trim((string) ($row['answer'] ?? ''));
            if ($q === '' && $a === '') continue;
            $faqs[] = ['question' => $q, 'answer' => $a];
        }
        $item->faqs = $faqs;

        $item->status = $intent === 'publish' ? 'published' : 'draft';
        $item->published_at = $intent === 'publish' ? now() : null;
    }

    private function deleteItemUploads(LayananItem $item): void
    {
        self::deleteUploadPath($item->image);
        foreach (self::normalizeJenis($item->jenis) as $row) {
            self::deleteUploadPath($row['image']);
        }
        foreach (self::normalizeSupport($item->support)['images'] as $path) {
            self::deleteUploadPath($path);
        }
    }

    private static function storeUpload($file, string $prefix): string
    {
        $dir = public_path('uploads/layanan');
        File::ensureDirectoryExists($dir);
        $name = $prefix . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return $name;
    }

    private static function deleteUploadPath(?string $path): void
    {
        $path = trim((string) $path);
        if ($path === '' || str_starts_with($path, 'images/')) return;
        $file = public_path('uploads/layanan/' . basename($path));
        if (is_file($file)) @unlink($file);
    }

    private static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'layanan';
        $slug = $base;
        $i = 2;
        while (LayananItem::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private static function reindexSorts(): void
    {
        $rows = LayananItem::query()->orderBy('sort')->orderBy('id')->pluck('id');
        foreach ($rows as $index => $id) {
            DB::table('layanan_items')->where('id', $id)->update(['sort' => $index + 1]);
        }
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

    public static function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') return null;

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/layanan/' . basename($path));
    }
}
