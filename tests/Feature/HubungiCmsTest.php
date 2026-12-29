<?php

namespace Tests\Feature;

use App\Models\HubungiContactSection;
use App\Models\HubungiHeroSection;
use App\Models\User;
use Database\Seeders\HubungiSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class HubungiCmsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HubungiSeeder::class);
    }

    public function test_halaman_hubungi_kami_menarik_data_dari_cms(): void
    {
        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertSee('Hubungi Kami')
            ->assertSee('Mari diskusikan')
            ->assertSee('Klinik Utama Medialys Cempaka')
            ->assertSee('sales1@medilab.co.id')
            ->assertSee('(021) 4249 758, 4205 680')
            ->assertSee('https://instagram.com')
            ->assertSee('hbn c-cta', false)
            ->assertSee('images/cta-bg-clean.webp')
            ->assertSee('Peduli kesehatan Anda')
            ->assertSee('+62 888 1778 9981')
            ->assertSee('atau Buat Janji Konsultasi')
            ->assertSee('Atur Jadwal Konsultasi')
            ->assertSee('https://wa.me/6288817789981', false);
    }

    public function test_admin_hubungi_hero_banner_dan_informasi_kontak(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/hubungi-kami/hero-banner')
            ->assertOk()
            ->assertSee('Hero Banner')
            ->assertSee('Gambar Banner')
            ->assertSee('Judul Banner')
            ->assertSee('Nomor Telepon')
            ->assertSee('Subjudul')
            ->assertSee('Label Tombol')
            ->assertSee('Link Tombol')
            ->assertSee('Preview')
            ->assertSee('hhPreviewCanvas');
        $this->get('/admin/hubungi-kami/informasi-kontak')
            ->assertOk()
            ->assertSee('Informasi Kontak')
            ->assertSee('Lokasi Klinik')
            ->assertDontSee('Banner CTA');
        $this->get('/admin/pesan')->assertOk()->assertSee('Kirim Pertanyaan');

        $this->post('/admin/hubungi-kami/hero-banner', [
            'title' => 'Peduli Kesehatan Baru',
            'phone' => '+62 812 0000 1111',
            'subtitle' => 'Subjudul baru',
            'button_label' => 'Hubungi Sekarang',
            'button_url' => 'https://wa.me/6281200001111',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.hubungi.hero'));

        $hero = HubungiHeroSection::query()->latest('id')->first();
        $this->assertSame('publish', $hero->status);
        $this->assertSame('Peduli Kesehatan Baru', $hero->title);
        $this->assertSame('+62 812 0000 1111', $hero->phone);
        $this->assertSame('Subjudul baru', $hero->subtitle);
        $this->assertSame('Hubungi Sekarang', $hero->button_label);
        $this->assertSame('https://wa.me/6281200001111', $hero->button_url);

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertSee('Peduli Kesehatan Baru')
            ->assertSee('+62 812 0000 1111')
            ->assertSee('Subjudul baru')
            ->assertSee('Hubungi Sekarang')
            ->assertSee('https://wa.me/6281200001111');

        $image = UploadedFile::fake()->image('banner-baru.png', 1680, 712);
        $this->post('/admin/hubungi-kami/hero-banner', [
            'title' => '<b>Judul</b> Draft',
            'phone' => '+62 899',
            'subtitle' => 'Subjudul draft',
            'button_label' => 'Tombol Draft',
            'button_url' => 'https://wa.me/628999',
            'image' => $image,
            'intent' => 'draft',
        ])->assertRedirect(route('admin.hubungi.hero'));

        $draft = HubungiHeroSection::query()->latest('id')->first();
        $this->assertSame('draft', $draft->status);
        $this->assertSame('Judul Draft', $draft->title);
        $this->assertStringStartsWith('hubungi-banner-', (string) $draft->image);
        $uploaded = public_path('uploads/hubungi/' . $draft->image);
        $this->assertFileExists($uploaded);
        $this->beforeApplicationDestroyed(function () use ($uploaded) {
            @unlink($uploaded);
        });

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertDontSee('Judul Draft')
            ->assertDontSee('Subjudul draft')
            ->assertDontSee('Tombol Draft')
            ->assertSee('Peduli kesehatan Anda')
            ->assertDontSee('hbn c-cta is-custom-bg', false);

        $this->get('/admin/hubungi-kami/hero-banner')
            ->assertOk()
            ->assertSee('is-custom-bg', false);

        $this->post('/admin/hubungi-kami/hero-banner', [
            'title' => 'Peduli kesehatan Anda',
            'phone' => '+62 888 1778 9981',
            'subtitle' => 'atau Buat Janji Konsultasi',
            'button_label' => 'Atur Jadwal Konsultasi',
            'button_url' => 'https://wa.me/6288817789981',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.hubungi.hero'));

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertSee('hbn c-cta is-custom-bg', false)
            ->assertSee('hbn-gradient', false);
    }

    public function test_simpan_informasi_kontak_tampil_di_landing_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/admin/hubungi-kami/informasi-kontak', [
            'heading' => 'Judul Kontak Baru',
            'description' => 'Deskripsi kontak baru.',
            'clinics' => [
                ['name' => 'Klinik Baru', 'address' => 'Jl. Baru No. 1', 'hours' => "Senin - Jumat: 08.00 - 16.00 WIB"],
            ],
            'emails' => "kontak@medilab.co.id\npartnership@medilab.co.id",
            'phones' => [
                ['label' => '0812 3456 7890', 'url' => 'https://wa.me/6281234567890'],
            ],
            'socials' => [
                'instagram' => 'https://instagram.com/medilabbaru',
                'youtube' => '',
                'tiktok' => 'https://tiktok.com/@medilabbaru',
                'facebook' => '',
            ],
            'intent' => 'publish',
        ]);
        $response->assertRedirect(route('admin.hubungi.kontak'));

        $section = HubungiContactSection::query()->latest('id')->first();
        $this->assertSame('publish', $section->status);
        $this->assertSame('', $section->socials['youtube']);
        $this->assertSame('https://tiktok.com/@medilabbaru', $section->socials['tiktok']);

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertSee('Judul Kontak Baru')
            ->assertSee('Deskripsi kontak baru.')
            ->assertSee('Klinik Baru')
            ->assertSee('Jl. Baru No. 1')
            ->assertSee('kontak@medilab.co.id')
            ->assertSee('partnership@medilab.co.id')
            ->assertSee('0812 3456 7890')
            ->assertSee('https://wa.me/6281234567890')
            ->assertSee('https://instagram.com/medilabbaru')
            ->assertSee('https://tiktok.com/@medilabbaru')
            ->assertDontSee('aria-label="Youtube"', false);
    }
}
