<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SebaranBulanan;

class SebaranController extends Controller
{
    public function index(Request $request)
    {
        $indikatorList = [
            'kapasitas' => 'Kapasitas Pabrik (TPH)',
            'cpo_produksi' => 'CPO Produksi (ton)',
            'kernel_produksi' => 'Kernel Produksi (ton)',
            'solar' => 'Pemakaian Solar (liter)',
            'kalsium' => 'Pemakaian Kalsium (kg)',
            'uf_commercial' => 'Utility Factor Commercial (%)',
            'tbs_olah' => 'TBS Olah (ton)',
            'ffa_cpo' => 'FFA CPO (%)',
            'ffa_kernel' => 'FFA Kernel (%)',
            'rasio_kalsium' => 'Rasio Pemakaian Kalsium (kg/ton TBS)',
        ];

        $selectedKey = $request->input('blok', 'kapasitas');
        if (!array_key_exists($selectedKey, $indikatorList)) {
            $selectedKey = 'kapasitas';
        }

        // Ambil data untuk 5 baris tahun (2023, 2024, 2025, 2026, 2026 Anggaran)
        $rows = SebaranBulanan::where('indikator_key', $selectedKey)
            ->orderBy('urutan', 'asc')
            ->get();

        $bulanNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $rawLabel = $indikatorList[$selectedKey] ?? '';
        preg_match('/\((.*?)\)/', $rawLabel, $matches);
        $satuan = $matches[1] ?? 'Nilai';

        return view('sebaran.index', compact(
            'indikatorList',
            'selectedKey',
            'rows',
            'bulanNames',
            'satuan'
        ));
    }
}
