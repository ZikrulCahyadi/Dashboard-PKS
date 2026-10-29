<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Supplier
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->enum('kategori', ['Inti', 'Plasma', 'Luar']);
            $table->timestamps();
        });

        // 2. Tangki
        Schema::create('tangkis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->enum('jenis_produk', ['CPO', 'PK', 'Limbah', 'Lainnya']);
            $table->timestamps();
        });

        // 3. Kalibrasi Tangki
        Schema::create('kalibrasi_tangkis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tangki_id')->constrained('tangkis')->onDelete('cascade');
            $table->decimal('tinggi_cm', 10, 2);
            $table->decimal('volume_liter', 15, 2);
            $table->timestamps();
            
            $table->unique(['tangki_id', 'tinggi_cm']);
        });

        // 4. Faktor Suhu
        Schema::create('faktor_suhus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tangki_id')->constrained('tangkis')->onDelete('cascade');
            $table->decimal('suhu_c', 8, 2);
            $table->decimal('berat_jenis', 10, 6);
            $table->timestamps();
            
            $table->unique(['tangki_id', 'suhu_c']);
        });

        // 5. Anggaran Bulanan
        Schema::create('anggaran_bulanans', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan');
            $table->bigInteger('tbs_kg')->default(0);
            $table->bigInteger('cpo_kg')->default(0);
            $table->bigInteger('pk_kg')->default(0);
            $table->decimal('jam_olah', 10, 2)->default(0);
            $table->integer('hari_proses')->default(0);
            $table->decimal('kapasitas_standar', 8, 2)->default(90);
            $table->decimal('standar_alb', 8, 2)->default(0);
            $table->decimal('kadar_air', 8, 2)->default(0);
            $table->decimal('kadar_kotoran', 8, 2)->default(0);
            $table->decimal('standar_oil_losses', 8, 3)->default(0);
            $table->decimal('standar_kernel_losses', 8, 3)->default(0);
            $table->timestamps();
            
            $table->unique(['tahun', 'bulan']);
        });

        // 6. Saldo Awal
        Schema::create('saldo_awals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_peralihan')->unique();
            $table->bigInteger('total_tbs_kg')->default(0);
            $table->bigInteger('total_cpo_kg')->default(0);
            $table->bigInteger('total_pk_kg')->default(0);
            $table->decimal('total_jam_olah', 15, 2)->default(0);
            $table->integer('total_hari_proses')->default(0);
            
            // Pembobot perhitungan akumulatif (sum dari persen * kg)
            $table->decimal('sum_alb_cpo', 20, 2)->default(0);
            $table->decimal('sum_oil_losses_tbs', 20, 2)->default(0);
            $table->decimal('sum_kernel_losses_tbs', 20, 2)->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_awals');
        Schema::dropIfExists('anggaran_bulanans');
        Schema::dropIfExists('faktor_suhus');
        Schema::dropIfExists('kalibrasi_tangkis');
        Schema::dropIfExists('tangkis');
        Schema::dropIfExists('suppliers');
    }
};
