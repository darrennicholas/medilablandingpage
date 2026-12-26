<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\TentangDeskripsiController;
use App\Models\TentangDeskripsi;
use Illuminate\Database\Seeder;

class TentangDeskripsiSeeder extends Seeder
{
    public function run(): void
    {
        $existing = TentangDeskripsi::query()->orderByDesc('id')->first();

        if ($existing) {
            if (! is_array($existing->stats) || count($existing->stats) === 0) {
                $existing->stats = TentangDeskripsiController::DEFAULTS['stats'];
                $existing->save();
            }
            return;
        }

        TentangDeskripsi::query()->create([
            'description' => TentangDeskripsiController::DEFAULTS['description'],
            'stats' => TentangDeskripsiController::DEFAULTS['stats'],
            'status' => 'publish',
            'published_at' => now(),
        ]);
    }
}
