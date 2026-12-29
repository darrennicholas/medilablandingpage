<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\LayananCmsController;
use App\Models\LayananItem;
use Illuminate\Database\Seeder;

class LayananItemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        foreach (LayananCmsController::defaultItems() as $row) {
            $existing = LayananItem::query()->where('slug', $row['slug'])->first();
            if (! $existing) {
                LayananItem::query()->create($row + ['published_at' => $now]);
                continue;
            }

            // Lengkapi data default section detail (jenis, informasi pendukung, dokter, FAQ) untuk data lama yang masih kosong.
            $updates = [];
            foreach (['jenis_title', 'jenis_subtitle', 'support_title', 'support_subtitle'] as $field) {
                if (trim((string) $existing->{$field}) === '' && trim((string) $row[$field]) !== '') {
                    $updates[$field] = $row[$field];
                }
            }
            if (empty($existing->jenis) && ! empty($row['jenis'])) {
                $updates['jenis'] = $row['jenis'];
            } elseif (is_array($existing->jenis) && count($existing->jenis)) {
                $jenis = $existing->jenis;
                $changed = false;
                foreach ($jenis as &$j) {
                    if (is_array($j) && preg_match('#^images/(?:[a-z0-9_-]+/)*xray\.webp$#i', (string) ($j['image'] ?? ''))) {
                        $j['image'] = 'images/xray-open.webp';
                        $changed = true;
                    }
                }
                unset($j);
                if ($changed) {
                    $updates['jenis'] = $jenis;
                }
            }
            $support = is_array($existing->support) ? $existing->support : [];
            $supportImages = array_filter(is_array($support['images'] ?? null) ? $support['images'] : []);
            $supportCards = array_filter(is_array($support['cards'] ?? null) ? $support['cards'] : [], fn ($c) => is_array($c) && (trim((string) ($c['title'] ?? '')) !== '' || trim((string) ($c['subtitle'] ?? '')) !== ''));
            if (empty($supportImages) && empty($supportCards) && ! empty($row['support'])) {
                $updates['support'] = $row['support'];
            }
            if (empty($existing->doctors) && ! empty($row['doctors'])) {
                $updates['doctors'] = $row['doctors'];
            }
            if (empty($existing->faqs) && ! empty($row['faqs'])) {
                $updates['faqs'] = $row['faqs'];
            }
            if ($updates) {
                $existing->fill($updates)->save();
            }
        }
    }
}
