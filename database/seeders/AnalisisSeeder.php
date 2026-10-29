<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MetrikHistoris;
use App\Models\NilaiHistoris;

class AnalisisSeeder extends Seeder
{
    public function run()
    {
        $basePath = database_path('seed-data');

        $processCsv = function ($filename, $callback) use ($basePath) {
            $path = $basePath . '/' . $filename;
            if (!file_exists($path)) {
                $this->command->warn("File not found: $filename");
                return;
            }
            $handle = fopen($path, 'r');
            $header = fgetcsv($handle);
            $chunk = [];
            while (($row = fgetcsv($handle)) !== false) {
                $data = array_combine($header, $row);
                foreach ($data as $k => $v) if ($v === '') $data[$k] = null;
                $chunk[] = $data;
                if (count($chunk) >= 1000) {
                    $callback($chunk);
                    $chunk = [];
                }
            }
            if (count($chunk) > 0) $callback($chunk);
            fclose($handle);
        };

        $processCsv('metrik_historis.csv', function ($chunk) {
            foreach ($chunk as $row) {
                MetrikHistoris::updateOrCreate(
                    ['kode' => $row['kode']],
                    [
                        'nama' => $row['nama'],
                        'satuan' => $row['satuan'],
                        'kelompok' => $row['kelompok'],
                        'desimal' => $row['desimal'] ?? 2,
                        'urutan' => $row['urutan'] ?? 0
                    ]
                );
            }
        });

        $metrikMap = MetrikHistoris::pluck('id', 'kode')->toArray();

        $processCsv('nilai_historis.csv', function ($chunk) use ($metrikMap) {
            $inserts = [];
            foreach ($chunk as $row) {
                $metrikId = $metrikMap[$row['kode_metrik']] ?? null;
                if ($metrikId) {
                    $inserts[] = [
                        'metrik_id' => $metrikId,
                        'tipe' => $row['tipe'],
                        'tahun' => $row['tahun'],
                        'bulan' => $row['bulan'],
                        'nilai' => $row['nilai']
                    ];
                }
            }
            if ($inserts) {
                NilaiHistoris::upsert($inserts, ['metrik_id', 'tipe', 'tahun', 'bulan'], ['nilai']);
            }
        });
    }
}
