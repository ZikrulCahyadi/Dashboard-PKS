<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\WebLogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;

class WebSettingController extends Controller
{
    public function index()
    {
        self::ensureColumnsExist();
        $appName = AppSetting::getAppName();
        $isLogoBlank = AppSetting::get('app_logo') === 'blank';

        return view('pengaturan.web', compact('appName', 'isLogoBlank'));
    }

    public function updateAppName(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:100',
        ], [
            'app_name.required' => 'Nama aplikasi tidak boleh kosong.',
            'app_name.max' => 'Nama aplikasi maksimal 100 karakter.',
        ]);

        AppSetting::set('app_name', trim($request->app_name));

        return redirect()->route('pengaturan.web')->with('success', 'Nama aplikasi berhasil diperbarui.');
    }

    public function storeLogo(Request $request)
    {
        $request->validate([
            'logo_file' => 'required|file|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'judul' => 'nullable|string|max:100',
        ], [
            'logo_file.required' => 'File logo wajib dipilih.',
            'logo_file.mimes' => 'Format file logo harus berupa PNG, JPG, JPEG, WEBP, atau SVG.',
            'logo_file.max' => 'Ukuran file logo maksimal 2 MB.',
        ]);

        $file = $request->file('logo_file');
        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $mimeType = $file->getClientMimeType() ?: 'image/' . ($extension === 'svg' ? 'svg+xml' : $extension);
        $safeName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $filename = 'logo_' . time() . '_' . ($safeName ?: 'custom') . '.' . $extension;
        $relativePath = 'uploads/logos/' . $filename;
        $fileSize = $file->getSize();

        // Encode image for persistent database storage (works seamlessly on read-only serverless runtimes)
        $fileContents = file_get_contents($file->getRealPath());
        $base64Data = base64_encode($fileContents);

        // Best effort: write to local disk if public folder is writable
        try {
            $targetDir = public_path('uploads/logos');
            if (!File::isDirectory($targetDir)) {
                @File::makeDirectory($targetDir, 0755, true, true);
            }
            @copy($file->getRealPath(), $targetDir . DIRECTORY_SEPARATOR . $filename);
        } catch (\Throwable $e) {
            // Read-only filesystem in serverless environments
        }

        self::ensureColumnsExist();

        WebLogo::query()->update(['is_active' => false]);

        $judul = trim($request->judul ?: 'Logo ' . date('d/m/Y H:i'));

        $logo = WebLogo::create([
            'judul' => $judul,
            'file_path' => $relativePath,
            'is_active' => true,
            'is_default' => false,
            'file_size' => $fileSize,
            'image_data' => $base64Data,
            'mime_type' => $mimeType,
        ]);

        AppSetting::set('app_logo', $relativePath);

        return redirect()->route('pengaturan.web')->with('success', 'Logo baru berhasil disimpan dan diterapkan.');
    }

    public function removeLogo()
    {
        WebLogo::query()->update(['is_active' => false]);
        AppSetting::set('app_logo', 'blank');

        return redirect()->route('pengaturan.web')->with('success', 'Logo berhasil dihapus dan diubah menjadi kotak putih polos.');
    }

    public function showActiveLogo()
    {
        $currentSetting = AppSetting::get('app_logo');
        if ($currentSetting === 'blank' || $currentSetting === 'none' || empty($currentSetting)) {
            $whiteSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="48" viewBox="0 0 64 48"><rect width="100%" height="100%" fill="white"/></svg>';
            return response($whiteSvg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'no-cache',
            ]);
        }

        $activeLogo = WebLogo::where('is_active', true)->first();

        if ($activeLogo && !empty($activeLogo->image_data)) {
            $binary = base64_decode($activeLogo->image_data);
            $mime = $activeLogo->mime_type ?: 'image/png';
            return response($binary, 200, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        if ($activeLogo && file_exists(public_path($activeLogo->file_path))) {
            return response()->file(public_path($activeLogo->file_path), [
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        return redirect('/images/fr-logo.png');
    }

    public static function ensureColumnsExist(): void
    {
        try {
            if (Schema::hasTable('web_logos')) {
                if (!Schema::hasColumn('web_logos', 'image_data')) {
                    Schema::table('web_logos', function (Blueprint $table) {
                        $table->longText('image_data')->nullable();
                    });
                }
                if (!Schema::hasColumn('web_logos', 'mime_type')) {
                    Schema::table('web_logos', function (Blueprint $table) {
                        $table->string('mime_type', 100)->nullable();
                    });
                }
            }
        } catch (\Throwable $e) {
            Log::warning('ensureColumnsExist error: ' . $e->getMessage());
        }
    }
}
