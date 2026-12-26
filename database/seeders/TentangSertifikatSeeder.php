<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\TentangSertifikatController;
use App\Models\TentangSertifikat;
use App\Models\TentangSertifikatSection;
use Illuminate\Database\Seeder;

class TentangSertifikatSeeder extends Seeder
{
    public function run(): void
    {
        if (TentangSertifikatSection::query()->exists() || TentangSertifikat::query()->exists()) {
            return;
        }

        TentangSertifikatSection::query()->create([
            'title' => TentangSertifikatController::DEFAULTS['title'],
            'subtitle' => TentangSertifikatController::DEFAULTS['subtitle'],
            'status' => 'publish',
            'published_at' => now(),
        ]);

        foreach (TentangSertifikatController::defaultItems() as $row) {
            TentangSertifikat::query()->create([
                'image' => $row['image'],
                'name' => $row['name'],
                'sort' => $row['sort'],
                'status' => $row['status'],
            ]);
        }
    }
}
