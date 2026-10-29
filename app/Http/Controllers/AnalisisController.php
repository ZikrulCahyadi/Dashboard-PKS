<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MetrikHistoris;
use App\Models\NilaiHistoris;

class AnalisisController extends Controller
{
    public function sebaran(Request $request)
    {
        $tahunUtama = $request->input('tahun', 2026); // Default 2026 per the data
        
        if ($request->wantsJson() || $request->has('json')) {
            $metriks = MetrikHistoris::where('kelompok', 'sebaran')->orderBy('urutan')->get();
            $data = [];
            
            // Get years
            $years = [$tahunUtama - 3, $tahunUtama - 2, $tahunUtama - 1, $tahunUtama];
            
            foreach ($metriks as $metrik) {
                $metrikData = [
                    'kode' => $metrik->kode,
                    'nama' => $metrik->nama,
                    'satuan' => $metrik->satuan,
                    'desimal' => $metrik->desimal,
                    'series' => []
                ];
                
                // Fetch real data for all 4 years
                foreach ($years as $year) {
                    $values = NilaiHistoris::where('metrik_id', $metrik->id)
                        ->where('tipe', 'real')
                        ->where('tahun', $year)
                        ->orderBy('bulan')
                        ->pluck('nilai', 'bulan')
                        ->toArray();
                        
                    $seriesData = [];
                    for ($i = 1; $i <= 12; $i++) {
                        $seriesData[] = isset($values[$i]) ? (float) $values[$i] : null;
                    }
                    
                    $metrikData['series']["real_{$year}"] = $seriesData;
                }
                
                // Fetch anggaran data for current year
                $anggaranValues = NilaiHistoris::where('metrik_id', $metrik->id)
                    ->where('tipe', 'anggaran')
                    ->where('tahun', $tahunUtama)
                    ->orderBy('bulan')
                    ->pluck('nilai', 'bulan')
                    ->toArray();
                    
                $anggaranSeries = [];
                for ($i = 1; $i <= 12; $i++) {
                    $anggaranSeries[] = isset($anggaranValues[$i]) ? (float) $anggaranValues[$i] : null;
                }
                $metrikData['series']["anggaran_{$tahunUtama}"] = $anggaranSeries;
                
                $data[] = $metrikData;
            }
            
            return response()->json($data);
        }
        
        return view('analisis.sebaran', compact('tahunUtama'));
    }

    public function rendemen(Request $request)
    {
        $tahunUtama = $request->input('tahun', 2026);
        
        if ($request->wantsJson() || $request->has('json')) {
            $kelompoks = ['rendemen', 'mutu_kematangan', 'mutu_kondisi', 'mutu_warna'];
            $metriks = MetrikHistoris::whereIn('kelompok', $kelompoks)->orderBy('urutan')->get();
            $data = [];
            
            foreach ($metriks as $metrik) {
                $values = NilaiHistoris::where('metrik_id', $metrik->id)
                    ->where('tahun', $tahunUtama)
                    ->orderBy('bulan')
                    ->get();
                    
                $realSeries = array_fill(0, 12, null);
                $anggaranSeries = array_fill(0, 12, null);
                
                foreach ($values as $val) {
                    if ($val->tipe === 'real') {
                        $realSeries[$val->bulan - 1] = (float) $val->nilai;
                    } else {
                        $anggaranSeries[$val->bulan - 1] = (float) $val->nilai;
                    }
                }
                
                $data[] = [
                    'kode' => $metrik->kode,
                    'nama' => $metrik->nama,
                    'satuan' => $metrik->satuan,
                    'kelompok' => $metrik->kelompok,
                    'desimal' => $metrik->desimal,
                    'real' => $realSeries,
                    'anggaran' => $anggaranSeries
                ];
            }
            
            return response()->json($data);
        }
        
        return view('analisis.rendemen', compact('tahunUtama'));
    }
}
