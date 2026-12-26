<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\PaketPromoController;
use App\Models\Promo;
use App\Models\PromoSection;
use Illuminate\Database\Seeder;

class PaketPromoSeeder extends Seeder
{
    public function run(): void
    {
        if (! PromoSection::query()->exists()) {
            PromoSection::query()->create([
                'title' => PaketPromoController::DEFAULTS['title'],
                'subtitle' => PaketPromoController::DEFAULTS['subtitle'],
                'status' => 'publish',
                'published_at' => now(),
            ]);
        }

        if (Promo::query()->exists()) {
            return;
        }

        $now = now();
        foreach (PaketPromoController::defaultPromos() as $row) {
            Promo::query()->create($row + [
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
