<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LphReportController;
use App\Http\Controllers\RendemenController;
use App\Http\Controllers\SebaranController;
use App\Http\Controllers\MutuProduksiController;
use App\Http\Controllers\PenerimaanReportController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\BiayaController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebSettingController;



Route::middleware(['auth', 'verified'])->group(function () {
    // All roles can access Dashboard, Laporan LPH, Analisa Rendemen, Sebaran Bulanan, Mutu Produksi, Penerimaan TBS, Pengiriman, Biaya
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/detail/{kode}', [DashboardController::class, 'detail'])->name('dashboard.detail');

    Route::get('/lph', [LphReportController::class, 'index'])->name('lph.index');
    Route::get('/rendemen', [RendemenController::class, 'index'])->name('rendemen.index');
    Route::get('/sebaran', [SebaranController::class, 'index'])->name('sebaran.index');
    Route::get('/mutu', [MutuProduksiController::class, 'index'])->name('mutu.index');
    Route::get('/penerimaan', [PenerimaanReportController::class, 'index'])->name('penerimaan.index');
    Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('pengiriman.index');
    Route::get('/biaya', [BiayaController::class, 'index'])->name('biaya.index');
    
    // Upload Data & Pengguna (Admin Only, Viewer gets 403)
    Route::middleware('can:admin')->group(function () {
        Route::get('/upload', [UploadController::class, 'index'])->name('upload.index');
        Route::post('/upload/chunk', [UploadController::class, 'uploadChunk'])->name('upload.chunk');
        Route::post('/upload/lph', [UploadController::class, 'uploadLph'])->name('upload.lph');
        Route::delete('/upload/lph/{id}', [UploadController::class, 'destroyLph'])->name('upload.lph.destroy');
        Route::post('/upload/mrp', [UploadController::class, 'uploadMrp'])->name('upload.mrp');
        Route::delete('/upload/mrp/{id}', [UploadController::class, 'destroyMrp'])->name('upload.mrp.destroy');

        // Pengguna Routes
        Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna');
        Route::get('/pengguna/create', [UserController::class, 'create'])->name('pengguna.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
        Route::get('/pengguna/{id}/edit', [UserController::class, 'edit'])->name('pengguna.edit');
        Route::put('/pengguna/{id}', [UserController::class, 'update'])->name('pengguna.update');
        Route::post('/pengguna/{id}/reset-password', [UserController::class, 'resetPassword'])->name('pengguna.reset_password');
        Route::post('/pengguna/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('pengguna.toggle_status');
        Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])->name('pengguna.destroy');

        // Pengaturan Web & Logo
        Route::get('/pengaturan/web', [WebSettingController::class, 'index'])->name('pengaturan.web');
        Route::post('/pengaturan/web/app-name', [WebSettingController::class, 'updateAppName'])->name('pengaturan.web.app_name');
        Route::post('/pengaturan/web/logo', [WebSettingController::class, 'storeLogo'])->name('pengaturan.web.logo.store');
        Route::post('/pengaturan/web/logo/{logo}/set-active', [WebSettingController::class, 'setActiveLogo'])->name('pengaturan.web.logo.set_active');
        Route::delete('/pengaturan/web/logo/{logo}', [WebSettingController::class, 'destroyLogo'])->name('pengaturan.web.logo.destroy');
        Route::post('/pengaturan/web/logo/reset-default', [WebSettingController::class, 'resetDefault'])->name('pengaturan.web.logo.reset_default');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public Logo Display Routes
Route::get('/web-logo/active', [WebSettingController::class, 'showActiveLogo'])->name('web.logo.active');
Route::get('/web-logo/{logo}', [WebSettingController::class, 'showLogo'])->name('web.logo.show');

require __DIR__.'/auth.php';
