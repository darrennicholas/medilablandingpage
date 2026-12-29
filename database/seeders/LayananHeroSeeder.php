<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\LayananHeroController;
use App\Models\LayananHeroSection;
use Illuminate\Database\Seeder;

class LayananHeroSeeder extends Seeder
{
    public function run(): void
    {
        if (LayananHeroSection::query()->exists()) {
            return;
        }

        LayananHeroSection::query()->create([
            'image' => LayananHeroController::DEFAULTS['image'],
            'title' => LayananHeroController::DEFAULTS['title'],
            'subtitle' => LayananHeroController::DEFAULTS['subtitle'],
            'items' => LayananHeroController::defaultSlugs(),
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }
}
