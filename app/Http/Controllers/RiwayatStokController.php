<?php

namespace App\Http\Controllers;

use App\Models\RiwayatStok;
use Illuminate\Http\Request;

class RiwayatStokController extends Controller
{
    public function index(Request $request)
    {
        $query = RiwayatStok::with(['produk', 'batch', 'user'])->latest('tanggal');
        if ($request->filled('q')) $query->whereHas('produk', fn ($q) => $q->where('nama_produk', 'like', '%'.$request->q.'%')->orWhere('kode_produk', 'like', '%'.$request->q.'%'));
        if ($request->filled('tanggal')) $query->whereDate('tanggal', $request->tanggal);
        if ($request->filled('jenis')) {
            $jenis = ['masuk' => 'barang_masuk', 'keluar' => 'penjualan', 'rusak' => 'barang_rusak', 'kedaluwarsa' => 'kedaluwarsa'];
            if (isset($jenis[$request->jenis])) $query->where('jenis_transaksi', $jenis[$request->jenis]);
        }
        $riwayat = $query->paginate(15)->withQueryString();
        return view('riwayat-stok.index', compact('riwayat'));
    }
}
