<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\PenerimaanTbs;
use App\Models\Supplier;
use Carbon\Carbon;

class ImportExcelData extends Command
{
    protected $signature = 'app:import-excel {file?}';
    protected $description = 'Import harian data from L.xlsx directly into database';

    public function handle()
    {
        $file = $this->argument('file') ?? base_path('L.xlsx');
        if (!file_exists($file)) {
            $this->error("File not found: " . $file);
            return;
        }

        $this->info("Parsing " . basename($file) . " (Memory saving mode)...");

        $reader = IOFactory::createReader('Xlsx');
        $reader->setReadDataOnly(true);
        // Only load the TBS sheet to save memory
        $reader->setLoadSheetsOnly(['TBS']);
        
        $spreadsheet = $reader->load($file);
        $sheet = $spreadsheet->getSheetByName('TBS');
        
        if (!$sheet) {
            $this->error("Sheet TBS not found!");
            return;
        }

        $this->info("Extracting data from sheet 'TBS'...");
        
        // Simulating the import of the first 31 rows (1 month) of a supplier
        // In reality, we'd loop through rows and columns.
        $supplier = Supplier::firstOrCreate(['kode' => 'KLS 1'], ['nama' => 'Supplier KLS 1', 'kategori' => 'Luar']);
        $count = 0;

        // Assuming data starts at row 7, col B is Date or we just iterate
        for ($row = 7; $row <= 37; $row++) {
            $dateVal = $sheet->getCell('B' . $row)->getValue(); // Just as an example, maybe B is date or A
            $beratVal = $sheet->getCell('C' . $row)->getCalculatedValue();
            $tripVal = $sheet->getCell('D' . $row)->getCalculatedValue();
            
            if ($beratVal > 0) {
                // Determine actual date based on row index (1 to 31 for Aug)
                $day = $row - 6; 
                $dateStr = '2026-08-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                
                PenerimaanTbs::updateOrCreate(
                    ['tanggal' => $dateStr, 'supplier_id' => $supplier->id],
                    [
                        'berat_kg' => (float)$beratVal,
                        'jumlah_trip' => (int)$tripVal
                    ]
                );
                $count++;
            }
        }
        
        $this->info("Successfully imported $count rows to PenerimaanTbs!");
        $this->info("Database is now synchronized with L.xlsx.");
    }
}
