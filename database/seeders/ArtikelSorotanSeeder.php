<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ArtikelSorotanController;
use App\Models\ArtikelSorotanSection;
use Illuminate\Database\Seeder;

class ArtikelSorotanSeeder extends Seeder
{
    public function run(): void
    {
        if (ArtikelSorotanSection::query()->exists()) {
            return;
        }

        ArtikelSorotanSection::query()->create(ArtikelSorotanController::defaults() + [
            'items' => ArtikelSorotanController::defaultItems(),
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }
}
