<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\WebLogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WebSettingController extends Controller
{
    public function index()
    {
        $appName = AppSetting::getAppName();

        return view('pengaturan.web', compact('appName'));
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
        $extension = $file->getClientOriginalExtension();
        $safeName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $filename = 'logo_' . time() . '_' . ($safeName ?: 'custom') . '.' . $extension;

        $targetDir = public_path('uploads/logos');
        File::ensureDirectoryExists($targetDir);
        $file->move($targetDir, $filename);

        $relativePath = 'uploads/logos/' . $filename;
        $fileSize = File::exists(public_path($relativePath)) ? File::size(public_path($relativePath)) : null;

        WebLogo::query()->update(['is_active' => false]);

        $judul = trim($request->judul ?: 'Logo ' . date('d/m/Y H:i'));

        $logo = WebLogo::create([
            'judul' => $judul,
            'file_path' => $relativePath,
            'is_active' => true,
            'is_default' => false,
            'file_size' => $fileSize,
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
            File::delete(public_path($logo->file_path));
        }

        $logo->delete();

        // If the deleted logo was active, fallback to default
        if ($wasActive) {
            $defaultLogo = WebLogo::where('is_default', true)->first();
            if ($defaultLogo) {
                $defaultLogo->update(['is_active' => true]);
                AppSetting::set('app_logo', $defaultLogo->file_path);
            } else {
                AppSetting::set('app_logo', 'images/fr-logo.png');
            }
        }

        return redirect()->route('pengaturan.web')->with('success', 'Logo berhasil dihapus.');
    }

    public function resetDefault()
    {
        WebLogo::query()->update(['is_active' => false]);
        $defaultLogo = WebLogo::where('is_default', true)->first();

        if ($defaultLogo) {
            $defaultLogo->update(['is_active' => true]);
            AppSetting::set('app_logo', $defaultLogo->file_path);
        } else {
            AppSetting::set('app_logo', 'images/fr-logo.png');
        }

        return redirect()->route('pengaturan.web')->with('success', 'Logo berhasil direset kembali ke logo standar sistem.');
    }
}

