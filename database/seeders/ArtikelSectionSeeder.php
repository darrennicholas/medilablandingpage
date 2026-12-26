<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ArtikelBeritaController;
use App\Models\ArtikelSection;
use Illuminate\Database\Seeder;

class ArtikelSectionSeeder extends Seeder
{
    public function run(): void
    {
        if (ArtikelSection::query()->exists()) {
            return;
        }

        ArtikelSection::query()->create([
            'title' => ArtikelBeritaController::DEFAULTS['title'],
            'subtitle' => ArtikelBeritaController::DEFAULTS['subtitle'],
            'items' => ArtikelBeritaController::defaultItems(),
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }
}
