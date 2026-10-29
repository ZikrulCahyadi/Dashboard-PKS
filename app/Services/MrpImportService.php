<?php
namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\MrpUpload;
use App\Models\BiayaBulanan;
use App\Models\LaporanBiaya;
use App\Models\LphRincian;
use Exception;

class MrpImportService
{
    public function import($filePath, $fileName, $customSheet = null)
    {
        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);

        $allSheetNames = $reader->listWorksheetNames($filePath);

        // 1. Cari sheet Biaya Langsung (custom atau auto-detect 6.2 / Biaya Langsung)
        $targetSheetName = null;
        if ($customSheet && in_array(trim($customSheet), $allSheetNames)) {
            $targetSheetName = trim($customSheet);
        } else {
            // Prioritas 1: nama persis '6.2'
            foreach ($allSheetNames as $sName) {
                if (trim($sName) === '6.2') {
                    $targetSheetName = $sName;
                    break;
                }
            }
            // Prioritas 2: mengandung kata '6.2'
            if (!$targetSheetName) {
                foreach ($allSheetNames as $sName) {
                    if (stripos($sName, '6.2') !== false) {
                        $targetSheetName = $sName;
                        break;
                    }
                }
            }
            // Prioritas 3: mengandung kata 'biaya langsung'
            if (!$targetSheetName) {
                foreach ($allSheetNames as $sName) {
                    if (stripos($sName, 'biaya langsung') !== false || stripos($sName, 'biaya_langsung') !== false) {
                        $targetSheetName = $sName;
                        break;
                    }
                }
            }
        }

        if (!$targetSheetName) {
            $sheetListStr = implode(', ', array_map(fn($s) => "'$s'", $allSheetNames));
            throw new Exception("Sheet Biaya Langsung tidak ditemukan. Sistem mencari sheet '6.2' atau 'Biaya Langsung'. Sheet yang terdeteksi di file Anda: [$sheetListStr]. Harap masukkan nama sheet secara manual pada form upload.");
        }

        // 2. Cari sheet Cover periode (Cvr / Cover)
        $cvrSheetName = null;
        foreach ($allSheetNames as $sName) {
            if (stripos($sName, 'cvr') !== false || stripos($sName, 'cover') !== false) {
                $cvrSheetName = $sName;
                break;
            }
        }

        $sheetsToLoad = [$targetSheetName];
        if ($cvrSheetName) {
            $sheetsToLoad[] = $cvrSheetName;
        }

        $reader->setLoadSheetsOnly($sheetsToLoad);
        $spreadsheet = $reader->load($filePath);

        $sheet62 = $spreadsheet->getSheetByName($targetSheetName);

