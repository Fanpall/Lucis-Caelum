<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quests', function (Blueprint $table) {
            // Default 1 pemain, maksimal diatur 4 di form & validasi
            $table->unsignedTinyInteger('max_players')->default(1)->after('reward');
        });
    }

    public function down(): void
    {
        Schema::table('quests', function (Blueprint $table) {
            $table->dropColumn('max_players');
        });
    }
};
