<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ==========================================
// HALAMAN UTAMA DASHBOARD
// ==========================================

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');


// ==========================================
// ROUTE MENU PRODUK
// ==========================================

Route::get('/produk', function () {
    return 'Halaman Data Produk';
})->name('produk.index');


// ==========================================
// ROUTE MENU KATEGORI
// ==========================================

Route::get('/kategori', function () {
    return 'Halaman Kategori Produk';
})->name('kategori.index');


// ==========================================
// ROUTE MENU PENJUALAN
// ==========================================

Route::get('/penjualan', function () {
    return 'Halaman Penjualan';
})->name('penjualan.index');


// ==========================================
// ROUTE MENU BATCH PRODUK
// ==========================================

Route::get('/batch', function () {
    return 'Halaman Batch Produk';
})->name('batch.index');


// ==========================================
// ROUTE MENU RIWAYAT STOK
// ==========================================

Route::get('/riwayat-stok', function () {
    return 'Halaman Riwayat Stok';
})->name('riwayat.index');


// ==========================================
// ROUTE MENU LAPORAN
// ==========================================

Route::get('/laporan', function () {
    return 'Halaman Laporan';
})->name('laporan.index');


// ==========================================
// ROUTE LOGOUT
// ==========================================

Route::post('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');

})->name('logout');