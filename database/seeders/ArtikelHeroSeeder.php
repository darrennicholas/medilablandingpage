<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ArtikelHeroController;
use App\Models\ArtikelHeroSection;
use Illuminate\Database\Seeder;

class ArtikelHeroSeeder extends Seeder
{
    public function run(): void
    {
        if (ArtikelHeroSection::query()->exists()) {
            return;
        }

        ArtikelHeroSection::query()->create([
            'title' => ArtikelHeroController::DEFAULTS['title'],
            'subtitle' => ArtikelHeroController::DEFAULTS['subtitle'],
            'email_placeholder' => ArtikelHeroController::DEFAULTS['email_placeholder'],
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }
}
