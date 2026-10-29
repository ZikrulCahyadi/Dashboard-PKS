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
        Schema::create('kpi_periodes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['realisasi', 'anggaran']);
            $table->integer('tahun');
            $table->integer('bulan');
            $table->bigInteger('tbs_kg')->nullable();
            $table->decimal('kapasitas', 18, 4)->nullable();
            $table->decimal('biaya', 18, 4)->nullable();
            $table->decimal('uf_commercial', 18, 4)->nullable();
            $table->decimal('oer', 18, 4)->nullable();
            $table->decimal('ker', 18, 4)->nullable();
            $table->decimal('alb', 18, 4)->nullable();
            $table->decimal('oil_losses', 18, 4)->nullable();
            $table->decimal('kernel_losses', 18, 4)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['tipe', 'tahun', 'bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_periodes');
    }
};
