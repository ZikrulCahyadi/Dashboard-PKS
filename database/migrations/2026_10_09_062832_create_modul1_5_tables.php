<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TBS
        Schema::create('penerimaan_tbs', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->bigInteger('berat_kg');
            $table->integer('trip')->nullable();
            $table->unique(['tanggal', 'supplier_id']);
            $table->timestamps();
        });

        Schema::create('penerimaan_tbs_jam', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->tinyInteger('jam'); // 0-23
            $table->bigInteger('berat_kg');
            $table->unique(['tanggal', 'supplier_id', 'jam']);
            $table->timestamps();
        });

        // 2. SHIFT
        Schema::create('shift_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->tinyInteger('shift'); // 1-3
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->time('cbc_start')->nullable();
            $table->time('cbc_stop')->nullable();
            $table->decimal('hm_awal', 10, 2)->nullable();
            $table->decimal('hm_akhir', 10, 2)->nullable();
            $table->decimal('jam_down_time', 6, 2)->nullable();
            $table->decimal('fire_up', 6, 2)->nullable();
            $table->decimal('fire_down', 6, 2)->nullable();
            $table->decimal('tunggu_perbaikan', 6, 2)->nullable();
            $table->decimal('breakdown', 6, 2)->nullable();
            $table->decimal('down_time', 6, 2)->nullable();
            $table->decimal('cleaning_lain', 6, 2)->nullable();
            $table->integer('lori_diolah')->nullable();
            $table->decimal('sisa_loading_ramp', 8, 2)->nullable();
            $table->decimal('sisa_dalam_lori', 8, 2)->nullable();
            $table->decimal('sisa_di_lantai', 8, 2)->nullable();
            $table->unique(['tanggal', 'shift']);
            $table->timestamps();
        });

        Schema::create('shift_press', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->tinyInteger('shift');
            $table->tinyInteger('no_press'); // 1-8
            $table->decimal('hm_awal', 10, 2)->nullable();
            $table->decimal('hm_akhir', 10, 2)->nullable();
            $table->unique(['tanggal', 'shift', 'no_press']);
            $table->timestamps();
        });

        Schema::create('catatan_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->text('kapasitas')->nullable();
            $table->text('rendemen')->nullable();
            $table->text('losses')->nullable();
            $table->text('kualitas')->nullable();
            $table->text('genset')->nullable();
            $table->text('action_plan')->nullable();
            $table->timestamps();
        });

        // 3. LAB
        Schema::create('lab_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            
            $cols = [
                'cpo_ffa', 'cpo_moisture', 'cpo_dirt', 'pk_ffa', 'pk_moisture', 'pk_dirt', 'pk_broken',
                'ol_berondolan_tbs', 'ol_usb_tbs', 'ol_solid_decanter_tbs', 'ols_jjk', 'ols_berondolan', 
                'ols_cyclone_fibre', 'ols_nut_basah', 'ols_final_effluent', 'ols_usb', 'ols_solid_decanter', 
                'ols_press_fibre', 'ols_sludge_separator', 'ols_cond_in_recovery', 'ols_cond_ex_recovery', 
                'ols_decanter_h_phase', 'kls_berondolan', 'kls_cyclone_fibre', 'kls_ltds_1', 'kls_ltds_2', 
                'kls_claybath', 'kalsium_kg'
            ];
            foreach($cols as $col) {
                $table->decimal($col, 12, 5)->nullable();
            }
            $table->timestamps();
        });

        // 4. STOK
        Schema::table('tangkis', function (Blueprint $table) {
            $table->boolean('masuk_stok')->default(true);
        });
        Schema::table('silos', function (Blueprint $table) {
            $table->boolean('masuk_stok')->default(true);
        });

        Schema::create('stok_tangki_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('tangki_id')->constrained('tangkis');
            $table->decimal('tinggi_cm', 8, 2)->nullable();
            $table->decimal('suhu_c', 5, 1)->nullable();
            $table->bigInteger('stok_kg_langsung')->nullable();
            $table->decimal('ffa', 8, 4)->nullable();
            $table->decimal('moisture', 8, 4)->nullable();
            $table->decimal('dirt', 8, 4)->nullable();
            // hasil hitung (computed / stored by service)
            $table->decimal('volume_liter', 14, 2)->nullable();
            $table->bigInteger('stok_kg')->nullable();
            $table->unique(['tanggal', 'tangki_id']);
            $table->timestamps();
        });

        Schema::create('stok_silo_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('silo_id')->constrained('silos');
            $table->decimal('tinggi_kosong_cm', 8, 2)->nullable();
            $table->decimal('estimasi_liter', 14, 2)->nullable();
            $table->bigInteger('stok_kg_langsung')->nullable();
            $table->decimal('moisture', 8, 4)->nullable();
            $table->decimal('dirt', 8, 4)->nullable();
            // hasil hitung
            $table->decimal('tinggi_isi_cm', 8, 2)->nullable();
            $table->bigInteger('stok_kg')->nullable();
            $table->unique(['tanggal', 'silo_id']);
            $table->timestamps();
        });

        // 5. PENGIRIMAN
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('no_do')->nullable();
            $table->string('produk');
            $table->string('no_kontrak')->nullable();
            $table->string('sertifikasi')->nullable();
            $table->string('no_polisi')->nullable();
            $table->bigInteger('jumlah_kg');
            $table->string('storage_silo')->nullable();
            $table->decimal('alb', 8, 4)->nullable();
            $table->decimal('kadar_air', 8, 4)->nullable();
            $table->decimal('kadar_kotoran', 8, 4)->nullable();
            $table->decimal('broken', 8, 4)->nullable();
            $table->decimal('mi', 8, 4)->nullable();
            
            $table->index(['tanggal', 'produk']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
        Schema::dropIfExists('stok_silo_harian');
        Schema::dropIfExists('stok_tangki_harian');
        
        Schema::table('silos', function (Blueprint $table) {
            $table->dropColumn('masuk_stok');
        });
        Schema::table('tangkis', function (Blueprint $table) {
            $table->dropColumn('masuk_stok');
        });

        Schema::dropIfExists('lab_harian');
        Schema::dropIfExists('catatan_harian');
        Schema::dropIfExists('shift_press');
        Schema::dropIfExists('shift_harian');
        Schema::dropIfExists('penerimaan_tbs_jam');
        Schema::dropIfExists('penerimaan_tbs');
    }
};
