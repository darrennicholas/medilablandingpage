<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\TentangFasilitasController;
use App\Models\TentangFasilitas;
use App\Models\TentangFasilitasSection;
use Illuminate\Database\Seeder;

class TentangFasilitasSeeder extends Seeder
{
    public function run(): void
    {
        if (TentangFasilitasSection::query()->exists() || TentangFasilitas::query()->exists()) {
            return;
        }

        TentangFasilitasSection::query()->create([
            'label' => TentangFasilitasController::DEFAULTS['label'],
            'title' => TentangFasilitasController::DEFAULTS['title'],
            'description' => TentangFasilitasController::DEFAULTS['description'],
            'status' => 'publish',
            'published_at' => now(),
        ]);

        foreach (TentangFasilitasController::defaultItems() as $row) {
            TentangFasilitas::query()->create($row);
        }
    }
}
