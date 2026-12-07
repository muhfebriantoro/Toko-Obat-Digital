<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('kategori.index'));

// Form tambah/ubah memakai modal, jadi halaman create/edit/show tidak diperlukan
Route::resource('kategori', KategoriController::class)
    ->only(['index', 'store', 'update', 'destroy']);

// Report PDF transaksi (didaftarkan di atas resource agar tidak tertukar dengan /transaksi/{transaksi})
Route::get('transaksi/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');

Route::resource('transaksi', TransaksiController::class)
    ->only(['index', 'store', 'update', 'destroy']);
