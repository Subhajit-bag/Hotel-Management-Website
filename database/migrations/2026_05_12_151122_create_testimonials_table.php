<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('testimonials')) {
            Schema::table('testimonials', function (Blueprint $table) {
                if (!Schema::hasColumn('testimonials', 'user_name')) {
                    $table->string('user_name')->after('id');
                }

                if (!Schema::hasColumn('testimonials', 'from_location')) {
                    $table->string('from_location')->nullable()->after('user_name');
                }

                if (!Schema::hasColumn('testimonials', 'image_path')) {
                    $table->string('image_path')->after('from_location');
                }

                if (!Schema::hasColumn('testimonials', 'description')) {
                    $table->text('description')->after('image_path');
                }

                if (!Schema::hasColumn('testimonials', 'rating')) {
                    $table->integer('rating')->default(5)->after('description');
                }

                if (!Schema::hasColumn('testimonials', 'status')) {
                    $table->enum('status', ['active', 'inactive'])->default('active')->after('rating');
                }

                if (!Schema::hasColumn('testimonials', 'order')) {
                    $table->integer('order')->default(0)->after('status');
                }
            });

            return;
        }

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('user_name');
            $table->string('from_location')->nullable();
            $table->string('image_path');
            $table->text('description');
            $table->integer('rating')->default(5);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
