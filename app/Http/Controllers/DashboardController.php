<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\BatchProduk;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = now()->startOfDay();
        $batasKedaluwarsa = $hariIni->copy()->addMonth();

        $isOwner = strtolower(trim((string) auth()->user()->role)) === 'owner';

        $totalPenjualan = null;

        if ($isOwner) {
            $totalPenjualan = Penjualan::whereDate(
                'tanggal_transaksi',
                $hariIni->toDateString()
            )->sum('total_pembayaran');
        }

        $jumlahTransaksi = Penjualan::whereDate(
            'tanggal_transaksi',
            $hariIni->toDateString()
        )->count();

        $stokMenipis = Produk::with('kategori')
            ->where('stok', '<', 10)
            ->orderBy('stok', 'asc')
            ->get();

        $hampirKedaluwarsa = BatchProduk::with('produk')
            ->whereNotNull('tanggal_exp')
            ->where('stok_tersedia', '>', 0)
            ->whereDate('tanggal_exp', '>=', $hariIni)
            ->whereDate('tanggal_exp', '<=', $batasKedaluwarsa)
            ->orderBy('tanggal_exp', 'asc')
            ->get();

        return view('dashboard', compact(
            'isOwner',
            'totalPenjualan',
            'jumlahTransaksi',
            'stokMenipis',
            'hampirKedaluwarsa'
        ));
    }
}
