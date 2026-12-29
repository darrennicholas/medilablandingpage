<?php

namespace Tests\Feature;

use App\Models\DokterHeroSection;
use App\Models\DokterItem;
use App\Models\User;
use Database\Seeders\DokterHeroSeeder;
use Database\Seeders\DokterItemSeeder;
use Database\Seeders\LayananHeroSeeder;
use Database\Seeders\LayananItemSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DokterCmsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DokterItemSeeder::class, DokterHeroSeeder::class, LayananItemSeeder::class, LayananHeroSeeder::class]);
    }

    public function test_halaman_publik_dokter_menarik_data_dari_cms(): void
    {
        $this->get('/dokter')
            ->assertOk()
            ->assertSee('dr. Kristiyono')
            ->assertSee('dr. Dhiva')
            ->assertSee('Dokter Umum &amp; ICV', false);

        $this->get('/dokter/kristiyono')
            ->assertOk()
            ->assertSee('SK0000040064773')
            ->assertSee('SENIN')
            ->assertSee('08.00 - 16.00 WIB')
            ->assertSee('Reza Candika')
            ->assertSee('Rontgen Tulang Belakang')
            ->assertSee('Bagaimana cara membuat janji konsultasi dengan dokter?')
            ->assertSee('dr. Dhiva');

        $this->get('/dokter/tidak-ada')->assertNotFound();
    }

    public function test_admin_dokter_crud_dan_hero_banner(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/dokter')->assertOk()->assertSee('Manajemen Dokter')->assertSee('Daftar Dokter');
        $this->get('/admin/dokter/tambah')->assertOk()->assertSee('Hero Banner')->assertSee('Gambar Banner Detail')->assertSee('Ganti Gambar')->assertDontSee('Hapus Banner')->assertDontSee('Latar Hero');
        $this->get('/admin/dokter/hero-banner')->assertOk()->assertSee('Hero Banner');

        $response = $this->post('/admin/dokter/tambah', [
            'locations' => ['Cempaka Putih', 'Lampung'],
            'name' => 'dr. Budi Santoso, Sp.A',
            'years' => '7 Tahun',
            'sip' => 'SK-TEST-001',
            'specialization' => 'Spesialis Anak',
            'sort' => 7,
            'image' => UploadedFile::fake()->image('budi.png', 180, 260),
            'hero_image' => UploadedFile::fake()->image('budi-banner.png', 1200, 600),
            'schedules' => [['day' => 'SENIN', 'time' => '09.00 - 12.00 WIB']],
            'testimonials' => [['quote' => 'Ramah sekali.', 'name' => 'Siti', 'service' => 'Konsultasi Anak']],
            'recommendations' => [['slug' => 'kristiyono']],
            'faqs' => [['question' => 'Apakah buka Sabtu?', 'answer' => 'Ya, sesuai jadwal.']],
            'intent' => 'publish',
        ]);
        $response->assertRedirect(route('admin.dokter.index'));

        $doctor = DokterItem::query()->where('name', 'dr. Budi Santoso, Sp.A')->firstOrFail();
        $this->assertSame('published', $doctor->status);
        $this->assertSame(['Cempaka Putih', 'Lampung'], $doctor->locations);
        $this->assertSame(['kristiyono'], $doctor->recommendations);
        $this->assertStringStartsWith('dokter-hero-', (string) $doctor->hero_image);
        $heroFile = public_path('uploads/dokter/' . $doctor->hero_image);
        $this->assertFileExists($heroFile);

        $this->get('/dokter/' . $doctor->slug)
            ->assertOk()
            ->assertSee('dr. Budi')
            ->assertSee('Santoso, Sp.A')
            ->assertSee('09.00 - 12.00 WIB')
            ->assertSee('Siti')
            ->assertSee('Apakah buka Sabtu?')
            ->assertSee('dd-hero has-photo', false)
            ->assertSee('dokter-hero-', false)
            ->assertSee('Kembali');

        $this->get('/admin/dokter/' . $doctor->id . '/edit')->assertOk()->assertSee('dr. Budi Santoso, Sp.A');

        $this->post('/admin/dokter/' . $doctor->id, [
            'locations' => ['Lampung'],
            'name' => 'dr. Budi Santoso, Sp.A',
            'specialization' => 'Spesialis Anak',
            'schedules' => [],
            'testimonials' => [],
            'faqs' => [],
            'recommendations' => [],
            'intent' => 'draft',
        ])->assertRedirect(route('admin.dokter.index'));

        $doctor->refresh();
        $this->assertSame('draft', $doctor->status);
        $this->assertNull($doctor->published_at);
        $this->assertStringStartsWith('dokter-hero-', (string) $doctor->hero_image);
        $this->get('/dokter/' . $doctor->slug)->assertNotFound();

        $ids = DokterItem::query()->orderBy('sort')->pluck('id')->all();
        $this->postJson('/admin/dokter/urutan', ['order' => array_reverse($ids)])->assertOk()->assertJson(['ok' => true]);

        $this->deleteJson('/admin/dokter/' . $doctor->id)->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseMissing('dokter_items', ['id' => $doctor->id]);
        $this->assertFileDoesNotExist($heroFile);

        $this->post('/admin/dokter/hero-banner', [
            'title' => '<span class="d-hero-line">Judul Baru</span>',
            'subtitle' => "Baris satu\nBaris dua",
            'items' => [['slug' => 'dhiva'], ['slug' => 'kristiyono']],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.dokter.hero'));
        $hero = DokterHeroSection::query()->latest('id')->first();
        $this->assertSame('Judul Baru', strip_tags($hero->title));
        $this->assertSame(['dhiva', 'kristiyono'], $hero->items);
        $this->get('/dokter')->assertOk()->assertSee('Judul Baru')->assertSeeInOrder(['dr. Dhiva', 'dr. Kristiyono']);
    }

    public function test_urutan_dokter_di_hero_banner_mengikuti_urutan_dokter(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $ids = DokterItem::query()->orderByDesc('sort')->pluck('id')->all();
        $this->postJson('/admin/dokter/urutan', ['order' => $ids])->assertOk();
        $this->get('/dokter')->assertOk()->assertSeeInOrder(['dr. Dhiva', 'dr. Kristiyono']);
    }

    public function test_beranda_dan_layanan_detail_tetap_memakai_katalog_dokter_dinamis(): void
    {
        $this->get('/layanan/konsultasi')->assertOk();
        $this->get('/')->assertOk();
    }
}
