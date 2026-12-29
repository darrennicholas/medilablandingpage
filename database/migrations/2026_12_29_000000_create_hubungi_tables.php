<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hubungi_hero_sections', function (Blueprint $table) {
            $table->id();
            $table->longText('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('hubungi_contact_sections', function (Blueprint $table) {
            $table->id();
            $table->longText('heading')->nullable();
            $table->text('description')->nullable();
            $table->json('clinics')->nullable();
            $table->json('emails')->nullable();
            $table->json('phones')->nullable();
            $table->json('socials')->nullable();
            $table->string('cta_image')->nullable();
            $table->string('cta_url', 500)->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hubungi_contact_sections');
        Schema::dropIfExists('hubungi_hero_sections');
    }
};
