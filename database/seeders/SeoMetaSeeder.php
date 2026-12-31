<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\SeoCmsController;
use App\Models\SeoMeta;
use Illuminate\Database\Seeder;

class SeoMetaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SeoCmsController::PAGES as $key => $page) {
            SeoMeta::query()->firstOrCreate(
                ['page_key' => $key],
                [
                    'title' => $page['title'],
                    'description' => $page['description'],
                    'canonical' => null,
                    'is_index' => true,
                ]
            );
        }
    }
}
