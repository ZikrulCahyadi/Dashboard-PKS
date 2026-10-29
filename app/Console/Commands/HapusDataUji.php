<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HapusDataUji extends Command
{
    protected $signature = 'data-uji:hapus';
    protected $description = 'Menghapus semua data input harian (mengosongkan tabel)';

    public function handle()
    {
        $this->warn("Menghapus semua data uji...");

        Schema::disableForeignKeyConstraints();
        
        $tables = [
            'penerimaan_tbs', 'shift_harian', 'shift_press', 'catatan_harian',
            'lab_harian', 'stok_tangki_harian', 'stok_silo_harian', 'pengiriman',
            'mutu_tbs_harian', 'by_product_harian', 'power_harian', 'power_paralel_harian',
            'minyak_limbah_harian'
        ];

        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }

        Schema::enableForeignKeyConstraints();

        $this->info("Semua data harian telah dibersihkan.");
    }
}
