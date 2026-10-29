<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Harian\ProsesHarianService;
use App\Services\Harian\StokService;
use App\Services\Harian\LabService;
use App\Services\Harian\PeriodeHarianService;

class LphController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        
        $proses = ProsesHarianService::getHarian($tanggal);
        if (!$proses) {
            return view('lph.index', ['error' => 'Data tidak tersedia pada atau sebelum tanggal peralihan.']);
        }
        
        $stok = StokService::getProduksi($tanggal, $proses['tbs_diolah']);
        $lab = LabService::getHarian($tanggal);
        $periode = PeriodeHarianService::hitungPeriode($tanggal);
        
        return view('lph.index', compact('tanggal', 'proses', 'stok', 'lab', 'periode'));
    }
}
