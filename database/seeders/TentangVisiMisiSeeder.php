<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\TentangVisiMisiController;
use App\Models\TentangVisiMisi;
use Illuminate\Database\Seeder;

class TentangVisiMisiSeeder extends Seeder
{
    public function run(): void
    {
        if (TentangVisiMisi::query()->exists()) {
            return;
        }

        TentangVisiMisi::query()->create([
            'image_1' => TentangVisiMisiController::DEFAULTS['image_1'],
            'image_2' => TentangVisiMisiController::DEFAULTS['image_2'],
            'image_3' => TentangVisiMisiController::DEFAULTS['image_3'],
            'visi' => TentangVisiMisiController::DEFAULTS['visi'],
            'misi' => TentangVisiMisiController::DEFAULTS['misi'],
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }
}
