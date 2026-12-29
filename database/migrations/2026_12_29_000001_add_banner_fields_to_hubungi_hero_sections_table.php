<?php

use App\Http\Controllers\Admin\HubungiCmsController;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hubungi_hero_sections', function (Blueprint $table) {
            $table->string('image')->nullable()->after('subtitle');
            $table->string('phone', 60)->nullable()->after('image');
            $table->string('button_label', 120)->nullable()->after('phone');
            $table->string('button_url', 500)->nullable()->after('button_label');
        });

        $defaults = HubungiCmsController::HERO_DEFAULTS;
        foreach (DB::table('hubungi_hero_sections')->get() as $row) {
            $isOldHero = in_array((string) $row->title, ['', 'Hubungi Kami'], true)
                && str_contains((string) $row->subtitle, 'Punya pertanyaan seputar layanan');
            if (! $row->image || $isOldHero) {
                DB::table('hubungi_hero_sections')->where('id', $row->id)->update([
                    'image' => $row->image ?: $defaults['image'],
                    'title' => $isOldHero ? $defaults['title'] : $row->title,
                    'phone' => $row->phone ?: $defaults['phone'],
                    'subtitle' => $isOldHero ? $defaults['subtitle'] : ($row->subtitle ?: $defaults['subtitle']),
                    'button_label' => $row->button_label ?: $defaults['button_label'],
                    'button_url' => $row->button_url ?: $defaults['button_url'],
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('hubungi_hero_sections', function (Blueprint $table) {
            $table->dropColumn(['image', 'phone', 'button_label', 'button_url']);
        });
    }
};
