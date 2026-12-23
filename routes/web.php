<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroBannerController;
use App\Http\Controllers\Admin\LayananKamiController;
use App\Http\Controllers\Admin\TentangKamiController;
use App\Http\Controllers\ContactController;
use App\Models\AboutSection;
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

    return view('landing', ['hero' => $hero, 'about' => $about, 'layananKami' => $layananKami]);
});
Route::view('/tentang', 'tentang')->name('tentang');
Route::view('/layanan', 'layanan')->name('layanan');
Route::view('/layanan/hemodialisa', 'layanan-hemodialisa')->name('layanan.hemodialisa');
Route::view('/layanan/mcu', 'layanan-mcu')->name('layanan.mcu');
Route::view('/layanan/laboratorium', 'layanan-laboratorium')->name('layanan.laboratorium');
Route::view('/layanan/vaksinasi', 'layanan-vaksinasi')->name('layanan.vaksinasi');
Route::view('/layanan/farmasi', 'layanan-farmasi')->name('layanan.farmasi');
Route::view('/layanan/konsultasi', 'layanan-konsultasi')->name('layanan.konsultasi');
Route::view('/layanan/radiologi', 'layanan-radiologi')->name('layanan.radiologi');
Route::view('/layanan/elektromedis', 'layanan-elektromedis')->name('layanan.elektromedis');
Route::view('/layanan/homecare', 'layanan-homecare')->name('layanan.homecare');
Route::view('/layanan/corporate', 'layanan-corporate')->name('layanan.corporate');
Route::view('/artikel', 'artikel')->name('artikel');
Route::get('/artikel/{slug}', function (string $slug) {
    return view('artikel-detail', ['slug' => $slug]);
})->name('artikel.detail');
Route::view('/dokter', 'dokter')->name('dokter');
Route::get('/dokter/{slug}', function (string $slug) {
    return view('dokter-detail', ['slug' => $slug]);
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
        Route::get('/beranda/hero-banner', [HeroBannerController::class, 'edit'])->name('hero-banner');
        Route::post('/beranda/hero-banner', [HeroBannerController::class, 'save'])->name('hero-banner.save');
        Route::get('/beranda/tentang-kami', [TentangKamiController::class, 'edit'])->name('tentang-kami');
        Route::post('/beranda/tentang-kami', [TentangKamiController::class, 'save'])->name('tentang-kami.save');
        Route::get('/beranda/layanan-kami', [LayananKamiController::class, 'edit'])->name('layanan-kami');
        Route::post('/beranda/layanan-kami', [LayananKamiController::class, 'save'])->name('layanan-kami.save');

        Route::get('/beranda/{page}', [CmsPageController::class, 'beranda'])
            ->whereIn('page', array_keys(CmsPageController::BERANDA_PAGES))
            ->name('beranda.page');

        Route::get('/{module}', [CmsPageController::class, 'module'])
            ->whereIn('module', array_keys(CmsPageController::MODULES))
            ->name('module');
    });
});
