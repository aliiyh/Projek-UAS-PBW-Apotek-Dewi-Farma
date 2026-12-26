<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangRusakController;
use App\Http\Controllers\BatchProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KedaluwarsaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RiwayatStokController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengaturanArsipController;
use App\Http\Controllers\PemasokController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Admin dan Owner dapat melihat, menambah, serta mengubah data produk.
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    // Saran kode produk dan pengecekan kode duplikat.
    Route::get('/produk/saran-kode', [ProdukController::class, 'suggestCode'])->name('produk.kode.saran');
    Route::get('/produk/cek-kode', [ProdukController::class, 'checkCode'])->name('produk.kode.cek');
    Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');
    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->middleware('role:owner')->name('produk.destroy');

    // Pengelolaan kategori: penghapusan hanya untuk Owner.
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->middleware('role:owner')->name('kategori.destroy');

    // Batch dan stok masuk.
    Route::get('/batch', [BatchProdukController::class, 'index'])->name('batch.index');
    Route::get('/stok-masuk/create', [BatchProdukController::class, 'create'])->name('batch.create');
    Route::post('/stok-masuk', [BatchProdukController::class, 'store'])->name('stok-masuk.store');
    Route::post('/batch/{batch}/koreksi-stok', [BatchProdukController::class, 'koreksiStok'])->name('batch.koreksi');

    Route::post('/pemasok', [PemasokController::class, 'store'])
    ->name('pemasok.store');

    // Barang rusak dan pemantauan kedaluwarsa.
    Route::get('/barang-rusak', [BarangRusakController::class, 'index'])->name('barang-rusak.index');
    Route::get('/barang-rusak/create', [BarangRusakController::class, 'create'])->name('barang-rusak.create');
    Route::post('/barang-rusak', [BarangRusakController::class, 'store'])->name('barang-rusak.store');
    Route::get('/kedaluwarsa', [KedaluwarsaController::class, 'index'])->name('kedaluwarsa.index');
    
    // Admin dan Owner boleh mencatat serta melihat transaksi operasional.
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

    // Menampilkan arsip transaksi penjualan.
    Route::get('/penjualan/arsip', [PenjualanController::class, 'arsip'])
        ->name('penjualan.arsip');

    // Menampilkan detail transaksi penjualan.
    Route::get('/penjualan/{penjualan}', [PenjualanController::class, 'show'])
        ->name('penjualan.show');
        // Menampilkan riwayat stok dalam periode aktif.
    Route::get('/riwayat-stok', [RiwayatStokController::class, 'index'])
    ->name('riwayat.index');

    // Menampilkan arsip riwayat stok.
    Route::get('/riwayat-stok/arsip', [RiwayatStokController::class, 'arsip'])
    ->name('riwayat.arsip');

    // Export laporan penjualan hanya untuk Owner.
    Route::get('/laporan/export', [LaporanController::class, 'export'])
    ->middleware('role:owner')
    ->name('laporan.export');

    // Informasi pendapatan dan laporan penjualan hanya dapat dibuka Owner.
    Route::get('/laporan', [LaporanController::class, 'index'])->middleware('role:owner')->name('laporan.index');


    // Pengaturan khusus Owner.
    Route::middleware('role:owner')->group(function () {

    // Pengaturan periode pengarsipan otomatis.
    Route::get('/pengaturan-arsip', [PengaturanArsipController::class, 'index'])
        ->name('pengaturan-arsip.index');

    Route::put('/pengaturan-arsip', [PengaturanArsipController::class, 'update'])
        ->name('pengaturan-arsip.update');

    // Manajemen akun pengguna.
    Route::resource('pengguna', UserController::class)->except(['show']);
});

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
