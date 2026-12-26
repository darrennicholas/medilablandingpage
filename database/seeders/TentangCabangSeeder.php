<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\TentangCabangController;
use App\Models\TentangCabang;
use App\Models\TentangCabangSection;
use Illuminate\Database\Seeder;

class TentangCabangSeeder extends Seeder
{
    public function run(): void
    {
        if (TentangCabangSection::query()->exists() || TentangCabang::query()->exists()) {
            return;
        }

        TentangCabangSection::query()->create([
            'title' => TentangCabangController::DEFAULTS['title'],
            'subtitle' => TentangCabangController::DEFAULTS['subtitle'],
            'status' => 'publish',
            'published_at' => now(),
        ]);

        foreach (TentangCabangController::defaultItems() as $row) {
            TentangCabang::query()->create([
                'image' => $row['image'],
                'name' => $row['name'],
                'link' => $row['link'],
                'sort' => $row['sort'],
                'status' => $row['status'],
            ]);
        }
    }
}
