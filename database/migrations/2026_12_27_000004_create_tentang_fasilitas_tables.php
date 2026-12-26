<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tentang_fasilitas_sections', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100)->nullable();
            $table->longText('title')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tentang_fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('name');
            $table->string('alt')->nullable();
            $table->unsignedInteger('sort')->default(1);
            $table->string('status', 20)->default('published');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tentang_fasilitas');
        Schema::dropIfExists('tentang_fasilitas_sections');
    }
};