        $getVal = function($cellAddress, $targetSheet = null) use ($sheet62) {
            $ws = $targetSheet ?: $sheet62;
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

        // Baca periode dari sheet Cvr jika ada: bulan dari H18, tahun dari G18
        $cvr = $cvrSheetName ? $spreadsheet->getSheetByName($cvrSheetName) : null;
        $tahun = null;
        $bulan = null;

        if ($cvr) {
            $tahunRaw = $getVal('G18', $cvr);
            $bulanRaw = $getVal('H18', $cvr);
            if (is_numeric($tahunRaw)) $tahun = (int)$tahunRaw;
            if (is_numeric($bulanRaw)) $bulan = (int)$bulanRaw;
        }

        // Fallback jika Cvr tidak ada / kosong
        if (!$tahun || !$bulan) {
            $lastLph = \App\Models\LphUpload::orderBy('tanggal', 'desc')->first();
            if ($lastLph) {
                $date = \Carbon\Carbon::parse($lastLph->tanggal);
                $tahun = $date->year;
                $bulan = $date->month;
            } else {
                $tahun = (int) date('Y');
                $bulan = (int) date('n');
            }
        }

        // 1. Simpan MrpUpload
        MrpUpload::updateOrCreate(
            ['tahun' => $tahun, 'bulan' => $bulan],
            ['file_name' => $fileName]
        );
        $upload = MrpUpload::where('tahun', $tahun)->where('bulan', $bulan)->first();

        // 2. Baca Nilai untuk Dashboard & BiayaBulanan dari Sheet 6.2 baris 264 (TOTAL BIAYA LANGSUNG PKS)
        $valRealDashboard = $getVal('R264');
        $valAngDashboard = $getVal('S264');
        $realisasiDashboard = is_numeric($valRealDashboard) ? round((float)$valRealDashboard, 2) : null;
        $anggaranDashboard = is_numeric($valAngDashboard) ? round((float)$valAngDashboard, 2) : null;

        BiayaBulanan::updateOrCreate(
            ['tahun' => $tahun, 'bulan' => $bulan],
            ['realisasi' => $realisasiDashboard, 'anggaran' => $anggaranDashboard]
        );

        // Delete old LphRincian (dashboard rincian)
        LphRincian::where('upload_id', $upload->id)->where('kode_indikator', 'biaya')->delete();

        // Mapping baris Total Per Stasiun pada Sheet 6.2
        $stasiunMapping = [
            26  => 'STASIUN PENERIMAAN BUAH',
            43  => 'STASIUN REBUSAN',
            60  => 'STASIUN BANTINGAN',
            77  => 'STASIUN PRESSAN',
            94  => 'STASIUN KLARIFIKASI',
            111 => 'STASIUN PENGOLAHAN INTI SAWIT',
            128 => 'STASIUN BOILER',
            145 => 'STASIUN PENGOLAHAN AIR',
            162 => 'STASIUN KAMAR MESIN',
            179 => 'STASIUN TANKI TIMBUN / PENGIRIMAN CPO',
            196 => 'STASIUN PENGOLAHAN LIMBAH',
            213 => 'STASIUN PENGIRIMAN KERNEL',
            230 => 'STASIUN PENGOLAHAN JANJANG KOSONG',
            247 => 'STASIUN BENGKEL',
        ];

        $urutan = 1;
        foreach ($stasiunMapping as $r => $stasiunNama) {
            $vReal = $getVal('N' . $r);
            $vAng = $getVal('O' . $r);
            $vRealRp = $getVal('R' . $r);
            $vAngRp = $getVal('S' . $r);

            $vReal = is_numeric($vReal) ? round((float)$vReal, 2) : 0;
            $vAng = is_numeric($vAng) ? round((float)$vAng, 2) : 0;
            $vRealRp = is_numeric($vRealRp) ? round((float)$vRealRp, 2) : 0;
            $vAngRp = is_numeric($vAngRp) ? round((float)$vAngRp, 2) : 0;

            if ($vReal == 0 && $vAng == 0 && $vRealRp == 0 && $vAngRp == 0) {
                continue;
            }

            LphRincian::create([
                'upload_id' => $upload->id,
                'kode_indikator' => 'biaya',
                'kelompok' => 'Per Stasiun',
                'label' => $stasiunNama,
                'realisasi' => $vReal,
                'anggaran' => $vAng,
                'selisih' => ($vReal !== null && $vAng !== null) ? ($vReal - $vAng) : null,
                'tambahan' => $vRealRp,
                'urutan' => $urutan++
            ]);
        }

        $urutanJenis = 1;
        foreach (range(250, 263) as $r) {
            $lbl = trim((string)$getVal('C' . $r));
            if ($lbl && $lbl !== '-') {
                $vReal = $getVal('N' . $r);
                $vAng = $getVal('O' . $r);
                $vRealRp = $getVal('R' . $r);
                $vAngRp = $getVal('S' . $r);

                $vReal = is_numeric($vReal) ? round((float)$vReal, 2) : 0;
                $vAng = is_numeric($vAng) ? round((float)$vAng, 2) : 0;
                $vRealRp = is_numeric($vRealRp) ? round((float)$vRealRp, 2) : 0;
                $vAngRp = is_numeric($vAngRp) ? round((float)$vAngRp, 2) : 0;

                if ($vReal == 0 && $vAng == 0 && $vRealRp == 0 && $vAngRp == 0) {
                    continue;
                }

                LphRincian::create([
                    'upload_id' => $upload->id,
                    'kode_indikator' => 'biaya',
                    'kelompok' => 'Per Jenis Biaya',
                    'label' => $lbl,
                    'realisasi' => $vReal,
                    'anggaran' => $vAng,
                    'selisih' => ($vReal !== null && $vAng !== null) ? ($vReal - $vAng) : null,
                    'tambahan' => $vRealRp,
                    'urutan' => $urutanJenis++
                ]);
            }
        }

        // ==========================================
        // 3. Simpan ke tabel `laporan_biayas` (Sheet 6.2 - Khusus Biaya Langsung)
        // ==========================================
        LaporanBiaya::where('tahun', $tahun)->where('bulan', $bulan)->delete();

        // (a) Kartu: Row 264 (TOTAL BIAYA LANGSUNG PKS)
        $realRp = $getVal('R264');
        $angRp = $getVal('S264');
        $realN = $getVal('N264');
        $angO = $getVal('O264');

        $realRp = is_numeric($realRp) ? round((float)$realRp, 2) : null;
        $angRp = is_numeric($angRp) ? round((float)$angRp, 2) : null;
        $realN = is_numeric($realN) ? round((float)$realN, 2) : null;
        $angO = is_numeric($angO) ? round((float)$angO, 2) : null;

        $achRp = null;
        if ($realRp !== null && $realRp > 0 && $angRp !== null) {
            $achRp = round(($angRp / $realRp) * 100, 2);
        }
        $selisihRp = ($realRp !== null && $angRp !== null) ? round($realRp - $angRp, 2) : null;

        $achN = null;
        if ($realN !== null && $realN > 0 && $angO !== null) {
            $achN = round(($angO / $realN) * 100, 2);
        }
        $selisihN = ($realN !== null && $angO !== null) ? round($realN - $angO, 2) : null;

        // Card 1: Biaya Langsung per kg TBS
        LaporanBiaya::create([
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kategori' => 'kartu',
            'baris_excel' => 264,
            'nama' => 'Biaya Langsung PKS (Rp/kg TBS)',
            'realisasi' => $realN,
            'anggaran' => $angO,
            'rp_kg_real' => $realRp,
            'rp_kg_ang' => $angRp,
            'selisih' => $selisihRp,
            'achievement' => $achRp
        ]);

        // Card 2: Total Nilai Biaya Langsung (Rp'000)
        LaporanBiaya::create([
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kategori' => 'kartu',
            'baris_excel' => 265,
            'nama' => 'Total Nilai Biaya Langsung (Rp\'000)',
            'realisasi' => $realN,
            'anggaran' => $angO,
            'rp_kg_real' => $realN,
            'rp_kg_ang' => $angO,
            'selisih' => $selisihN,
            'achievement' => $achN
        ]);

        // Card 3: Efisiensi Biaya Langsung
        $savingPercent = ($angRp !== null && $angRp > 0 && $selisihRp !== null) 
            ? round((abs($selisihRp) / $angRp) * 100, 1) 
            : 0;
        LaporanBiaya::create([
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kategori' => 'kartu',
            'baris_excel' => 266,
            'nama' => 'Efisiensi Biaya Langsung',
            'realisasi' => abs($selisihN ?? 0),
            'anggaran' => $angO,
            'rp_kg_real' => $selisihRp,
            'rp_kg_ang' => $savingPercent,
            'selisih' => $selisihRp,
            'achievement' => $achRp
        ]);

        // Definisi lengkap 14 Stasiun pada Sheet 6.2 (header baris, total baris, kode & nama)
        $stasiunDefinitions = [
            ['code' => '501', 'name' => 'STASIUN PENERIMAAN BUAH', 'header' => 11, 'total' => 26],
            ['code' => '502', 'name' => 'STASIUN REBUSAN', 'header' => 28, 'total' => 43],
            ['code' => '503', 'name' => 'STASIUN BANTINGAN', 'header' => 45, 'total' => 60],
            ['code' => '504', 'name' => 'STASIUN PRESSAN', 'header' => 62, 'total' => 77],
            ['code' => '505', 'name' => 'STASIUN KLARIFIKASI', 'header' => 79, 'total' => 94],
            ['code' => '506', 'name' => 'STASIUN PENGOLAHAN INTI SAWIT', 'header' => 96, 'total' => 111],
            ['code' => '507', 'name' => 'STASIUN BOILER', 'header' => 113, 'total' => 128],
            ['code' => '508', 'name' => 'STASIUN PENGOLAHAN AIR', 'header' => 130, 'total' => 145],
            ['code' => '509', 'name' => 'STASIUN KAMAR MESIN', 'header' => 147, 'total' => 162],
            ['code' => '510', 'name' => 'STASIUN TANKI TIMBUN / PENGIRIMAN CPO', 'header' => 164, 'total' => 179],
            ['code' => '511', 'name' => 'STASIUN PENGOLAHAN LIMBAH', 'header' => 181, 'total' => 196],
            ['code' => '512', 'name' => 'STASIUN PENGIRIMAN KERNEL', 'header' => 198, 'total' => 213],
            ['code' => '513', 'name' => 'STASIUN PENGOLAHAN JANJANG KOSONG', 'header' => 215, 'total' => 230],
            ['code' => '514', 'name' => 'STASIUN BENGKEL', 'header' => 232, 'total' => 247],
        ];

        // (b) Simpan Tabel "Per Stasiun" & "Rincian Akun Per Stasiun" dari Sheet 6.2
        foreach ($stasiunDefinitions as $st) {
            $totalRow = $st['total'];
            $headerRow = $st['header'];

            $realN = $getVal('N' . $totalRow);
            $angO = $getVal('O' . $totalRow);
            $realRp = $getVal('R' . $totalRow);
            $angRp = $getVal('S' . $totalRow);

            $realN = is_numeric($realN) ? round((float)$realN, 2) : 0;
            $angO = is_numeric($angO) ? round((float)$angO, 2) : 0;
            $realRp = is_numeric($realRp) ? round((float)$realRp, 2) : 0;
            $angRp = is_numeric($angRp) ? round((float)$angRp, 2) : 0;

            if ($realN == 0 && $angO == 0 && $realRp == 0 && $angRp == 0) {
                continue;
            }

            $selisih = round($realRp - $angRp, 2);

            // Induk Stasiun
            LaporanBiaya::create([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'kategori' => 'stasiun',
                'baris_excel' => $totalRow,
                'parent_baris' => null,
                'kode_akun' => $st['code'],
                'nama' => $st['name'],
                'realisasi' => $realN,
                'anggaran' => $angO,
                'rp_kg_real' => $realRp,
                'rp_kg_ang' => $angRp,
                'selisih' => $selisih,
                'achievement' => null
            ]);

            // Anak Akun Rincian Per Stasiun (Sheet 6.2 rows between header and total)
            for ($i = $headerRow + 1; $i < $totalRow; $i++) {
                $kodeAkun = trim((string)$sheet62->getCell('B' . $i)->getValue());
                $namaAkun = trim((string)$sheet62->getCell('C' . $i)->getValue());
                if (!$namaAkun) continue;

                $itemN = $getVal('N' . $i);
                $itemO = $getVal('O' . $i);
                $itemRp = $getVal('R' . $i);
                $itemAngRp = $getVal('S' . $i);

                $itemN = is_numeric($itemN) ? round((float)$itemN, 2) : 0;
                $itemO = is_numeric($itemO) ? round((float)$itemO, 2) : 0;
                $itemRp = is_numeric($itemRp) ? round((float)$itemRp, 2) : 0;
                $itemAngRp = is_numeric($itemAngRp) ? round((float)$itemAngRp, 2) : 0;

                LaporanBiaya::create([
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'kategori' => 'stasiun_item',
                    'baris_excel' => $i,
                    'parent_baris' => $totalRow,
                    'kode_akun' => $kodeAkun,
                    'nama' => $namaAkun,
                    'realisasi' => $itemN,
                    'anggaran' => $itemO,
                    'rp_kg_real' => $itemRp,
                    'rp_kg_ang' => $itemAngRp,
                    'selisih' => round($itemRp - $itemAngRp, 2),
                    'achievement' => null
                ]);
            }
        }

        // (c) Tabel "Per Jenis Biaya" dari Sheet 6.2 (baris 250-263)
        foreach (range(250, 263) as $r) {
            $kodeAkun = trim((string)$sheet62->getCell('B' . $r)->getValue());
            $nama = trim((string)$sheet62->getCell('C' . $r)->getValue());
            if (!$nama) continue;

            $realN = $getVal('N' . $r);
            $angO = $getVal('O' . $r);
            $realRp = $getVal('R' . $r);
            $angRp = $getVal('S' . $r);

            $realN = is_numeric($realN) ? round((float)$realN, 2) : 0;
            $angO = is_numeric($angO) ? round((float)$angO, 2) : 0;
            $realRp = is_numeric($realRp) ? round((float)$realRp, 2) : 0;
            $angRp = is_numeric($angRp) ? round((float)$angRp, 2) : 0;

            if ($realN == 0 && $angO == 0 && $realRp == 0 && $angRp == 0) {
                continue;
            }

            $selisih = round($realRp - $angRp, 2);

            LaporanBiaya::create([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'kategori' => 'jenis_biaya',
                'baris_excel' => $r,
                'parent_baris' => null,
                'kode_akun' => $kodeAkun,
                'nama' => $nama,
                'realisasi' => $realN,
                'anggaran' => $angO,
                'rp_kg_real' => $realRp,
                'rp_kg_ang' => $angRp,
                'selisih' => $selisih,
                'achievement' => null
            ]);
        }

        $rincianCount = LaporanBiaya::where('tahun', $tahun)->where('bulan', $bulan)->count();

        return [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'rincian_count' => $rincianCount
        ];
    }
}
