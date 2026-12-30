<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('category', 40)->default('Artikel');
            $table->text('title');
            $table->string('date', 60)->nullable();
            $table->string('image')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('alt', 255)->nullable();
            $table->string('featured_alt', 255)->nullable();
            $table->string('detail_category', 120)->nullable();
            $table->longText('detail_body')->nullable();
            $table->string('detail_image')->nullable();
            $table->string('status', 20)->default('published');
            $table->unsignedInteger('sort')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_items');
    }
};
