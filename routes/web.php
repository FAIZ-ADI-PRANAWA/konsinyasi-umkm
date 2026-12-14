<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MitraTokoController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiTitipController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('mitra-toko', MitraTokoController::class)->except(['show']);

    Route::resource('produk', ProdukController::class)->except(['show']);
    Route::post('/produk/{produk}/tambah-stok', [ProdukController::class, 'tambahStok'])
        ->name('produk.tambah-stok');

    Route::resource('transaksi-titip', TransaksiTitipController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::get('/transaksi-titip/{transaksi_titip}/tagih', [TransaksiTitipController::class, 'formTagihan'])
        ->name('transaksi-titip.tagih');
    Route::post('/transaksi-titip/{transaksi_titip}/tagih', [TransaksiTitipController::class, 'prosesTagihan'])
        ->name('transaksi-titip.proses-tagihan');
    Route::get('/transaksi-titip/{transaksi_titip}/pdf', [TransaksiTitipController::class, 'cetakPdf'])
        ->name('transaksi-titip.pdf');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
});
