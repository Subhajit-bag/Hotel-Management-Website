<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('about_label')->nullable();
            $table->string('about_title')->nullable();
            $table->text('about_description')->nullable();
            $table->text('about_description_2')->nullable();
            $table->json('about_timings')->nullable();
            $table->string('reservation_phone')->nullable();
            $table->string('about_image')->nullable();
            $table->string('about_image_2')->nullable();
            $table->string('circle_text')->nullable();
            $table->string('circle_icon')->nullable();
            $table->string('menu_label')->nullable();
            $table->string('menu_title')->nullable();
            $table->json('menu_categories')->nullable();
            $table->string('full_menu_url')->nullable();
            $table->string('video_title')->nullable();
            $table->text('video_description')->nullable();
            $table->string('video_url')->nullable();
            $table->string('video_bg_image')->nullable();
            $table->string('values_label')->nullable();
            $table->string('values_title')->nullable();
            $table->json('values')->nullable();
            $table->string('testimonials_label')->nullable();
            $table->string('testimonials_title')->nullable();
            $table->json('testimonials')->nullable();
            $table->string('tripadvisor_url')->nullable();
            $table->string('cta_title')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_settings');
    }
};
