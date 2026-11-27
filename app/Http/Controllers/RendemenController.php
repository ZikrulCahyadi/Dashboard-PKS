<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnalisaRendemenBulanan;
use App\Models\AnalisaRendemenHarian;
use App\Models\LphUpload;
use Carbon\Carbon;

class RendemenController extends Controller
{
    public function index(Request $request)
    {
        // Ambil daftar tanggal laporan dari LPH yang tersedia
        $availableDates = \Illuminate\Support\Facades\Cache::remember('rendemen_available_dates', 3600, function() {
            return LphUpload::orderBy('tanggal', 'desc')->pluck('tanggal')->toArray();
        });
        $selectedDate = $request->input('tanggal', $availableDates[0] ?? null);

        // Bulan aktif dari tanggal laporan yang dipilih
        $carbon = $selectedDate ? Carbon::parse($selectedDate) : null;
        $activeMonth = $carbon ? (int) $carbon->format('n') : 9;
        $daysInMonth = $carbon ? (int) $carbon->daysInMonth : 30;
        $activeDay = $carbon ? (int) $carbon->format('j') : 20;

        // 1. Data Bulanan (Rend_M)
        $dataBulanan = AnalisaRendemenBulanan::where('tanggal_laporan', $selectedDate)
            ->orderBy('baris_excel', 'asc')
            ->get();

        // 2. Data Harian (Rend_D)
        $dataHarian = AnalisaRendemenHarian::where('tanggal_laporan', $selectedDate)
            ->orderBy('baris_excel', 'asc')
            ->get();

        $bulanNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        return view('rendemen.index', compact(
            'availableDates',
            'selectedDate',
            'activeMonth',
            'activeDay',
            'daysInMonth',
            'dataBulanan',
            'dataHarian',
            'bulanNames'
        ));
    }
}
