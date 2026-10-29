<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lph_barises', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('upload_id');
            $table->date('tanggal');
            $table->integer('baris_excel');
            $table->string('seksi'); // I, II, III, IV, V, VI, VII
            $table->string('nomor')->nullable(); // e.g., 1.1., 2.1.a., 4.3.
            $table->string('label');
            $table->enum('tingkat', ['induk', 'anak'])->default('induk');
            $table->string('satuan')->nullable();
            
            // Kolom nilai
            $table->decimal('hari_ini', 18, 4)->nullable();           // Kolom I (atau L di seksi VI)
            $table->decimal('sd_hari_ini', 18, 4)->nullable();        // Kolom J (atau M di seksi VI)
            $table->decimal('ang_bulan_ini', 18, 4)->nullable();      // Kolom K (atau STD di seksi VI)
            $table->decimal('real_sd_bulan_ini', 18, 4)->nullable();  // Kolom L (atau N di seksi VI)
            $table->decimal('ang_sd_bulan_ini', 18, 4)->nullable();   // Kolom M
            $table->decimal('ang_setahun', 18, 4)->nullable();        // Kolom N
            
            $table->string('kode_indikator')->nullable(); // tbs_proses, kapasitas, uf_commercial, oer, ker, alb, oil_losses, kernel_losses
            $table->timestamps();

            $table->index(['upload_id', 'seksi']);
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lph_barises');
    }
};
