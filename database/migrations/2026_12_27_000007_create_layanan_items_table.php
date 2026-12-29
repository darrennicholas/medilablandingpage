<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->nullable()->unique();
            $table->string('name', 160);
            $table->text('description')->nullable();
            $table->json('tags')->nullable();
            $table->json('locations')->nullable();
            $table->string('tint', 60)->nullable();
            $table->string('image')->nullable();
            $table->longText('jenis_title')->nullable();
            $table->text('jenis_subtitle')->nullable();
            $table->json('jenis')->nullable();
            $table->longText('support_title')->nullable();
            $table->text('support_subtitle')->nullable();
            $table->json('support')->nullable();
            $table->json('doctors')->nullable();
            $table->json('faqs')->nullable();
            $table->unsignedInteger('sort')->default(1);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_items');
    }
};
