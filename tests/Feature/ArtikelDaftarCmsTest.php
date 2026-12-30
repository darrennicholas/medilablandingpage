<?php

namespace Tests\Feature;

use App\Models\ArtikelItem;
use App\Models\ArtikelListSection;
use App\Models\User;
use Database\Seeders\ArtikelDaftarSeeder;
use Database\Seeders\ArtikelSorotanSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ArtikelDaftarCmsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ArtikelDaftarSeeder::class, ArtikelSorotanSeeder::class]);
    }

    public function test_halaman_artikel_menampilkan_daftar_master_default(): void
    {
        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Jelajahi Berita & Artikel Kami', false)
            ->assertSee('Dari berbagai informasi hingga kabar terbaru, temukan bacaan yang sesuai dengan minat Anda.')
            ->assertSee('Beasiswa Perawat 2026')
            ->assertSee('RSJPD Oputa Yi Koo')
            ->assertSee('JNHC 2026')
            ->assertSee('data-title=', false);

        $this->get('/artikel/beasiswa-perawat-2026')
            ->assertOk()
            ->assertSee('Berita / Kolaborasi')
            ->assertSee('sama Beasiswa Perawat 2026')
            ->assertSee('24 Juni 2026')
            ->assertSee('Lorem ipsum dolor sit amet')
            ->assertSee('Berita Terkait');
    }

    public function test_admin_daftar_artikel_dua_tab_dan_sinkron_ke_publik_dan_sorotan(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/artikel-berita/daftar-artikel')
            ->assertOk()
            ->assertSee('Daftar Artikel dan Berita')
            ->assertSee('Kartu Berita dan Artikel')
            ->assertSee('Detail Halaman')
            ->assertSee('Tambah Artikel dan Berita')
            ->assertSee('Cari judul artikel atau berita')
            ->assertSee('Pilih Artikel dan Berita')
            ->assertSee('adPreviewDetail')
            ->assertSee('href="' . route('admin.artikel.daftar') . '"', false);

        $items = ArtikelItem::query()->orderBy('sort')->orderBy('id')->get();
        $this->assertCount(3, $items);
        $first = $items[0];
        $second = $items[1];
        $third = $items[2];

        $details = [
            'id:' . $first->id => [
                'title' => 'Judul Utama Diperbarui',
                'date' => '26 Juni 2026',
                'detail_category' => 'Berita / Update',
                'detail_body' => "Paragraf satu.\r\n\r\nParagraf dua.",
            ],
            'id:' . $second->id => [
                'title' => $second->title,
                'date' => $second->date,
                'detail_category' => $second->detail_category,
                'detail_body' => $second->detail_body,
            ],
            'id:' . $third->id => [
                'title' => $third->title,
                'date' => $third->date,
                'detail_category' => $third->detail_category,
                'detail_body' => $third->detail_body,
            ],
            'new:test' => [
                'title' => 'Seminar Kesehatan Baru',
                'date' => '27 Juni 2026',
                'detail_category' => 'Berita / Seminar',
                'detail_body' => 'Isi seminar kesehatan.',
            ],
        ];

        $image = UploadedFile::fake()->image('hero-baru.png', 1200, 600);
        $this->post('/admin/artikel-berita/daftar-artikel', [
            'title' => 'Jelajahi <span class="g">Berita</span> Terbaru',
            'subtitle' => "Subjudul baru baris satu\nbaris dua",
            'items_present' => '1',
            'items' => [
                ['id' => $first->id, 'key' => 'id:' . $first->id, 'category' => 'Artikel', 'title' => 'Judul Utama Diperbarui', 'status' => 'published'],
                ['id' => $second->id, 'key' => 'id:' . $second->id, 'category' => 'Artikel', 'title' => $second->title, 'status' => 'published'],
                ['id' => $third->id, 'key' => 'id:' . $third->id, 'category' => 'Artikel', 'title' => $third->title, 'status' => 'published'],
                ['id' => '', 'key' => 'new:test', 'category' => 'Berita', 'title' => 'Seminar Kesehatan Baru', 'status' => 'published'],
            ],
            'details_json' => json_encode($details),
            'detail_target' => 'id:' . $first->id,
            'detail_images' => ['id:' . $first->id => $image],
            'intent' => 'publish',
        ])->assertRedirect(route('admin.artikel.daftar'));

        $section = ArtikelListSection::query()->latest('id')->firstOrFail();
        $this->assertSame('publish', $section->status);
        $this->assertSame('Jelajahi <span class="g">Berita</span> Terbaru', $section->title);

        $first->refresh();
        $this->assertSame('Judul Utama Diperbarui', $first->title);
        $this->assertSame('26 Juni 2026', $first->date);
        $this->assertSame('Berita / Update', $first->detail_category);
        $this->assertSame("Paragraf satu.\n\nParagraf dua.", $first->detail_body);
        $this->assertStringStartsWith('artikel-hero-', (string) $first->detail_image);
        $uploaded = public_path('uploads/artikel/' . $first->detail_image);
        $this->assertFileExists($uploaded);
        $this->beforeApplicationDestroyed(function () use ($uploaded) {
            @unlink($uploaded);
        });

        $new = ArtikelItem::query()->where('slug', 'seminar-kesehatan-baru')->firstOrFail();
        $this->assertSame('Berita', $new->category);
        $this->assertSame('Seminar Kesehatan Baru', $new->title);
        $this->assertSame('27 Juni 2026', $new->date);
        $this->assertSame('Berita / Seminar', $new->detail_category);
        $this->assertSame('Isi seminar kesehatan.', $new->detail_body);
        $this->assertSame(4, (int) $new->sort);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Jelajahi <span class="g">Berita</span> Terbaru', false)
            ->assertSee('Subjudul baru baris satu')
            ->assertSee('Judul Utama Diperbarui')
            ->assertSee('Seminar Kesehatan Baru')
            ->assertSee('data-category="Berita"', false);

        $this->get('/artikel/seminar-kesehatan-baru')
            ->assertOk()
            ->assertSee('Berita / Seminar')
            ->assertSee('Seminar Kesehatan Baru')
            ->assertSee('27 Juni 2026')
            ->assertSee('Isi seminar kesehatan.');

        $this->get('/artikel/beasiswa-perawat-2026')
            ->assertOk()
            ->assertSee('Judul Utama Diperbarui')
            ->assertSee('Berita / Update')
            ->assertSee('Paragraf satu.')
            ->assertSee('Paragraf dua.')
            ->assertSee('artikel-hero-', false);

        // Sorotan memakai dropdown dari master Daftar Artikel dan Berita.
        $this->get('/admin/artikel-berita/sorotan')
            ->assertOk()
            ->assertSee('Seminar Kesehatan Baru');

        $this->post('/admin/artikel-berita/sorotan', [
            'title' => 'Sedang Jadi <span class="g">Sorotan</span>',
            'subtitle' => 'Temukan artikel dan informasi pilihan dari Medilab yang sayang untuk dilewatkan.',
            'items' => [
                ['slug' => 'seminar-kesehatan-baru', 'created_at' => '2026-12-03 10:00:00', 'updated_at' => '2026-12-03 10:00:00', 'status' => 'published'],
            ],
            'detail_category' => 'Berita / Seminar',
            'detail_title' => 'Seminar Kesehatan Baru',
            'detail_date' => '27 Juni 2026',
            'detail_body' => 'Isi seminar kesehatan.',
            'intent' => 'publish',
        ])->assertRedirect(route('admin.artikel.sorotan'));

        $this->get('/artikel')
            ->assertOk()
            ->assertSeeInOrder(['ARTIKEL SOROTAN', 'Sedang Jadi', 'Seminar Kesehatan Baru']);
    }

    public function test_edit_artikel_bisa_edit_gambar_konten_dan_status(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $item = ArtikelItem::query()->orderBy('sort')->orderBy('id')->firstOrFail();

        $this->get('/admin/artikel-berita/daftar-artikel/' . $item->id . '/edit')
            ->assertOk()
            ->assertSee('Edit Artikel dan Berita')
            ->assertSee('Kembali ke Daftar')
            ->assertSee('Kartu Berita dan Artikel')
            ->assertSee('Detail Halaman')
            ->assertSee('Informasi Kartu')
            ->assertSee('Gambar Kartu')
            ->assertSee('Gambar Sorotan')
            ->assertSee('Gambar Hero')
            ->assertSee('Isi Artikel')
            ->assertSee('Sinkron Langsung')
            ->assertSee('aePreviewDetail');

        $this->post('/admin/artikel-berita/daftar-artikel/' . $item->id, [
            'category' => 'Berita',
            'title' => 'Judul Edit Baru',
            'date' => '28 Juni 2026',
            'detail_category' => 'Berita / Edit',
            'detail_body' => "Paragraf A.\r\n\r\nParagraf B.",
            'image' => UploadedFile::fake()->image('kartu.png', 800, 500),
            'featured_image' => UploadedFile::fake()->image('sorotan.png', 1000, 500),
            'detail_image' => UploadedFile::fake()->image('hero.png', 1200, 600),
            'intent' => 'publish',
        ])->assertRedirect(route('admin.artikel.daftar.edit', $item));

        $item->refresh();
        $this->assertSame('Berita', $item->category);
        $this->assertSame('Judul Edit Baru', $item->title);
        $this->assertSame('28 Juni 2026', $item->date);
        $this->assertSame('Berita / Edit', $item->detail_category);
        $this->assertSame("Paragraf A.\n\nParagraf B.", $item->detail_body);
        $this->assertSame('published', $item->status);
        $this->assertStringStartsWith('uploads/artikel/artikel-kartu-', (string) $item->image);
        $this->assertStringStartsWith('uploads/artikel/artikel-sorotan-', (string) $item->featured_image);
        $this->assertStringStartsWith('artikel-hero-', (string) $item->detail_image);

        $files = [
            public_path($item->image),
            public_path($item->featured_image),
            public_path('uploads/artikel/' . $item->detail_image),
        ];
        foreach ($files as $file) {
            $this->assertFileExists($file);
        }
        $this->beforeApplicationDestroyed(function () use ($files) {
            foreach ($files as $file) {
                @unlink($file);
            }
        });

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Judul Edit Baru')
            ->assertSee('data-category="Berita"', false)
            ->assertSee('artikel-kartu-', false);

        $this->get('/artikel/' . $item->slug)
            ->assertOk()
            ->assertSee('Berita / Edit')
            ->assertSee('Judul Edit Baru')
            ->assertSee('Paragraf A.')
            ->assertSee('Paragraf B.')
            ->assertSee('artikel-hero-', false);

        $this->get('/admin/artikel-berita/daftar-artikel')
            ->assertOk()
            ->assertSee(route('admin.artikel.daftar.edit', $item), false);

        // Draft: artikel tidak tampil di halaman publik.
        $this->post('/admin/artikel-berita/daftar-artikel/' . $item->id, [
            'category' => 'Artikel',
            'title' => 'Judul Draft Edit',
            'date' => '29 Juni 2026',
            'detail_category' => 'Berita / Draft',
            'detail_body' => 'Isi draft.',
            'intent' => 'draft',
        ])->assertRedirect(route('admin.artikel.daftar.edit', $item));

        $item->refresh();
        $this->assertSame('draft', $item->status);
        $this->assertSame('Judul Draft Edit', $item->title);

        $this->get('/admin/artikel-berita/daftar-artikel')
            ->assertOk()
            ->assertSee('Judul Draft Edit')
            ->assertSee('Draft');

        $this->get('/artikel')->assertOk()->assertDontSee('Judul Draft Edit');
    }
}
