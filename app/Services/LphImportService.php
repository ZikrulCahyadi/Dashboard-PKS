<?php
namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\LphUpload;
use App\Models\LphIndikator;
use App\Models\LphRincian;
use App\Models\LphTren;
use App\Models\AnalisaRendemenBulanan;
use App\Models\AnalisaRendemenHarian;
use App\Models\SebaranBulanan;
use App\Models\LphBaris;
use App\Models\Pengiriman;
use App\Models\MutuProduksi;
use App\Models\PenerimaanTbsHarian;
use App\Models\PenerimaanTbsRekapAsal;
use App\Models\PenerimaanTbsRekapBulan;
use Carbon\Carbon;
use Exception;

class LphImportService
{
    public function import($filePath, $fileName)
    {
        $reader = IOFactory::createReaderForFile($filePath);
        // setReadDataOnly(false) agar getRowDimension()->getVisible() bisa dibaca
        $reader->setReadDataOnly(false);
        $reader->setLoadSheetsOnly(['LPH', 'Rend_M', 'Rend_D', 'Prod_M', 'Detail_Kirim', 'Power', 'Lab', 'TBS']);
        $spreadsheet = $reader->load($filePath);
        $allSheetNames = $spreadsheet->getSheetNames();
        $targetLphSheet = null;
        foreach ($allSheetNames as $sName) {
            if (trim($sName) === 'LPH' || stripos($sName, 'lph') !== false) {
                $targetLphSheet = $sName;
                break;
            }
        }

        if (!$targetLphSheet) {
            $sheetListStr = implode(', ', array_map(fn($s) => "'$s'", $allSheetNames));
            throw new Exception("Sheet 'LPH' tidak ditemukan di file. Sheet yang ada di file Anda: [$sheetListStr]. Pastikan nama sheet memuat 'LPH'.");
        }

        $sheet = $spreadsheet->getSheetByName($targetLphSheet);

        $cfg = config('lph-import');
        $getVal = function($cellAddress, $targetSheet = null) use ($sheet) {
            $ws = $targetSheet ?: $sheet;
            $cell = $ws->getCell($cellAddress);
            if (!$cell) return null;
            $val = $cell->getValue();
            if (is_string($val) && strpos($val, '=') === 0) {
                $old = $cell->getOldCalculatedValue();
                if ($old !== null) return $old;
                try {
                    return $cell->getCalculatedValue();
                } catch (\Exception $e) {
                    return null;
                }
            }
            return $val;
        };

        // Parse date
        $hariRaw = $getVal($cfg['date_cells']['hari']);
        $bulanRaw = $getVal($cfg['date_cells']['bulan']);
        $tahunRaw = $getVal($cfg['date_cells']['tahun']);
        
        $hari = (int) $hariRaw;
        $bulan = (int) $bulanRaw;
        $tahun = (int) $tahunRaw;

        if (!$hari || !$bulan || !$tahun) {
            throw new Exception("Format tanggal tidak valid. Cek sel L3 ($hariRaw), M4 ($bulanRaw), N3 ($tahunRaw).");
        }

        $tanggal = Carbon::createFromDate($tahun, $bulan, $hari)->format('Y-m-d');

        $upload = LphUpload::updateOrCreate(
            ['tanggal' => $tanggal],
            ['file_name' => $fileName]
        );

        // Delete old details/trends/lph_barises for this upload/date
        LphRincian::where('upload_id', $upload->id)->delete();
        LphTren::where('tanggal', $tanggal)->delete();
        LphBaris::where('upload_id', $upload->id)->delete();
        MutuProduksi::where('tanggal_laporan', $tanggal)->delete();
        PenerimaanTbsHarian::where('tanggal_laporan', $tanggal)->delete();
        PenerimaanTbsRekapAsal::where('tanggal_laporan', $tanggal)->delete();
        PenerimaanTbsRekapBulan::where('tanggal_laporan', $tanggal)->delete();

        // Rincian Rows Definition
        $detailRows = [
            'tbs_proses' => array_merge([9], range(11, 48), [85]),
            'kapasitas' => [265, 266, 261, 262, 263],
            'uf_commercial' => [268, 267, 82, 265],
            'oer' => range(125, 131),
            'ker' => range(201, 207),
            'alb' => range(159, 162),
            'oil_losses' => array_merge(range(282, 288), [289]),
            'kernel_losses' => array_merge(range(297, 301), [302]),
        ];

        $rincianCount = 0;
        $trenCount = 0;

        foreach ($cfg['indicators'] as $kode => $map) {
            $row = $map['row'];
            $colReal = $map['col_real'];
            $colAng = $map['col_ang'];

            // Validation: Cek jika cell ada "CHECK"
            $valReal = $getVal($colReal . $row);
            $valAng = $getVal($colAng . $row);
            
            if (strpos(strtoupper((string)$valReal), 'CHECK') !== false || strpos(strtoupper((string)$valAng), 'CHECK') !== false) {
                throw new Exception("Error pada baris $row: Terdapat peringatan 'CHECK'. Harap perbaiki file Excel.");
            }

            // Clean values
            $valReal = is_numeric($valReal) ? (float)$valReal : null;
            $valAng = is_numeric($valAng) ? (float)$valAng : null;

            // Rounding logic based on type
            if ($map['type'] == 'ton_bulat') {
                $valReal = $valReal !== null ? round($valReal / 1000) : null;
                $valAng = $valAng !== null ? round($valAng / 1000) : null;
            } elseif ($map['type'] == 'decimal_2') {
                $valReal = $valReal !== null ? round($valReal, 2) : null;
                $valAng = $valAng !== null ? round($valAng, 2) : null;
            } elseif ($map['type'] == 'decimal_3') {
                $valReal = $valReal !== null ? round($valReal, 3) : null;
                $valAng = $valAng !== null ? round($valAng, 3) : null;
            }

            // Save to lph_indikators
            LphIndikator::updateOrCreate(
                ['tanggal' => $tanggal, 'kode' => $kode],
                ['realisasi' => $valReal, 'anggaran' => $valAng]
            );

            // Save details
            if (isset($detailRows[$kode])) {
                $urutan = 1;
                foreach ($detailRows[$kode] as $r) {
                    $lbl = $getVal('C' . $r);
                    if ($lbl && trim((string)$lbl) !== '' && $lbl !== '-') {
                        $vR = $getVal($colReal . $r);
                        $vA = $getVal($colAng . $r);

                        $vR = is_numeric($vR) ? (float)$vR : null;
                        $vA = is_numeric($vA) ? (float)$vA : null;

                        $vSdHariIni = $getVal('J' . $r);
                        $vAngBulanIni = $getVal('K' . $r);
                        $vAngSetahun = $getVal('N' . $r);

                        $vSdHariIni = is_numeric($vSdHariIni) ? (float)$vSdHariIni : null;
                        $vAngBulanIni = is_numeric($vAngBulanIni) ? (float)$vAngBulanIni : null;
                        $vAngSetahun = is_numeric($vAngSetahun) ? (float)$vAngSetahun : null;

                        if ($map['type'] == 'ton_bulat') {
                            $vR = $vR !== null ? round($vR / 1000) : null;
                            $vA = $vA !== null ? round($vA / 1000) : null;
                            $vSdHariIni = $vSdHariIni !== null ? round($vSdHariIni / 1000) : null;
                            $vAngBulanIni = $vAngBulanIni !== null ? round($vAngBulanIni / 1000) : null;
                            $vAngSetahun = $vAngSetahun !== null ? round($vAngSetahun / 1000) : null;
                        } elseif ($map['type'] == 'decimal_2') {
                            $vR = $vR !== null ? round($vR, 2) : null;
                            $vA = $vA !== null ? round($vA, 2) : null;
                            $vSdHariIni = $vSdHariIni !== null ? round($vSdHariIni, 2) : null;
                            $vAngBulanIni = $vAngBulanIni !== null ? round($vAngBulanIni, 2) : null;
                            $vAngSetahun = $vAngSetahun !== null ? round($vAngSetahun, 2) : null;
                        } elseif ($map['type'] == 'decimal_3') {
                            $vR = $vR !== null ? round($vR, 3) : null;
                            $vA = $vA !== null ? round($vA, 3) : null;
                            $vSdHariIni = $vSdHariIni !== null ? round($vSdHariIni, 3) : null;
                            $vAngBulanIni = $vAngBulanIni !== null ? round($vAngBulanIni, 3) : null;
                            $vAngSetahun = $vAngSetahun !== null ? round($vAngSetahun, 3) : null;
                        }

                        LphRincian::create([
                            'upload_id' => $upload->id,
                            'kode_indikator' => $kode,
                            'kelompok' => null,
                            'label' => $lbl,
                            'sd_hari_ini' => $vSdHariIni,
                            'ang_bulan_ini' => $vAngBulanIni,
                            'realisasi' => $vR,
                            'anggaran' => $vA,
                            'ang_setahun' => $vAngSetahun,
                            'selisih' => ($vR !== null && $vA !== null) ? ($vR - $vA) : null,
                            'urutan' => $urutan++
                        ]);
                        $rincianCount++;
                    }
                }
            }

            // SAVE TREN HARIAN
            $angHariIni = $getVal('K' . $row);
            $angHariIniFloat = is_numeric($angHariIni) ? (float)$angHariIni : null;
            if ($angHariIniFloat !== null) {
                if ($map['type'] == 'ton_bulat') $angHariIniFloat = round($angHariIniFloat / 1000);
                elseif ($map['type'] == 'decimal_2') $angHariIniFloat = round($angHariIniFloat, 2);
                elseif ($map['type'] == 'decimal_3') $angHariIniFloat = round($angHariIniFloat, 3);
            }

            for ($day = 1; $day <= 31; $day++) {
                $colStr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(62 + $day);
                $v = $getVal($colStr . $row);
                if (is_numeric($v) && (float)$v != 0) {
                    $vFloat = (float) $v;
                    if ($map['type'] == 'ton_bulat') $vFloat = round($vFloat / 1000);
                    elseif ($map['type'] == 'decimal_2') $vFloat = round($vFloat, 2);
                    elseif ($map['type'] == 'decimal_3') $vFloat = round($vFloat, 3);
                    
                    LphTren::create([
                        'tanggal' => $tanggal,
                        'kode' => $kode,
                        'jenis' => 'harian',
                        'periode' => (string)$day,
                        'nilai' => $vFloat,
                        'anggaran' => $angHariIniFloat
                    ]);
                    $trenCount++;
                }
            }

            // SAVE TREN BULANAN
            $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agt', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
            
            for ($c = 98; $c <= 109; $c++) {
                if ($c === 109) continue;
                $colStr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
                $bulanAngka = $getVal($colStr . '7');
                if (is_numeric($bulanAngka) && $bulanAngka > 0 && $bulanAngka < $bulan) {
                    $lblBulan = $getVal($colStr . '6');
                    if (!$lblBulan) $lblBulan = $monthNames[(int)$bulanAngka];
                    
                    $v = $getVal($colStr . $row);
                    $vFloat = is_numeric($v) ? (float) $v : null;
                    
                    if ($vFloat !== null) {
                        if ($map['type'] == 'ton_bulat') $vFloat = round($vFloat / 1000);
                        elseif ($map['type'] == 'decimal_2') $vFloat = round($vFloat, 2);
                        elseif ($map['type'] == 'decimal_3') $vFloat = round($vFloat, 3);
                    }

                    $angFloat = null;
                    if ($kode === 'kapasitas' || $kode === 'uf_commercial') {
                        $angColStr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c + 13);
                        $a = $getVal($angColStr . $row);
                        $angFloat = is_numeric($a) ? (float) $a : null;
                        if ($angFloat !== null && $map['type'] == 'decimal_2') $angFloat = round($angFloat, 2);
                    }

                    if ($vFloat !== null || $angFloat !== null) {
                        LphTren::create([
                            'tanggal' => $tanggal,
                            'kode' => $kode,
                            'jenis' => 'bulanan',
                            'periode' => $lblBulan,
                            'nilai' => $vFloat,
                            'anggaran' => $angFloat
                        ]);
                        $trenCount++;
                    }
                }
            }

            // Bulan Berjalan
            $vBerjalan = $getVal('J' . $row);
            $vBerjalanFloat = is_numeric($vBerjalan) ? (float) $vBerjalan : null;
            if ($vBerjalanFloat !== null) {
                if ($map['type'] == 'ton_bulat') $vBerjalanFloat = round($vBerjalanFloat / 1000);
                elseif ($map['type'] == 'decimal_2') $vBerjalanFloat = round($vBerjalanFloat, 2);
                elseif ($map['type'] == 'decimal_3') $vBerjalanFloat = round($vBerjalanFloat, 3);
            }
            
            $angBerjalanFloat = null;
            if ($kode === 'kapasitas' || $kode === 'uf_commercial') {
                $aBerjalan = $getVal('K' . $row);
                $angBerjalanFloat = is_numeric($aBerjalan) ? (float) $aBerjalan : null;
                if ($angBerjalanFloat !== null && $map['type'] == 'decimal_2') $angBerjalanFloat = round($angBerjalanFloat, 2);
            }

            if ($vBerjalanFloat !== null || $angBerjalanFloat !== null) {
                $lblBerjalan = $monthNames[$bulan] . " (s.d. $hari)";
                LphTren::create([
                    'tanggal' => $tanggal,
                    'kode' => $kode,
                    'jenis' => 'bulanan',
                    'periode' => $lblBerjalan,
                    'nilai' => $vBerjalanFloat,
                    'anggaran' => $angBerjalanFloat
                ]);
                $trenCount++;
            }
        }

