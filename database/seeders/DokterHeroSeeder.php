<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\DokterHeroController;
use App\Models\DokterHeroSection;
use Illuminate\Database\Seeder;

class DokterHeroSeeder extends Seeder
{
    public function run(): void
    {
        if (DokterHeroSection::query()->exists()) {
            foreach (DokterHeroSection::query()->get() as $section) {
                if ($section->items === null) {
                    $section->items = DokterHeroController::defaultSlugs();
                    $section->save();
                }
            }

            return;
        }

        DokterHeroSection::query()->create([
            'image' => DokterHeroController::DEFAULTS['image'],
            'title' => DokterHeroController::DEFAULTS['title'],
            'subtitle' => DokterHeroController::DEFAULTS['subtitle'],
            'items' => DokterHeroController::defaultSlugs(),
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }
}
