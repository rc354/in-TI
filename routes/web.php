<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PemeliharaanController;
use App\Http\Controllers\RiwayatLaporanController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\UserOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin dan User: melihat daftar aset
    Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');

    // Pemeliharaan: User boleh tambah, serta ubah/hapus laporan miliknya (dicek di controller)
    Route::resource('pemeliharaan', PemeliharaanController::class)
        ->except(['show'])
        ->parameters(['pemeliharaan' => 'pemeliharaan']);

    // Hanya Admin: CRUD penuh Lokasi dan Aset, tambah Kategori Aset, dan Riwayat Laporan
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('lokasi', LokasiController::class)
            ->except(['show'])
            ->parameters(['lokasi' => 'lokasi']);
        Route::resource('aset', AsetController::class)
            ->except(['index', 'show'])
            ->parameters(['aset' => 'aset']);
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::get('/riwayat-laporan', [RiwayatLaporanController::class, 'index'])->name('riwayat.index');
    });

    // Hanya User (staf lab): pembuatan dan pemasangan label aset
    Route::middleware(UserOnly::class)->prefix('label')->name('label.')->group(function () {
        Route::get('/', [LabelController::class, 'index'])->name('index');
        Route::get('/{aset}', [LabelController::class, 'show'])->name('show');
        Route::post('/{aset}/buat', [LabelController::class, 'store'])->name('store');
        Route::post('/{aset}/pasang', [LabelController::class, 'pasang'])->name('pasang');
    });
});
