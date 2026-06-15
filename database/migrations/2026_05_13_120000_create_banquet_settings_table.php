<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banquet_settings', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image')->nullable();
            $table->string('section_label')->nullable();
            $table->string('title')->nullable();
            $table->string('about_image')->nullable();
            $table->string('about_title')->nullable();
            $table->text('about_description')->nullable();
            $table->json('about_points')->nullable();
            $table->string('inquiry_phone')->nullable();
            $table->string('spaces_label')->nullable();
            $table->string('spaces_title')->nullable();
            $table->json('spaces')->nullable();
            $table->string('amenities_label')->nullable();
            $table->string('amenities_title')->nullable();
            $table->json('amenities')->nullable();
            $table->string('cta_title')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banquet_settings');
    }
};
