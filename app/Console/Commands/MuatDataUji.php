<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\PenerimaanTbs;
use App\Models\ShiftHarian;
use App\Models\ShiftPress;
use App\Models\LabHarian;
use App\Models\StokTangkiHarian;
use App\Models\StokSiloHarian;
use App\Models\Pengiriman;
use App\Models\Supplier;
use App\Models\Tangki;
use App\Models\Silo;

class MuatDataUji extends Command
{
    protected $signature = 'data-uji:muat';
    protected $description = 'Memuat data uji dari file CSV di database/seed-data/uji/';

    public function handle()
    {
        $this->info("Memuat data uji...");

        $path = database_path('seed-data/uji/');
        if (!is_dir($path)) {
            $this->error("Direktori $path tidak ditemukan!");
            return;
        }

        // 1. Set Tanggal Peralihan
        DB::table('saldo_awals')->updateOrInsert(['id' => 1], [
            'tanggal_peralihan' => '2026-09-01'
        ]);
        $this->info("Tanggal peralihan diset ke 2026-09-01.");

        // Helper to read CSV
        $readCsv = function($filename) use ($path) {
            $file = $path . $filename;
            if (!file_exists($file)) return [];
            $data = [];
            $header = null;
            if (($handle = fopen($file, 'r')) !== false) {
                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    if (!$header) { $header = $row; continue; }
                    $row = array_map(function($v) { return trim($v) === '' ? null : $v; }, $row);
                    $data[] = array_combine($header, $row);
                }
                fclose($handle);
            }
            return $data;
        };

        // Suppliers mapping
        $supplierMap = Supplier::pluck('id', 'kode')->toArray();
        $tangkiMap = Tangki::pluck('id', 'kode')->toArray();
        $siloMap = Silo::pluck('id', 'kode')->toArray();

        // 3. Kalender Hari
        $kalender = $readCsv('kalender_hari_2026_09.csv');
        $k_count = 0;
        foreach ($kalender as $row) {
            DB::table('kalender_hari')->updateOrInsert(
                ['tanggal' => $row['tanggal']],
                ['jenis' => $row['jenis'], 'created_at' => now(), 'updated_at' => now()]
            );
            $k_count++;
        }
        $this->info("Memuat $k_count baris kalender_hari.");

        // 7. Anggaran Bulanan & Parameter
        $anggaran = $readCsv('anggaran_bulanan_2026.csv');
        $ang_count = 0;
        foreach ($anggaran as $row) {
            if (!isset($supplierMap[$row['kode_supplier']])) continue;
            DB::table('anggaran_bulanans')->updateOrInsert(
                ['tahun' => $row['tahun'], 'bulan' => $row['bulan'], 'supplier_id' => $supplierMap[$row['kode_supplier']]],
                ['tbs_kg' => $row['tbs_kg'], 'cpo_kg' => $row['cpo_kg'], 'pk_kg' => $row['pk_kg'], 'created_at' => now(), 'updated_at' => now()]
            );
            $ang_count++;
        }
        
        $anggaran_param = $readCsv('anggaran_parameter_2026.csv');
        foreach ($anggaran_param as $row) {
            DB::table('anggaran_parameters')->updateOrInsert(
                ['tahun' => $row['tahun'], 'bulan' => $row['bulan']],
                [
                    'kapasitas_std' => $row['kapasitas_std'] ?? null,
                    'muatan_lori_std' => $row['muatan_lori_std'] ?? null,
                    'kapasitas_press_std' => $row['kapasitas_press_std'] ?? null,
                    'rasio_kalsium_std' => $row['rasio_kalsium_std'] ?? null,
                    'hari_proses' => $row['hari_proses'] ?? null,
                    'created_at' => now(), 'updated_at' => now()
                ]
            );
        }
        $this->info("Memuat $ang_count baris anggaran tahunan.");

        // 1. Penerimaan TBS
        $tbs = $readCsv('penerimaan_tbs.csv');
        $tbs_count = 0;
        foreach ($tbs as $row) {
            if (!isset($supplierMap[$row['kode_supplier']])) continue;
            PenerimaanTbs::updateOrCreate(
                ['tanggal' => $row['tanggal'], 'supplier_id' => $supplierMap[$row['kode_supplier']]],
                ['berat_kg' => $row['berat_kg'], 'trip' => $row['trip'] ?? null]
            );
            $tbs_count++;
        }
        $this->info("Memuat $tbs_count baris penerimaan_tbs.");

