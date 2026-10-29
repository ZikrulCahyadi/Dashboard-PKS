<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('nilai_historis');
        Schema::dropIfExists('metrik_historis');

        Schema::create('metrik_historis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('satuan')->nullable();
            $table->string('kelompok');
            $table->integer('desimal')->default(2);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('nilai_historis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('metrik_id')->constrained('metrik_historis')->onDelete('cascade');
            $table->enum('tipe', ['real', 'anggaran']);
            $table->integer('tahun');
            $table->integer('bulan');
            $table->decimal('nilai', 18, 6)->nullable();
            $table->timestamps();

            $table->unique(['metrik_id', 'tipe', 'tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_historis');
        Schema::dropIfExists('metrik_historis');
    }
};
