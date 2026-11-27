<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LphBaris;
use App\Models\LphUpload;
use Carbon\Carbon;

class LphReportController extends Controller
{
    public function index(Request $request)
    {
        $availableDates = \Illuminate\Support\Facades\Cache::remember('lph_available_dates', 3600, function() {
            return LphUpload::orderBy('tanggal', 'desc')->pluck('tanggal')->toArray();
        });
        $selectedDate = $request->input('tanggal', $availableDates[0] ?? null);

        // Ambil upload id untuk tanggal yang dipilih
        $upload = LphUpload::where('tanggal', $selectedDate)->first();

        $seksiList = [
            'I' => 'I. PENGOLAHAN TBS',
            'II' => 'II. PRODUKSI',
            'III' => 'III. PENGIRIMAN',
            'IV' => 'IV. UTILISASI PABRIK',
            'V' => 'V. PEMAKAIAN KALSIUM',
            'VI' => 'VI. LOSSES',
            'VII' => 'VII. PEMAKAIAN GENSET',
        ];

        $barisPerSeksi = [];
        if ($upload) {
            $allBaris = LphBaris::where('upload_id', $upload->id)
                ->orderBy('baris_excel', 'asc')
                ->get();

            foreach ($seksiList as $sKey => $sTitle) {
                $barisPerSeksi[$sKey] = $allBaris->where('seksi', $sKey);
            }
        }

        return view('lph.report', compact(
            'availableDates',
            'selectedDate',
            'seksiList',
            'barisPerSeksi',
            'upload'
        ));
    }
}
