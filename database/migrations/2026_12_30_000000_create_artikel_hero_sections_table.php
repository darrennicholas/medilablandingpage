<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel_hero_sections', function (Blueprint $table) {
            $table->id();
            $table->longText('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('email_placeholder', 120)->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_hero_sections');
    }
};
