<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('blog_id')->constrained()->onDelete('cascade');

            $table->text('description')->nullable();
            $table->text('description2')->nullable();
            $table->text('description3')->nullable();

            $table->text('dialog')->nullable();

            $table->string('speaker')->nullable();

            $table->string('title')->nullable();

            $table->text('description4')->nullable();
            $table->text('description5')->nullable();
            $table->text('description6')->nullable();

            $table->string('pic1')->nullable();
            $table->string('pic2')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_details');
    }
};