        // 2. Shift Harian & Press
        $shift = $readCsv('shift_harian.csv');
        $shift_count = 0;
        foreach ($shift as $row) {
            $shiftObj = ShiftHarian::updateOrCreate(
                ['tanggal' => $row['tanggal'], 'shift' => $row['shift']],
                [
                    'jam_masuk' => $row['jam_masuk'], 'jam_pulang' => $row['jam_pulang'],
                    'cbc_start' => $row['cbc_start'], 'cbc_stop' => $row['cbc_stop'],
                    'hm_awal' => $row['hm_awal'] ?? null, 'hm_akhir' => $row['hm_akhir'] ?? null,
                    'down_time' => $row['down_time'] ?? null, 'lori_diolah' => $row['lori_diolah'] ?? null,
                    'sisa_loading_ramp' => $row['sisa_loading_ramp'] ?? null,
                    'sisa_dalam_lori' => $row['sisa_dalam_lori'] ?? null,
                    'sisa_di_lantai' => $row['sisa_di_lantai'] ?? null
                ]
            );
            $shift_count++;

            // Handle press1 to press8
            for ($i = 1; $i <= 8; $i++) {
                $hm_awal = $row["press{$i}_awal"] ?? null;
                $hm_akhir = $row["press{$i}_akhir"] ?? null;
                if ($hm_awal !== null || $hm_akhir !== null) {
                    ShiftPress::updateOrCreate(
                        ['tanggal' => $row['tanggal'], 'shift' => $row['shift'], 'no_press' => $i],
                        ['hm_awal' => $hm_awal, 'hm_akhir' => $hm_akhir]
                    );
                }
            }
        }
        $this->info("Memuat $shift_count baris shift_harian.");

        // 4. Lab Harian
        $lab = $readCsv('lab_harian.csv');
        $lab_count = 0;
        foreach ($lab as $row) {
            unset($row['']); // Remove empty keys if any
            LabHarian::updateOrCreate(
                ['tanggal' => $row['tanggal']],
                $row
            );
            $lab_count++;
        }
        $this->info("Memuat $lab_count baris lab_harian.");

        // 5. Stok Tangki & Silo
        $stok_tangki = $readCsv('stok_tangki_harian.csv');
        $tangki_count = 0;
        foreach ($stok_tangki as $row) {
            if (!isset($tangkiMap[$row['kode_tangki']])) continue;
            StokTangkiHarian::updateOrCreate(
                ['tanggal' => $row['tanggal'], 'tangki_id' => $tangkiMap[$row['kode_tangki']]],
                [
                    'tinggi_cm' => $row['tinggi_cm'] ?? null, 
                    'suhu_c' => $row['suhu_c'] ?? null, 
                    'stok_kg_langsung' => $row['stok_kg_langsung'] ?? null,
                    'stok_kg' => $row['hasil_stok_kg'] ?? null
                ]
            );
            $tangki_count++;
        }
        $this->info("Memuat $tangki_count baris stok tangki.");

        $stok_silo = $readCsv('stok_silo_harian.csv');
        $silo_count = 0;
        foreach ($stok_silo as $row) {
            if (!isset($siloMap[$row['kode_silo']])) {
                $newSilo = Silo::create(['kode' => $row['kode_silo'], 'nama' => $row['kode_silo'], 'masuk_stok' => true]);
                $siloMap[$row['kode_silo']] = $newSilo->id;
            }
            StokSiloHarian::updateOrCreate(
                ['tanggal' => $row['tanggal'], 'silo_id' => $siloMap[$row['kode_silo']]],
                [
                    'stok_kg' => $row['hasil_stok_kg'] ?? null,
                    'stok_kg_langsung' => $row['stok_kg_langsung'] ?? null
                ]
            );
            $silo_count++;
        }
        $this->info("Memuat $silo_count baris stok silo.");

        // 6. Pengiriman
        $pengiriman = $readCsv('pengiriman.csv');
        $kirim_count = 0;
        foreach ($pengiriman as $row) {
            Pengiriman::updateOrCreate(
                ['no_do' => $row['no_do']],
                [
                    'tanggal' => $row['tanggal'],
                    'produk' => $row['produk'],
                    'no_kontrak' => $row['no_kontrak'] ?? null,
                    'no_polisi' => $row['no_polisi'] ?? null,
                    'jumlah_kg' => $row['jumlah_kg'] ?? null
                ]
            );
            $kirim_count++;
        }
        $this->info("Memuat $kirim_count baris pengiriman.");

        $this->info("Selesai memuat data uji.");
    }
}
