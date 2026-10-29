<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KpiPeriode;
use App\Models\ImportLog;
use App\Services\MillKpiService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Storage;

class InputDataController extends Controller
{
    private $availableMonths = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    private $indicatorData = [
        ['kode' => 'tbs_kg', 'label' => 'Total TBS Diolah (kg)'],
        ['kode' => 'cpo_kg', 'label' => 'Total CPO (kg)'],
        ['kode' => 'pk_kg', 'label' => 'Total PK (kg)'],
        ['kode' => 'jam_olah', 'label' => 'Total Jam Olah (jam)'],
        ['kode' => 'jam_komersial', 'label' => 'Total Jam Komersial (jam)'],
        ['kode' => 'alb', 'label' => 'Rata-rata ALB (%)'],
        ['kode' => 'oil_losses', 'label' => 'Rata-rata Oil Losses (%)'],
        ['kode' => 'kernel_losses', 'label' => 'Rata-rata Kernel Losses (%)'],
        ['kode' => 'total_biaya_rp', 'label' => 'Total Biaya (Rp)'],
    ];

    public function create(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan', date('n'));
        
        $realisasi = KpiPeriode::where('tipe', 'realisasi')->where('tahun', $tahun)->where('bulan', $bulan)->first();
        $anggaran = KpiPeriode::where('tipe', 'anggaran')->where('tahun', $tahun)->where('bulan', $bulan)->first();
                           
        return view('input_data.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'realisasi' => $realisasi,
            'anggaran' => $anggaran,
            'availableMonths' => $this->availableMonths
        ]);
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => 'Kolom :attribute wajib diisi.',
            'numeric' => 'Kolom :attribute harus berupa angka.',
            'min' => 'Kolom :attribute tidak boleh negatif.',
            'max' => 'Kolom :attribute tidak boleh lebih dari :max.',
            'integer' => 'Kolom :attribute harus berupa bilangan bulat.'
        ];
        
        $input = $request->all();
        $fields = ['tbs_kg', 'cpo_kg', 'pk_kg', 'jam_olah', 'jam_komersial', 'alb', 'oil_losses', 'kernel_losses', 'total_biaya_rp'];
        
        foreach (['realisasi', 'anggaran'] as $tipe) {
            foreach ($fields as $field) {
                $key = "{$tipe}_{$field}";
                if (isset($input[$key])) {
                    $val = str_replace('.', '', (string)$input[$key]);
                    $val = str_replace(',', '.', $val);
                    $input[$key] = $val === '' ? null : $val;
                }
            }
        }
        $request->replace($input);

        $rules = [
            'tahun' => 'required|integer|min:2020|max:2100',
            'bulan' => 'required|integer|min:1|max:12',
        ];

        foreach (['realisasi', 'anggaran'] as $tipe) {
            $rules["{$tipe}_tbs_kg"] = 'nullable|numeric|min:0';
            $rules["{$tipe}_cpo_kg"] = 'nullable|numeric|min:0';
            $rules["{$tipe}_pk_kg"] = 'nullable|numeric|min:0';
            $rules["{$tipe}_jam_olah"] = 'nullable|numeric|min:0';
            $rules["{$tipe}_jam_komersial"] = 'nullable|numeric|min:0';
            $rules["{$tipe}_alb"] = 'nullable|numeric|min:0|max:100';
            $rules["{$tipe}_oil_losses"] = 'nullable|numeric|min:0|max:100';
            $rules["{$tipe}_kernel_losses"] = 'nullable|numeric|min:0|max:100';
            $rules["{$tipe}_total_biaya_rp"] = 'nullable|numeric|min:0';
        }

        $validated = $request->validate($rules, $messages);

        $standarKapasitas = 90; // ton/jam

        foreach (['realisasi', 'anggaran'] as $tipe) {
            $tbs_kg = $validated["{$tipe}_tbs_kg"] ?? null;
            $cpo_kg = $validated["{$tipe}_cpo_kg"] ?? null;
            $pk_kg = $validated["{$tipe}_pk_kg"] ?? null;
            $jam_olah = $validated["{$tipe}_jam_olah"] ?? null;
            $jam_komersial = $validated["{$tipe}_jam_komersial"] ?? null;
            $alb = $validated["{$tipe}_alb"] ?? null;
            $oil_losses = $validated["{$tipe}_oil_losses"] ?? null;
            $kernel_losses = $validated["{$tipe}_kernel_losses"] ?? null;
            $total_biaya_rp = $validated["{$tipe}_total_biaya_rp"] ?? null;

            // Auto-calculate KPIs based on PRD
            $kapasitas = ($tbs_kg > 0 && $jam_olah > 0) ? (($tbs_kg / 1000) / $jam_olah) : null;
            $biaya = ($total_biaya_rp !== null && $tbs_kg > 0) ? ($total_biaya_rp / $tbs_kg) : null;
            $uf_commercial = ($tbs_kg > 0 && $jam_komersial > 0) ? (($tbs_kg / 1000) / ($standarKapasitas * $jam_komersial) * 100) : null;
            $oer = ($cpo_kg !== null && $tbs_kg > 0) ? ($cpo_kg / $tbs_kg * 100) : null;
            $ker = ($pk_kg !== null && $tbs_kg > 0) ? ($pk_kg / $tbs_kg * 100) : null;

            KpiPeriode::updateOrCreate(
                ['tipe' => $tipe, 'tahun' => $validated['tahun'], 'bulan' => $validated['bulan']],
                [
                    'tbs_kg' => $tbs_kg,
                    'cpo_kg' => $cpo_kg,
                    'pk_kg' => $pk_kg,
                    'jam_olah' => $jam_olah,
                    'jam_komersial' => $jam_komersial,
                    'total_biaya_rp' => $total_biaya_rp,
                    'kapasitas' => $kapasitas,
                    'biaya' => $biaya,
                    'uf_commercial' => $uf_commercial,
                    'oer' => $oer,
                    'ker' => $ker,
                    'alb' => $alb,
                    'oil_losses' => $oil_losses,
                    'kernel_losses' => $kernel_losses,
                ]
            );
        }

        \Illuminate\Support\Facades\Cache::forget("kpi_trend_{$validated['tahun']}");

        return redirect()->route('input.index', ['tahun' => $validated['tahun'], 'bulan' => $validated['bulan']])
                         ->with('success', 'Data berhasil disimpan!');
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        // Sheet 1: Template
        $this->buildTemplateSheet($spreadsheet, 'Template', false);

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Template_Import_Mill_Performance.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildTemplateSheet(Spreadsheet $spreadsheet, $sheetName, $isContoh)
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle($sheetName);

        $sheet->setCellValue('B2', 'Tahun');
        $sheet->setCellValue('B3', 'Bulan cut-off (1-12)');
        $sheet->setCellValue('B4', 'Keterangan (opsional)');

        // Yellow styling with borders for C2:C4
        $styleYellow = [
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFFFE0']],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ];
        $sheet->getStyle('C2:C4')->applyFromArray($styleYellow);

        // Validation for Year C2
        $validationYear = $sheet->getCell('C2')->getDataValidation();
        $validationYear->setType(DataValidation::TYPE_WHOLE);
        $validationYear->setErrorStyle(DataValidation::STYLE_STOP);
        $validationYear->setAllowBlank(false);
        $validationYear->setShowInputMessage(true);
        $validationYear->setShowErrorMessage(true);
        $validationYear->setErrorTitle('Input Error');
        $validationYear->setError('Tahun harus angka 2020 - 2100.');
        $validationYear->setFormula1(2020);
        $validationYear->setFormula2(2100);

        // Validation for Month C3
        $validationMonth = $sheet->getCell('C3')->getDataValidation();
        $validationMonth->setType(DataValidation::TYPE_WHOLE);
        $validationMonth->setErrorStyle(DataValidation::STYLE_STOP);
        $validationMonth->setAllowBlank(false);
        $validationMonth->setShowInputMessage(true);
        $validationMonth->setShowErrorMessage(true);
        $validationMonth->setErrorTitle('Input Error');
        $validationMonth->setError('Bulan harus angka 1 - 12.');
        $validationMonth->setFormula1(1);
        $validationMonth->setFormula2(12);

        $sheet->setCellValue('A6', 'Kode');
        $sheet->setCellValue('B6', 'Indikator');
        $sheet->setCellValue('C6', 'Realisasi S.D.');
        $sheet->setCellValue('D6', 'Anggaran S.D.');

        // Header Styling
        $sheet->getStyle('A6:D6')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF006400']],
            'font' => ['color' => ['argb' => 'FFFFFFFF'], 'bold' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $row = 7;
        foreach ($this->indicatorData as $item) {
            $sheet->setCellValue('A' . $row, $item['kode']);
            $sheet->setCellValue('B' . $row, $item['label']);
            $row++;
        }

        // Apply yellow style to C7:D15
        $sheet->getStyle('C7:D15')->applyFromArray($styleYellow);

        // Format C7:D7 (tbs_proses) without decimal
        $sheet->getStyle('C7:D7')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
        // Format C8:D15 with 4 decimals
        $sheet->getStyle('C8:D15')->getNumberFormat()->setFormatCode('0.0000');

        if ($isContoh) {
            $sheet->setCellValue('C2', 2026);
            $sheet->setCellValue('C3', 8);
            
            $contohData = [
                ['kode' => 'tbs_proses', 'real' => 293245000, 'ang' => 295242000],
                ['kode' => 'kapasitas', 'real' => 87.56, 'ang' => 90],
                ['kode' => 'biaya', 'real' => 66.71, 'ang' => 74.22],
                ['kode' => 'uf_commercial', 'real' => 81.5, 'ang' => 82.22],
                ['kode' => 'oer', 'real' => 20.37, 'ang' => 20.89],
                ['kode' => 'ker', 'real' => 4.79, 'ang' => 4.85],
                ['kode' => 'alb', 'real' => 3.41, 'ang' => 3.50],
                ['kode' => 'oil_losses', 'real' => 1.277, 'ang' => 1.278],
                ['kode' => 'kernel_losses', 'real' => 0.131, 'ang' => 0.132],
            ];
            $r = 7;
            foreach ($contohData as $d) {
                $sheet->setCellValue('C' . $r, $d['real']);
                $sheet->setCellValue('D' . $r, $d['ang']);
                $r++;
            }
        }

        // Protection
        $sheet->getProtection()->setPassword('secret');
        $sheet->getProtection()->setSheet(true);

        // Unlock specific cells
        if (!$isContoh) {
            $sheet->getStyle('C2:C4')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            $sheet->getStyle('C7:D15')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        }

        // Freeze panes
        $sheet->freezePane('C7');

        // Styling widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(20);
    }

    private function parseNumber($val)
    {
        if ($val === null || $val === '') return null;
        $val = (string)$val;
        if (strpos($val, ',') !== false && strpos($val, '.') !== false) {
            $lastComma = strrpos($val, ',');
            $lastDot = strrpos($val, '.');
            if ($lastComma > $lastDot) {
                $val = str_replace('.', '', $val);
                $val = str_replace(',', '.', $val);
            } else {
                $val = str_replace(',', '', $val);
            }
        } else if (strpos($val, ',') !== false) {
            if (substr_count($val, ',') > 1) {
                $val = str_replace(',', '', $val);
            } else {
                $val = str_replace(',', '.', $val);
            }
        }
        return $val;
    }

    public function previewImport(Request $request, MillKpiService $kpiService)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls|max:2048',
        ]);

        $file = $request->file('excel_file');
        
        try {
            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getSheetByName('Template');
            
            if (!$sheet) {
                $sheet = $spreadsheet->getSheet(0);
            }

            if (!$sheet) {
                return back()->withErrors(['File Excel kosong atau sheet tidak ditemukan.']);
            }

            $tahun = $sheet->getCell('C2')->getCalculatedValue();
            $bulan = $sheet->getCell('C3')->getCalculatedValue();
            $keterangan = $sheet->getCell('C4')->getCalculatedValue();

            $errors = [];
            $warnings = [];

            if (!$tahun || !is_numeric($tahun) || $tahun < 2020 || $tahun > 2100) {
                $errors[] = "Tahun belum diisi (sel C2).";
            }
            if (!$bulan || !is_numeric($bulan) || $bulan < 1 || $bulan > 12) {
                $errors[] = "Bulan harus angka 1 sampai 12 (sel C3).";
            }

            $parsedData = [];
            $foundCodes = [];

            $highestRow = $sheet->getHighestRow();
            for ($r = 7; $r <= $highestRow; $r++) {
                $kode = $sheet->getCell('A' . $r)->getCalculatedValue();
                if (empty($kode)) continue;

                $foundCodes[] = $kode;
                $label = $sheet->getCell('B' . $r)->getCalculatedValue();
                $realisasi = $sheet->getCell('C' . $r)->getCalculatedValue();
                $anggaran = $sheet->getCell('D' . $r)->getCalculatedValue();

                // Parsing numbers if not null
                if ($realisasi !== null && $realisasi !== '') {
                    $realisasi = $this->parseNumber($realisasi);
                    if (!is_numeric($realisasi)) {
                        $errors[] = "Baris $r (Realisasi): Nilai harus berupa angka.";
                    } elseif ($realisasi < 0) {
                        $errors[] = "Baris $r (Realisasi): Nilai tidak boleh negatif.";
                    } else {
                        $realisasi = (float) $realisasi;
                        if ($kode !== 'tbs_proses' && $kode !== 'kapasitas' && $kode !== 'biaya') {
                            if ($realisasi > 100) $errors[] = "Baris $r (Realisasi): Nilai persentase maksimal 100.";
                        }
                    }
                } else {
                    $realisasi = null;
                }

                if ($anggaran !== null && $anggaran !== '') {
                    $anggaran = $this->parseNumber($anggaran);
                    if (!is_numeric($anggaran)) {
                        $errors[] = "Baris $r (Anggaran): Nilai harus berupa angka.";
                    } elseif ($anggaran < 0) {
                        $errors[] = "Baris $r (Anggaran): Nilai tidak boleh negatif.";
                    } else {
                        $anggaran = (float) $anggaran;
                        if ($kode !== 'tbs_proses' && $kode !== 'kapasitas' && $kode !== 'biaya') {
                            if ($anggaran > 100) $errors[] = "Baris $r (Anggaran): Nilai persentase maksimal 100.";
                        }
                    }
                } else {
                    $anggaran = null;
                }

                if ($kode !== 'biaya' && ($realisasi === null || $anggaran === null)) {
                    $warnings[] = "Baris $r ($label): Realisasi atau Anggaran kosong.";
                }

                $parsedData[$kode] = [
                    'kode' => $kode,
                    'label' => $label,
                    'realisasi' => $realisasi,
                    'anggaran' => $anggaran,
                ];
            }

            // Check missing codes
            $requiredCodes = array_column($this->indicatorData, 'kode');
            foreach ($requiredCodes as $reqCode) {
                if (!in_array($reqCode, $foundCodes)) {
                    $errors[] = "Kode indikator '$reqCode' tidak ditemukan di kolom A.";
                }
            }
            foreach ($foundCodes as $fc) {
                if (!in_array($fc, $requiredCodes)) {
                    $errors[] = "Kode indikator '$fc' tidak dikenali.";
                }
            }

            // Map database keys (tbs_proses -> tbs_kg)
            $dbMap = [
                'tbs_proses' => 'tbs_kg',
                'kapasitas' => 'kapasitas',
                'biaya' => 'biaya',
                'uf_commercial' => 'uf_commercial',
                'oer' => 'oer',
                'ker' => 'ker',
                'alb' => 'alb',
                'oil_losses' => 'oil_losses',
                'kernel_losses' => 'kernel_losses',
            ];

            $importData = [];
            foreach ($parsedData as $kode => $d) {
                $dbKey = $dbMap[$kode] ?? $kode;
                $importData[$dbKey] = [
                    'realisasi' => $d['realisasi'],
                    'anggaran' => $d['anggaran'],
                ];
            }

            // Temporary calculation for preview
            // To use MillKpiService calculation exact logic, we temporarily mock KpiPeriode records
            $previewRows = [];
            if (empty($errors)) {
                foreach ($this->indicatorData as $meta) {
                    $kode = $meta['kode'];
                    $dbKey = $dbMap[$kode];
                    
                    $realVal = $importData[$dbKey]['realisasi'];
                    $angVal = $importData[$dbKey]['anggaran'];

                    $is_bigger_better = !in_array($kode, ['biaya', 'alb', 'oil_losses', 'kernel_losses']);
                    
                    $achievement = null;
                    if ($realVal !== null && $angVal !== null && $realVal != 0 && $angVal != 0) {
                        if ($kode === 'tbs_proses') {
                            $rCalc = $realVal / 1000;
                            $aCalc = $angVal / 1000;
                        } else {
                            $rCalc = $realVal;
                            $aCalc = $angVal;
                        }

                        if ($is_bigger_better) {
                            $achievement = ($rCalc / $aCalc) * 100;
                        } else {
                            $achievement = ($aCalc / $rCalc) * 100;
                        }
                    }

                    $previewRows[] = [
                        'kode' => $kode,
                        'label' => $meta['label'],
                        'realisasi' => $realVal,
                        'anggaran' => $angVal,
                        'achievement' => $achievement
                    ];
                }
            }

            $isExists = false;
            if (empty($errors)) {
                $isExists = KpiPeriode::where('tahun', $tahun)->where('bulan', $bulan)->exists();
            }

            $filenameToSave = time() . '_' . $file->getClientOriginalName();

            return view('input_data.preview', [
                'tahun' => $tahun,
                'bulan' => $bulan,
                'keterangan' => $keterangan,
                'previewData' => $previewRows,
                'errors' => $errors,
                'warnings' => $warnings,
                'isExists' => $isExists,
                'importData' => $importData,
                'fileName' => $filenameToSave
            ]);

        } catch (\Exception $e) {
            return back()->withErrors(['Gagal membaca file Excel: ' . $e->getMessage()]);
        }
    }

    public function storeImport(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $fileName = $request->input('file_name');
        $importData = json_decode($request->input('import_data'), true);

        if (!$tahun || !$bulan || !$importData) {
            return redirect()->route('input.index')->withErrors(['Data import tidak valid.']);
        }

        $realisasiData = [];
        $anggaranData = [];

        foreach ($importData as $dbKey => $vals) {
            $realisasiData[$dbKey] = $vals['realisasi'];
            $anggaranData[$dbKey] = $vals['anggaran'];
        }

        $status = KpiPeriode::where('tahun', $tahun)->where('bulan', $bulan)->exists() ? 'Replaced' : 'Success';

        KpiPeriode::updateOrCreate(
            ['tipe' => 'realisasi', 'tahun' => $tahun, 'bulan' => $bulan],
            $realisasiData
        );

        KpiPeriode::updateOrCreate(
            ['tipe' => 'anggaran', 'tahun' => $tahun, 'bulan' => $bulan],
            $anggaranData
        );

        ImportLog::create([
            'user_id' => auth()->id(),
            'file_name' => $fileName,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'status' => $status
        ]);

        \Illuminate\Support\Facades\Cache::forget("kpi_trend_{$tahun}");

        return redirect()->route('input.riwayat')->with('success', "Data Excel (Tahun $tahun, Bulan $bulan) berhasil di-import!");
    }

    public function history(Request $request)
    {
        $tahun = $request->input('tahun');

        $query = KpiPeriode::select('tahun', 'bulan', \DB::raw('MAX(updated_at) as last_updated'))
                           ->groupBy('tahun', 'bulan');
        
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        
        $data = $query->orderBy('tahun', 'desc')
                      ->orderBy('bulan', 'desc')
                      ->get();
                      
        $availableYears = KpiPeriode::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        
        $importLogs = ImportLog::with('user')->orderBy('created_at', 'desc')->limit(50)->get();

        return view('input_data.history', [
            'data' => $data,
            'tahun' => $tahun,
            'availableYears' => $availableYears,
            'availableMonths' => $this->availableMonths,
            'importLogs' => $importLogs
        ]);
    }

    public function destroy($tahun, $bulan)
    {
        KpiPeriode::where('tahun', $tahun)->where('bulan', $bulan)->delete();
        \Illuminate\Support\Facades\Cache::forget("kpi_trend_{$tahun}");
        return redirect()->back()->with('success', 'Data periode berhasil dihapus.');
    }
}
