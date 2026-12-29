<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokter_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->nullable()->unique();
            $table->string('name', 160);
            $table->string('specialization', 120)->nullable();
            $table->string('sip', 80)->nullable();
            $table->string('years', 60)->nullable();
            $table->json('locations')->nullable();
            $table->string('image')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_bg', 255)->nullable();
            $table->json('schedules')->nullable();
            $table->json('testimonials')->nullable();
            $table->json('recommendations')->nullable();
            $table->json('faqs')->nullable();
            $table->unsignedInteger('sort')->default(1);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('dokter_hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->longText('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokter_hero_sections');
        Schema::dropIfExists('dokter_items');
    }
};
