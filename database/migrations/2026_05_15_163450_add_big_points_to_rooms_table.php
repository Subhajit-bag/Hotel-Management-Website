<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // used by AdminRoomController@store/@update
            $table->json('big_points')->nullable()->after('gallery_images');
            $table->text('description_1')->nullable()->after('big_points');
            $table->text('description_2')->nullable()->after('description_1');
            $table->json('key_value_points')->nullable()->after('description_2');
            $table->text('description_3')->nullable()->after('key_value_points');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn([
                'big_points',
                'description_1',
                'description_2',
                'key_value_points',
                'description_3',
            ]);
        });
    }
};

