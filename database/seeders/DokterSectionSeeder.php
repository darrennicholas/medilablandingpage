<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\DokterKamiController;
use App\Models\DokterSection;
use Illuminate\Database\Seeder;

class DokterSectionSeeder extends Seeder
{
    public function run(): void
    {
        if (DokterSection::query()->exists()) {
            return;
        }

        $now = now();

        DokterSection::query()->create([
            'title' => DokterKamiController::DEFAULTS['title'],
            'subtitle' => DokterKamiController::DEFAULTS['subtitle'],
            'items' => DokterKamiController::defaultItems(),
            'status' => 'publish',
            'published_at' => $now,
        ]);
    }
}
