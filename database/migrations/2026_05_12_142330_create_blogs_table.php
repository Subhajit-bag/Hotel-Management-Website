<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (!Schema::hasColumn('blogs', 'title')) {
                    $table->string('title')->after('id');
                }

                if (!Schema::hasColumn('blogs', 'description')) {
                    $table->text('description')->after('title');
                }

                if (!Schema::hasColumn('blogs', 'image_path')) {
                    $table->string('image_path')->after('description');
                }

                if (!Schema::hasColumn('blogs', 'tags')) {
                    $table->text('tags')->nullable()->after('image_path');
                }

                if (!Schema::hasColumn('blogs', 'published_date')) {
                    $table->date('published_date')->after('tags');
                }

                if (!Schema::hasColumn('blogs', 'status')) {
                    $table->enum('status', ['draft', 'published'])->default('draft')->after('published_date');
                }

                if (!Schema::hasColumn('blogs', 'views')) {
                    $table->integer('views')->default(0)->after('status');
                }
            });

            return;
        }

        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image_path');
            $table->string('tags')->nullable();
            $table->date('published_date');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
