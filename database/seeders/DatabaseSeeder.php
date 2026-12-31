<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
            AdminUserSeeder::class,
            DokterSectionSeeder::class,
            PaketPromoSeeder::class,
            ArtikelSectionSeeder::class,
            ArtikelHeroSeeder::class,
            ArtikelDaftarSeeder::class,
            ArtikelSorotanSeeder::class,
            TentangDeskripsiSeeder::class,
            TentangMitraSeeder::class,
            TentangVisiMisiSeeder::class,
            TentangFasilitasSeeder::class,
            TentangCabangSeeder::class,
            TentangSertifikatSeeder::class,
            LayananItemSeeder::class,
            LayananHeroSeeder::class,
            DokterItemSeeder::class,
            DokterHeroSeeder::class,
            HubungiSeeder::class,
            SeoMetaSeeder::class,
        ]);
    }
}
