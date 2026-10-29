<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('detail_tables');
        
        Schema::create('lph_rincians', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('upload_id'); // LphUpload or MrpUpload ID
            $table->string('kode_indikator');
            $table->string('kelompok')->nullable();
            $table->string('label');
            $table->decimal('realisasi', 15, 3)->nullable();
            $table->decimal('anggaran', 15, 3)->nullable();
            $table->decimal('selisih', 15, 3)->nullable();
            $table->decimal('tambahan', 15, 3)->nullable(); // e.g. Rp/kg TBS
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('lph_trens', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal'); // The report date
            $table->string('kode');
            $table->enum('jenis', ['harian', 'bulanan']);
            $table->string('periode'); // e.g., "1", "2" for days, or "1" (Jan) for months
            $table->decimal('nilai', 15, 3)->nullable();
            $table->decimal('anggaran', 15, 3)->nullable(); // Used for monthly budget
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lph_rincians');
        Schema::dropIfExists('lph_trens');
    }
};
