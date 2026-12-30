<?php

namespace Tests\Feature;

use App\Models\ArtikelHeroSection;
use App\Models\User;
use Database\Seeders\ArtikelHeroSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ArtikelCmsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ArtikelHeroSeeder::class);
    }

    public function test_halaman_artikel_menampilkan_hero_default_sesuai_desain(): void
    {
        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Cerita, Info, dan Inspirasi<br>dari Medilab', false)
            ->assertSee('Temukan berbagai informasi, cerita, dan kabar terbaru dari Medilab.')
            ->assertSee('Ikuti perkembangan serta berbagai hal menarik melalui artikel dan berita kami.')
            ->assertSee('placeholder="Ketik email Anda di sini..."', false);
    }

    public function test_admin_artikel_hero_banner_dan_sinkron_ke_halaman_artikel(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/artikel-berita/hero-banner')
            ->assertOk()
            ->assertSee('ARTIKEL &amp; BERITA', false)
            ->assertSee('Hero Banner')
            ->assertSee('Judul')
            ->assertSee('Deskripsi')
            ->assertSee('Placeholder Email')
            ->assertSee('Preview')
            ->assertSee('ahPreviewCanvas')
            ->assertSee('sideArtikelMenu', false)
            ->assertSee('href="' . route('admin.artikel.hero') . '"', false);

        $this->post('/admin/artikel-berita/hero-banner', [
            'title' => '<b>Judul Baru</b><script>alert(1)</script><br>Baris Kedua',
            'subtitle' => "Deskripsi baru baris satu\r\nbaris dua",
            'email_placeholder' => 'Tulis email di sini...',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.artikel.hero'));

        $hero = ArtikelHeroSection::query()->latest('id')->firstOrFail();
        $this->assertSame('publish', $hero->status);
        $this->assertSame('<b>Judul Baru</b>alert(1)<br>Baris Kedua', $hero->title);
        $this->assertSame("Deskripsi baru baris satu\nbaris dua", $hero->subtitle);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('<b>Judul Baru</b>alert(1)<br>Baris Kedua', false)
            ->assertSee('Deskripsi baru baris satu')
            ->assertSee('baris dua')
            ->assertSee('placeholder="Tulis email di sini..."', false)
            ->assertDontSee('Cerita, Info, dan Inspirasi');

        $this->post('/admin/artikel-berita/hero-banner', [
            'title' => 'Judul Draft',
            'subtitle' => 'Deskripsi draft',
            'email_placeholder' => 'Draft placeholder',
            'intent' => 'draft',
        ])->assertRedirect(route('admin.artikel.hero'));

        $draft = ArtikelHeroSection::query()->latest('id')->firstOrFail();
        $this->assertSame('draft', $draft->status);
        $this->assertNull($draft->published_at);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Cerita, Info, dan Inspirasi<br>dari Medilab', false)
            ->assertDontSee('Judul Draft')
            ->assertDontSee('Deskripsi draft')
            ->assertDontSee('Draft placeholder');

        $this->get('/admin/artikel-berita/hero-banner')
            ->assertOk()
            ->assertSee('Judul Draft');
    }
}
