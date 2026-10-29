<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use App\Models\Tangki;
use App\Models\Silo;
use App\Models\KalibrasiTangki;
use App\Models\FaktorSuhu;
use App\Models\KalibrasiSilo;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        $basePath = database_path('seed-data');

        // Helper function for chunking
        $processCsv = function ($filename, $callback) use ($basePath) {
            $path = $basePath . '/' . $filename;
            if (!file_exists($path)) {
                $this->command->warn("File not found: $filename");
                return;
            }

            $handle = fopen($path, 'r');
            $header = fgetcsv($handle);
            $chunk = [];
            $count = 0;

            while (($row = fgetcsv($handle)) !== false) {
                // Map header to row
                $data = array_combine($header, $row);
                // Convert empty strings to null
                foreach ($data as $k => $v) {
                    if ($v === '') $data[$k] = null;
                }
                $chunk[] = $data;

                if (count($chunk) >= 1000) {
                    $callback($chunk);
                    $count += count($chunk);
                    $chunk = [];
                }
            }

            if (count($chunk) > 0) {
                $callback($chunk);
                $count += count($chunk);
            }
            fclose($handle);

            $this->command->info("Processed $count rows from $filename");
        };

        // 1. Supplier
        $processCsv('supplier.csv', function ($chunk) {
            foreach ($chunk as $row) {
                Supplier::updateOrCreate(
                    ['kode' => $row['kode']],
                    [
                        'nama' => $row['nama'],
                        'kategori' => $row['kategori'] ?? 'Inti',
                        'urutan' => $row['urutan'] ?? 0,
                        'aktif' => true
                    ]
                );
            }
        });

        // 2. Tangki
        $processCsv('tangki.csv', function ($chunk) {
            foreach ($chunk as $row) {
                Tangki::updateOrCreate(
                    ['kode' => $row['kode']],
                    [
                        'nama' => $row['nama'],
                        'jenis' => $row['jenis'],
                        'urutan' => $row['urutan'] ?? 0,
                        'aktif' => true
                    ]
                );
            }
        });

        // Cache tangki codes to IDs
        $tangkiMap = Tangki::pluck('id', 'kode')->toArray();

        // 3. Kalibrasi Tangki
        $processCsv('kalibrasi_tangki.csv', function ($chunk) use ($tangkiMap) {
            $inserts = [];
            foreach ($chunk as $row) {
                $tangkiId = $tangkiMap[$row['kode_tangki']] ?? null;
                if ($tangkiId) {
                    $inserts[] = [
                        'tangki_id' => $tangkiId,
                        'tinggi_cm' => $row['tinggi_cm'],
                        'volume_liter' => $row['volume_liter'],
                    ];
                }
            }
            if ($inserts) {
                KalibrasiTangki::upsert($inserts, ['tangki_id', 'tinggi_cm'], ['volume_liter']);
            }
        });

        // 4. Faktor Suhu
        $processCsv('faktor_suhu.csv', function ($chunk) use ($tangkiMap) {
            $inserts = [];
            foreach ($chunk as $row) {
                $tangkiId = $tangkiMap[$row['kode_tangki']] ?? null;
                if ($tangkiId) {
                    $inserts[] = [
                        'tangki_id' => $tangkiId,
                        'suhu_c' => $row['suhu_c'],
                        'berat_jenis' => $row['berat_jenis_kg_per_liter'],
                    ];
                }
            }
            if ($inserts) {
                FaktorSuhu::upsert($inserts, ['tangki_id', 'suhu_c'], ['berat_jenis']);
            }
        });

        // 5. Silo
        $processCsv('parameter_silo.csv', function ($chunk) {
            foreach ($chunk as $row) {
                Silo::updateOrCreate(
                    ['kode' => $row['kode_silo']],
                    [
                        'nama' => $row['kode_silo'], // Assuming nama is the same if not provided
                        'tinggi_maks_cm' => $row['tinggi_maks_cm'],
                        'volume_maks_liter' => $row['volume_maks_liter'],
                        'dead_stock_kg' => $row['dead_stock_kg'],
                        'berat_jenis' => $row['berat_jenis_kg_per_liter'],
                        'ker_per_nut_persen' => $row['ker_per_nut_persen'],
                        'faktor_moisture' => $row['faktor_moisture'],
                        'faktor_dirt' => $row['faktor_dirt'],
                        'aktif' => true
                    ]
                );
            }
        });

        // Cache silo codes to IDs
        $siloMap = Silo::pluck('id', 'kode')->toArray();

        // 6. Kalibrasi Silo
        $processCsv('kalibrasi_silo.csv', function ($chunk) use ($siloMap) {
            $inserts = [];
            foreach ($chunk as $row) {
                $siloId = $siloMap[$row['kode_silo']] ?? null;
                if ($siloId) {
                    $inserts[] = [
                        'silo_id' => $siloId,
                        'tinggi_cm' => $row['tinggi_cm'],
                        'volume_liter' => $row['volume_liter'],
                        'berat_kg' => $row['berat_kg'],
                    ];
                }
            }
            if ($inserts) {
                KalibrasiSilo::upsert($inserts, ['silo_id', 'tinggi_cm'], ['volume_liter', 'berat_kg']);
            }
        });
    }
}
