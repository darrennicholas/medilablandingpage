<?php

namespace Tests\Feature;

use App\Models\HubungiContactSection;
use App\Models\HubungiHeroSection;
use App\Models\HubungiQuestionSection;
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

    public function test_cms_informasi_kontak_layout_baru_dan_sync_ke_landing(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/hubungi-kami/informasi-kontak')
            ->assertOk()
            ->assertSee('Judul')
            ->assertSee('Subjudul')
            ->assertSee('Lokasi')
            ->assertSee('Tambah Lokasi')
            ->assertSee('Tambah Email')
            ->assertSee('Pusat Informasi')
            ->assertSee('Tambah Nomor Telepon')
            ->assertSee('Sosial Media')
            ->assertSee('Tambah Sosial Media')
            ->assertSee('hkPreviewCanvas', false)
            ->assertSee('Klinik Utama Medialys Cempaka');

        $this->post('/admin/hubungi-kami/informasi-kontak', [
            'heading' => 'Hubungi <span class="g">Medilab</span><br>Tim Siap Membantu',
            'description' => 'Subjudul kontak baru dari CMS.',
            'clinics' => [
                ['name' => 'Klinik Alpha', 'detail' => "Jl. Alpha No. 1
Senin - Jumat: 08.00 - 16.00 WIB"],
                ['name' => 'Klinik Beta', 'detail' => "Jl. Beta No. 2
Setiap Hari: 09.00 - 18.00 WIB"],
            ],
            'emails' => ['alpha@medilab.co.id', 'beta@medilab.co.id'],
            'phones' => [
                ['label' => '0812 3456 7890'],
                ['label' => '(021) 555 1234'],
            ],
            'socials_rows' => [
                ['platform' => 'instagram', 'url' => 'instagram.com/alpha'],
                ['platform' => 'tiktok', 'url' => 'https://tiktok.com/@alpha'],
                ['platform' => 'youtube', 'url' => ''],
            ],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.hubungi.kontak'));

        $section = HubungiContactSection::query()->latest('id')->first();
        $this->assertSame('publish', $section->status);
        $this->assertSame('Klinik Alpha', $section->clinics[0]['name']);
        $this->assertStringContainsString("Jl. Alpha No. 1
Senin - Jumat", $section->clinics[0]['detail']);
        $this->assertSame(['alpha@medilab.co.id', 'beta@medilab.co.id'], $section->emails);
        $this->assertSame('https://wa.me/6281234567890', $section->phones[0]['url']);
        $this->assertSame('tel:0215551234', $section->phones[1]['url']);
        $this->assertSame('https://instagram.com/alpha', $section->socials['instagram']);
        $this->assertSame('https://tiktok.com/@alpha', $section->socials['tiktok']);
        $this->assertSame('', $section->socials['youtube']);

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertSee('Hubungi')
            ->assertSee('Tim Siap Membantu')
            ->assertSee('Subjudul kontak baru dari CMS.')
            ->assertSee('Klinik Alpha')
            ->assertSee('Jl. Alpha No. 1')
            ->assertSee('Klinik Beta')
            ->assertSee('alpha@medilab.co.id')
            ->assertSee('beta@medilab.co.id')
            ->assertSee('0812 3456 7890')
            ->assertSee('https://wa.me/6281234567890')
            ->assertSee('(021) 555 1234')
            ->assertSee('tel:0215551234')
            ->assertSee('https://instagram.com/alpha')
            ->assertSee('https://tiktok.com/@alpha')
            ->assertDontSee('aria-label="Youtube"', false);

        $this->get('/admin/hubungi-kami/informasi-kontak')
            ->assertOk()
            ->assertSee('Subjudul kontak baru dari CMS.')
            ->assertSee('Klinik Alpha')
            ->assertSee('0812 3456 7890');

        $this->post('/admin/hubungi-kami/informasi-kontak', [
            'heading' => 'Judul Draft Kontak',
            'description' => 'Subjudul draft.',
            'clinics' => [['name' => 'Klinik Draft', 'detail' => 'Jl. Draft']],
            'emails' => ['draft@medilab.co.id'],
            'phones' => [['label' => '0899 0000 1111']],
            'socials_rows' => [['platform' => 'facebook', 'url' => 'https://facebook.com/draft']],
            'intent' => 'draft',
        ])->assertRedirect(route('admin.hubungi.kontak'));

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertDontSee('Judul Draft Kontak')
            ->assertDontSee('Klinik Draft')
            ->assertDontSee('draft@medilab.co.id')
            ->assertSee('Klinik Utama Medialys Cempaka');

        $this->get('/admin/hubungi-kami/informasi-kontak')
            ->assertOk()
            ->assertSee('Judul Draft Kontak')
            ->assertSee('Klinik Draft');
    }

    public function test_upload_logo_social_media_tersimpan_dan_tampil_di_landing(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $logo = UploadedFile::fake()->image('logo-instagram.png', 240, 240);

        $this->post('/admin/hubungi-kami/informasi-kontak', [
            'heading' => 'Kontak Sosial Media',
            'description' => 'Subjudul sosial media.',
            'clinics' => [],
            'emails' => [],
            'phones' => [],
            'socials_rows' => [
                ['platform' => 'instagram', 'url' => 'https://instagram.com/custom', 'keep_logo' => '0'],
                ['platform' => 'tiktok', 'url' => 'https://tiktok.com/@custom', 'keep_logo' => '0'],
            ],
            'social_logos' => [$logo],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.hubungi.kontak'));

        $section = HubungiContactSection::query()->latest('id')->first();
        $logoFile = $section->social_logos['instagram'] ?? '';
        $this->assertStringStartsWith('hubungi-social-', $logoFile);
        $this->assertArrayNotHasKey('tiktok', $section->social_logos);
        $uploaded = public_path('uploads/hubungi/' . $logoFile);
        $this->assertFileExists($uploaded);
        $this->beforeApplicationDestroyed(function () use ($uploaded) {
            @unlink($uploaded);
        });

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertSee('https://instagram.com/custom')
            ->assertSee('Logo Instagram')
            ->assertSee('uploads/hubungi/' . $logoFile, false)
            ->assertSee('https://tiktok.com/@custom')
            ->assertSee('class="has-logo"', false);

        $this->get('/admin/hubungi-kami/informasi-kontak')
            ->assertOk()
            ->assertSee('Ganti Logo')
            ->assertSee('Hapus Logo')
            ->assertSee('uploads/hubungi/' . $logoFile, false);

        $this->post('/admin/hubungi-kami/informasi-kontak', [
            'heading' => 'Kontak Sosial Media',
            'description' => 'Subjudul sosial media.',
            'clinics' => [],
            'emails' => [],
            'phones' => [],
            'socials_rows' => [
                ['platform' => 'instagram', 'url' => 'https://instagram.com/custom', 'keep_logo' => '0'],
            ],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.hubungi.kontak'));

        $section->refresh();
        $this->assertSame([], $section->social_logos);
        $this->assertFileDoesNotExist($uploaded);
        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertDontSee('uploads/hubungi/' . $logoFile, false);
    }

    public function test_cms_kirim_pertanyaan_layout_dan_sync_ke_landing(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/hubungi-kami/kirim-pertanyaan')
            ->assertOk()
            ->assertSee('Kirim Pertanyaan')
            ->assertSee('Judul')
            ->assertSee('Subjudul')
            ->assertSee('Preview')
            ->assertSee('hqPreviewCanvas', false)
            ->assertSee('Mari Terhubung')
            ->assertSee('Sampaikan pertanyaan')
            ->assertSee('Rendy')
            ->assertSee('rendy27@gmail.com')
            ->assertSee('Kirim');

        $this->post('/admin/hubungi-kami/kirim-pertanyaan', [
            'heading' => 'Tanya <span class="g">Medilab</span><br>Sekarang',
            'subtitle' => "Baris satu subjudul
Baris dua subjudul",
            'intent' => 'publish',
        ])->assertRedirect(route('admin.hubungi.question'));

        $section = HubungiQuestionSection::query()->latest('id')->first();
        $this->assertSame('publish', $section->status);
        $this->assertSame('Tanya <span class="g">Medilab</span><br>Sekarang', $section->heading);
        $this->assertSame("Baris satu subjudul
Baris dua subjudul", $section->subtitle);

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertSee('Tanya')
            ->assertSee('Medilab')
            ->assertSee('Sekarang')
            ->assertSee('Baris satu subjudul')
            ->assertSee('Baris dua subjudul');

        $this->get('/admin/hubungi-kami/kirim-pertanyaan')
            ->assertOk()
            ->assertSee('Baris satu subjudul')
            ->assertSee('Sekarang');

        $this->post('/admin/hubungi-kami/kirim-pertanyaan', [
            'heading' => 'Judul Draft Tanya',
            'subtitle' => 'Subjudul Draft Tanya',
            'intent' => 'draft',
        ])->assertRedirect(route('admin.hubungi.question'));

        $this->get('/hubungi-kami')
            ->assertOk()
            ->assertDontSee('Judul Draft Tanya')
            ->assertDontSee('Subjudul Draft Tanya')
            ->assertSee('Mari Terhubung');

        $this->get('/admin/hubungi-kami/kirim-pertanyaan')
            ->assertOk()
            ->assertSee('Judul Draft Tanya')
            ->assertSee('Subjudul Draft Tanya');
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
