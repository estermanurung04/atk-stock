<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\PemantauanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\PermintaanPembelianController;
use App\Http\Controllers\BackupController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Barang (hanya admin)
    Route::prefix('barang')->name('barang.')->middleware('role:admin')->group(function () {
        Route::get('/', [BarangController::class, 'index'])->name('index');
        Route::get('/create', [BarangController::class, 'create'])->name('create');
        Route::post('/', [BarangController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [BarangController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BarangController::class, 'update'])->name('update');
        Route::delete('/{id}', [BarangController::class, 'destroy'])->name('destroy');
    });
    
    // Stok Masuk (hanya admin)
    Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk')->middleware('role:admin');
    Route::post('/stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store')->middleware('role:admin');
    
    // Stok Keluar (hanya admin)
    Route::get('/stok-keluar', [StokKeluarController::class, 'index'])->name('stok-keluar')->middleware('role:admin');
    Route::post('/stok-keluar', [StokKeluarController::class, 'store'])->name('stok-keluar.store')->middleware('role:admin');
    
    // Pemantauan (semua role)
    Route::get('/pemantauan', [PemantauanController::class, 'index'])->name('pemantauan');
    
    // Laporan (semua role)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetakPDF'])->name('laporan.cetak');
    
    // Riwayat (hanya admin)
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat')->middleware('role:admin');
    
    // Permintaan Pembelian
Route::prefix('permintaan')->name('permintaan.')->group(function () {
    Route::get('/', [PermintaanPembelianController::class, 'index'])->name('index');
    Route::get('/create', [PermintaanPembelianController::class, 'create'])->name('create')->middleware('role:admin');
    Route::post('/store', [PermintaanPembelianController::class, 'store'])->name('store')->middleware('role:admin');
    Route::get('/{id}', [PermintaanPembelianController::class, 'show'])->name('show');
    Route::post('/{id}/approve', [PermintaanPembelianController::class, 'approve'])->name('approve')->middleware('role:kepala');
    Route::post('/{id}/reject', [PermintaanPembelianController::class, 'reject'])->name('reject')->middleware('role:kepala');
    Route::get('/{id}/cetak', [PermintaanPembelianController::class, 'cetakPDF'])->name('cetak');
});
    
    // Backup Database (hanya admin)
    Route::get('/backup', [BackupController::class, 'index'])->name('backup')->middleware('role:admin');
    Route::post('/backup/export', [BackupController::class, 'export'])->name('backup.export')->middleware('role:admin');
});