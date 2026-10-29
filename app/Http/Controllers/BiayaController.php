<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanBiaya;
use App\Models\MrpUpload;

class BiayaController extends Controller
{
    public function index(Request $request)
    {
        $bulanNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        // Daftar periode MRP yang pernah diupload dan memiliki data di laporan_biayas
        $availablePeriods = MrpUpload::whereExists(function($q) {
            $q->select(\Illuminate\Support\Facades\DB::raw(1))
              ->from('laporan_biayas')
              ->whereColumn('laporan_biayas.tahun', 'mrp_uploads.tahun')
              ->whereColumn('laporan_biayas.bulan', 'mrp_uploads.bulan');
        })->orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();

        $selectedTahun = $request->input('tahun');
        $selectedBulan = $request->input('bulan');

        if (!$selectedTahun || !$selectedBulan) {
            // Otomatis pilih periode dari data MRP terakhir yang ada datanya
            $latestWithData = LaporanBiaya::orderBy('updated_at', 'desc')->first();
            if ($latestWithData) {
                $selectedTahun = $latestWithData->tahun;
                $selectedBulan = $latestWithData->bulan;
            } elseif ($availablePeriods->isNotEmpty()) {
                $selectedTahun = $availablePeriods->first()->tahun;
                $selectedBulan = $availablePeriods->first()->bulan;
            } else {
                $selectedTahun = (int) date('Y');
                $selectedBulan = (int) date('n');
            }
        } else {
            $selectedTahun = (int) $selectedTahun;
            $selectedBulan = (int) $selectedBulan;
        }

        // 1. Kartu (Biaya Langsung, Biaya Tidak Langsung, Total Biaya)
        $kartuItems = LaporanBiaya::where('tahun', $selectedTahun)
            ->where('bulan', $selectedBulan)
            ->where('kategori', 'kartu')
            ->orderBy('baris_excel', 'asc')
            ->get();

        // 2. Tabel Per Stasiun & Rincian Akun (Sheet 6.2)
        $stasiunItems = LaporanBiaya::where('tahun', $selectedTahun)
            ->where('bulan', $selectedBulan)
            ->where('kategori', 'stasiun')
            ->orderBy('baris_excel', 'asc')
            ->get();

        $stasiunSubItems = LaporanBiaya::where('tahun', $selectedTahun)
            ->where('bulan', $selectedBulan)
            ->where('kategori', 'stasiun_item')
            ->orderBy('baris_excel', 'asc')
            ->get()
            ->groupBy('parent_baris');

        // 3. Tabel Per Jenis Biaya (baris 250-263)
        $jenisBiayaItems = LaporanBiaya::where('tahun', $selectedTahun)
            ->where('bulan', $selectedBulan)
            ->where('kategori', 'jenis_biaya')
            ->orderBy('baris_excel', 'asc')
            ->get();

        // Fallback jika periode yang dipilih ternyata kosong datanya, langsung ambil dari data yang tersedia
        if ($kartuItems->isEmpty() && $stasiunItems->isEmpty() && $jenisBiayaItems->isEmpty()) {
            $fallback = LaporanBiaya::orderBy('updated_at', 'desc')->first();
            if ($fallback) {
                $selectedTahun = $fallback->tahun;
                $selectedBulan = $fallback->bulan;
                $kartuItems = LaporanBiaya::where('tahun', $selectedTahun)->where('bulan', $selectedBulan)->where('kategori', 'kartu')->orderBy('baris_excel', 'asc')->get();
                $stasiunItems = LaporanBiaya::where('tahun', $selectedTahun)->where('bulan', $selectedBulan)->where('kategori', 'stasiun')->orderBy('baris_excel', 'asc')->get();
                $stasiunSubItems = LaporanBiaya::where('tahun', $selectedTahun)->where('bulan', $selectedBulan)->where('kategori', 'stasiun_item')->orderBy('baris_excel', 'asc')->get()->groupBy('parent_baris');
                $jenisBiayaItems = LaporanBiaya::where('tahun', $selectedTahun)->where('bulan', $selectedBulan)->where('kategori', 'jenis_biaya')->orderBy('baris_excel', 'asc')->get();
            }
        }

        return view('biaya.index', compact(
            'availablePeriods',
            'selectedTahun',
            'selectedBulan',
            'bulanNames',
            'kartuItems',
            'stasiunItems',
            'stasiunSubItems',
            'jenisBiayaItems'
        ));
    }
}
