<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hubungi_contact_sections', function (Blueprint $table) {
            $table->json('social_logos')->nullable()->after('socials');
        });
    }

    public function down(): void
    {
        Schema::table('hubungi_contact_sections', function (Blueprint $table) {
            $table->dropColumn('social_logos');
        });
    }
};
