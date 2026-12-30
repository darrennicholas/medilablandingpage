<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ArtikelDaftarController;
use App\Http\Controllers\Admin\ArtikelSorotanController;
use App\Models\ArtikelItem;
use App\Models\ArtikelListSection;
use App\Support\ArtikelCatalog;
use Illuminate\Database\Seeder;

class ArtikelDaftarSeeder extends Seeder
{
    public function run(): void
    {
        if (! ArtikelListSection::query()->exists()) {
            ArtikelListSection::query()->create(ArtikelDaftarController::defaults() + [
                'status' => 'publish',
                'published_at' => now(),
            ]);
        }

        if (ArtikelItem::query()->exists()) {
            return;
        }

        $detailDefaults = ArtikelSorotanController::defaults();
        foreach (ArtikelCatalog::defaults() as $i => $art) {
            ArtikelItem::query()->create([
                'slug' => $art['slug'],
                'category' => $art['category'],
                'title' => $art['title'],
                'date' => $art['date'],
                'image' => $art['image'],
                'featured_image' => $art['featured_image'] ?? $art['image'],
                'alt' => $art['alt'],
                'featured_alt' => $art['featured_alt'] ?? $art['alt'],
                'detail_category' => $detailDefaults['detail_category'],
                'detail_body' => $detailDefaults['detail_body'],
                'detail_image' => $detailDefaults['detail_image'],
                'status' => 'published',
                'sort' => $i + 1,
            ]);
        }
    }
}
