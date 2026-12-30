<?php

namespace Tests\Feature;

use App\Models\ArtikelItem;
use App\Models\ArtikelSorotanSection;
use App\Models\User;
use Database\Seeders\ArtikelDaftarSeeder;
use Database\Seeders\ArtikelSorotanSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ArtikelSorotanCmsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ArtikelDaftarSeeder::class, ArtikelSorotanSeeder::class]);
    }

    public function test_halaman_artikel_dan_detail_menampilkan_sorotan_default(): void
    {
        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Sedang Jadi <span class="g">Sorotan</span>', false)
            ->assertSee('Temukan artikel dan informasi pilihan dari Medilab yang sayang untuk dilewatkan.')
            ->assertSee('Beasiswa Perawat 2026')
            ->assertSee('RSJPD Oputa Yi Koo')
            ->assertSee('JNHC 2026');

        $this->get('/artikel/beasiswa-perawat-2026')
            ->assertOk()
            ->assertSee('Berita / Kolaborasi')
            ->assertSee('sama Beasiswa Perawat 2026')
            ->assertSee('24 Juni 2026')
            ->assertSee('Lorem ipsum dolor sit amet')
            ->assertSee('Berita Terkait')
            ->assertSee('RSJPD Oputa Yi Koo');
    }

    public function test_admin_sorotan_dua_tab_dan_sinkron_ke_master_dan_halaman(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/artikel-berita/sorotan')
            ->assertOk()
            ->assertSee('Kartu Sorotan')
            ->assertSee('Detail Halaman')
            ->assertSee('Tambah Sorotan')
            ->assertSee('Cari nama sorotan')
            ->assertSee('Preview')
            ->assertSee('sjPreviewDetail')
            ->assertSee('href="' . route('admin.artikel.sorotan') . '"', false);

        $this->post('/admin/artikel-berita/sorotan', [
            'title' => 'Pilihan <span class="g">Utama</span><script>alert(1)</script>',
            'subtitle' => "Baris subjudul satu\nbaris dua",
            'items' => [
                ['slug' => 'jnhc-2026', 'created_at' => '2026-12-01 10:00:00', 'updated_at' => '2026-12-01 10:00:00', 'status' => 'published'],
                ['slug' => 'rsjpd-oputa-yi-koo', 'created_at' => '2026-12-02 10:00:00', 'updated_at' => '2026-12-02 10:00:00', 'status' => 'published'],
            ],
            'detail_category' => 'Berita / Kegiatan',
            'detail_title' => "Judul Detail Baru\nBaris Kedua",
            'detail_date' => '25 Juni 2026',
            'detail_body' => "Paragraf pertama detail.\r\n\r\nParagraf kedua detail.",
            'detail_image' => UploadedFile::fake()->image('hero-baru.png', 1200, 600),
            'intent' => 'publish',
        ])->assertRedirect(route('admin.artikel.sorotan'));

        $section = ArtikelSorotanSection::query()->latest('id')->firstOrFail();
        $this->assertSame('publish', $section->status);
        $this->assertSame('Pilihan <span class="g">Utama</span>alert(1)', $section->title);
        $this->assertCount(2, $section->items);
        $this->assertSame('jnhc-2026', $section->items[0]['slug']);
        $this->assertStringStartsWith('sorotan-hero-', (string) $section->detail_image);
        $uploaded = public_path('uploads/artikel/' . $section->detail_image);
        $this->assertFileExists($uploaded);
        $this->beforeApplicationDestroyed(function () use ($uploaded) {
            @unlink($uploaded);
        });

        $master = ArtikelItem::query()->where('slug', 'jnhc-2026')->firstOrFail();
        $this->assertSame("Judul Detail Baru\nBaris Kedua", $master->title);
        $this->assertSame('Berita / Kegiatan', $master->detail_category);
        $this->assertSame('25 Juni 2026', $master->date);
        $this->assertSame($section->detail_image, $master->detail_image);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Pilihan <span class="g">Utama</span>alert(1)', false)
            ->assertSeeInOrder(['Pilihan', 'Judul Detail Baru Baris Kedua', 'RSJPD Oputa Yi Koo']);

        $this->get('/artikel/jnhc-2026')
            ->assertOk()
            ->assertSee('Berita / Kegiatan')
            ->assertSee('Judul Detail Baru')
            ->assertSee('Baris Kedua')
            ->assertSee('25 Juni 2026')
            ->assertSee('Paragraf pertama detail.')
            ->assertSee('Paragraf kedua detail.')
            ->assertSee('sorotan-hero-', false)
            ->assertDontSee('Lorem ipsum dolor sit amet');

        $this->get('/artikel/beasiswa-perawat-2026')
            ->assertOk()
            ->assertSee('Berita / Kolaborasi')
            ->assertSee('sama Beasiswa Perawat 2026')
            ->assertSee('Lorem ipsum dolor sit amet');

        $this->post('/admin/artikel-berita/sorotan', [
            'title' => 'Judul Draft',
            'items' => [],
            'detail_title' => 'Detail Draft',
            'intent' => 'draft',
        ])->assertRedirect(route('admin.artikel.sorotan'));

        $draft = ArtikelSorotanSection::query()->latest('id')->firstOrFail();
        $this->assertSame('draft', $draft->status);
        $this->assertNull($draft->published_at);

        $this->get('/admin/artikel-berita/sorotan')
            ->assertOk()
            ->assertSee('Judul Draft')
            ->assertSee('Belum ada sorotan');

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Sedang Jadi <span class="g">Sorotan</span>', false)
            ->assertDontSee('Judul Draft');

        $this->get('/artikel/beasiswa-perawat-2026')
            ->assertOk()
            ->assertSee('Berita / Kolaborasi')
            ->assertSee('Lorem ipsum dolor sit amet');
    }
}
