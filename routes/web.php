<?php

use App\Http\Controllers\Admin\ArtikelBeritaController;
use App\Http\Controllers\Admin\ArtikelDaftarController;
use App\Http\Controllers\Admin\ArtikelHeroController;
use App\Http\Controllers\Admin\ArtikelSorotanController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokterCmsController;
use App\Http\Controllers\Admin\DokterHeroController;
use App\Http\Controllers\Admin\DokterKamiController;
use App\Http\Controllers\Admin\HeroBannerController;
use App\Http\Controllers\Admin\HubungiCmsController;
use App\Http\Controllers\Admin\LayananCmsController;
use App\Http\Controllers\Admin\LayananHeroController;
use App\Http\Controllers\Admin\LayananKamiController;
use App\Http\Controllers\Admin\PaketPromoController;
use App\Http\Controllers\Admin\SeoCmsController;
use App\Http\Controllers\Admin\TentangCabangController;
use App\Http\Controllers\Admin\TentangDeskripsiController;
use App\Http\Controllers\Admin\TentangFasilitasController;
use App\Http\Controllers\Admin\TentangMitraController;
use App\Http\Controllers\Admin\TentangSertifikatController;
use App\Http\Controllers\Admin\TentangVisiMisiController;
use App\Http\Controllers\Admin\TentangKamiController;
use App\Http\Controllers\Admin\UserCmsController;
use App\Http\Controllers\ContactController;
use App\Models\AboutSection;
use App\Models\ArtikelSection;
use App\Models\DokterSection;
use App\Models\HeroBanner;
use App\Models\LayananSection;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $hero = HeroBannerController::withDefaults(HeroBanner::query()
        ->where('status', 'publish')
        ->whereNotNull('published_at')
        ->orderByDesc('published_at')
        ->first());

    $about = AboutSection::query()
        ->where('status', 'publish')
        ->whereNotNull('published_at')
        ->orderByDesc('published_at')
        ->first() ?? new AboutSection(TentangKamiController::DEFAULTS);

    $layananKami = LayananSection::query()
        ->where('status', 'publish')
        ->whereNotNull('published_at')
        ->orderByDesc('published_at')
        ->first() ?? LayananKamiController::defaultSection();

    $dokterKami = DokterSection::query()
        ->where('status', 'publish')
        ->whereNotNull('published_at')
        ->orderByDesc('published_at')
        ->first() ?? DokterKamiController::defaultSection();

    $promoPublic = PaketPromoController::publicData();

    $artikelKami = ArtikelSection::query()
        ->where('status', 'publish')
        ->whereNotNull('published_at')
        ->orderByDesc('published_at')
        ->first() ?? ArtikelBeritaController::defaultSection();

    $tentangDeskripsi = TentangDeskripsiController::publishedSection();

    return view('landing', [
        'hero' => $hero,
        'about' => $about,
        'layananKami' => $layananKami,
        'dokterKami' => $dokterKami,
        'promoSection' => $promoPublic['section'],
        'promos' => $promoPublic['promos'],
        'artikelKami' => $artikelKami,
        'tentangDeskripsi' => $tentangDeskripsi,
    ]);
});
Route::get('/tentang', function () {
    return view('tentang', [
        'tentangDeskripsi' => TentangDeskripsiController::publishedSection(),
        'tentangMitra' => TentangMitraController::publicData(),
        'tentangVisiMisi' => TentangVisiMisiController::publishedSection(),
        'tentangFasilitas' => TentangFasilitasController::publicData(),
        'tentangCabang' => TentangCabangController::publicData(),
        'tentangSertifikat' => TentangSertifikatController::publicData(),
    ]);
})->name('tentang');
Route::get('/layanan', function () {
    $hero = LayananHeroController::publicSection();
    return view('layanan', [
        'layananHero' => $hero,
        'layananItems' => LayananCmsController::publicData(is_array($hero->items) ? $hero->items : null),
    ]);
})->name('layanan');
foreach ([
    'hemodialisa' => 'layanan-hemodialisa',
    'mcu' => 'layanan-mcu',
    'laboratorium' => 'layanan-laboratorium',
    'homecare' => 'layanan-homecare',
    'corporate' => 'layanan-corporate',
    'radiologi' => 'layanan-radiologi',
    'vaksinasi' => 'layanan-vaksinasi',
    'farmasi' => 'layanan-farmasi',
    'konsultasi' => 'layanan-konsultasi',
    'elektromedis' => 'layanan-elektromedis',
] as $detailSlug => $detailView) {
    Route::get('/layanan/' . $detailSlug, function () use ($detailSlug, $detailView) {
        return view($detailView, [
            'layananItem' => LayananCmsController::publicBySlug($detailSlug),
        ]);
    })->name('layanan.' . $detailSlug);
}
Route::get('/artikel', function () {
    return view('artikel', [
        'artikelHero' => ArtikelHeroController::publicSection(),
        'artikelSorotan' => ArtikelSorotanController::publicSection(),
        'artikelList' => ArtikelDaftarController::publicSection(),
    ]);
})->name('artikel');
Route::get('/artikel/{slug}', function (string $slug) {
    return view('artikel-detail', [
        'slug' => $slug,
        'artikelDetail' => ArtikelDaftarController::publicDetail($slug),
    ]);
})->name('artikel.detail');
Route::get('/dokter', function () {
    $dokterHero = DokterHeroController::publicSection();

    return view('dokter', [
        'dokterHero' => $dokterHero,
        'doctors' => DokterCmsController::publicData(DokterHeroController::normalizeSlugs($dokterHero->items ?? [])),
    ]);
})->name('dokter');
Route::get('/dokter/{slug}', function (string $slug) {
    $doctor = DokterCmsController::publicBySlug($slug);
    abort_unless($doctor, 404);

    return view('dokter-detail', [
        'doctor' => $doctor,
        'recommendations' => DokterCmsController::resolvedRecommendations($doctor),
    ]);
})->name('dokter.detail');
Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('hubungi');
Route::post('/hubungi-kami', [ContactController::class, 'store'])->name('hubungi.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/pesan', [DashboardController::class, 'messages'])->name('messages');
        Route::get('/tentang/deskripsi-singkat', [TentangDeskripsiController::class, 'edit'])->name('tentang.deskripsi');
        Route::post('/tentang/deskripsi-singkat', [TentangDeskripsiController::class, 'save'])->name('tentang.deskripsi.save');

        Route::get('/tentang/mitra', [TentangMitraController::class, 'index'])->name('tentang.mitra');
        Route::post('/tentang/mitra', [TentangMitraController::class, 'saveSection'])->name('tentang.mitra.save');
        Route::get('/tentang/mitra/tambah', [TentangMitraController::class, 'create'])->name('tentang.mitra.create');
        Route::post('/tentang/mitra/tambah', [TentangMitraController::class, 'store'])->name('tentang.mitra.store');
        Route::post('/tentang/mitra/urutan', [TentangMitraController::class, 'reorder'])->name('tentang.mitra.reorder');
        Route::get('/tentang/mitra/{mitra}/edit', [TentangMitraController::class, 'edit'])->name('tentang.mitra.edit');
        Route::post('/tentang/mitra/{mitra}', [TentangMitraController::class, 'update'])->name('tentang.mitra.update');
        Route::delete('/tentang/mitra/{mitra}', [TentangMitraController::class, 'destroy'])->name('tentang.mitra.destroy');

        Route::get('/tentang/visi-misi', [TentangVisiMisiController::class, 'edit'])->name('tentang.visi-misi');
        Route::post('/tentang/visi-misi', [TentangVisiMisiController::class, 'save'])->name('tentang.visi-misi.save');

        Route::get('/tentang/fasilitas', [TentangFasilitasController::class, 'index'])->name('tentang.fasilitas');
        Route::post('/tentang/fasilitas', [TentangFasilitasController::class, 'saveSection'])->name('tentang.fasilitas.save');
        Route::get('/tentang/fasilitas/tambah', [TentangFasilitasController::class, 'create'])->name('tentang.fasilitas.create');
        Route::post('/tentang/fasilitas/tambah', [TentangFasilitasController::class, 'store'])->name('tentang.fasilitas.store');
        Route::post('/tentang/fasilitas/urutan', [TentangFasilitasController::class, 'reorder'])->name('tentang.fasilitas.reorder');
        Route::get('/tentang/fasilitas/{fasilitas}/edit', [TentangFasilitasController::class, 'edit'])->name('tentang.fasilitas.edit');
        Route::post('/tentang/fasilitas/{fasilitas}', [TentangFasilitasController::class, 'update'])->name('tentang.fasilitas.update');
        Route::delete('/tentang/fasilitas/{fasilitas}', [TentangFasilitasController::class, 'destroy'])->name('tentang.fasilitas.destroy');

        Route::get('/tentang/cabang-klinik', [TentangCabangController::class, 'index'])->name('tentang.cabang');
        Route::post('/tentang/cabang-klinik', [TentangCabangController::class, 'saveSection'])->name('tentang.cabang.save');
        Route::get('/tentang/cabang-klinik/tambah', [TentangCabangController::class, 'create'])->name('tentang.cabang.create');
        Route::post('/tentang/cabang-klinik/tambah', [TentangCabangController::class, 'store'])->name('tentang.cabang.store');
        Route::post('/tentang/cabang-klinik/urutan', [TentangCabangController::class, 'reorder'])->name('tentang.cabang.reorder');
        Route::get('/tentang/cabang-klinik/{cabang}/edit', [TentangCabangController::class, 'edit'])->name('tentang.cabang.edit');
        Route::post('/tentang/cabang-klinik/{cabang}', [TentangCabangController::class, 'update'])->name('tentang.cabang.update');
        Route::delete('/tentang/cabang-klinik/{cabang}', [TentangCabangController::class, 'destroy'])->name('tentang.cabang.destroy');

        Route::get('/tentang/sertifikat', [TentangSertifikatController::class, 'index'])->name('tentang.sertifikat');
        Route::post('/tentang/sertifikat', [TentangSertifikatController::class, 'saveSection'])->name('tentang.sertifikat.save');
        Route::get('/tentang/sertifikat/tambah', [TentangSertifikatController::class, 'create'])->name('tentang.sertifikat.create');
        Route::post('/tentang/sertifikat/tambah', [TentangSertifikatController::class, 'store'])->name('tentang.sertifikat.store');
        Route::post('/tentang/sertifikat/urutan', [TentangSertifikatController::class, 'reorder'])->name('tentang.sertifikat.reorder');
        Route::get('/tentang/sertifikat/{sertifikat}/edit', [TentangSertifikatController::class, 'edit'])->name('tentang.sertifikat.edit');
        Route::post('/tentang/sertifikat/{sertifikat}', [TentangSertifikatController::class, 'update'])->name('tentang.sertifikat.update');
        Route::delete('/tentang/sertifikat/{sertifikat}', [TentangSertifikatController::class, 'destroy'])->name('tentang.sertifikat.destroy');

        Route::get('/tentang/{section}', [CmsPageController::class, 'tentangSection'])
            ->whereIn('section', array_keys(CmsPageController::TENTANG_PAGES))
            ->name('tentang.section');

        Route::get('/beranda/hero-banner', [HeroBannerController::class, 'edit'])->name('hero-banner');
        Route::post('/beranda/hero-banner', [HeroBannerController::class, 'save'])->name('hero-banner.save');
        Route::redirect('/beranda/tentang-kami', '/admin/tentang/deskripsi-singkat')->name('tentang-kami');
        Route::get('/beranda/layanan-kami', [LayananKamiController::class, 'edit'])->name('layanan-kami');
        Route::post('/beranda/layanan-kami', [LayananKamiController::class, 'save'])->name('layanan-kami.save');
        Route::get('/beranda/dokter-kami', [DokterKamiController::class, 'edit'])->name('dokter-kami');
        Route::post('/beranda/dokter-kami', [DokterKamiController::class, 'save'])->name('dokter-kami.save');

        Route::get('/beranda/artikel-berita', [ArtikelBeritaController::class, 'edit'])->name('artikel-berita');
        Route::post('/beranda/artikel-berita', [ArtikelBeritaController::class, 'save'])->name('artikel-berita.save');

        Route::get('/artikel-berita/hero-banner', [ArtikelHeroController::class, 'edit'])->name('artikel.hero');
        Route::post('/artikel-berita/hero-banner', [ArtikelHeroController::class, 'save'])->name('artikel.hero.save');
        Route::get('/artikel-berita/sorotan', [ArtikelSorotanController::class, 'edit'])->name('artikel.sorotan');
        Route::post('/artikel-berita/sorotan', [ArtikelSorotanController::class, 'save'])->name('artikel.sorotan.save');
        Route::get('/artikel-berita/daftar-artikel', [ArtikelDaftarController::class, 'edit'])->name('artikel.daftar');
        Route::post('/artikel-berita/daftar-artikel', [ArtikelDaftarController::class, 'save'])->name('artikel.daftar.save');
        Route::get('/artikel-berita/daftar-artikel/{artikel}/edit', [ArtikelDaftarController::class, 'editItem'])->name('artikel.daftar.edit');
        Route::post('/artikel-berita/daftar-artikel/{artikel}', [ArtikelDaftarController::class, 'updateItem'])->name('artikel.daftar.update');

        Route::get('/beranda/paket-promo', [PaketPromoController::class, 'index'])->name('paket-promo');
        Route::post('/beranda/paket-promo', [PaketPromoController::class, 'saveSection'])->name('paket-promo.save');
        Route::get('/beranda/paket-promo/tambah', [PaketPromoController::class, 'create'])->name('paket-promo.create');
        Route::post('/beranda/paket-promo/tambah', [PaketPromoController::class, 'store'])->name('paket-promo.store');
        Route::post('/beranda/paket-promo/urutan', [PaketPromoController::class, 'reorder'])->name('paket-promo.reorder');
        Route::get('/beranda/paket-promo/{promo}/edit', [PaketPromoController::class, 'edit'])->name('paket-promo.edit');
        Route::post('/beranda/paket-promo/{promo}', [PaketPromoController::class, 'update'])->name('paket-promo.update');
        Route::delete('/beranda/paket-promo/{promo}', [PaketPromoController::class, 'destroy'])->name('paket-promo.destroy');

        Route::get('/beranda/{page}', [CmsPageController::class, 'beranda'])
            ->whereIn('page', array_keys(CmsPageController::BERANDA_PAGES))
            ->name('beranda.page');

        Route::get('/layanan', [LayananCmsController::class, 'index'])->name('layanan.index');
        Route::get('/layanan/tambah', [LayananCmsController::class, 'create'])->name('layanan.create');
        Route::post('/layanan/tambah', [LayananCmsController::class, 'store'])->name('layanan.store');
        Route::post('/layanan/urutan', [LayananCmsController::class, 'reorder'])->name('layanan.reorder');
        Route::get('/layanan/hero-banner', [LayananHeroController::class, 'edit'])->name('layanan.hero');
        Route::post('/layanan/hero-banner', [LayananHeroController::class, 'save'])->name('layanan.hero.save');
        Route::get('/layanan/{layanan}/edit', [LayananCmsController::class, 'edit'])->name('layanan.edit');
        Route::post('/layanan/{layanan}', [LayananCmsController::class, 'update'])->name('layanan.update');
        Route::delete('/layanan/{layanan}', [LayananCmsController::class, 'destroy'])->name('layanan.destroy');

        Route::get('/dokter', [DokterCmsController::class, 'index'])->name('dokter.index');
        Route::get('/dokter/tambah', [DokterCmsController::class, 'create'])->name('dokter.create');
        Route::post('/dokter/tambah', [DokterCmsController::class, 'store'])->name('dokter.store');
        Route::post('/dokter/urutan', [DokterCmsController::class, 'reorder'])->name('dokter.reorder');
        Route::get('/dokter/hero-banner', [DokterHeroController::class, 'edit'])->name('dokter.hero');
        Route::post('/dokter/hero-banner', [DokterHeroController::class, 'save'])->name('dokter.hero.save');
        Route::get('/dokter/{dokter}/edit', [DokterCmsController::class, 'edit'])->name('dokter.edit');
        Route::post('/dokter/{dokter}', [DokterCmsController::class, 'update'])->name('dokter.update');
        Route::delete('/dokter/{dokter}', [DokterCmsController::class, 'destroy'])->name('dokter.destroy');

        Route::get('/hubungi-kami/hero-banner', [HubungiCmsController::class, 'editHero'])->name('hubungi.hero');
        Route::post('/hubungi-kami/hero-banner', [HubungiCmsController::class, 'saveHero'])->name('hubungi.hero.save');
        Route::get('/hubungi-kami/informasi-kontak', [HubungiCmsController::class, 'editContact'])->name('hubungi.kontak');
        Route::post('/hubungi-kami/informasi-kontak', [HubungiCmsController::class, 'saveContact'])->name('hubungi.kontak.save');
        Route::get('/hubungi-kami/kirim-pertanyaan', [HubungiCmsController::class, 'editQuestion'])->name('hubungi.question');
        Route::post('/hubungi-kami/kirim-pertanyaan', [HubungiCmsController::class, 'saveQuestion'])->name('hubungi.question.save');

        Route::get('/seo', [SeoCmsController::class, 'index'])->name('seo');
        Route::post('/seo', [SeoCmsController::class, 'save'])->name('seo.save');
        Route::get('/users', [UserCmsController::class, 'index'])->name('users');

        Route::get('/{module}', [CmsPageController::class, 'module'])
            ->whereIn('module', array_keys(CmsPageController::MODULES))
            ->name('module');
    });
});
