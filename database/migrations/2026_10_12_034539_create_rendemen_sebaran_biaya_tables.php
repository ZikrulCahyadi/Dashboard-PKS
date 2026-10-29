<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rendemen Bulanan (sheet Rend_M)
        Schema::create('analisa_rendemen_bulanans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_laporan'); // Mengikuti tanggal upload LPH
            $table->integer('baris_excel');
            $table->string('uraian');
            $table->string('satuan')->nullable();
            // 12 bulan (Jan - Des)
            for ($b = 1; $b <= 12; $b++) {
                $table->decimal("m{$b}", 16, 4)->nullable();
            }
            $table->timestamps();

            $table->index('tanggal_laporan');
        });

        // 2. Rendemen Harian (sheet Rend_D)
        Schema::create('analisa_rendemen_harians', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_laporan'); // Mengikuti tanggal upload LPH
            $table->integer('baris_excel');
            $table->string('uraian');
            $table->string('satuan')->nullable();
            // 31 hari (tgl 1 - 31)
            for ($d = 1; $d <= 31; $d++) {
                $table->decimal("d{$d}", 16, 4)->nullable();
            }
            $table->timestamps();

            $table->index('tanggal_laporan');
        });

        // 3. Sebaran Bulanan (sheet Prod_M)
        Schema::create('sebaran_bulanans', function (Blueprint $table) {
            $table->id();
            $table->string('indikator_key'); // kapasitas, cpo_produksi, kernel_produksi, solar, kalsium, uf_commercial, tbs_olah, ffa_cpo, ffa_kernel, rasio_kalsium
            $table->string('indikator_label');
            $table->string('tipe'); // real_2023, real_2024, real_2025, real_2026, ang_2026
            $table->string('tahun_label'); // '2023', '2024', '2025', '2026', '2026 Anggaran'
            $table->boolean('is_anggaran')->default(false);
            $table->integer('urutan')->default(0);
            for ($b = 1; $b <= 12; $b++) {
                $table->decimal("m{$b}", 18, 4)->nullable();
            }
            $table->timestamps();

            $table->index('indikator_key');
        });

        // 4. Data Biaya MRP (sheet 6.1 & Cvr)
        Schema::create('laporan_biayas', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan');
            $table->string('kategori'); // kartu, stasiun, jenis_biaya
            $table->integer('baris_excel');
            $table->string('nama');
            $table->decimal('realisasi', 18, 4)->nullable(); // kolom N
            $table->decimal('anggaran', 18, 4)->nullable();  // kolom O
            $table->decimal('rp_kg_real', 18, 4)->nullable(); // kolom R
            $table->decimal('rp_kg_ang', 18, 4)->nullable();  // kolom S
            $table->decimal('selisih', 18, 4)->nullable();    // realisasi - anggaran / rp_kg_real - rp_kg_ang
            $table->decimal('achievement', 10, 2)->nullable(); // untuk kartu
            $table->timestamps();

            $table->index(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_biayas');
        Schema::dropIfExists('sebaran_bulanans');
        Schema::dropIfExists('analisa_rendemen_harians');
        Schema::dropIfExists('analisa_rendemen_bulanans');
    }
};
