<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_us_section2', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title2')->nullable();
            $table->text('description');
            $table->string('image1_path')->nullable();
            $table->string('bg_image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_us_section2');
    }
};