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
        Schema::create('pengirimans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained('lph_uploads')->cascadeOnDelete();
            $table->date('tanggal_kirim')->nullable()->index();
            $table->string('no_do')->nullable()->index();
            $table->string('produk', 30)->index(); // CPO, PK, CANGKANG
            $table->string('no_kontrak')->nullable()->index();
            $table->string('sertifikasi')->nullable();
            $table->string('no_polisi')->nullable()->index();
            $table->decimal('jumlah_kg', 14, 2)->default(0);
            $table->string('tangki_silo')->nullable();
            $table->decimal('alb', 8, 4)->nullable();
            $table->decimal('kadar_air', 8, 4)->nullable();
            $table->decimal('kadar_kotoran', 8, 4)->nullable();
            $table->decimal('broken', 8, 4)->nullable();
            $table->decimal('mni', 8, 4)->nullable();
            $table->timestamps();

            $table->index(['upload_id', 'produk']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengirimans');
    }
};
