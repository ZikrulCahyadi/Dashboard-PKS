<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpi_periodes', function (Blueprint $table) {
            $table->bigInteger('cpo_kg')->nullable()->after('tbs_kg');
            $table->bigInteger('pk_kg')->nullable()->after('cpo_kg');
            $table->decimal('jam_olah', 10, 2)->nullable()->after('pk_kg');
            $table->decimal('jam_komersial', 10, 2)->nullable()->after('jam_olah');
            $table->bigInteger('total_biaya_rp')->nullable()->after('kernel_losses');
        });
    }

    public function down(): void
    {
        Schema::table('kpi_periodes', function (Blueprint $table) {
            $table->dropColumn(['cpo_kg', 'pk_kg', 'jam_olah', 'jam_komersial', 'total_biaya_rp']);
        });
    }
};
