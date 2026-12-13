<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', today()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', today()->toDateString());
        $query = Penjualan::with('user')->whereDate('tanggal_transaksi', '>=', $dari)->whereDate('tanggal_transaksi', '<=', $sampai)->latest('tanggal_transaksi');
        $totalPendapatan = (clone $query)->sum('total_pembayaran');
        $jumlahTransaksi = (clone $query)->count();
        $rataRataTransaksi = $jumlahTransaksi ? $totalPendapatan / $jumlahTransaksi : 0;
        $laporan = $query->paginate(15)->withQueryString();
        return view('laporan.index', compact('dari', 'sampai', 'totalPendapatan', 'jumlahTransaksi', 'rataRataTransaksi', 'laporan'));
    }
}
