<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HubungiContactSection;
use App\Models\HubungiHeroSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HubungiCmsController extends Controller
{
    public const WA_SCHEDULE = 'https://wa.me/6288817789981?text=Halo%20Medilab%2C%20saya%20ingin%20membuat%20janji%20konsultasi';

    public const HERO_DEFAULTS = [
        'image' => 'images/cta-bg-clean.webp',
        'title' => 'Peduli kesehatan Anda',
        'phone' => '+62 888 1778 9981',
        'subtitle' => 'atau Buat Janji Konsultasi',
        'button_label' => 'Atur Jadwal Konsultasi',
        'button_url' => self::WA_SCHEDULE,
    ];

    public const SOCIAL_KEYS = ['instagram', 'youtube', 'tiktok', 'facebook'];

    public static function contactDefaults(): array
    {
        return [
            'heading' => 'Mari diskusikan<br><span class="g">kebutuhan</span> layanan<br><span class="g">kesehatan</span> Anda<br>bersama <span class="g">tim Medilab.</span>',
            'description' => 'Mari diskusikan kebutuhan layanan kesehatan Anda bersama tim Medilab. Kami terbuka untuk berbagi peluang kolaborasi dan kemitraan.',
            'clinics' => [
                [
                    'name' => 'Klinik Utama Medialys Cempaka',
                    'address' => '504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530',
                    'hours' => "Senin - Jum'at: 08.00 - 16.00 WIB\nSabtu: 08.00 - 18.00 WIB\nMinggu & Hari Libur Nasional: Tutup",
                ],
                [
                    'name' => 'Klinik Utama Medialys Lampung',
                    'address' => '504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530',
                    'hours' => "Senin - Jum'at: 08.00 - 16.00 WIB\nSabtu: 08.00 - 18.00 WIB\nMinggu & Hari Libur Nasional: Tutup",
                ],
            ],
            'emails' => ['sales1@medilab.co.id', 'salesmanager@medilab.co.id'],
            'phones' => [
                ['label' => '(021) 4249 758, 4205 680', 'url' => 'tel:0214249758'],
                ['label' => '(+62) 811 1052 9402', 'url' => 'https://wa.me/6281110529402'],
            ],
            'socials' => [
                'instagram' => 'https://instagram.com',
                'youtube' => 'https://youtube.com',
                'tiktok' => 'https://tiktok.com',
                'facebook' => 'https://facebook.com',
            ],
        ];
    }

    public static function defaultHero(): HubungiHeroSection
    {
        return new HubungiHeroSection(self::HERO_DEFAULTS + [
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }

    public static function defaultContact(): HubungiContactSection
    {
        return new HubungiContactSection(self::contactDefaults() + [
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }

    public static function latestHero(): ?HubungiHeroSection
    {
        return HubungiHeroSection::query()->orderByDesc('id')->first();
    }

    public static function latestContact(): ?HubungiContactSection
    {
        return HubungiContactSection::query()->orderByDesc('id')->first();
    }

    public static function publicHero(): HubungiHeroSection
    {
        $section = HubungiHeroSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        return $section ?? self::defaultHero();
    }

    public static function publicContact(): HubungiContactSection
    {
        $section = HubungiContactSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        return $section ?? self::defaultContact();
    }

    public static function isCustomImage(?string $path): bool
    {
        $path = trim((string) $path);

        return $path !== '' && ! str_starts_with($path, 'images/');
    }

    public static function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('uploads/hubungi/' . basename($path));
    }

    public static function normalizeClinics($rows): array
    {
        $out = [];
        foreach ((is_array($rows) ? $rows : []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $name = trim((string) ($row['name'] ?? ''));
            $address = trim((string) ($row['address'] ?? ''));
            $hours = trim((string) ($row['hours'] ?? ''));
            if ($name === '' && $address === '' && $hours === '') {
                continue;
            }
            $out[] = ['name' => $name, 'address' => $address, 'hours' => $hours];
        }

        return $out;
    }

    public static function parseEmails($value): array
    {
        if (is_array($value)) {
            $lines = $value;
        } else {
            $lines = preg_split('/\r\n|\r|\n/', (string) $value) ?: [];
        }
        $out = [];
        foreach ($lines as $line) {
            $line = trim((string) $line);
            if ($line !== '' && ! in_array($line, $out, true)) {
                $out[] = $line;
            }
        }

        return $out;
    }

    public static function normalizePhones($rows): array
    {
        $out = [];
        foreach ((is_array($rows) ? $rows : []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $label = trim((string) ($row['label'] ?? ''));
            $url = trim((string) ($row['url'] ?? ''));
            if ($label === '' && $url === '') {
                continue;
            }
            $out[] = ['label' => $label, 'url' => self::safeUrl($url)];
        }

        return $out;
    }

    public static function normalizeSocials($value): array
    {
        $value = is_array($value) ? $value : [];
        $out = [];
        foreach (self::SOCIAL_KEYS as $key) {
            $url = trim((string) ($value[$key] ?? ''));
            $out[$key] = $url === '' ? '' : self::safeUrl($url);
        }

        return $out;
    }

    public static function safeUrl(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (preg_match('/^(?:javascript|data|vbscript):/i', $url)) {
            return '';
        }
        if (preg_match('/^(?:https?:\/\/|tel:|mailto:|\/|#)/i', $url)) {
            return $url;
        }

        return 'https://' . ltrim($url, '/');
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

    /** Teks satu baris untuk banner: buang tag & entitas dari data lama. */
    public static function plain(?string $value): string
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }

    public function editHero(): View
    {
        $section = self::latestHero() ?? self::defaultHero();

        $imagePath = $section->image ?: self::HERO_DEFAULTS['image'];

        return view('admin.hubungi.hero', [
            'section' => $section,
            'imageUrl' => self::imageUrl($imagePath),
            'isCustomBg' => self::isCustomImage($imagePath),
            'titleVal' => self::plain((string) old('title', $section->title ?? self::HERO_DEFAULTS['title'])),
            'phoneVal' => self::plain((string) old('phone', $section->phone ?? self::HERO_DEFAULTS['phone'])),
            'subtitleVal' => self::plain((string) old('subtitle', $section->subtitle ?? self::HERO_DEFAULTS['subtitle'])),
            'buttonLabelVal' => self::plain((string) old('button_label', $section->button_label ?? self::HERO_DEFAULTS['button_label'])),
            'buttonUrlVal' => (string) old('button_url', $section->button_url ?? self::HERO_DEFAULTS['button_url']),
        ]);
    }

    public function saveHero(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:60'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'button_label' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:500'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'image.mimes' => 'Gambar banner harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar banner maksimal 5 MB.',
            'image.uploaded' => 'Gagal mengunggah gambar banner. Pastikan ukuran maksimal 5 MB.',
            'title.max' => 'Judul banner maksimal 120 karakter.',
            'phone.max' => 'Nomor telepon maksimal 60 karakter.',
            'subtitle.max' => 'Subjudul maksimal 200 karakter.',
            'button_label.max' => 'Label tombol maksimal 80 karakter.',
            'button_url.max' => 'Link tombol maksimal 500 karakter.',
        ]);

        $section = self::latestHero() ?? new HubungiHeroSection(['image' => self::HERO_DEFAULTS['image']]);

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/hubungi');
            File::ensureDirectoryExists($dir);
            $file = $request->file('image');
            $name = 'hubungi-banner-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $old = $section->image;
            if ($old && ! str_starts_with($old, 'images/') && is_file($dir . DIRECTORY_SEPARATOR . basename($old))) {
                @unlink($dir . DIRECTORY_SEPARATOR . basename($old));
            }
            $section->image = $name;
        }
        if (! $section->image) {
            $section->image = self::HERO_DEFAULTS['image'];
        }

        $section->title = self::plain((string) $request->input('title'));
        if ($section->title === '') {
            $section->title = self::HERO_DEFAULTS['title'];
        }
        $section->phone = self::plain((string) $request->input('phone'));
        $section->subtitle = self::plain((string) $request->input('subtitle'));
        $section->button_label = self::plain((string) $request->input('button_label'));
        $buttonUrl = self::safeUrl((string) $request->input('button_url'));
        $section->button_url = $buttonUrl !== '' ? $buttonUrl : self::HERO_DEFAULTS['button_url'];
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.hubungi.hero')
            ->with('success', $intent === 'publish'
                ? 'Hero Banner tersimpan & dipublikasikan ke website utama.'
                : 'Hero Banner tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function editContact(): View
    {
        $section = self::latestContact() ?? self::defaultContact();
        $defaults = self::contactDefaults();

        return view('admin.hubungi.kontak', [
            'section' => $section,
            'headingValue' => self::cleanHtml((string) old('heading', $section->heading ?? $defaults['heading'])),
            'descriptionVal' => (string) old('description', $section->description ?? $defaults['description']),
            'clinicRows' => self::normalizeClinics(old('clinics', is_array($section->clinics) ? $section->clinics : $defaults['clinics'])),
            'phoneRows' => self::normalizePhones(old('phones', is_array($section->phones) ? $section->phones : $defaults['phones'])),
            'emailsText' => (string) old('emails', implode("\n", is_array($section->emails) ? $section->emails : $defaults['emails'])),
            'socialsValue' => self::normalizeSocials(old('socials', is_array($section->socials) ? $section->socials : $defaults['socials'])),
        ]);
    }

    public function saveContact(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'heading' => ['nullable', 'string', 'max:5000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'clinics' => ['nullable', 'array'],
            'clinics.*.name' => ['nullable', 'string', 'max:160'],
            'clinics.*.address' => ['nullable', 'string', 'max:500'],
            'clinics.*.hours' => ['nullable', 'string', 'max:300'],
            'emails' => ['nullable', 'string', 'max:1000'],
            'phones' => ['nullable', 'array'],
            'phones.*.label' => ['nullable', 'string', 'max:120'],
            'phones.*.url' => ['nullable', 'string', 'max:255'],
            'socials' => ['nullable', 'array'],
            'socials.*' => ['nullable', 'string', 'max:255'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'heading.max' => 'Judul maksimal 5000 karakter.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'clinics.*.name.max' => 'Nama klinik maksimal 160 karakter.',
            'clinics.*.address.max' => 'Alamat maksimal 500 karakter.',
            'clinics.*.hours.max' => 'Jam operasional maksimal 300 karakter.',
            'emails.max' => 'Daftar email maksimal 1000 karakter.',
            'phones.*.label.max' => 'Label kontak maksimal 120 karakter.',
            'phones.*.url.max' => 'Link kontak maksimal 255 karakter.',
            'socials.*.max' => 'Link social media maksimal 255 karakter.',
        ]);

        $section = self::latestContact() ?? new HubungiContactSection();

        $section->heading = self::cleanHtml((string) $request->input('heading', ''));
        $section->description = trim((string) $request->input('description', ''));
        $section->clinics = self::normalizeClinics($request->input('clinics', []));
        $section->emails = self::parseEmails($request->input('emails', ''));
        $section->phones = self::normalizePhones($request->input('phones', []));
        $section->socials = self::normalizeSocials($request->input('socials', []));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.hubungi.kontak')
            ->with('success', $intent === 'publish'
                ? 'Informasi Kontak tersimpan & dipublikasikan ke website utama.'
                : 'Informasi Kontak tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }
}
