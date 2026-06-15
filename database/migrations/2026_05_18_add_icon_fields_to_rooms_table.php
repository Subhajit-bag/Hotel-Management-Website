<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // For key points icons (store as JSON array matching key_points order)
            $table->json('key_points_icons')->nullable()->after('key_points');
            // For big points icons (store as JSON array matching big_points order)
            $table->json('big_points_icons')->nullable()->after('big_points');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['key_points_icons', 'big_points_icons']);
        });
    }
};