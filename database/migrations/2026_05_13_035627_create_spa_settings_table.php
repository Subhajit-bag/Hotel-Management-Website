<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spa_settings', function (Blueprint $table) {
            $table->id();
            
            // Section 1: Hero Section
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->text('hero_description_2')->nullable();
            $table->json('hero_timings')->nullable(); // Store timings as JSON
            $table->string('hero_image')->nullable(); // Store image path
            
            // Section 2: Cards Section (will store multiple cards as JSON)
            $table->json('cards')->nullable(); // Store all cards data
            
            // Section 3: Video Section
            $table->string('video_title')->nullable();
            $table->text('video_description')->nullable();
            $table->string('video_url')->nullable();
            $table->string('video_bg_image')->nullable();
            
            // Section 4: Features Section (icons)
            $table->json('features')->nullable(); // Store features as JSON
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spa_settings');
    }
};