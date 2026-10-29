<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lph_uploads', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->string('file_name');
            $table->timestamps();
        });

        Schema::create('lph_indikators', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kode');
            $table->decimal('realisasi', 18, 6)->nullable();
            $table->decimal('anggaran', 18, 6)->nullable();
            $table->timestamps();
            
            $table->unique(['tanggal', 'kode']);
        });

        Schema::create('mrp_uploads', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan');
            $table->string('file_name');
            $table->timestamps();
            
            $table->unique(['tahun', 'bulan']);
        });

        Schema::create('biaya_bulanans', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->integer('bulan');
            $table->decimal('realisasi', 18, 6)->nullable();
            $table->decimal('anggaran', 18, 6)->nullable();
            $table->timestamps();
            
            $table->unique(['tahun', 'bulan']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('biaya_bulanans');
        Schema::dropIfExists('mrp_uploads');
        Schema::dropIfExists('lph_indikators');
        Schema::dropIfExists('lph_uploads');
    }
};
