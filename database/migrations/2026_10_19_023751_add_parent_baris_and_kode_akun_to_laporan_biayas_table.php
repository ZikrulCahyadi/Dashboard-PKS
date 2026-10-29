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
        Schema::table('laporan_biayas', function (Blueprint $table) {
            $table->integer('parent_baris')->nullable()->after('baris_excel');
            $table->string('kode_akun')->nullable()->after('parent_baris');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_biayas', function (Blueprint $table) {
            $table->dropColumn(['parent_baris', 'kode_akun']);
        });
    }
};
