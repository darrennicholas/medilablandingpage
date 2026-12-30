<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel_sorotan_sections', function (Blueprint $table) {
            $table->id();
            $table->longText('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->json('items')->nullable();
            $table->string('detail_category', 120)->nullable();
            $table->text('detail_title')->nullable();
            $table->string('detail_date', 60)->nullable();
            $table->longText('detail_body')->nullable();
            $table->string('detail_image')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_sorotan_sections');
    }
};
