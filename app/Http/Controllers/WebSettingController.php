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
        $activeLogo = WebLogo::where('is_active', true)->first();
        $logos = WebLogo::orderBy('created_at', 'desc')->get();

        return view('pengaturan.web', compact('appName', 'activeLogo', 'logos'));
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
            // Read-only filesystem in serverless environments (e.g. AWS Lambda / Vercel)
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

    public function setActiveLogo(WebLogo $logo)
    {
        WebLogo::query()->update(['is_active' => false]);
        $logo->update(['is_active' => true]);

        AppSetting::set('app_logo', $logo->file_path);

        return redirect()->route('pengaturan.web')->with('success', 'Logo "' . $logo->judul . '" berhasil dijadikan logo aktif.');
    }

    public function destroyLogo(WebLogo $logo)
    {
        if ($logo->is_default) {
            return redirect()->route('pengaturan.web')->with('error', 'Logo standar sistem tidak dapat dihapus.');
        }

        $wasActive = $logo->is_active;

        // Delete physical file if exists and starts with uploads/
        if (str_starts_with($logo->file_path, 'uploads/') && File::exists(public_path($logo->file_path))) {
            try {
                File::delete(public_path($logo->file_path));
            } catch (\Throwable $e) {
                // Ignore if filesystem is read-only
            }
        }

        $logo->delete();

        // If the deleted logo was active, fallback to default
        if ($wasActive) {
            $defaultLogo = WebLogo::where('is_default', true)->first();
            if (!$defaultLogo) {
                $defaultLogo = WebLogo::create([
                    'judul' => 'Logo Standar',
                    'file_path' => 'images/fr-logo.png',
                    'is_active' => true,
                    'is_default' => true,
                ]);
            } else {
                $defaultLogo->update(['is_active' => true]);
            }
            AppSetting::set('app_logo', 'images/fr-logo.png');
        }

        return redirect()->route('pengaturan.web')->with('success', 'Logo berhasil dihapus dan sistem kembali ke logo standar.');
    }

    public function resetDefault()
    {
        WebLogo::query()->update(['is_active' => false]);
        $defaultLogo = WebLogo::where('is_default', true)->first();

        if (!$defaultLogo) {
            $defaultLogo = WebLogo::create([
                'judul' => 'Logo Standar',
                'file_path' => 'images/fr-logo.png',
                'is_active' => true,
                'is_default' => true,
            ]);
        } else {
            $defaultLogo->update(['is_active' => true]);
        }
        AppSetting::set('app_logo', 'images/fr-logo.png');

        return redirect()->route('pengaturan.web')->with('success', 'Logo berhasil direset kembali ke logo standar sistem.');
    }

    public function showActiveLogo()
    {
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

    public function showLogo(WebLogo $logo)
    {
        if (!empty($logo->image_data)) {
            $binary = base64_decode($logo->image_data);
            $mime = $logo->mime_type ?: 'image/png';
            return response($binary, 200, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        if (file_exists(public_path($logo->file_path))) {
            return response()->file(public_path($logo->file_path), [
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
