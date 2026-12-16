<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quest_progress', function (Blueprint $table) {
            // 'pending' = menunggu approval admin, 'approved' = disetujui & sedang dikerjakan
            $table->string('status')->default('pending')->after('ign');
        });
    }

    public function down(): void
    {
        Schema::table('quest_progress', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
