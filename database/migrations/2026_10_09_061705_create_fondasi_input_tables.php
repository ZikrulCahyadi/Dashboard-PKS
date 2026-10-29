<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update users role
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'petugas', 'viewer') DEFAULT 'viewer'");

        Schema::create('kalender_hari', function (Blueprint $table) {
            $table->date('tanggal')->primary();
            $table->enum('jenis', ['K', 'L'])->default('K');
            $table->timestamps();
        });

        Schema::create('riwayat_perubahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tabel');
            $table->json('kunci');
            $table->string('aksi');
            $table->json('nilai_lama')->nullable();
            $table->json('nilai_baru')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_perubahan');
        Schema::dropIfExists('kalender_hari');
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'viewer') DEFAULT 'viewer'");
    }
};
