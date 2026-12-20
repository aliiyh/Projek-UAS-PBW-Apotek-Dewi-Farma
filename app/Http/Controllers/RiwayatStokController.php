<?php

namespace App\Http\Controllers;

use App\Models\RiwayatStok;
use App\Models\PengaturanArsip;
use Illuminate\Http\Request;

class RiwayatStokController extends Controller
{
    // Membuat query dasar riwayat stok beserta filternya.
    private function queryRiwayat(Request $request)
    {
        $query = RiwayatStok::with(['produk', 'batch', 'user'])
            ->latest('tanggal');

        // Filter berdasarkan nama atau kode produk.
        if ($request->filled('q')) {
            $query->whereHas('produk', function ($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->q . '%')
                    ->orWhere('kode_produk', 'like', '%' . $request->q . '%');
            });
        }

        // Filter berdasarkan tanggal.
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter berdasarkan jenis transaksi.
        if ($request->filled('jenis')) {
            $jenis = [
                'masuk' => 'barang_masuk',
                'keluar' => 'penjualan',
                'rusak' => 'barang_rusak',
                'kedaluwarsa' => 'kedaluwarsa',
            ];

            if (isset($jenis[$request->jenis])) {
                $query->where('jenis_transaksi', $jenis[$request->jenis]);
            }
        }

        return $query;
    }

    // Mengambil periode arsip yang ditentukan Owner.
    private function getBatasTanggal()
    {
        $pengaturan = PengaturanArsip::first();
        $periode = $pengaturan->periode_bulan ?? 3;

        return [
            'periode' => $periode,
            'batasTanggal' => now()->subMonths($periode)->toDateString(),
        ];
    }

    // Menampilkan riwayat stok dalam periode aktif.
    public function index(Request $request)
    {
        $pengaturan = $this->getBatasTanggal();

        $riwayat = $this->queryRiwayat($request)
            ->whereDate('tanggal', '>=', $pengaturan['batasTanggal'])
            ->paginate(15)
            ->withQueryString();

        $periode = $pengaturan['periode'];

        return view('riwayat-stok.index', compact('riwayat', 'periode'));
    }

    // Menampilkan riwayat stok yang sudah masuk arsip.
    public function arsip(Request $request)
    {
        $pengaturan = $this->getBatasTanggal();

        $riwayat = $this->queryRiwayat($request)
            ->whereDate('tanggal', '<', $pengaturan['batasTanggal'])
            ->paginate(15)
            ->withQueryString();

        $periode = $pengaturan['periode'];

        return view('riwayat-stok.arsip', compact('riwayat', 'periode'));
    }
}