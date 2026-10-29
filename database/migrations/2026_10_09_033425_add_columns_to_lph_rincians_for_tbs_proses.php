<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lph_rincians', function (Blueprint $table) {
            $table->decimal('hari_ini', 15, 3)->nullable();
            $table->decimal('sd_hari_ini', 15, 3)->nullable();
            $table->decimal('ang_bulan_ini', 15, 3)->nullable();
            $table->decimal('ang_setahun', 15, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lph_rincians', function (Blueprint $table) {
            $table->dropColumn(['hari_ini', 'sd_hari_ini', 'ang_bulan_ini', 'ang_setahun']);
        });
    }
};
