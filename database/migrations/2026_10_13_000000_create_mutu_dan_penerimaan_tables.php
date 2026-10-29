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
        // 1. Tabel Mutu Produksi (sheet Lab)
        Schema::create('mutu_produksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained('lph_uploads')->cascadeOnDelete();
            $table->date('tanggal_laporan')->index();
            $table->unsignedTinyInteger('hari')->nullable(); // 1..31 (null jika baris summary)
            $table->boolean('is_summary')->default(false)->index();
            $table->decimal('tbs_proses', 14, 3)->nullable(); // ton
            $table->decimal('cpo_produksi', 14, 3)->nullable(); // ton
            $table->decimal('kernel_produksi', 14, 3)->nullable(); // ton
            $table->decimal('oer', 8, 4)->nullable(); // %
            $table->decimal('ker', 8, 4)->nullable(); // %
            $table->decimal('kalsium', 12, 2)->nullable(); // kg
            $table->decimal('cpo_ffa', 8, 4)->nullable(); // %
            $table->decimal('cpo_moisture', 8, 4)->nullable(); // %
            $table->decimal('cpo_dirt', 8, 4)->nullable(); // %
            $table->decimal('kernel_ffa', 8, 4)->nullable(); // %
            $table->decimal('kernel_moisture', 8, 4)->nullable(); // %
            $table->decimal('kernel_dirt', 8, 4)->nullable(); // %
            $table->decimal('kernel_broken', 8, 4)->nullable(); // %
            // Standar mutu
            $table->decimal('standar_cpo_ffa', 8, 4)->nullable();
            $table->decimal('standar_cpo_moisture', 8, 4)->nullable();
            $table->decimal('standar_cpo_dirt', 8, 4)->nullable();
            $table->decimal('standar_kernel_ffa', 8, 4)->nullable();
            $table->decimal('standar_kernel_moisture', 8, 4)->nullable();
            $table->decimal('standar_kernel_dirt', 8, 4)->nullable();
            $table->decimal('standar_kernel_broken', 8, 4)->nullable();
            $table->timestamps();

            $table->index(['tanggal_laporan', 'is_summary']);
        });

        // 2. Tabel Penerimaan TBS Harian (sheet TBS baris 8-38)
        Schema::create('penerimaan_tbs_harians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained('lph_uploads')->cascadeOnDelete();
            $table->date('tanggal_laporan')->index();
            $table->unsignedTinyInteger('hari'); // 1..31
            $table->string('supplier_nama');
            $table->string('kategori'); // Inti, Plasma, Luar
            $table->decimal('berat_kg', 14, 2)->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['tanggal_laporan', 'hari']);
        });

        // 3. Tabel Rekap TBS per Asal (sheet TBS baris 39-40)
        Schema::create('penerimaan_tbs_rekap_asals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained('lph_uploads')->cascadeOnDelete();
            $table->date('tanggal_laporan')->index();
            $table->string('supplier_nama');
            $table->string('kategori'); // Inti, Plasma, Luar
            $table->decimal('total_kg', 16, 2)->default(0);
            $table->decimal('persen', 8, 4)->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['tanggal_laporan', 'kategori']);
        });

        // 4. Tabel Rekap Bulanan Penerimaan TBS & Cek Silang LPH
        Schema::create('penerimaan_tbs_rekap_bulans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained('lph_uploads')->cascadeOnDelete();
            $table->date('tanggal_laporan')->unique();
            $table->decimal('total_diterima_kg', 16, 2)->default(0);
            $table->decimal('total_inti_kg', 16, 2)->default(0);
            $table->decimal('total_plasma_kg', 16, 2)->default(0);
            $table->decimal('total_luar_kg', 16, 2)->default(0);
            $table->decimal('persen_inti', 8, 4)->default(0);
            $table->decimal('persen_plasma', 8, 4)->default(0);
            $table->decimal('persen_luar', 8, 4)->default(0);
            $table->decimal('tbs_diterima_lph_kg', 16, 2)->nullable();
            $table->decimal('selisih_kg', 16, 2)->nullable();
            $table->boolean('status_cocok')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerimaan_tbs_rekap_bulans');
        Schema::dropIfExists('penerimaan_tbs_rekap_asals');
        Schema::dropIfExists('penerimaan_tbs_harians');
        Schema::dropIfExists('mutu_produksis');
    }
};