        // ==========================================
        // 1. IMPORT SHEET Rend_M (Analisa Rendemen Bulanan)
        // ==========================================
        $sheetRendM = $spreadsheet->getSheetByName('Rend_M');
        if ($sheetRendM) {
            AnalisaRendemenBulanan::where('tanggal_laporan', $tanggal)->delete();
            $targetRows = array_merge([6, 7, 9, 10], range(12, 31));

            foreach ($targetRows as $r) {
                $uraian = trim((string)$getVal('C' . $r, $sheetRendM));
                if ($uraian === '' || $uraian === '-') continue;

                $satuan = trim((string)$getVal('D' . $r, $sheetRendM));
                $dataRow = [
                    'tanggal_laporan' => $tanggal,
                    'baris_excel' => $r,
                    'uraian' => $uraian,
                    'satuan' => $satuan ?: '%'
                ];

                $hasValue = false;
                for ($m = 1; $m <= 12; $m++) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(4 + $m);
                    $val = $getVal($colLetter . $r, $sheetRendM);
                    if (is_numeric($val) && (float)$val != 0 && strpos(strtoupper((string)$val), '#N/A') === false) {
                        $dataRow["m{$m}"] = round((float)$val, 4);
                        $hasValue = true;
                    } else {
                        $dataRow["m{$m}"] = null;
                    }
                }

                if ($hasValue) {
                    AnalisaRendemenBulanan::create($dataRow);
                }
            }
        }

        // ==========================================
        // 2. IMPORT SHEET Rend_D (Analisa Rendemen Harian)
        // ==========================================
        $sheetRendD = $spreadsheet->getSheetByName('Rend_D');
        if ($sheetRendD) {
            AnalisaRendemenHarian::where('tanggal_laporan', $tanggal)->delete();
            $targetRowsD = array_merge([6, 7, 9, 10], range(12, 31));

            foreach ($targetRowsD as $r) {
                $uraian = trim((string)$getVal('C' . $r, $sheetRendD));
                if ($uraian === '' || $uraian === '-') continue;

                $satuan = trim((string)$getVal('D' . $r, $sheetRendD));
                $dataRowD = [
                    'tanggal_laporan' => $tanggal,
                    'baris_excel' => $r,
                    'uraian' => $uraian,
                    'satuan' => $satuan ?: '%'
                ];

                $hasValueD = false;
                for ($d = 1; $d <= 31; $d++) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(4 + $d);
                    $val = $getVal($colLetter . $r, $sheetRendD);
                    if (is_numeric($val) && (float)$val != 0 && strpos(strtoupper((string)$val), '#N/A') === false) {
                        $dataRowD["d{$d}"] = round((float)$val, 4);
                        $hasValueD = true;
                    } else {
                        $dataRowD["d{$d}"] = null;
                    }
                }

                if ($hasValueD) {
                    AnalisaRendemenHarian::create($dataRowD);
                }
            }
        }

        // ==========================================
        // 3. IMPORT SHEET Prod_M (Sebaran Bulanan 10 Blok)
        // ==========================================
        $sheetProdM = $spreadsheet->getSheetByName('Prod_M');
        if ($sheetProdM) {
            SebaranBulanan::truncate();

            $blocks = [
                ['key' => 'kapasitas', 'label' => 'Kapasitas Pabrik (TPH)', 'rows' => range(5, 9), 'start_col' => 3],
                ['key' => 'cpo_produksi', 'label' => 'CPO Produksi (ton)', 'rows' => range(13, 17), 'start_col' => 3],
                ['key' => 'kernel_produksi', 'label' => 'Kernel Produksi (ton)', 'rows' => range(21, 25), 'start_col' => 3],
                ['key' => 'solar', 'label' => 'Pemakaian Solar (liter)', 'rows' => range(29, 33), 'start_col' => 3],
                ['key' => 'kalsium', 'label' => 'Pemakaian Kalsium (kg)', 'rows' => range(37, 41), 'start_col' => 3],

                ['key' => 'uf_commercial', 'label' => 'UF Commercial (%)', 'rows' => range(5, 9), 'start_col' => 17],
                ['key' => 'tbs_olah', 'label' => 'TBS Olah (ton)', 'rows' => range(13, 17), 'start_col' => 17],
                ['key' => 'ffa_cpo', 'label' => 'FFA CPO (%)', 'rows' => range(21, 25), 'start_col' => 17],
                ['key' => 'ffa_kernel', 'label' => 'FFA Kernel (%)', 'rows' => range(29, 33), 'start_col' => 17],
                ['key' => 'rasio_kalsium', 'label' => 'Rasio Pemakaian Kalsium (kg/ton TBS)', 'rows' => range(37, 41), 'start_col' => 17],
            ];

            $yearsMeta = [
                0 => ['tipe' => 'real_2023', 'label' => '2023', 'is_anggaran' => false],
                1 => ['tipe' => 'real_2024', 'label' => '2024', 'is_anggaran' => false],
                2 => ['tipe' => 'real_2025', 'label' => '2025', 'is_anggaran' => false],
                3 => ['tipe' => 'real_2026', 'label' => '2026', 'is_anggaran' => false],
                4 => ['tipe' => 'ang_2026',  'label' => '2026 Anggaran', 'is_anggaran' => true],
            ];

            foreach ($blocks as $bIdx => $blk) {
                foreach ($blk['rows'] as $rIdx => $rowNum) {
                    $meta = $yearsMeta[$rIdx];
                    $dataBlk = [
                        'indikator_key' => $blk['key'],
                        'indikator_label' => $blk['label'],
                        'tipe' => $meta['tipe'],
                        'tahun_label' => $meta['label'],
                        'is_anggaran' => $meta['is_anggaran'],
                        'urutan' => $rIdx + 1,
                    ];

                    for ($m = 1; $m <= 12; $m++) {
                        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($blk['start_col'] + $m - 1);
                        $val = $getVal($colLetter . $rowNum, $sheetProdM);
                        if (is_numeric($val) && strpos(strtoupper((string)$val), '#N/A') === false) {
                            $dataBlk["m{$m}"] = round((float)$val, 4);
                        } else {
                            $dataBlk["m{$m}"] = null;
                        }
                    }

                    SebaranBulanan::create($dataBlk);
                }
            }
        }

        // ==========================================
        // 4. IMPORT SHEET LPH KE TABEL lph_barises
        // ==========================================
        $cleanNumber = function($val) {
            if ($val === null) return null;
            $str = strtoupper(trim((string)$val));
            if ($str === '' || $str === '-' || strpos($str, 'CHECK') !== false || strpos($str, '#N/A') !== false || strpos($str, '#VALUE') !== false) {
                return null;
            }
            return is_numeric($val) ? (float)$val : null;
        };

        // Peta 8 Baris Indikator KPI
        $indikatorMap = [
            48 => 'tbs_proses',
            82 => 'tbs_proses',
            124 => 'oer',
            159 => 'alb',
            200 => 'ker',
            265 => 'kapasitas',
            268 => 'uf_commercial',
            289 => 'oil_losses',
            302 => 'kernel_losses',
        ];

        // Definisi Rentang Seksi (baris 8 s.d. 313)
        $seksiRanges = [
            'I' => ['label' => 'I. PENGOLAHAN TBS', 'start' => 8, 'end' => 85],
            'II' => ['label' => 'II. PRODUKSI', 'start' => 86, 'end' => 245],
            'III' => ['label' => 'III. PENGIRIMAN', 'start' => 246, 'end' => 258],
            'IV' => ['label' => 'IV. UTILISASI PABRIK', 'start' => 259, 'end' => 272],
            'V' => ['label' => 'V. PEMAKAIAN KALSIUM', 'start' => 273, 'end' => 279],
            'VI' => ['label' => 'VI. LOSSES', 'start' => 280, 'end' => 306],
            'VII' => ['label' => 'VII. PEMAKAIAN GENSET', 'start' => 307, 'end' => 313],
        ];

        foreach ($seksiRanges as $seksiKey => $sInfo) {
            for ($r = $sInfo['start']; $r <= $sInfo['end']; $r++) {
                // Periksa apakah baris disembunyikan (hidden) di Excel
                try {
                    $rowDim = $sheet->getRowDimension($r);
                    if ($rowDim && $rowDim->getVisible() === false) {
                        continue; // LEWATI baris yang hidden
                    }
                } catch (\Exception $e) {}

                $bVal = trim((string)$getVal('B' . $r));
                $cVal = trim((string)$getVal('C' . $r));
                $dVal = trim((string)$getVal('D' . $r));
                $hVal = trim((string)$getVal('H' . $r));

                // Tentukan induk / anak & label
                $nomor = null;
                $label = null;
                $tingkat = 'induk';

                if ($bVal !== '' && $bVal !== 'U R A I A N' && $bVal !== 'URAIAN') {
                    // Induk: ada nomor di kolom B (misal 1.1., 2.1.a., I., II., dll)
                    $nomor = $bVal;
                    $label = $cVal !== '' ? $cVal : $dVal;
                    $tingkat = 'induk';
                } elseif ($cVal === '-') {
                    // Anak: kolom C berisi "-", label di kolom D
                    $tingkat = 'anak';
                    $label = $dVal;
                } elseif ($cVal !== '' && $cVal !== '-') {
                    if ($dVal !== '') {
                        // Kasus anak dengan nomor di kolom C dan label di kolom D (misal: C="1.", D="GENSET NO.1")
                        $nomor = $cVal;
                        $label = $dVal;
                        $tingkat = 'anak';
                    } else {
                        // Baris subtotal / ringkasan tanpa nomor B (misal JUMLAH TBS DITERIMA, JUMLAH OIL LOSSES, dll)
                        $tingkat = 'induk';
                        $label = $cVal;
                    }
                }

                // LEWATI baris tanpa label
                if (!$label || trim($label) === '' || trim($label) === '-') {
                    continue;
                }

                // Ambil nilai kolom sesuai aturan seksi
                $satuan = $hVal ?: null;
                if ($seksiKey === 'VI') {
                    // Pengecualian seksi VI Losses: blok "terhadap TBS" saja:
                    // K = STD, L = Hari Ini, M = s.d. Hari Ini, N = s.d. Bulan Ini
                    $hariIni = $cleanNumber($getVal('L' . $r));
                    $sdHariIni = $cleanNumber($getVal('M' . $r));
                    $angBulanIni = $cleanNumber($getVal('K' . $r)); // STD
                    $realSdBulanIni = $cleanNumber($getVal('N' . $r)); // s.d. Bulan Ini
                    $angSdBulanIni = null;
                    $angSetahun = null;
                } elseif ($seksiKey === 'VII') {
                    // Pengecualian seksi VII Pemakaian Genset:
                    // J = Konsumsi BBM Hari Ini (Liter)
                    // K = Konsumsi BBM s.d. Hari Ini (Liter)
                    // L = Konsumsi BBM s.d. Bulan Ini (Liter)
                    // M = Rasio BBM s.d. Hari Ini (Liter/HM)
                    // N = Rasio BBM s.d. Bulan Ini (Liter/HM)
                    $satuan = ($r >= 308) ? 'LITER' : null;
                    $hariIni = $cleanNumber($getVal('J' . $r));
                    $sdHariIni = $cleanNumber($getVal('K' . $r));
                    $angBulanIni = null;
                    $realSdBulanIni = $cleanNumber($getVal('L' . $r));
                    $angSdBulanIni = $cleanNumber($getVal('M' . $r));
                    $angSetahun = $cleanNumber($getVal('N' . $r));
                } else {
                    // Seksi biasa:
                    // I = Hari Ini, J = s.d. Hari Ini, K = Anggaran Bulan Ini,
                    // L = Real s.d. Bulan Ini, M = Anggaran s.d. Bulan Ini, N = Anggaran Setahun
                    $hariIni = $cleanNumber($getVal('I' . $r));
                    $sdHariIni = $cleanNumber($getVal('J' . $r));
                    $angBulanIni = $cleanNumber($getVal('K' . $r));
                    $realSdBulanIni = $cleanNumber($getVal('L' . $r));
                    $angSdBulanIni = $cleanNumber($getVal('M' . $r));
                    $angSetahun = $cleanNumber($getVal('N' . $r));
                }

                $kodeInd = $indikatorMap[$r] ?? null;

                LphBaris::create([
                    'upload_id' => $upload->id,
                    'tanggal' => $tanggal,
                    'baris_excel' => $r,
                    'seksi' => $seksiKey,
                    'nomor' => $nomor,
                    'label' => $label,
                    'tingkat' => $tingkat,
                    'satuan' => $satuan,
                    'hari_ini' => $hariIni,
                    'sd_hari_ini' => $sdHariIni,
                    'ang_bulan_ini' => $angBulanIni,
                    'real_sd_bulan_ini' => $realSdBulanIni,
                    'ang_sd_bulan_ini' => $angSdBulanIni,
                    'ang_setahun' => $angSetahun,
                    'kode_indikator' => $kodeInd
                ]);
            }
        }

        // 5. IMPORT DETAIL_KIRIM KE TABEL PENGIRIMANS
        $sheetKirim = $spreadsheet->getSheetByName('Detail_Kirim');
        $pengirimanCount = 0;
        if ($sheetKirim) {
            Pengiriman::where('upload_id', $upload->id)->delete();
            $maxRowKirim = min(1500, (int)$sheetKirim->getHighestRow());

            $getValKirim = function($cellAddress) use ($sheetKirim) {
                $cell = $sheetKirim->getCell($cellAddress);
                if (!$cell) return null;
                $val = $cell->getValue();
                if (is_string($val) && strpos($val, '=') === 0) {
                    $old = $cell->getOldCalculatedValue();
                    if ($old !== null) return $old;
                    try {
                        return $cell->getCalculatedValue();
                    } catch (\Exception $e) {
                        return null;
                    }
                }
                return $val;
            };

            for ($r = 6; $r <= $maxRowKirim; $r++) {
                try {
                    $noVal = trim((string)$getValKirim('B' . $r));
                    if ($noVal === '') {
                        continue;
                    }

                    $produkRaw = trim((string)$getValKirim('D' . $r));
                    $produk = strtoupper($produkRaw);
                    $jumlahKg = $cleanNumber($getValKirim('J' . $r));

                    // Hanya baris dengan produk CPO, PK, atau CANGKANG DAN jumlah > 0
                    if (!in_array($produk, ['CPO', 'PK', 'CANGKANG']) || $jumlahKg <= 0) {
                        continue;
                    }

                    // Tanggal kirim kolom G
                    $gVal = $getValKirim('G' . $r);
                    $tglKirim = null;
                    if (is_numeric($gVal) && $gVal > 1000) {
                        $tglKirim = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($gVal)->format('Y-m-d');
                    } elseif (is_string($gVal) && trim($gVal) !== '') {
                        try {
                            $tglKirim = Carbon::parse(trim($gVal))->format('Y-m-d');
                        } catch (\Exception $e) {
                            $tglKirim = null;
                        }
                    }

                    $noDo = trim((string)$getValKirim('C' . $r));
                    $noKontrak = trim((string)$getValKirim('E' . $r));
                    $sertifikasi = trim((string)$getValKirim('F' . $r));
                    if ($sertifikasi === '0') $sertifikasi = '-';

                    $noPolisi = strtoupper(trim((string)$getValKirim('I' . $r)));
                    $tangkiSilo = trim((string)$getValKirim('K' . $r));

                    $alb = $cleanNumber($getValKirim('L' . $r));
                    $kadarAir = $cleanNumber($getValKirim('M' . $r));
                    $kadarKotoran = $cleanNumber($getValKirim('N' . $r));
                    $broken = $cleanNumber($getValKirim('O' . $r));
                    $mni = $cleanNumber($getValKirim('P' . $r));

                    Pengiriman::create([
                        'upload_id' => $upload->id,
                        'tanggal_kirim' => $tglKirim,
                        'no_do' => $noDo ?: null,
                        'produk' => $produk,
                        'no_kontrak' => $noKontrak ?: null,
                        'sertifikasi' => $sertifikasi ?: null,
                        'no_polisi' => $noPolisi ?: null,
                        'jumlah_kg' => $jumlahKg,
                        'tangki_silo' => $tangkiSilo ?: null,
                        'alb' => $alb,
                        'kadar_air' => $kadarAir,
                        'kadar_kotoran' => $kadarKotoran,
                        'broken' => $broken,
                        'mni' => $mni,
                    ]);

                    $pengirimanCount++;
                } catch (\Exception $e) {
                    // Log / throw dengan pesan jelas bila ada baris yang gagal dibaca
                    throw new Exception("Gagal membaca baris pengiriman ke-{$r}: " . $e->getMessage());
                }
            }
        }

        // ==========================================
        // 6. IMPORT SHEET Lab (Mutu Produksi)
        // ==========================================
        $sheetLab = $spreadsheet->getSheetByName('Lab');
        $mutuCount = 0;
        if ($sheetLab) {
            // Standar mutu CPO dari LPH baris 159-161 (atau Lab row 7)
            $stdCpoFfa = $cleanNumber($getVal('M159')) ?? $cleanNumber($getVal('I7', $sheetLab));
            $stdCpoMoist = $cleanNumber($getVal('M160')) ?? $cleanNumber($getVal('J7', $sheetLab));
            $stdCpoDirt = $cleanNumber($getVal('M161')) ?? $cleanNumber($getVal('K7', $sheetLab));

            // Standar mutu Kernel dari LPH baris 235-238 (atau Lab row 7)
            $stdKerFfa = $cleanNumber($getVal('M235')) ?? $cleanNumber($getVal('L7', $sheetLab));
            $stdKerMoist = $cleanNumber($getVal('M236')) ?? $cleanNumber($getVal('M7', $sheetLab));
            $stdKerDirt = $cleanNumber($getVal('M237')) ?? $cleanNumber($getVal('N7', $sheetLab));
            $stdKerBroken = $cleanNumber($getVal('M238')) ?? $cleanNumber($getVal('O7', $sheetLab));

            // Data harian baris 7-39 (kolom B = tanggal 1-31)
            for ($r = 7; $r <= 39; $r++) {
                $hariVal = $cleanNumber($getVal('B' . $r, $sheetLab));
                if (!$hariVal || $hariVal < 1 || $hariVal > 31) continue;
                $hari = (int)$hariVal;

                $tbsProses = $cleanNumber($getVal('C' . $r, $sheetLab));
                // Lewati tanggal bernilai 0 atau kosong (pabrik tidak olah)
                if ($tbsProses === null || $tbsProses <= 0) continue;

                MutuProduksi::create([
                    'upload_id' => $upload->id,
                    'tanggal_laporan' => $tanggal,
                    'hari' => $hari,
                    'is_summary' => false,
                    'tbs_proses' => $tbsProses,
                    'cpo_produksi' => $cleanNumber($getVal('D' . $r, $sheetLab)),
                    'kernel_produksi' => $cleanNumber($getVal('E' . $r, $sheetLab)),
                    'oer' => $cleanNumber($getVal('F' . $r, $sheetLab)),
                    'ker' => $cleanNumber($getVal('G' . $r, $sheetLab)),
                    'kalsium' => $cleanNumber($getVal('H' . $r, $sheetLab)),
                    'cpo_ffa' => $cleanNumber($getVal('I' . $r, $sheetLab)),
                    'cpo_moisture' => $cleanNumber($getVal('J' . $r, $sheetLab)),
                    'cpo_dirt' => $cleanNumber($getVal('K' . $r, $sheetLab)),
                    'kernel_ffa' => $cleanNumber($getVal('L' . $r, $sheetLab)),
                    'kernel_moisture' => $cleanNumber($getVal('M' . $r, $sheetLab)),
                    'kernel_dirt' => $cleanNumber($getVal('N' . $r, $sheetLab)),
                    'kernel_broken' => $cleanNumber($getVal('O' . $r, $sheetLab)),
                    'standar_cpo_ffa' => $stdCpoFfa,
                    'standar_cpo_moisture' => $stdCpoMoist,
                    'standar_cpo_dirt' => $stdCpoDirt,
                    'standar_kernel_ffa' => $stdKerFfa,
                    'standar_kernel_moisture' => $stdKerMoist,
                    'standar_kernel_dirt' => $stdKerDirt,
                    'standar_kernel_broken' => $stdKerBroken,
                ]);
                $mutuCount++;
            }

            // Baris 40: Ringkasan Total & Rata-rata tertimbang
            MutuProduksi::create([
                'upload_id' => $upload->id,
                'tanggal_laporan' => $tanggal,
                'hari' => null,
                'is_summary' => true,
                'tbs_proses' => $cleanNumber($getVal('C40', $sheetLab)),
                'cpo_produksi' => $cleanNumber($getVal('D40', $sheetLab)),
                'kernel_produksi' => $cleanNumber($getVal('E40', $sheetLab)),
                'oer' => $cleanNumber($getVal('F40', $sheetLab)),
                'ker' => $cleanNumber($getVal('G40', $sheetLab)),
                'kalsium' => $cleanNumber($getVal('H40', $sheetLab)),
                'cpo_ffa' => $cleanNumber($getVal('I40', $sheetLab)),
                'cpo_moisture' => $cleanNumber($getVal('J40', $sheetLab)),
                'cpo_dirt' => $cleanNumber($getVal('K40', $sheetLab)),
                'kernel_ffa' => $cleanNumber($getVal('L40', $sheetLab)),
                'kernel_moisture' => $cleanNumber($getVal('M40', $sheetLab)),
                'kernel_dirt' => $cleanNumber($getVal('N40', $sheetLab)),
                'kernel_broken' => $cleanNumber($getVal('O40', $sheetLab)),
                'standar_cpo_ffa' => $stdCpoFfa,
                'standar_cpo_moisture' => $stdCpoMoist,
                'standar_cpo_dirt' => $stdCpoDirt,
                'standar_kernel_ffa' => $stdKerFfa,
                'standar_kernel_moisture' => $stdKerMoist,
                'standar_kernel_dirt' => $stdKerDirt,
                'standar_kernel_broken' => $stdKerBroken,
            ]);
        }

        // ==========================================
        // 7. IMPORT SHEET TBS (Penerimaan TBS - Blok Pertama)
        // ==========================================
        $sheetTbs = $spreadsheet->getSheetByName('TBS');
        if ($sheetTbs) {
            // 1. Identifikasi asal TBS pada kolom C..I
            $suppliers = [];
            $urutanSup = 1;
            for ($col = 'C'; $col <= 'I'; $col++) {
                $nama = trim((string)$getVal($col . '4', $sheetTbs));
                $katRaw = trim((string)$getVal($col . '5', $sheetTbs));
                if ($nama === '') continue;

                $kategori = 'Luar';
                if (stripos($katRaw, 'Inti') !== false) {
                    $kategori = 'Inti';
                } elseif (stripos($katRaw, 'Plasma') !== false || stripos($katRaw, 'KKPA') !== false) {
                    $kategori = 'Plasma';
                }

                $suppliers[$col] = [
                    'col' => $col,
                    'nama' => $nama,
                    'kategori' => $kategori,
                    'urutan' => $urutanSup++
                ];
            }

            // 2. Data harian baris 8-38 (kolom B = tanggal 1-31)
            for ($r = 8; $r <= 38; $r++) {
                $hariVal = $cleanNumber($getVal('B' . $r, $sheetTbs));
                if (!$hariVal || $hariVal < 1 || $hariVal > 31) continue;
                $hari = (int)$hariVal;

                foreach ($suppliers as $col => $s) {
                    $beratKg = $cleanNumber($getVal($col . $r, $sheetTbs)) ?? 0;
                    PenerimaanTbsHarian::create([
                        'upload_id' => $upload->id,
                        'tanggal_laporan' => $tanggal,
                        'hari' => $hari,
                        'supplier_nama' => $s['nama'],
                        'kategori' => $s['kategori'],
                        'berat_kg' => $beratKg,
                        'urutan' => $s['urutan'],
                    ]);
                }
            }

            // 3. Rekap Asal TBS (TOTAL baris 39, persen baris 40)
            $totalAllKg = 0;
            $totalIntiKg = 0;
            $totalPlasmaKg = 0;
            $totalLuarKg = 0;

            foreach ($suppliers as $col => $s) {
                $totKg = $cleanNumber($getVal($col . '39', $sheetTbs)) ?? 0;
                $pct = $cleanNumber($getVal($col . '40', $sheetTbs)) ?? 0;

                PenerimaanTbsRekapAsal::create([
                    'upload_id' => $upload->id,
                    'tanggal_laporan' => $tanggal,
                    'supplier_nama' => $s['nama'],
                    'kategori' => $s['kategori'],
                    'total_kg' => $totKg,
                    'persen' => $pct,
                    'urutan' => $s['urutan'],
                ]);

                $totalAllKg += $totKg;
                if ($s['kategori'] === 'Inti') $totalIntiKg += $totKg;
                elseif ($s['kategori'] === 'Plasma') $totalPlasmaKg += $totKg;
                else $totalLuarKg += $totKg;
            }

            $pctInti = $totalAllKg > 0 ? ($totalIntiKg / $totalAllKg * 100) : 0;
            $pctPlasma = $totalAllKg > 0 ? ($totalPlasmaKg / $totalAllKg * 100) : 0;
            $pctLuar = $totalAllKg > 0 ? ($totalLuarKg / $totalAllKg * 100) : 0;

            // 4. Lencana cek silang dengan LPH baris "Jumlah TBS Diterima" kolom J (baris 44)
            $lphTbsDiterimaKg = $cleanNumber($getVal('J44'));
            $selisihKg = $lphTbsDiterimaKg !== null ? abs($totalAllKg - $lphTbsDiterimaKg) : 0;
            $isCocok = ($selisihKg < 1.0);

            PenerimaanTbsRekapBulan::create([
                'upload_id' => $upload->id,
                'tanggal_laporan' => $tanggal,
                'total_diterima_kg' => $totalAllKg,
                'total_inti_kg' => $totalIntiKg,
                'total_plasma_kg' => $totalPlasmaKg,
                'total_luar_kg' => $totalLuarKg,
                'persen_inti' => round($pctInti, 4),
                'persen_plasma' => round($pctPlasma, 4),
                'persen_luar' => round($pctLuar, 4),
                'tbs_diterima_lph_kg' => $lphTbsDiterimaKg,
                'selisih_kg' => round($selisihKg, 2),
                'status_cocok' => $isCocok,
            ]);
        }

        return [
            'tanggal' => $tanggal,
            'rincian_count' => $rincianCount,
            'tren_count' => $trenCount,
            'lph_baris_count' => LphBaris::where('upload_id', $upload->id)->count(),
            'pengiriman_count' => $pengirimanCount
        ];
    }
}
