<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\DokterCmsController;
use App\Models\DokterItem;
use Illuminate\Database\Seeder;

class DokterItemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        foreach (DokterCmsController::defaultItems() as $row) {
            if (DokterItem::query()->where('slug', $row['slug'])->exists()) {
                continue;
            }

            DokterItem::query()->create($row + ['published_at' => $now]);
        }
    }
}
