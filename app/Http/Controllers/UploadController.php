<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LphImportService;
use App\Services\MrpImportService;
use App\Models\LphUpload;
use App\Models\MrpUpload;
use Carbon\Carbon;
use Exception;

class UploadController extends Controller
{
    public function index()
    {
        $lphUploads = LphUpload::orderBy('tanggal', 'desc')->take(10)->get();
        $mrpUploads = MrpUpload::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->take(10)->get();

        return view('upload.index', compact('lphUploads', 'mrpUploads'));
    }

    public function uploadLph(Request $request, LphImportService $service)
    {
        $request->validate([
            'file_lph' => 'required|file|mimes:xlsx,xls'
        ]);

        try {
            $file = $request->file('file_lph');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/lph', $fileName);
            
            $absolutePath = \Illuminate\Support\Facades\Storage::path($path);
            $result = $service->import($absolutePath, $fileName);
            
            $msg = "Data LPH tanggal {$result['tanggal']} berhasil diimpor. Tersimpan {$result['rincian_count']} baris rincian dan {$result['tren_count']} data tren.";
            return back()->with('success', $msg);
        } catch (Exception $e) {
            return back()->with('error', "Gagal mengimpor LPH: " . $e->getMessage());
        }
    }

    public function uploadMrp(Request $request, MrpImportService $service)
    {
        $request->validate([
            'file_mrp' => 'required|file|mimes:xlsx,xls'
        ]);

        try {
            $file = $request->file('file_mrp');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/mrp', $fileName);
            
            $absolutePath = \Illuminate\Support\Facades\Storage::path($path);
            $result = $service->import($absolutePath, $fileName);
            
            $msg = "Data MRP bulan {$result['bulan']} tahun {$result['tahun']} berhasil diimpor. Tersimpan {$result['rincian_count']} baris rincian.";
            return back()->with('success', $msg);
        } catch (Exception $e) {
            return back()->with('error', "Gagal mengimpor MRP: " . $e->getMessage());
        }
    }

    public function destroyLph($id)
    {
        $upload = LphUpload::findOrFail($id);
        $tanggal = $upload->tanggal;

        \App\Models\LphRincian::where('upload_id', $upload->id)->delete();
        \App\Models\LphTren::where('tanggal', $tanggal)->delete();
        \App\Models\LphBaris::where('upload_id', $upload->id)->delete();
        \App\Models\MutuProduksi::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\PenerimaanTbsHarian::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\PenerimaanTbsRekapAsal::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\PenerimaanTbsRekapBulan::where('tanggal_laporan', $tanggal)->delete();

        if ($upload->file_name) {
            \Illuminate\Support\Facades\Storage::delete('uploads/lph/' . $upload->file_name);
        }

        $upload->delete();

        return back()->with('success', "Data upload LPH tanggal $tanggal berhasil dihapus.");
    }

    public function destroyMrp($id)
    {
        $upload = MrpUpload::findOrFail($id);
        $periode = "{$upload->bulan}/{$upload->tahun}";

        \App\Models\LaporanBiaya::where('tahun', $upload->tahun)->where('bulan', $upload->bulan)->delete();

        if ($upload->file_name) {
            \Illuminate\Support\Facades\Storage::delete('uploads/mrp/' . $upload->file_name);
        }

        $upload->delete();

        return back()->with('success', "Data upload MRP periode $periode berhasil dihapus.");
    }
}
