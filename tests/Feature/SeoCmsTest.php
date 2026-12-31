<?php

namespace Tests\Feature;

use App\Models\SeoMeta;
use App\Models\User;
use Database\Seeders\SeoMetaSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SeoCmsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SeoMetaSeeder::class);
    }

    public function test_halaman_publik_memakai_meta_seo_default(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Medilab - Beranda</title>', false)
            ->assertSee('name="description" content="Medilab hadir dengan berbagai layanan kesehatan terpadu', false)
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertSee('rel="canonical"', false);

        $this->get('/tentang')->assertOk()->assertSee('<title>Tentang Kami — Medilab</title>', false);
        $this->get('/artikel')->assertOk()->assertSee('<title>Artikel &amp; Berita — Medilab</title>', false);
    }

    public function test_admin_pengaturan_seo_tersimpan_dan_mengubah_meta_publik(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/seo')
            ->assertOk()
            ->assertSee('Pengaturan SEO')
            ->assertSee('Halaman Terdaftar')
            ->assertSee('Index Aktif')
            ->assertSee('Metadata Lengkap')
            ->assertSee('Daftar Halaman SEO')
            ->assertSee('Edit Halaman')
            ->assertSee('Canonical URL')
            ->assertSee('Simpan Pengaturan SEO')
            ->assertSee('href="' . route('admin.seo') . '"', false);

        $this->post('/admin/seo', [
            'page_key' => 'tentang',
            'title' => 'Tentang Medilab Baru',
            'description' => 'Deskripsi meta baru untuk halaman tentang.',
            'canonical' => 'https://medilab.co.id/tentang',
            'is_index' => '0',
        ])->assertRedirect(route('admin.seo', ['page' => 'tentang']));

        $row = SeoMeta::query()->where('page_key', 'tentang')->firstOrFail();
        $this->assertSame('Tentang Medilab Baru', $row->title);
        $this->assertSame('Deskripsi meta baru untuk halaman tentang.', $row->description);
        $this->assertSame('https://medilab.co.id/tentang', $row->canonical);
        $this->assertFalse($row->is_index);

        $this->get('/tentang')
            ->assertOk()
            ->assertSee('<title>Tentang Medilab Baru</title>', false)
            ->assertSee('<meta name="description" content="Deskripsi meta baru untuk halaman tentang.">', false)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('<link rel="canonical" href="https://medilab.co.id/tentang">', false)
            ->assertDontSee('<title>Tentang Kami — Medilab</title>', false);

        $this->get('/admin/seo?page=tentang')
            ->assertOk()
            ->assertSee('Tentang Medilab Baru')
            ->assertSee('Noindex');

        $this->post('/admin/seo', [
            'page_key' => 'layanan',
            'title' => 'Layanan Medilab',
            'description' => 'Deskripsi layanan baru.',
            'canonical' => '',
            'is_index' => '1',
        ])->assertRedirect(route('admin.seo', ['page' => 'layanan']));

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('<title>Layanan Medilab</title>', false)
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertSee('rel="canonical" href="' . url('/layanan') . '"', false);
    }
}
