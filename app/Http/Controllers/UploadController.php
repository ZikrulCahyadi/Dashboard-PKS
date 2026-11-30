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
            $customSheet = $request->input('sheet_mrp');
            $result = $service->import($absolutePath, $fileName, $customSheet);
            
            $msg = "Data LPH tanggal {$result['tanggal']} berhasil diimpor. Tersimpan {$result['rincian_count']} baris rincian dan {$result['tren_count']} data tren.";
            \Illuminate\Support\Facades\Cache::flush();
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
            $customSheet = $request->input('sheet_mrp');
            $result = $service->import($absolutePath, $fileName, $customSheet);
            
            $msg = "Data MRP bulan {$result['bulan']} tahun {$result['tahun']} berhasil diimpor. Tersimpan {$result['rincian_count']} baris rincian.";
            \Illuminate\Support\Facades\Cache::flush();
            return back()->with('success', $msg);
        } catch (Exception $e) {
            return back()->with('error', "Gagal mengimpor MRP: " . $e->getMessage());
        }
    }

    public function destroyLph($id)
    {
        $upload = LphUpload::findOrFail($id);
        $tanggal = $upload->tanggal;

        \App\Models\LphIndikator::where('tanggal', $tanggal)->delete();
        \App\Models\LphRincian::where('upload_id', $upload->id)->delete();
        \App\Models\LphTren::where('tanggal', $tanggal)->delete();
        \App\Models\LphBaris::where('upload_id', $upload->id)->delete();
        \App\Models\Pengiriman::where('upload_id', $upload->id)->delete();
        \App\Models\MutuProduksi::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\PenerimaanTbsHarian::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\PenerimaanTbsRekapAsal::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\PenerimaanTbsRekapBulan::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\AnalisaRendemenBulanan::where('tanggal_laporan', $tanggal)->delete();
        \App\Models\AnalisaRendemenHarian::where('tanggal_laporan', $tanggal)->delete();

        if ($upload->file_name) {
            \Illuminate\Support\Facades\Storage::delete('uploads/lph/' . $upload->file_name);
        }

        $upload->delete();

        // Jika semua file LPH telah dihapus, bersihkan data turunan global
        if (LphUpload::count() === 0) {
            \App\Models\SebaranBulanan::truncate();
            \App\Models\LphIndikator::truncate();
            \App\Models\LphTren::truncate();
            \App\Models\AnalisaRendemenBulanan::truncate();
            \App\Models\AnalisaRendemenHarian::truncate();
        }

        \Illuminate\Support\Facades\Cache::flush();
        return back()->with('success', "Data upload LPH tanggal $tanggal berhasil dihapus.");
    }

    public function destroyMrp($id)
    {
        $upload = MrpUpload::findOrFail($id);
        $periode = "{$upload->bulan}/{$upload->tahun}";

        \App\Models\LaporanBiaya::where('tahun', $upload->tahun)->where('bulan', $upload->bulan)->delete();
        \App\Models\BiayaBulanan::where('tahun', $upload->tahun)->where('bulan', $upload->bulan)->delete();

        if ($upload->file_name) {
            \Illuminate\Support\Facades\Storage::delete('uploads/mrp/' . $upload->file_name);
        }

        $upload->delete();

        // Jika semua file MRP telah dihapus, bersihkan total tabel biaya
        if (MrpUpload::count() === 0) {
            \App\Models\BiayaBulanan::truncate();
            \App\Models\LaporanBiaya::truncate();
        }

        \Illuminate\Support\Facades\Cache::flush();
        return back()->with('success', "Data upload MRP periode $periode berhasil dihapus.");
    }

    public function uploadChunk(Request $request, LphImportService $lphService, MrpImportService $mrpService)
    {
        $request->validate([
            'chunk' => 'required|file',
            'file_name' => 'required|string',
            'file_id' => 'required|string',
            'chunk_index' => 'required|integer',
            'total_chunks' => 'required|integer',
            'type' => 'required|in:lph,mrp',
        ]);

        $fileId = preg_replace('/[^a-zA-Z0-9_-]/', '', $request->input('file_id'));
        $chunkIndex = (int) $request->input('chunk_index');
        $totalChunks = (int) $request->input('total_chunks');
        $type = $request->input('type');
        $originalFileName = $request->input('file_name');

        $chunkDir = storage_path("app/chunks/{$fileId}");
        if (!is_dir($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $chunkFile = $request->file('chunk');
        $chunkFile->move($chunkDir, "part_{$chunkIndex}");

        $allChunksUploaded = true;
        for ($i = 0; $i < $totalChunks; $i++) {
            if (!file_exists("{$chunkDir}/part_{$i}")) {
                $allChunksUploaded = false;
                break;
            }
        }

        if (!$allChunksUploaded) {
            return response()->json([
                'status' => 'chunk_uploaded',
                'chunk_index' => $chunkIndex,
                'progress' => round((($chunkIndex + 1) / $totalChunks) * 100),
            ]);
        }

        $targetDir = storage_path("app/uploads/{$type}");
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $finalFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $originalFileName);
        $finalFilePath = "{$targetDir}/{$finalFileName}";

        $out = fopen($finalFilePath, 'wb');
        for ($i = 0; $i < $totalChunks; $i++) {
            $in = fopen("{$chunkDir}/part_{$i}", 'rb');
            while (!feof($in)) {
                fwrite($out, fread($in, 8192));
            }
            fclose($in);
            @unlink("{$chunkDir}/part_{$i}");
        }
        fclose($out);
        @rmdir($chunkDir);

        try {
            if ($type === 'lph') {
                $result = $lphService->import($finalFilePath, $finalFileName);
                $msg = "Data LPH tanggal {$result['tanggal']} berhasil diimpor. Tersimpan {$result['rincian_count']} baris rincian dan {$result['tren_count']} data tren.";
            } else {
                $customSheet = $request->input('sheet_mrp');
                $result = $mrpService->import($finalFilePath, $finalFileName, $customSheet);
                $msg = "Data MRP bulan {$result['bulan']} tahun {$result['tahun']} berhasil diimpor. Tersimpan {$result['rincian_count']} baris rincian.";
            }

            \Illuminate\Support\Facades\Cache::flush();
            session()->flash('success', $msg);

            return response()->json([
                'status' => 'completed',
                'message' => $msg,
            ]);
        } catch (\Exception $e) {
            @unlink($finalFilePath);
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengimpor file: ' . $e->getMessage(),
            ], 422);
        }
    }
}
