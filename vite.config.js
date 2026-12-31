import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/dropdown.css', 'resources/js/dropdown.js', 'resources/css/app.css', 'resources/css/tentang.css', 'resources/css/hubungi.css', 'resources/css/layanan.css', 'resources/css/dokter.css', 'resources/css/dokter-detail.css', 'resources/css/hemodialisa.css', 'resources/css/mcu.css', 'resources/css/laboratorium.css', 'resources/css/vaksinasi.css', 'resources/css/farmasi.css', 'resources/css/konsultasi.css', 'resources/css/radiologi.css', 'resources/css/elektromedis.css', 'resources/css/homecare.css', 'resources/css/corporate.css', 'resources/css/artikel.css', 'resources/css/artikel-detail.css', 'resources/js/app.js', 'resources/js/tentang.js', 'resources/js/hubungi.js', 'resources/js/layanan.js', 'resources/js/dokter.js', 'resources/js/dokter-detail.js', 'resources/js/hemodialisa.js', 'resources/js/mcu.js', 'resources/js/laboratorium.js', 'resources/js/vaksinasi.js', 'resources/js/farmasi.js', 'resources/js/konsultasi.js', 'resources/js/radiologi.js', 'resources/js/elektromedis.js', 'resources/js/homecare.js', 'resources/js/corporate.js', 'resources/js/artikel.js', 'resources/js/artikel-detail.js', 'resources/css/admin-login.css', 'resources/css/admin.css', 'resources/css/admin-seo.css', 'resources/css/admin-users.css', 'resources/js/admin-login.js', 'resources/js/admin.js', 'resources/css/admin-hero-banner.css', 'resources/js/hero-banner.js', 'resources/js/tentang-kami.js', 'resources/js/layanan-kami.js', 'resources/js/dokter-kami.js', 'resources/js/paket-promo.js', 'resources/js/artikel-berita.js', 'resources/js/artikel-hero.js', 'resources/js/sorotan.js', 'resources/js/daftar-artikel.js', 'resources/js/edit-artikel.js', 'resources/js/tentang-deskripsi.js', 'resources/js/tentang-mitra.js', 'resources/js/tentang-visi-misi.js', 'resources/js/tentang-fasilitas.js', 'resources/js/tentang-cabang.js', 'resources/js/tentang-sertifikat.js', 'resources/js/layanan-cms.js', 'resources/js/layanan-hero.js', 'resources/js/dokter-cms.js', 'resources/js/dokter-hero.js', 'resources/js/hubungi-hero.js', 'resources/js/hubungi-kontak.js', 'resources/js/hubungi-pertanyaan.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
