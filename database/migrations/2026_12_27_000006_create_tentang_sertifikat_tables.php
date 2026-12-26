<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tentang_sertifikat_sections', function (Blueprint $table) {
            $table->id();
            $table->longText('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tentang_sertifikat', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('name');
            $table->unsignedInteger('sort')->default(1);
            $table->string('status', 20)->default('published');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tentang_sertifikat');
        Schema::dropIfExists('tentang_sertifikat_sections');
    }
};
