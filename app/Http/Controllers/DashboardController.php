<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MillKpiService;
use Carbon\Carbon;
use App\Models\LphUpload;

class DashboardController extends Controller
{
    protected $kpiService;

    public function __construct(MillKpiService $kpiService)
    {
        $this->kpiService = $kpiService;
    }

    public function index(Request $request)
    {
        $allUploads = LphUpload::orderBy('tanggal', 'desc')->get();
        $lastUpload = $allUploads->first();
        $defaultDate = $lastUpload ? $lastUpload->tanggal : Carbon::now()->format('Y-m-d');
        
        $selectedDate = $request->input('tanggal', $defaultDate);
        
        $data = $this->kpiService->getDashboardData($selectedDate);

        return view('dashboard', compact('data', 'selectedDate', 'allUploads'));
    }

    public function detail(Request $request, $kode)
    {
        $lastUpload = LphUpload::orderBy('tanggal', 'desc')->first();
        $defaultDate = $lastUpload ? $lastUpload->tanggal : Carbon::now()->format('Y-m-d');
        $selectedDate = $request->input('tanggal', $defaultDate);
        
        $data = $this->kpiService->getDetailData($kode, $selectedDate);
        if (!$data) abort(404);

        if ($kode === 'tbs_proses') {
            $upload = LphUpload::where('tanggal', $selectedDate)->first();
            $asals = collect();
            if ($upload) {
                $asals = \App\Models\LphBaris::where('upload_id', $upload->id)
                    ->where('seksi', 'I')
                    ->where('tingkat', 'anak')
                    ->where('baris_excel', '>=', 11)
                    ->where('baris_excel', '<=', 43)
                    ->get()
                    ->map(function($b) {
                        $realTon = ($b->real_sd_bulan_ini !== null) ? round($b->real_sd_bulan_ini / 1000, 2) : 0;
                        $angTon = ($b->ang_sd_bulan_ini !== null) ? round($b->ang_sd_bulan_ini / 1000, 2) : 0;
                        $lbl = $b->label;
                        
                        // Kelompokkan kategori (Plasma, Afiliasi/Kebun Inti, Pihak Ketiga)
                        $kelompok = 'Pihak Ketiga';
                        if (stripos($lbl, 'KLS') !== false) {
                            $kelompok = 'Kebun Inti (KLS)';
                        } elseif (stripos($lbl, 'PLASMA') !== false) {
                            $kelompok = 'Plasma';
                        }
                        
                        return [
                            'label' => $lbl,
                            'kelompok' => $kelompok,
                            'realisasi' => $realTon,
                            'anggaran' => $angTon,
                        ];
                    })
                    ->filter(function($item) {
                        return $item['realisasi'] > 0 || $item['anggaran'] > 0;
                    })
                    ->values();
            }

            return view('dashboard_detail_tbs', compact('data', 'selectedDate', 'kode', 'asals'));
        }

        return view('dashboard_detail', compact('data', 'selectedDate', 'kode'));
    }
}
