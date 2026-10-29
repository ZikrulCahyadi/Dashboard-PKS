<?php

namespace App\Services;

use App\Models\MutuProduksi;
use App\Models\LphUpload;
use Carbon\Carbon;

class MutuProduksiService
{
    /**
     * Mengambil seluruh data analisis mutu produksi untuk tanggal yang dipilih.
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
                'summaryRecord' => null,
                'summaryCards' => [],
                'dailyRecords' => collect(),
                'chartData' => ['cpo' => [], 'kernel' => []],
            ];
        }

        $carbon = Carbon::parse($selectedDate);
        $daysInMonth = (int)$carbon->daysInMonth;

        // Ambil data dari tabel mutu_produksis
        $records = MutuProduksi::where('tanggal_laporan', $selectedDate)
            ->orderBy('hari', 'asc')
            ->get();

        $dailyRecords = $records->where('is_summary', false)->values();
        $summaryRecord = $records->firstWhere('is_summary', true);

        // 1. Data 7 Kartu Ringkasan (dari baris 40)
        $summaryCards = [
            'cpo_ffa' => [
                'nama' => 'FFA CPO',
                'komoditas' => 'CPO',
                'nilai' => $summaryRecord?->cpo_ffa,
                'standar' => $summaryRecord?->standar_cpo_ffa,
                'satuan' => '%',
                'operator' => '≤',
            ],
            'cpo_moisture' => [
                'nama' => 'Moisture CPO',
                'komoditas' => 'CPO',
                'nilai' => $summaryRecord?->cpo_moisture,
                'standar' => $summaryRecord?->standar_cpo_moisture,
                'satuan' => '%',
                'operator' => '≤',
            ],
            'cpo_dirt' => [
                'nama' => 'Dirt CPO',
                'komoditas' => 'CPO',
                'nilai' => $summaryRecord?->cpo_dirt,
                'standar' => $summaryRecord?->standar_cpo_dirt,
                'satuan' => '%',
                'operator' => '≤',
            ],
            'kernel_ffa' => [
                'nama' => 'FFA Kernel',
                'komoditas' => 'Kernel',
                'nilai' => $summaryRecord?->kernel_ffa,
                'standar' => $summaryRecord?->standar_kernel_ffa,
                'satuan' => '%',
                'operator' => '≤',
            ],
            'kernel_moisture' => [
                'nama' => 'Moisture Kernel',
                'komoditas' => 'Kernel',
                'nilai' => $summaryRecord?->kernel_moisture,
                'standar' => $summaryRecord?->standar_kernel_moisture,
                'satuan' => '%',
                'operator' => '≤',
            ],
            'kernel_dirt' => [
                'nama' => 'Dirt Kernel',
                'komoditas' => 'Kernel',
                'nilai' => $summaryRecord?->kernel_dirt,
                'standar' => $summaryRecord?->standar_kernel_dirt,
                'satuan' => '%',
                'operator' => '≤',
            ],
            'kernel_broken' => [
                'nama' => 'Broken Kernel',
                'komoditas' => 'Kernel',
                'nilai' => $summaryRecord?->kernel_broken,
                'standar' => $summaryRecord?->standar_kernel_broken,
                'satuan' => '%',
                'operator' => '≤',
            ],
        ];

        foreach ($summaryCards as $k => &$c) {
            $val = $c['nilai'];
            $std = $c['standar'];
            $c['nilai_formatted'] = $val !== null ? number_format($val, 2, ',', '.') : '-';
            $c['standar_formatted'] = $std !== null ? number_format($std, 2, ',', '.') : '-';
            // Status pencapaian: parameter mutu makin kecil makin bagus (≤ standar)
            if ($val !== null && $std !== null) {
                $c['is_good'] = ($val <= $std);
            } else {
                $c['is_good'] = null;
            }
        }
        unset($c);

        // 2. Data Grafik Garis Harian
        // Sumbu X: hari proses yang ada datanya
        $chartDays = [];
        $chartLabels = [];
        foreach ($dailyRecords as $d) {
            $chartDays[] = $d->hari;
            $chartLabels[] = 'Tgl ' . $d->hari;
        }

        $cpoParameters = [
            'ffa' => [
                'label' => 'FFA CPO (%)',
                'field' => 'cpo_ffa',
                'standar' => (float)($summaryRecord?->standar_cpo_ffa ?? 3.50)
            ],
            'moisture' => [
                'label' => 'Moisture CPO (%)',
                'field' => 'cpo_moisture',
                'standar' => (float)($summaryRecord?->standar_cpo_moisture ?? 0.35)
            ],
            'dirt' => [
                'label' => 'Dirt CPO (%)',
                'field' => 'cpo_dirt',
                'standar' => (float)($summaryRecord?->standar_cpo_dirt ?? 0.05)
            ],
        ];

        $kernelParameters = [
            'ffa' => [
                'label' => 'FFA Kernel (%)',
                'field' => 'kernel_ffa',
                'standar' => (float)($summaryRecord?->standar_kernel_ffa ?? 1.00)
            ],
            'moisture' => [
                'label' => 'Moisture Kernel (%)',
                'field' => 'kernel_moisture',
                'standar' => (float)($summaryRecord?->standar_kernel_moisture ?? 6.50)
            ],
            'dirt' => [
                'label' => 'Dirt Kernel (%)',
                'field' => 'kernel_dirt',
                'standar' => (float)($summaryRecord?->standar_kernel_dirt ?? 6.50)
            ],
            'broken' => [
                'label' => 'Broken Kernel (%)',
                'field' => 'kernel_broken',
                'standar' => (float)($summaryRecord?->standar_kernel_broken ?? 15.00)
            ],
        ];

        $chartData = [
            'labels' => $chartLabels,
            'cpo' => [],
            'kernel' => [],
        ];

        foreach ($cpoParameters as $key => $meta) {
            $values = [];
            foreach ($dailyRecords as $d) {
                $v = $d->{$meta['field']};
                $values[] = $v !== null ? round((float)$v, 3) : null;
            }
            $chartData['cpo'][$key] = [
                'label' => $meta['label'],
                'values' => $values,
                'standar' => $meta['standar'],
            ];
        }

        foreach ($kernelParameters as $key => $meta) {
            $values = [];
            foreach ($dailyRecords as $d) {
                $v = $d->{$meta['field']};
                $values[] = $v !== null ? round((float)$v, 3) : null;
            }
            $chartData['kernel'][$key] = [
                'label' => $meta['label'],
                'values' => $values,
                'standar' => $meta['standar'],
            ];
        }

        return [
            'availableDates' => $availableDates,
            'selectedDate' => $selectedDate,
            'periodTitle' => $carbon ? $carbon->translatedFormat('d F Y') : '-',
            'monthTitle' => $carbon ? $carbon->translatedFormat('F Y') : '-',
            'summaryRecord' => $summaryRecord,
            'summaryCards' => $summaryCards,
            'dailyRecords' => $dailyRecords,
            'chartData' => $chartData,
        ];
    }
}
