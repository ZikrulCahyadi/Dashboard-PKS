<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 6. MUTU TBS
        Schema::create('mutu_tbs_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->integer('trip_terima')->nullable();
            $table->decimal('berat_sample_kg', 8, 2)->nullable();
            $table->integer('trip_sample')->nullable();
            
            $cols = [
                'mentah', 'kurang_matang', 'matang', 'lewat_matang', 'janjang_kosong', 'busuk', 
                'tandan_panjang', 'dura', 'kotor', 'restan', 'hama', 'basah', 'partenocarpic', 
                'hard_bunch', 'segar_2_hari', 'kuning', 'kuning_orange', 'orange', 'brondolan'
            ];
            foreach($cols as $col) {
                $table->integer($col)->nullable();
            }
            $table->unique(['tanggal', 'supplier_id']);
            $table->timestamps();
        });

        // 7. BY-PRODUCT
        Schema::create('by_product_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('produk'); // JANJANG KOSONG, LIMBAH CAIR, SOLID DECANTER, ABU JANJANG, CANGKANG, FIBRE
            $table->bigInteger('produksi_kg')->nullable();
            $table->bigInteger('stok_akhir_kg')->nullable();
            $table->text('keterangan')->nullable();
            $table->unique(['tanggal', 'produk']);
            $table->timestamps();
        });

        // 8. POWER
        Schema::create('power_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('genset'); // G1-G5
            $table->decimal('hm_awal', 10, 2)->nullable();
            $table->decimal('hm_akhir', 10, 2)->nullable();
            $table->decimal('energi_kwh', 14, 2)->nullable();
            $table->decimal('bbm_liter', 10, 2)->nullable();
            $table->unique(['tanggal', 'genset']);
            $table->timestamps();
        });
        
        Schema::create('power_paralel_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('jenis'); // G_G, G_T
            $table->decimal('jam', 8, 2)->nullable();
            $table->unique(['tanggal', 'jenis']);
            $table->timestamps();
        });

        // 9. MINYAK LIMBAH
        Schema::create('minyak_limbah_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->decimal('oil_estimasi_ton', 10, 3)->nullable();
            $table->decimal('oil_recycle_ton', 10, 3)->nullable();
            $table->decimal('ffa_recycle', 8, 4)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('minyak_limbah_harian');
        Schema::dropIfExists('power_paralel_harian');
        Schema::dropIfExists('power_harian');
        Schema::dropIfExists('by_product_harian');
        Schema::dropIfExists('mutu_tbs_harian');
    }
};
