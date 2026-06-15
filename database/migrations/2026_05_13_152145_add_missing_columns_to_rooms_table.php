<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->integer('discount_percentage')->default(0);
            $table->decimal('price', 10, 2);
            $table->string('price_unit')->default('Per Night');
            $table->string('featured_image');
            $table->json('key_points')->nullable();
            $table->json('gallery_images')->nullable();
            $table->integer('sort_order')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'slug',
                'description',
                'discount_percentage',
                'price',
                'price_unit',
                'featured_image',
                'key_points',
                'gallery_images',
                'sort_order'
            ]);
        });
    }
};
