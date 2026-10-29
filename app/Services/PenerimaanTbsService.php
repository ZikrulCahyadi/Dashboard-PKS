<?php

namespace App\Services;

use App\Models\PenerimaanTbsHarian;
use App\Models\PenerimaanTbsRekapAsal;
use App\Models\PenerimaanTbsRekapBulan;
use App\Models\LphUpload;
use Carbon\Carbon;

class PenerimaanTbsService
{
    /**
     * Mengambil seluruh data analisis penerimaan TBS untuk tanggal yang dipilih.
     * Semua logika perhitungan dan formatting dipusatkan di sini.
     */
    public function getData(?string $selectedDate = null): array
    {
        $availableDates = LphUpload::orderBy('tanggal', 'desc')->pluck('tanggal')->toArray();
        if (!$selectedDate) {
            $selectedDate = $availableDates[0] ?? null;
        }

        if (!$selectedDate) {
            return [
                'availableDates' => $availableDates,
                'selectedDate' => null,
                'periodTitle' => '-',
                'monthTitle' => '-',
                'rekapBulan' => null,
                'rekapAsals' => collect(),
                'suppliers' => [],
                'tabelHarian' => [],
                'summary' => [
                    'total_ton' => 0,
                    'total_kg' => 0,
                    'inti_ton' => 0,
                    'inti_pct' => 0,
                    'plasma_ton' => 0,
                    'plasma_pct' => 0,
                    'luar_ton' => 0,
                    'luar_pct' => 0,
                ],
                'chartBar' => [
                    'labels' => [],
                    'inti' => [],
                    'plasma' => [],
                    'luar' => [],
                ],
                'chartDonut' => [
                    'labels' => [],
                    'values' => [],
                    'colors' => [],
                ],
                'lphCheck' => [
                    'lph_kg' => null,
                    'lph_ton' => null,
                    'tbs_kg' => 0,
                    'tbs_ton' => 0,
                    'selisih_kg' => 0,
                    'is_cocok' => true,
                ],
            ];
        }

        $carbon = Carbon::parse($selectedDate);

        // 1. Rekap Bulan (Summary Bulanan & Cek Silang LPH)
        $rekapBulan = PenerimaanTbsRekapBulan::where('tanggal_laporan', $selectedDate)->first();

        // 2. Rekap Asal TBS (Baris 39 & 40)
        $rekapAsals = PenerimaanTbsRekapAsal::where('tanggal_laporan', $selectedDate)
            ->orderBy('urutan', 'asc')
            ->get();

        // 3. Data Harian (Baris 8-38)
        $harianRows = PenerimaanTbsHarian::where('tanggal_laporan', $selectedDate)
            ->orderBy('hari', 'asc')
            ->orderBy('urutan', 'asc')
            ->get();

        // Daftar supplier unik terurut
        $suppliers = $rekapAsals->map(function ($s) {
            return [
                'nama' => $s->supplier_nama,
                'kategori' => $s->kategori,
                'urutan' => $s->urutan,
            ];
        })->values()->toArray();

        // Rekonstruksi tabel per hari (1..31)
        $groupedHarian = $harianRows->groupBy('hari');
        $tabelHarian = [];
        $chartHariLabels = [];
        $chartStackedInti = [];
        $chartStackedPlasma = [];
        $chartStackedLuar = [];

        for ($d = 1; $d <= 31; $d++) {
            $items = $groupedHarian->get($d, collect());
            $hasData = $items->sum('berat_kg') > 0;

            $rowSuppliers = [];
            $totalHariKg = 0;
            $hariIntiKg = 0;
            $hariPlasmaKg = 0;
            $hariLuarKg = 0;

            foreach ($suppliers as $sup) {
                $item = $items->firstWhere('supplier_nama', $sup['nama']);
                $kg = $item ? (float)$item->berat_kg : 0;
                $rowSuppliers[$sup['nama']] = $kg;
                $totalHariKg += $kg;

                if ($sup['kategori'] === 'Inti') {
                    $hariIntiKg += $kg;
                } elseif ($sup['kategori'] === 'Plasma') {
                    $hariPlasmaKg += $kg;
                } else {
                    $hariLuarKg += $kg;
                }
            }

            // Simpan baris tabel jika hari memiliki data atau hari <= tanggal terpilih
            if ($hasData || $d <= (int)($carbon ? $carbon->format('j') : 0)) {
                $tabelHarian[] = [
                    'hari' => $d,
                    'has_data' => $hasData,
                    'suppliers' => $rowSuppliers, // dalam kg
                    'total_kg' => $totalHariKg,
                    'total_ton' => round($totalHariKg / 1000, 2),
                ];
            }

            // Data grafik stacked bar harian (tampil dalam ton)
            if ($hasData) {
                $chartHariLabels[] = 'Tgl ' . $d;
                $chartStackedInti[] = round($hariIntiKg / 1000, 2);
                $chartStackedPlasma[] = round($hariPlasmaKg / 1000, 2);
                $chartStackedLuar[] = round($hariLuarKg / 1000, 2);
            }
        }

        // 4. Data Donut Komposisi per Asal TBS (berdasarkan persen baris 40)
        $donutLabels = [];
        $donutValues = [];
        $donutColors = [
            '#12544F', '#1F7A6E', '#2A835F', '#4ADE80',
            '#F59E0B', '#FBBF24', '#3B82F6', '#6366F1'
        ];

        foreach ($rekapAsals as $idx => $ra) {
            $donutLabels[] = $ra->supplier_nama . ' (' . $ra->kategori . ')';
            $donutValues[] = round((float)$ra->persen, 2);
        }

        // 5. Kartu Ringkasan
        $totalDiterimaKg = $rekapBulan?->total_diterima_kg ?? 0;
        $totalDiterimaTon = round($totalDiterimaKg / 1000, 2);

        $intiKg = $rekapBulan?->total_inti_kg ?? 0;
        $intiTon = round($intiKg / 1000, 2);
        $intiPct = $rekapBulan?->persen_inti ?? 0;

        $plasmaKg = $rekapBulan?->total_plasma_kg ?? 0;
        $plasmaTon = round($plasmaKg / 1000, 2);
        $plasmaPct = $rekapBulan?->persen_plasma ?? 0;

        $luarKg = $rekapBulan?->total_luar_kg ?? 0;
        $luarTon = round($luarKg / 1000, 2);
        $luarPct = $rekapBulan?->persen_luar ?? 0;

        // 6. Data Lencana Cek Silang LPH
        $lphKg = $rekapBulan?->tbs_diterima_lph_kg;
        $selisihKg = $rekapBulan?->selisih_kg ?? 0;
        $isCocok = $rekapBulan?->status_cocok ?? true;

        return [
            'availableDates' => $availableDates,
            'selectedDate' => $selectedDate,
            'periodTitle' => $carbon ? $carbon->translatedFormat('d F Y') : '-',
            'monthTitle' => $carbon ? $carbon->translatedFormat('F Y') : '-',
            'rekapBulan' => $rekapBulan,
            'rekapAsals' => $rekapAsals,
            'suppliers' => $suppliers,
            'tabelHarian' => $tabelHarian,
            // Ringkasan kartu
            'summary' => [
                'total_ton' => $totalDiterimaTon,
                'total_kg' => $totalDiterimaKg,
                'inti_ton' => $intiTon,
                'inti_pct' => $intiPct,
                'plasma_ton' => $plasmaTon,
                'plasma_pct' => $plasmaPct,
                'luar_ton' => $luarTon,
                'luar_pct' => $luarPct,
            ],
            // Grafik
            'chartBar' => [
                'labels' => $chartHariLabels,
                'inti' => $chartStackedInti,
                'plasma' => $chartStackedPlasma,
                'luar' => $chartStackedLuar,
            ],
            'chartDonut' => [
                'labels' => $donutLabels,
                'values' => $donutValues,
                'colors' => array_slice($donutColors, 0, count($donutLabels)),
            ],
            // LPH Check
            'lphCheck' => [
                'lph_kg' => $lphKg,
                'lph_ton' => $lphKg !== null ? round($lphKg / 1000, 2) : null,
                'tbs_kg' => $totalDiterimaKg,
                'tbs_ton' => $totalDiterimaTon,
                'selisih_kg' => $selisihKg,
                'is_cocok' => $isCocok,
            ],
        ];
    }
}
