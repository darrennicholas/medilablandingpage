<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtikelItem;
use App\Models\ArtikelListSection;
use App\Support\ArtikelCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArtikelDaftarController extends Controller
{
    public static function defaults(): array
    {
        return [
            'title' => 'Jelajahi Berita & Artikel Kami',
            'subtitle' => 'Dari berbagai informasi hingga kabar terbaru, temukan bacaan yang sesuai dengan minat Anda.',
        ];
    }

    public static function defaultSection(): ArtikelListSection
    {
        return new ArtikelListSection(self::defaults() + [
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }

    public static function latestSection(): ?ArtikelListSection
    {
        return ArtikelListSection::query()->orderByDesc('id')->first();
    }

    public static function publicSection(): ArtikelListSection
    {
        $section = ArtikelListSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        return $section ?? self::defaultSection();
    }

    public static function todayLabel(): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $now = now();

        return $now->day . ' ' . $months[(int) $now->month] . ' ' . $now->year;
    }

    public static function imageUrl(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            $path = ArtikelSorotanController::defaults()['detail_image'];
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/artikel/' . basename($path));
    }

    public static function ensureMasterItems(): void
    {
        try {
            if (ArtikelItem::query()->exists()) {
                return;
            }
        } catch (\Throwable $e) {
            return;
        }

        $detailDefaults = ArtikelSorotanController::defaults();
        foreach (ArtikelCatalog::defaults() as $i => $art) {
            ArtikelItem::query()->create([
                'slug' => $art['slug'],
                'category' => $art['category'],
                'title' => $art['title'],
                'date' => $art['date'],
                'image' => $art['image'],
                'featured_image' => $art['featured_image'] ?? $art['image'],
                'alt' => $art['alt'],
                'featured_alt' => $art['featured_alt'] ?? $art['alt'],
                'detail_category' => $detailDefaults['detail_category'],
                'detail_body' => $detailDefaults['detail_body'],
                'detail_image' => $detailDefaults['detail_image'],
                'status' => 'published',
                'sort' => $i + 1,
            ]);
        }
    }

    public static function publicDetail(?string $slug = null): array
    {
        $detailDefaults = ArtikelSorotanController::defaults();
        $item = null;

        try {
            if ($slug !== null && $slug !== '') {
                $item = ArtikelItem::query()->where('slug', $slug)->where('status', 'published')->first();
            }
            if (! $item) {
                $item = ArtikelItem::query()->where('status', 'published')->orderBy('sort')->orderBy('id')->first();
            }
        } catch (\Throwable $e) {
            $item = null;
        }

        if ($item) {
            $title = trim((string) $item->title);
            $category = trim((string) ($item->detail_category ?? ''));
            $date = trim((string) ($item->date ?? ''));
            $body = trim((string) ($item->detail_body ?? ''));

            return [
                'slug' => (string) $item->slug,
                'title' => $title !== '' ? $title : $detailDefaults['detail_title'],
                'category' => $category !== '' ? $category : $detailDefaults['detail_category'],
                'date' => $date !== '' ? $date : $detailDefaults['detail_date'],
                'body' => $body !== '' ? $body : $detailDefaults['detail_body'],
                'image_url' => self::imageUrl($item->detail_image ?: $detailDefaults['detail_image']),
            ];
        }

        $defaults = ArtikelCatalog::defaults();
        $chosen = $defaults[0];
        foreach ($defaults as $art) {
            if ($slug !== null && $art['slug'] === $slug) {
                $chosen = $art;
                break;
            }
        }

        return [
            'slug' => (string) ($slug ?: $chosen['slug']),
            'title' => trim((string) $chosen['title']),
            'category' => $detailDefaults['detail_category'],
            'date' => $chosen['date'] ?: $detailDefaults['detail_date'],
            'body' => $detailDefaults['detail_body'],
            'image_url' => self::imageUrl($detailDefaults['detail_image']),
        ];
    }

    public static function relatedItems(?string $currentSlug = null): array
    {
        $all = ArtikelCatalog::all();
        $others = array_values(array_filter($all, fn ($art) => $art['slug'] !== $currentSlug));
        if (count($others) === 0) {
            $others = $all;
        }

        $resolved = [];
        foreach (array_slice($others, 0, 3) as $art) {
            $resolved[] = [
                'slug' => $art['slug'],
                'title' => $art['title'],
                'date' => $art['date'],
                'image_url' => asset($art['image']),
                'alt' => $art['alt'],
                'url' => url('/artikel/' . $art['slug']),
            ];
        }

        return $resolved;
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'artikel';
        }
        $base = substr($base, 0, 140);
        $slug = $base;
        $n = 2;
        while (ArtikelItem::query()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $n;
            $n++;
        }

        return $slug;
    }

    public function edit(): View
    {
        self::ensureMasterItems();

        $section = self::latestSection() ?? self::defaultSection();
        $defaults = self::defaults();
        $detailDefaults = ArtikelSorotanController::defaults();
        $items = ArtikelItem::query()->orderBy('sort')->orderBy('id')->get();

        $articlesData = [];
        foreach ($items as $it) {
            $published = $it->status === 'published';
            $articlesData[] = [
                'key' => 'id:' . $it->id,
                'id' => $it->id,
                'slug' => (string) $it->slug,
                'category' => $it->category ?: 'Artikel',
                'title' => (string) $it->title,
                'date' => (string) ($it->date ?? ''),
                'status' => $published ? 'published' : 'draft',
                'status_label' => $published ? 'Published' : 'Draft',
                'edit_url' => route('admin.artikel.daftar.edit', $it),
                'detail_category' => $it->detail_category ?: $detailDefaults['detail_category'],
                'detail_body' => $it->detail_body ?: $detailDefaults['detail_body'],
                'detail_image' => (string) ($it->detail_image ?? ''),
                'detail_image_url' => self::imageUrl($it->detail_image ?: null),
                'image_url' => self::imageUrl($it->image ?: 'images/artikel/artikel-1.webp'),
                'featured_image_url' => self::imageUrl($it->featured_image ?: ($it->image ?: 'images/artikel/artikel-1.webp')),
                'created_text' => $it->created_at?->format('d/m/Y H:i') ?? '—',
                'updated_text' => $it->updated_at?->format('d/m/Y H:i') ?? '—',
            ];
        }

        return view('admin.artikel.daftar', [
            'section' => $section,
            'items' => $items,
            'articlesData' => $articlesData,
            'titleValue' => self::cleanHtml((string) old('title', $section->title ?? $defaults['title'])),
            'subtitleVal' => (string) old('subtitle', $section->subtitle ?? $defaults['subtitle']),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'title' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'array'],
            'items.*.id' => ['nullable', 'integer'],
            'items.*.key' => ['nullable', 'string', 'max:80'],
            'items.*.category' => ['nullable', 'string', 'max:40'],
            'items.*.title' => ['nullable', 'string', 'max:300'],
            'items.*.status' => ['nullable', 'string', 'max:20'],
            'details_json' => ['nullable', 'string'],
            'detail_target' => ['nullable', 'string', 'max:80'],
            'detail_category' => ['nullable', 'string', 'max:120'],
            'detail_title' => ['nullable', 'string', 'max:500'],
            'detail_date' => ['nullable', 'string', 'max:60'],
            'detail_body' => ['nullable', 'string', 'max:100000'],
            'detail_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'detail_images' => ['nullable', 'array'],
            'detail_images.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
            'items.array' => 'Format daftar artikel dan berita tidak valid.',
            'items.*.title.max' => 'Judul artikel atau berita maksimal 300 karakter.',
            'detail_category.max' => 'Kategori maksimal 120 karakter.',
            'detail_title.max' => 'Judul artikel maksimal 500 karakter.',
            'detail_date.max' => 'Tanggal maksimal 60 karakter.',
            'detail_body.max' => 'Isi artikel maksimal 100000 karakter.',
            'detail_image.mimes' => 'Gambar hero harus berformat JPG, PNG, atau WEBP.',
            'detail_image.max' => 'Ukuran gambar hero maksimal 5 MB.',
            'detail_image.uploaded' => 'Gagal mengunggah gambar hero. Pastikan ukuran maksimal 5 MB.',
            'detail_images.*.mimes' => 'Gambar hero harus berformat JPG, PNG, atau WEBP.',
            'detail_images.*.max' => 'Ukuran gambar hero maksimal 5 MB.',
            'detail_images.*.uploaded' => 'Gagal mengunggah gambar hero. Pastikan ukuran maksimal 5 MB.',
        ]);

        $section = self::latestSection() ?? new ArtikelListSection();
        $detailDefaults = ArtikelSorotanController::defaults();

        $itemRows = $request->input('items', []);
        $itemRows = is_array($itemRows) ? array_values($itemRows) : [];
        $keyMap = [];
        $keptIds = [];
        $order = 0;

        if ($request->boolean('items_present')) {
            foreach ($itemRows as $idx => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $order++;
                $id = (int) ($row['id'] ?? 0);
                $key = trim((string) ($row['key'] ?? ''));
                if ($key === '') {
                    $key = $id > 0 ? 'id:' . $id : 'new:' . $idx;
                }
                $rowTitle = trim((string) ($row['title'] ?? ''));
                $category = ($row['category'] ?? 'Artikel') === 'Berita' ? 'Berita' : 'Artikel';
                $item = $id > 0 ? ArtikelItem::query()->find($id) : null;

                if ($item) {
                    if ($rowTitle !== '') {
                        $item->title = $rowTitle;
                    }
                    $item->category = $category;
                    $item->status = ($row['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
                    $item->sort = $order;
                    $item->save();
                } else {
                    if ($rowTitle === '') {
                        $rowTitle = 'Artikel Baru';
                    }
                    $item = ArtikelItem::query()->create([
                        'slug' => self::uniqueSlug($rowTitle),
                        'category' => $category,
                        'title' => $rowTitle,
                        'date' => self::todayLabel(),
                        'image' => 'images/artikel/artikel-1.webp',
                        'featured_image' => 'images/artikel/artikel-1.webp',
                        'alt' => $rowTitle,
                        'featured_alt' => $rowTitle,
                        'detail_category' => $detailDefaults['detail_category'],
                        'detail_body' => $detailDefaults['detail_body'],
                        'detail_image' => $detailDefaults['detail_image'],
                        'status' => 'published',
                        'sort' => $order,
                    ]);
                }

                $keptIds[] = $item->id;
                $keyMap[$key] = $item;
            }

            $removed = ArtikelItem::query()->whereNotIn('id', $keptIds ?: [0])->get();
            foreach ($removed as $del) {
                $old = (string) $del->detail_image;
                if ($old !== '' && ! str_starts_with($old, 'images/') && is_file(public_path('uploads/artikel/' . basename($old)))) {
                    @unlink(public_path('uploads/artikel/' . basename($old)));
                }
                $del->delete();
            }
        }

        // Detail konten per artikel (dikirim sebagai JSON dari tab Detail Halaman).
        $details = [];
        $rawDetails = $request->input('details_json');
        if (is_string($rawDetails) && trim($rawDetails) !== '') {
            $decoded = json_decode($rawDetails, true);
            if (is_array($decoded)) {
                $details = $decoded;
            }
        }
        if (count($details) === 0 && $request->filled('detail_target')) {
            $target = (string) $request->input('detail_target');
            $details[$target] = [
                'detail_category' => (string) $request->input('detail_category', ''),
                'title' => (string) $request->input('detail_title', ''),
                'date' => (string) $request->input('detail_date', ''),
                'detail_body' => (string) $request->input('detail_body', ''),
            ];
        }

        foreach ($details as $key => $info) {
            if (! is_array($info)) {
                continue;
            }
            $item = $keyMap[(string) $key] ?? null;
            if (! $item && str_starts_with((string) $key, 'id:')) {
                $item = ArtikelItem::query()->find((int) substr((string) $key, 3));
            }
            if (! $item) {
                continue;
            }
            $item->detail_category = mb_substr(trim((string) ($info['detail_category'] ?? '')), 0, 120);
            $t = trim(str_replace(["\r\n", "\r"], "\n", (string) ($info['title'] ?? '')));
            if ($t !== '') {
                $item->title = mb_substr($t, 0, 500);
            }
            $d = trim((string) ($info['date'] ?? ''));
            if ($d !== '') {
                $item->date = mb_substr($d, 0, 60);
            }
            $body = trim(str_replace(["\r\n", "\r"], "\n", (string) ($info['detail_body'] ?? '')));
            $item->detail_body = mb_substr($body, 0, 100000);
            $item->save();
        }

        // Upload gambar hero per artikel.
        $images = $request->file('detail_images', []);
        $images = is_array($images) ? $images : [];
        if ($request->hasFile('detail_image') && $request->filled('detail_target')) {
            $images[(string) $request->input('detail_target')] = $request->file('detail_image');
        }
        foreach ($images as $key => $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }
            $item = $keyMap[(string) $key] ?? null;
            if (! $item && str_starts_with((string) $key, 'id:')) {
                $item = ArtikelItem::query()->find((int) substr((string) $key, 3));
            }
            if (! $item) {
                continue;
            }
            $dir = public_path('uploads/artikel');
            File::ensureDirectoryExists($dir);
            $name = 'artikel-hero-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $old = (string) $item->detail_image;
            if ($old !== '' && ! str_starts_with($old, 'images/') && is_file($dir . DIRECTORY_SEPARATOR . basename($old))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($old));
            }
            $item->detail_image = $name;
            $item->save();
        }

        $title = self::cleanHtml((string) $request->input('title', ''));
        if (trim(strip_tags($title)) === '') {
            $title = self::defaults()['title'];
        }
        $section->title = $title;
        $section->subtitle = trim((string) $request->input('subtitle', ''));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.artikel.daftar')
            ->with('success', $intent === 'publish'
                ? 'Daftar Artikel dan Berita tersimpan & dipublikasikan ke website utama.'
                : 'Daftar Artikel dan Berita tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    private static function storeImage($file, string $prefix): string
    {
        $dir = public_path('uploads/artikel');
        File::ensureDirectoryExists($dir);
        $name = $prefix . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return $name;
    }

    private static function deleteCustomImage(?string $path): void
    {
        $path = trim((string) $path);
        if ($path === '' || str_starts_with($path, 'images/')) {
            return;
        }
        $file = public_path('uploads/artikel/' . basename($path));
        if (is_file($file)) {
            @unlink($file);
        }
    }

    public function editItem(ArtikelItem $artikel): View
    {
        $detailDefaults = ArtikelSorotanController::defaults();
        $related = array_values(array_filter(ArtikelCatalog::all(), fn ($a) => $a['slug'] !== $artikel->slug));
        $relatedData = array_map(fn ($a) => [
            'title' => $a['title'],
            'date' => $a['date'],
            'image_url' => asset($a['image']),
        ], array_slice($related, 0, 3));

        return view('admin.artikel.edit', [
            'artikel' => $artikel,
            'categoryVal' => (string) old('category', $artikel->category ?: 'Artikel'),
            'titleVal' => (string) old('title', $artikel->title ?? ''),
            'dateVal' => (string) old('date', $artikel->date ?? ''),
            'detailCategoryVal' => (string) old('detail_category', $artikel->detail_category ?: $detailDefaults['detail_category']),
            'detailBodyVal' => (string) old('detail_body', $artikel->detail_body ?: $detailDefaults['detail_body']),
            'imageUrl' => self::imageUrl($artikel->image ?: 'images/artikel/artikel-1.webp'),
            'featuredImageUrl' => self::imageUrl($artikel->featured_image ?: ($artikel->image ?: 'images/artikel/artikel-1.webp')),
            'detailImageUrl' => self::imageUrl($artikel->detail_image ?: null),
            'relatedData' => $relatedData,
            'statusVal' => $artikel->status === 'published' ? 'published' : 'draft',
        ]);
    }

    public function updateItem(Request $request, ArtikelItem $artikel): RedirectResponse
    {
        $intent = $request->input('intent') === 'draft' ? 'draft' : 'publish';

        $request->validate([
            'category' => ['nullable', 'string', 'max:40'],
            'title' => ['nullable', 'string', 'max:500'],
            'date' => ['nullable', 'string', 'max:60'],
            'detail_category' => ['nullable', 'string', 'max:120'],
            'detail_body' => ['nullable', 'string', 'max:100000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'featured_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'detail_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'title.max' => 'Judul artikel maksimal 500 karakter.',
            'date.max' => 'Tanggal maksimal 60 karakter.',
            'detail_category.max' => 'Kategori maksimal 120 karakter.',
            'detail_body.max' => 'Isi artikel maksimal 100000 karakter.',
            'image.mimes' => 'Gambar kartu harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar kartu maksimal 5 MB.',
            'featured_image.mimes' => 'Gambar sorotan harus berformat JPG, PNG, atau WEBP.',
            'featured_image.max' => 'Ukuran gambar sorotan maksimal 5 MB.',
            'detail_image.mimes' => 'Gambar hero harus berformat JPG, PNG, atau WEBP.',
            'detail_image.max' => 'Ukuran gambar hero maksimal 5 MB.',
        ]);

        $oldPaths = [$artikel->image, $artikel->featured_image, $artikel->detail_image];

        $title = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('title', '')));
        if ($title === '') {
            $title = $artikel->title ?: 'Artikel Baru';
        }
        $date = trim((string) $request->input('date', ''));
        if ($date === '') {
            $date = $artikel->date ?: self::todayLabel();
        }

        if ($request->hasFile('image')) {
            $name = self::storeImage($request->file('image'), 'artikel-kartu');
            $artikel->image = 'uploads/artikel/' . $name;
            if (! $request->hasFile('featured_image')) {
                $artikel->featured_image = $artikel->image;
            }
        }
        if ($request->hasFile('featured_image')) {
            $name = self::storeImage($request->file('featured_image'), 'artikel-sorotan');
            $artikel->featured_image = 'uploads/artikel/' . $name;
        }
        if ($request->hasFile('detail_image')) {
            $name = self::storeImage($request->file('detail_image'), 'artikel-hero');
            $artikel->detail_image = $name;
        }

        $artikel->category = $request->input('category') === 'Berita' ? 'Berita' : 'Artikel';
        $artikel->title = mb_substr($title, 0, 500);
        $artikel->date = mb_substr($date, 0, 60);
        $artikel->alt = $artikel->title;
        $artikel->featured_alt = $artikel->title;
        $artikel->detail_category = mb_substr(trim((string) $request->input('detail_category', '')), 0, 120);
        $artikel->detail_body = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('detail_body', '')));
        if (! $artikel->image) {
            $artikel->image = 'images/artikel/artikel-1.webp';
        }
        if (! $artikel->featured_image) {
            $artikel->featured_image = $artikel->image;
        }
        if (! $artikel->detail_image) {
            $artikel->detail_image = ArtikelSorotanController::defaults()['detail_image'];
        }
        $artikel->status = $intent === 'publish' ? 'published' : 'draft';
        $artikel->save();

        $newPaths = [$artikel->image, $artikel->featured_image, $artikel->detail_image];
        foreach (array_unique(array_filter($oldPaths)) as $oldPath) {
            if (! in_array($oldPath, $newPaths, true)) {
                self::deleteCustomImage($oldPath);
            }
        }

        return redirect()
            ->route('admin.artikel.daftar.edit', $artikel)
            ->with('success', $intent === 'publish'
                ? 'Artikel dan Berita tersimpan & dipublikasikan ke website utama.'
                : 'Artikel dan Berita tersimpan sebagai draft di admin panel.');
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
