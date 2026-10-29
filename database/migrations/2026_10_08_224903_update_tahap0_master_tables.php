<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('pengaturans');
        Schema::dropIfExists('kalibrasi_silos');
        Schema::dropIfExists('silos');
        Schema::dropIfExists('anggaran_parameters');
        Schema::dropIfExists('standar_tahunans');
        
        // 1. Pengaturan
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // 2. Modifikasi Supplier
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'urutan')) {
                $table->integer('urutan')->default(0);
            }
            if (!Schema::hasColumn('suppliers', 'aktif')) {
                $table->boolean('aktif')->default(true);
            }
        });
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE suppliers MODIFY kategori VARCHAR(255)");

        // 3. Modifikasi Tangki
        Schema::table('tangkis', function (Blueprint $table) {
            if (!Schema::hasColumn('tangkis', 'jenis')) {
                $table->string('jenis')->nullable();
            }
            if (!Schema::hasColumn('tangkis', 'urutan')) {
                $table->integer('urutan')->default(0);
            }
            if (!Schema::hasColumn('tangkis', 'aktif')) {
                $table->boolean('aktif')->default(true);
            }
        });

        // Drop existing tables to match strict precision requirements
        Schema::dropIfExists('kalibrasi_tangkis');
        Schema::dropIfExists('faktor_suhus');
        Schema::dropIfExists('anggaran_bulanans');
        Schema::dropIfExists('saldo_awals');

        // 4. Kalibrasi Tangki
        Schema::create('kalibrasi_tangkis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tangki_id')->constrained('tangkis')->onDelete('cascade');
            $table->decimal('tinggi_cm', 8, 2);
            $table->decimal('volume_liter', 14, 4);
            $table->timestamps();
            
            $table->unique(['tangki_id', 'tinggi_cm']);
        });

        // 5. Faktor Suhu
        Schema::create('faktor_suhus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tangki_id')->constrained('tangkis')->onDelete('cascade');
            $table->smallInteger('suhu_c');
            $table->decimal('berat_jenis', 10, 8);
            $table->timestamps();
            
            $table->unique(['tangki_id', 'suhu_c']);
        });

        // 6. Silo
        Schema::create('silos', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->decimal('tinggi_maks_cm', 8, 2)->nullable();
            $table->decimal('volume_maks_liter', 14, 4)->nullable();
            $table->decimal('dead_stock_kg', 14, 4)->nullable();
            $table->decimal('berat_jenis', 10, 8)->nullable();
            $table->decimal('ker_per_nut_persen', 8, 4)->nullable();
            $table->decimal('faktor_moisture', 8, 4)->nullable();
            $table->decimal('faktor_dirt', 8, 4)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // 7. Kalibrasi Silo
        Schema::create('kalibrasi_silos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('silo_id')->constrained('silos')->onDelete('cascade');
            $table->decimal('tinggi_cm', 8, 2);
            $table->decimal('volume_liter', 14, 4)->nullable();
            $table->decimal('berat_kg', 14, 4);
            $table->timestamps();
            
            $table->unique(['silo_id', 'tinggi_cm']);
        });

        // 8. Anggaran Bulanan
        Schema::create('anggaran_bulanans', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->bigInteger('tbs_kg')->nullable();
            $table->bigInteger('cpo_kg')->nullable();
            $table->bigInteger('pk_kg')->nullable();
            $table->timestamps();
            
            $table->unique(['tahun', 'bulan', 'supplier_id']);
        });

        // 9. Anggaran Parameter
        Schema::create('anggaran_parameters', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan');
            $table->decimal('kapasitas_std', 8, 2)->nullable();
            $table->decimal('muatan_lori_std', 8, 2)->nullable();
            $table->decimal('kapasitas_press_std', 8, 2)->nullable();
            $table->decimal('rasio_kalsium_std', 8, 2)->nullable();
            $table->integer('hari_proses')->nullable();
            $table->timestamps();
            
            $table->unique(['tahun', 'bulan']);
        });

        // 10. Standar Tahunan
        Schema::create('standar_tahunans', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->string('kode');
            $table->decimal('nilai', 10, 4);
            $table->timestamps();
            
            $table->unique(['tahun', 'kode']);
        });

        // 11. Saldo Awal
        Schema::create('saldo_awals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_peralihan')->unique();
            $table->bigInteger('tbs_kg')->default(0);
            $table->bigInteger('cpo_kg')->default(0);
            $table->bigInteger('pk_kg')->default(0);
            $table->decimal('jam_olah', 12, 1)->default(0);
            $table->integer('hari_proses')->default(0);
            $table->decimal('alb_persen', 8, 4)->default(0);
            $table->json('losses_oil')->nullable();
            $table->json('losses_kernel')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Add down logic later if needed
    }
};
