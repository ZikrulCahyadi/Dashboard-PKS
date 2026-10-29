<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. saldo_awals
        Schema::table('saldo_awals', function (Blueprint $table) {
            $table->bigInteger('stok_tbs_kg')->nullable();
            $table->decimal('jam_shift', 12, 4)->nullable();
            $table->decimal('jam_down_time', 12, 4)->nullable();
            $table->decimal('jam_press', 12, 4)->nullable();
            $table->integer('lori_diolah')->nullable();
            $table->decimal('kalsium_kg', 14, 2)->nullable();
            $table->json('mutu_saldo')->nullable();
        });

        // 2. saldo_awal_suppliers
        Schema::create('saldo_awal_suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('saldo_awal_id')->constrained('saldo_awals')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->bigInteger('tbs_kg');
            $table->unique(['saldo_awal_id', 'supplier_id']);
            $table->timestamps();
        });

        // 3. Default pengaturan
        $defaults = [
            ['key' => 'jam_olah_mode', 'value' => 'HM'],
            ['key' => 'faktor_hm', 'value' => '1'],
            ['key' => 'hari_ang_kompatibel_excel', 'value' => '1'],
            ['key' => 'dashboard_sumber', 'value' => 'otomatis'],
        ];
        
        foreach ($defaults as $setting) {
            \Illuminate\Support\Facades\DB::table('pengaturans')->updateOrInsert(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_awal_suppliers');
        Schema::table('saldo_awals', function (Blueprint $table) {
            $table->dropColumn(['stok_tbs_kg', 'jam_shift', 'jam_down_time', 'jam_press', 'lori_diolah', 'kalsium_kg', 'mutu_saldo']);
        });
    }
};
