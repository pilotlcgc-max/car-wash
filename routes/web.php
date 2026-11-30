<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pelanggan\ReservasiController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk']);
});
Route::post('/keluar', [AuthController::class, 'keluar'])->middleware('auth')->name('keluar');

// Pelanggan (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/reservasi/baru', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::get('/reservasi/slot', [ReservasiController::class, 'slot'])->name('reservasi.slot');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi/{reservasi}/batal', [ReservasiController::class, 'batal'])->name('reservasi.batal');
});

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/reservasi', [Admin\ReservasiController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/status', [Admin\ReservasiController::class, 'status'])->name('reservasi.status');
    Route::post('/reservasi/{reservasi}/bayar', [Admin\ReservasiController::class, 'bayar'])->name('reservasi.bayar');
    Route::post('/reservasi/{reservasi}/batal', [Admin\ReservasiController::class, 'batal'])->name('reservasi.batal');

    Route::resource('layanan', Admin\LayananController::class)->except('show');
    Route::get('/pelanggan', [Admin\PelangganController::class, 'index'])->name('pelanggan.index');

    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [Admin\LaporanController::class, 'cetak'])->name('laporan.cetak');
});
