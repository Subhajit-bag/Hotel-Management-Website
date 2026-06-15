<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_us_section3', function (Blueprint $table) {
            $table->id();
            $table->string('cta_title');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_us_section3');
    }
};