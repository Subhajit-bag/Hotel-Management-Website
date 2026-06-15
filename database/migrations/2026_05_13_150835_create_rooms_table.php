<?php
// database/migrations/2026_05_13_150835_create_rooms_table.php (REPLACED)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->integer('discount_percentage')->default(0);
            $table->decimal('price', 10, 2);
            $table->string('price_unit')->default('Per Night'); // Per Night, Per Day, Per Week, etc.
            $table->string('featured_image'); // Main image path
            $table->json('key_points')->nullable(); // Store key points as JSON
            $table->json('gallery_images')->nullable(); // Store multiple gallery images
            $table->json('big_points')->nullable(); // Store 3 big points as JSON
            $table->text('description_1')->nullable();
            $table->text('description_2')->nullable();
            $table->json('key_value_points')->nullable(); // Store key-value pairs as JSON
            $table->text('description_3')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};