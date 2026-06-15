<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experience_keypoints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section2_id')->constrained('about_us_section2')->onDelete('cascade');
            $table->string('label'); // Left side text input
            $table->string('value'); // Right side text/number/special characters
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_keypoints');
    }
};