<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\TentangCabang;
use App\Models\TentangFasilitas;
use App\Models\TentangSertifikat;
use App\Models\User;
use Database\Seeders\LayananItemSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CmsLandingSyncTest extends TestCase
{
    use DatabaseTransactions;

    public function test_semua_section_beranda_tersinkron_ke_landing_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Hero Banner Beranda
        $this->post('/admin/beranda/hero-banner', [
            'title' => 'Hero Sinkron Test',
            'subtitle' => 'Subjudul hero sinkron',
            'actions' => [
                ['label' => 'Tombol Sinkron', 'url' => '/hubungi-kami'],
            ],
            'achievements' => [
                ['title' => '99+', 'subtitle' => 'Capaian Sinkron', 'icon' => 'tahun'],
                ['title' => '88+', 'subtitle' => 'Klien Sinkron', 'icon' => 'klien'],
                ['title' => 'ISO', 'subtitle' => 'Sertifikat Sinkron', 'icon' => 'kepuasan'],
            ],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.hero-banner'));

        // Layanan Kami (Beranda)
        $this->post('/admin/beranda/layanan-kami', [
            'title' => 'Layanan <span class="g">Sinkron</span>',
            'subtitle' => 'Subjudul layanan sinkron',
            'items' => [['slug' => 'radiologi'], ['slug' => 'mcu']],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.layanan-kami'));

        // Dokter Kami (Beranda)
        $this->post('/admin/beranda/dokter-kami', [
            'title' => 'Dokter <span class="g">Sinkron</span>',
            'subtitle' => 'Subjudul dokter sinkron',
            'items' => [['slug' => 'kristiyono']],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.dokter-kami'));

        // Artikel & Berita (Beranda)
        $this->post('/admin/beranda/artikel-berita', [
            'title' => 'Artikel <span class="g">Sinkron</span>',
            'subtitle' => 'Subjudul artikel sinkron',
            'items' => [['slug' => 'beasiswa-perawat-2026']],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.artikel-berita'));

        // Paket Promo section + tambah promo
        $this->post('/admin/beranda/paket-promo', [
            'title' => 'Promo <span class="g">Sinkron</span>',
            'subtitle' => 'Subjudul promo sinkron',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.paket-promo'));

        $this->post('/admin/beranda/paket-promo/tambah', [
            'title' => 'Promo Sinkron Test',
            'location' => 'Klinik Sinkron',
            'normal_price' => '250000',
            'promo_price' => '199000',
            'description' => "Deskripsi promo sinkron\nPemeriksaan lengkap",
            'sort' => 1,
            'intent' => 'publish',
        ])->assertRedirect(route('admin.paket-promo'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Hero Sinkron Test')
            ->assertSee('Subjudul hero sinkron')
            ->assertSee('Tombol Sinkron')
            ->assertSee('Capaian Sinkron')
            ->assertSee('Subjudul layanan sinkron')
            ->assertSee('Subjudul dokter sinkron')
            ->assertSee('Subjudul artikel sinkron')
            ->assertSee('Subjudul promo sinkron')
            ->assertSee('Promo Sinkron Test')
            ->assertSee('Klinik Sinkron');
    }

    public function test_hero_layanan_tersinkron_ke_halaman_layanan(): void
    {
        $this->seed(LayananItemSeeder::class);
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/admin/layanan/hero-banner', [
            'title' => 'Hero Layanan Sinkron',
            'subtitle' => 'Subjudul hero layanan sinkron',
            'items' => [['slug' => 'radiologi'], ['slug' => 'mcu']],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.layanan.hero'));

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('Hero Layanan Sinkron')
            ->assertSee('Subjudul hero layanan sinkron');
    }

    public function test_semua_section_tentang_tersinkron_ke_halaman_tentang(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Deskripsi singkat + statistik
        $this->post('/admin/tentang/deskripsi-singkat', [
            'description' => 'Deskripsi sinkron tentang <span class="g">Medilab</span>',
            'stats' => [
                ['value' => '77+', 'label' => 'Stat Sinkron'],
                ['value' => '55+', 'label' => 'Klien Sinkron'],
                ['value' => '99%', 'label' => 'Kepuasan Sinkron'],
            ],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.deskripsi'));

        // Mitra: section + item baru
        $this->post('/admin/tentang/mitra', [
            'title' => 'Mitra <span class="g">Sinkron</span>',
            'subtitle' => 'Subjudul mitra sinkron',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.mitra'));

        $this->post('/admin/tentang/mitra/tambah', [
            'name' => 'Mitra Sinkron Test',
            'website' => 'https://mitra-sinkron.test',
            'sort' => 1,
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.mitra'));

        // Visi & Misi
        $this->post('/admin/tentang/visi-misi', [
            'visi' => 'Visi sinkron test',
            'misi' => ['Misi sinkron satu', 'Misi sinkron dua', 'Misi sinkron tiga'],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.visi-misi'));

        // Fasilitas: section + item
        $this->post('/admin/tentang/fasilitas', [
            'label' => 'FASILITAS',
            'title' => 'Fasilitas <span class="g">Sinkron</span>',
            'description' => 'Deskripsi fasilitas sinkron',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.fasilitas'));

        $this->post('/admin/tentang/fasilitas/tambah', [
            'image' => UploadedFile::fake()->image('fasilitas-sinkron.png', 600, 400),
            'name' => 'Fasilitas Sinkron Test',
            'alt' => 'Alt fasilitas sinkron',
            'sort' => 1,
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.fasilitas'));

        $fasilitas = TentangFasilitas::query()->where('name', 'Fasilitas Sinkron Test')->firstOrFail();
        $fasilitasFile = public_path('uploads/tentang-fasilitas/' . $fasilitas->image);
        $this->assertFileExists($fasilitasFile);
        $this->beforeApplicationDestroyed(function () use ($fasilitasFile) {
            @unlink($fasilitasFile);
        });

        // Cabang Klinik: section + item
        $this->post('/admin/tentang/cabang-klinik', [
            'title' => 'Cabang <span class="g">Sinkron</span>',
            'subtitle' => 'Subjudul cabang sinkron',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.cabang'));

        $this->post('/admin/tentang/cabang-klinik/tambah', [
            'image' => UploadedFile::fake()->image('cabang-sinkron.png', 600, 400),
            'name' => 'Cabang Sinkron Test',
            'link' => 'https://maps.example.com/cabang-sinkron',
            'sort' => 1,
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.cabang'));

        $cabang = TentangCabang::query()->where('name', 'Cabang Sinkron Test')->firstOrFail();
        $cabangFile = public_path('uploads/tentang-cabang/' . $cabang->image);
        $this->assertFileExists($cabangFile);
        $this->beforeApplicationDestroyed(function () use ($cabangFile) {
            @unlink($cabangFile);
        });

        // Sertifikat: section + item
        $this->post('/admin/tentang/sertifikat', [
            'title' => 'Sertifikat <span class="g">Sinkron</span>',
            'subtitle' => 'Subjudul sertifikat sinkron',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.sertifikat'));

        $this->post('/admin/tentang/sertifikat/tambah', [
            'image' => UploadedFile::fake()->image('sertifikat-sinkron.png', 600, 400),
            'name' => 'Sertifikat Sinkron Test',
            'sort' => 1,
            'intent' => 'publish',
        ])->assertRedirect(route('admin.tentang.sertifikat'));

        $sertifikat = TentangSertifikat::query()->where('name', 'Sertifikat Sinkron Test')->firstOrFail();
        $sertifikatFile = public_path('uploads/tentang-sertifikat/' . $sertifikat->image);
        $this->assertFileExists($sertifikatFile);
        $this->beforeApplicationDestroyed(function () use ($sertifikatFile) {
            @unlink($sertifikatFile);
        });

        $this->get('/tentang')
            ->assertOk()
            ->assertSee('Deskripsi sinkron tentang')
            ->assertSee('Stat Sinkron')
            ->assertSee('Subjudul mitra sinkron')
            ->assertSee('Mitra Sinkron Test')
            ->assertSee('Visi sinkron test')
            ->assertSee('Misi sinkron satu')
            ->assertSee('Deskripsi fasilitas sinkron')
            ->assertSee('Fasilitas Sinkron Test')
            ->assertSee('Subjudul cabang sinkron')
            ->assertSee('Cabang Sinkron Test')
            ->assertSee('Subjudul sertifikat sinkron')
            ->assertSee('Sertifikat Sinkron Test');
    }

    public function test_form_hubungi_kami_masuk_ke_pesan_admin(): void
    {
        $this->post('/hubungi-kami', [
            'nama' => 'Pengunjung Sinkron',
            'email' => 'pengunjung@example.com',
            'telepon' => '081234567890',
            'perusahaan' => 'PT Sinkron',
            'layanan' => 'MCU',
            'pesan' => 'Pesan uji sinkronisasi landing page.',
        ])->assertRedirect(route('hubungi'));

        $message = ContactMessage::query()->where('email', 'pengunjung@example.com')->firstOrFail();
        $this->assertSame('Pengunjung Sinkron', $message->nama);
        $this->assertSame('MCU', $message->layanan);
        $this->assertSame('Pesan uji sinkronisasi landing page.', $message->pesan);

        $user = User::factory()->create();
        $this->actingAs($user)
            ->get('/admin/pesan')
            ->assertOk()
            ->assertSee('Pengunjung Sinkron')
            ->assertSee('pengunjung@example.com')
            ->assertSee('Pesan uji sinkronisasi landing page.');
    }
}
