<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\TentangMitraController;
use App\Models\TentangMitra;
use App\Models\TentangMitraSection;
use Illuminate\Database\Seeder;

class TentangMitraSeeder extends Seeder
{
    public function run(): void
    {
        if (! TentangMitraSection::query()->exists()) {
            TentangMitraSection::query()->create([
                'title' => TentangMitraController::DEFAULTS['title'],
                'subtitle' => TentangMitraController::DEFAULTS['subtitle'],
                'status' => 'publish',
                'published_at' => now(),
            ]);
        }

        if (TentangMitra::query()->exists()) {
            return;
        }

        foreach (TentangMitraController::defaultItems() as $row) {
            TentangMitra::query()->create($row);
        }
    }
}
