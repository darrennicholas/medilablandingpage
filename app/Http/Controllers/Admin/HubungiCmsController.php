<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HubungiContactSection;
use App\Models\HubungiHeroSection;
use App\Models\HubungiQuestionSection;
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

    public const QUESTION_DEFAULTS = [
        'heading' => 'Mari Terhubung<br>dengan Medilab',
        'subtitle' => "Sampaikan pertanyaan, kebutuhan, atau peluang kerja sama\nAnda melalui formulir berikut. Kami akan segera\nmenghubungi Anda.",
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
                    'detail' => "504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530\nSenin - Jum'at: 08.00 - 16.00 WIB\nSabtu: 08.00 - 18.00 WIB\nMinggu & Hari Libur Nasional: Tutup",
                ],
                [
                    'name' => 'Klinik Utama Medialys Lampung',
                    'detail' => "504D, Jl. Letjen Suprapto No.504C, Cemp. Putih Bar., Kec. Johar Baru, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10530\nSenin - Jum'at: 08.00 - 16.00 WIB\nSabtu: 08.00 - 18.00 WIB\nMinggu & Hari Libur Nasional: Tutup",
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

    public static function defaultQuestion(): HubungiQuestionSection
    {
        return new HubungiQuestionSection(self::QUESTION_DEFAULTS + [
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

    public static function latestQuestion(): ?HubungiQuestionSection
    {
        return HubungiQuestionSection::query()->orderByDesc('id')->first();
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

    public static function publicQuestion(): HubungiQuestionSection
    {
        $section = HubungiQuestionSection::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first();

        return $section ?? self::defaultQuestion();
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

    public static function socialLogoUrl(?string $path): ?string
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
            $detail = trim((string) ($row['detail'] ?? ''));
            if ($detail === '') {
                $legacy = array_filter([
                    trim((string) ($row['address'] ?? '')),
                    trim((string) ($row['hours'] ?? '')),
                ], fn ($line) => $line !== '');
                $detail = implode("\n", $legacy);
            }
            $detail = trim(str_replace(["\r\n", "\r"], "\n", $detail));
            if ($name === '' && $detail === '') {
                continue;
            }
            $out[] = ['name' => $name, 'detail' => $detail];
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

    /** Turunkan link dari nomor: nomor seluler/WA -> wa.me, nomor lain -> tel:. */
    public static function phoneUrlFromLabel(string $label): string
    {
        $label = trim($label);
        if ($label === '') {
            return '';
        }
        $first = trim((string) (preg_split('/[,;\/]/', $label)[0] ?? $label));
        $compact = preg_replace('/[\s\-().]+/', '', $first) ?? '';
        $digits = preg_replace('/\D+/', '', $first) ?? '';
        if ($digits === '') {
            return '';
        }
        if (preg_match('/^(?:\+?62|0)8/', $compact)) {
            if (str_starts_with($digits, '0')) {
                $digits = '62' . substr($digits, 1);
            }

            return 'https://wa.me/' . $digits;
        }

        return 'tel:' . $digits;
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
            $resolved = $url !== '' ? self::safeUrl($url) : self::phoneUrlFromLabel($label);
            $out[] = ['label' => $label, 'url' => $resolved];
        }

        return $out;
    }

    public static function socialRowsFromMap($socials, $logos = []): array
    {
        $socials = self::normalizeSocials($socials);
        $logos = is_array($logos) ? $logos : [];
        $rows = [];
        foreach (self::SOCIAL_KEYS as $key) {
            if ($socials[$key] !== '') {
                $rows[] = [
                    'platform' => $key,
                    'url' => $socials[$key],
                    'logo' => trim((string) ($logos[$key] ?? '')),
                ];
            }
        }

        return $rows;
    }

    public static function socialsFromRows($rows): array
    {
        $map = array_fill_keys(self::SOCIAL_KEYS, '');
        foreach ((is_array($rows) ? $rows : []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $platform = trim((string) ($row['platform'] ?? ''));
            $url = trim((string) ($row['url'] ?? ''));
            if ($platform === '' || $url === '' || ! in_array($platform, self::SOCIAL_KEYS, true)) {
                continue;
            }
            $map[$platform] = self::safeUrl($url);
        }

        return self::normalizeSocials($map);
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

    public function editQuestion(): View
    {
        $section = self::latestQuestion() ?? self::defaultQuestion();
        $defaults = self::QUESTION_DEFAULTS;

        return view('admin.hubungi.pertanyaan', [
            'section' => $section,
            'headingValue' => self::cleanHtml((string) old('heading', $section->heading ?? $defaults['heading'])),
            'subtitleVal' => (string) old('subtitle', $section->subtitle ?? $defaults['subtitle']),
        ]);
    }

    public function saveQuestion(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'heading' => ['nullable', 'string', 'max:5000'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'intent' => ['nullable', 'in:draft,publish'],
        ], [
            'heading.max' => 'Judul maksimal 5000 karakter.',
            'subtitle.max' => 'Subjudul maksimal 1000 karakter.',
        ]);

        $section = self::latestQuestion() ?? new HubungiQuestionSection();
        $section->heading = self::cleanHtml((string) $request->input('heading', ''));
        $section->subtitle = trim(str_replace(["\r\n", "\r"], "\n", (string) $request->input('subtitle', '')));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.hubungi.question')
            ->with('success', $intent === 'publish'
                ? 'Kirim Pertanyaan tersimpan & dipublikasikan ke website utama.'
                : 'Kirim Pertanyaan tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
    }

    public function editContact(): View
    {
        $section = self::latestContact() ?? self::defaultContact();
        $defaults = self::contactDefaults();

        $clinics = self::normalizeClinics(old('clinics', is_array($section->clinics) ? $section->clinics : $defaults['clinics']));
        $phones = self::normalizePhones(old('phones', is_array($section->phones) ? $section->phones : $defaults['phones']));
        $emails = self::parseEmails(old('emails', is_array($section->emails) ? $section->emails : $defaults['emails']));
        $socialsValue = self::normalizeSocials(old('socials', is_array($section->socials) ? $section->socials : $defaults['socials']));
        $socialLogos = is_array($section->social_logos) ? $section->social_logos : [];
        $oldSocialRows = old('socials_rows');
        if (is_array($oldSocialRows)) {
            $socialRows = [];
            foreach ($oldSocialRows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $platform = trim((string) ($row['platform'] ?? ''));
                if (! in_array($platform, self::SOCIAL_KEYS, true)) {
                    continue;
                }
                $socialRows[] = [
                    'platform' => $platform,
                    'url' => trim((string) ($row['url'] ?? '')),
                    'logo' => trim((string) ($socialLogos[$platform] ?? '')),
                ];
            }
        } else {
            $socialRows = self::socialRowsFromMap($socialsValue, $socialLogos);
            if (count($socialRows) === 0) {
                $socialRows = self::socialRowsFromMap($defaults['socials'], []);
            }
        }
        $socialLogoUrls = [];
        foreach ($socialLogos as $platform => $logoFile) {
            $url = self::socialLogoUrl((string) $logoFile);
            if ($url) {
                $socialLogoUrls[$platform] = $url;
            }
        }

        return view('admin.hubungi.kontak', [
            'section' => $section,
            'headingValue' => self::cleanHtml((string) old('heading', $section->heading ?? $defaults['heading'])),
            'descriptionVal' => (string) old('description', $section->description ?? $defaults['description']),
            'clinicRows' => $clinics,
            'phoneRows' => $phones,
            'emailRows' => $emails,
            'socialsValue' => $socialsValue,
            'socialLogos' => $socialLogoUrls,
            'socialRows' => $socialRows,
        ]);
    }

    public function saveContact(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';
        $emailsInput = $request->input('emails');

        $rules = [
            'heading' => ['nullable', 'string', 'max:5000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'clinics' => ['nullable', 'array'],
            'clinics.*.name' => ['nullable', 'string', 'max:160'],
            'clinics.*.detail' => ['nullable', 'string', 'max:1000'],
            'clinics.*.address' => ['nullable', 'string', 'max:500'],
            'clinics.*.hours' => ['nullable', 'string', 'max:300'],
            'emails' => is_array($emailsInput) ? ['nullable', 'array'] : ['nullable', 'string', 'max:2000'],
            'phones' => ['nullable', 'array'],
            'phones.*.label' => ['nullable', 'string', 'max:120'],
            'phones.*.url' => ['nullable', 'string', 'max:255'],
            'socials' => ['nullable', 'array'],
            'socials.*' => ['nullable', 'string', 'max:255'],
            'socials_rows' => ['nullable', 'array'],
            'socials_rows.*.platform' => ['nullable', 'string', 'max:30'],
            'socials_rows.*.url' => ['nullable', 'string', 'max:255'],
            'socials_rows.*.keep_logo' => ['nullable', 'string', 'max:1'],
            'social_logos' => ['nullable', 'array'],
            'social_logos.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'intent' => ['nullable', 'in:draft,publish'],
        ];
        if (is_array($emailsInput)) {
            $rules['emails.*'] = ['nullable', 'string', 'max:190'];
        }

        $request->validate($rules, [
            'heading.max' => 'Judul maksimal 5000 karakter.',
            'description.max' => 'Subjudul maksimal 1000 karakter.',
            'clinics.*.name.max' => 'Nama lokasi maksimal 160 karakter.',
            'clinics.*.detail.max' => 'Keterangan lokasi maksimal 1000 karakter.',
            'emails.max' => 'Daftar email maksimal 2000 karakter.',
            'emails.*.max' => 'Alamat email maksimal 190 karakter.',
            'phones.*.label.max' => 'Nomor telepon maksimal 120 karakter.',
            'phones.*.url.max' => 'Link kontak maksimal 255 karakter.',
            'socials.*.max' => 'Link social media maksimal 255 karakter.',
            'socials_rows.*.url.max' => 'Link social media maksimal 255 karakter.',
            'social_logos.*.mimes' => 'Logo social media harus berformat JPG, PNG, atau WEBP.',
            'social_logos.*.max' => 'Ukuran logo social media maksimal 5 MB.',
            'social_logos.*.uploaded' => 'Gagal mengunggah logo social media. Pastikan ukuran maksimal 5 MB.',
        ]);

        $section = self::latestContact() ?? new HubungiContactSection();

        $section->heading = self::cleanHtml((string) $request->input('heading', ''));
        $section->description = trim((string) $request->input('description', ''));
        $section->clinics = self::normalizeClinics($request->input('clinics', []));
        $section->emails = self::parseEmails($request->input('emails', ''));
        $section->phones = self::normalizePhones($request->input('phones', []));

        $oldLogos = is_array($section->social_logos) ? $section->social_logos : [];
        if ($request->has('socials_rows')) {
            $socialMap = array_fill_keys(self::SOCIAL_KEYS, '');
            $newLogos = [];
            $rows = $request->input('socials_rows', []);
            foreach ((is_array($rows) ? $rows : []) as $i => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $platform = trim((string) ($row['platform'] ?? ''));
                $url = trim((string) ($row['url'] ?? ''));
                if ($platform === '' || $url === '' || ! in_array($platform, self::SOCIAL_KEYS, true)) {
                    continue;
                }
                $socialMap[$platform] = self::safeUrl($url);
                $keepLogo = (string) ($row['keep_logo'] ?? '1') !== '0';
                $file = $request->file('social_logos.' . $i);
                if ($file) {
                    $dir = public_path('uploads/hubungi');
                    File::ensureDirectoryExists($dir);
                    $name = 'hubungi-social-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($file->getClientOriginalExtension());
                    $file->move($dir, $name);
                    $newLogos[$platform] = $name;
                } elseif ($keepLogo && ! empty($oldLogos[$platform])) {
                    $newLogos[$platform] = (string) $oldLogos[$platform];
                }
            }
            $section->socials = self::normalizeSocials($socialMap);
            $section->social_logos = $newLogos;
        } else {
            $section->socials = self::normalizeSocials($request->input('socials', []));
            $section->social_logos = [];
            $newLogos = [];
        }

        $dir = public_path('uploads/hubungi');
        foreach ($oldLogos as $logoFile) {
            $logoFile = (string) $logoFile;
            if ($logoFile === '' || str_starts_with($logoFile, 'images/') || in_array($logoFile, array_values($newLogos), true)) {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . basename($logoFile);
            if (is_file($path)) {
                @unlink($path);
            }
        }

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
