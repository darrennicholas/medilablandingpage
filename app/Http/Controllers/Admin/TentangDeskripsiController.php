<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentangDeskripsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TentangDeskripsiController extends Controller
{
    public const DEFAULTS = [
        'description' => 'Kamu menyediakan pelayanan <span class="g">medis dasar</span>, pelayanan<br><span class="g">spesialistik, pemeriksaan penunjang, dan instalasi farmasi</span><br>bagi pasien individu serta kebutuhan pemeriksaan<br>kesehatan perusahaan.',
        'stats' => [
            ['value' => '40+', 'label' => 'tahun melayani klien'],
            ['value' => '40+', 'label' => 'klien aktif mempercayai kami'],
            ['value' => '40+', 'label' => 'kepuasan karyawan'],
        ],
    ];

    public static function normalizeStats($stats): array
    {
        $stats = is_array($stats) ? $stats : [];
        $defaults = self::DEFAULTS['stats'];
        $out = [];

        for ($i = 0; $i < 3; $i++) {
            $hasRow = array_key_exists($i, $stats) && is_array($stats[$i]);
            $row = $hasRow ? $stats[$i] : [];
            $out[] = [
                'value' => $hasRow ? trim((string) ($row['value'] ?? '')) : $defaults[$i]['value'],
                'label' => $hasRow ? trim((string) ($row['label'] ?? '')) : $defaults[$i]['label'],
            ];
        }

        return $out;
    }

    public static function resolvedStats(?array $stats): array
    {
        if (! is_array($stats) || count($stats) === 0) {
            return self::DEFAULTS['stats'];
        }

        return self::normalizeStats($stats);
    }

    public static function statParts(string $value): array
    {
        $value = trim($value);
        if (preg_match('/^(\d+)(\D*)$/', $value, $m)) {
            return ['number' => $m[1], 'suffix' => trim($m[2]), 'plain' => $value];
        }

        return ['number' => null, 'suffix' => '', 'plain' => $value];
    }

    public static function defaultSection(): TentangDeskripsi
    {
        return new TentangDeskripsi([
            'description' => self::DEFAULTS['description'],
            'stats' => self::DEFAULTS['stats'],
            'status' => 'publish',
        ]);
    }

    public static function publishedSection(): TentangDeskripsi
    {
        return TentangDeskripsi::query()
            ->where('status', 'publish')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->first() ?? self::defaultSection();
    }

    public function edit(): View
    {
        $section = TentangDeskripsi::query()->orderByDesc('id')->first() ?? self::defaultSection();
        $descriptionValue = self::cleanHtml((string) old('description', $section->description ?? self::DEFAULTS['description']));
        $statsVal = self::resolvedStats(old('stats', is_array($section->stats) ? $section->stats : null));

        return view('admin.tentang-deskripsi', [
            'section' => $section,
            'descriptionValue' => $descriptionValue,
            'statsVal' => $statsVal,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $intent = $request->input('intent') === 'publish' ? 'publish' : 'draft';

        $request->validate([
            'description' => ['nullable', 'string', 'max:20000'],
            'stats' => ['nullable', 'array'],
            'stats.*.value' => ['nullable', 'string', 'max:40'],
            'stats.*.label' => ['nullable', 'string', 'max:160'],
        ], [
            'description.max' => 'Deskripsi maksimal 20.000 karakter.',
            'stats.array' => 'Format statistik tidak valid.',
            'stats.*.value.max' => 'Nilai statistik maksimal 40 karakter.',
            'stats.*.label.max' => 'Keterangan statistik maksimal 160 karakter.',
        ]);

        $section = TentangDeskripsi::query()->orderByDesc('id')->first() ?? new TentangDeskripsi();
        $section->description = self::cleanHtml((string) $request->input('description', ''));
        $section->stats = self::normalizeStats($request->input('stats', []));
        $section->status = $intent;
        $section->published_at = $intent === 'publish' ? now() : null;
        $section->save();

        return redirect()
            ->route('admin.tentang.deskripsi')
            ->with('success', $intent === 'publish'
                ? 'Deskripsi Singkat tersimpan & dipublikasikan ke website utama.'
                : 'Deskripsi Singkat tersimpan sebagai draft di admin panel. Perubahan belum ditampilkan di landing page.');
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
