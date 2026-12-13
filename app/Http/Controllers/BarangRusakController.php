<?php

namespace App\Http\Controllers;

use App\Models\BatchProduk;
use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangRusakController extends Controller
{
    public function index()
    {
        $barangRusak = RiwayatStok::with(['produk', 'batch', 'user'])->where('jenis_transaksi', 'barang_rusak')->latest('tanggal')->paginate(15);
        return view('barang-rusak.index', compact('barangRusak'));
    }

    public function create()
    {
        $produk = Produk::where('stok', '>', 0)->orderBy('nama_produk')->get();
        $batch = BatchProduk::with('produk')->where('stok_tersedia', '>', 0)->orderBy('tanggal_exp')->get();
        return view('barang-rusak.create', compact('produk', 'batch'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_produk' => ['required', 'exists:produk,id_produk'],
            'id_batch_produk' => ['required', 'exists:batch_produk,id_batch_produk'],
            'jumlah_keluar' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data) {
            $produk = Produk::where('id_produk', $data['id_produk'])->lockForUpdate()->firstOrFail();
            $batch = null;
            if (!empty($data['id_batch_produk'])) {
                $batch = BatchProduk::where('id_batch_produk', $data['id_batch_produk'])->lockForUpdate()->firstOrFail();
                if ((int) $batch->id_produk !== (int) $produk->id_produk) throw ValidationException::withMessages(['id_batch_produk' => 'Batch tidak sesuai dengan produk yang dipilih.']);
                if ((int) $data['jumlah_keluar'] > (int) $batch->stok_tersedia) throw ValidationException::withMessages(['jumlah_keluar' => 'Jumlah melebihi stok batch.']);
            }
            if ((int) $data['jumlah_keluar'] > (int) $produk->stok) throw ValidationException::withMessages(['jumlah_keluar' => 'Jumlah melebihi stok produk.']);
            $sebelum = (int) $produk->stok;
            $produk->decrement('stok', $data['jumlah_keluar']);
            if ($batch) $batch->decrement('stok_tersedia', $data['jumlah_keluar']);
            RiwayatStok::create([
                'id_produk' => $produk->id_produk,
                'id_batch_produk' => $batch?->id_batch_produk,
                'id_user' => auth()->id(), 'tanggal' => $data['tanggal'],
                'jenis_transaksi' => 'barang_rusak', 'jumlah_masuk' => 0,
                'jumlah_keluar' => $data['jumlah_keluar'], 'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sebelum - $data['jumlah_keluar'], 'keterangan' => $data['keterangan'],
            ]);
        });
        return redirect()->route('barang-rusak.index')->with('success', 'Barang rusak berhasil dicatat dan stok diperbarui.');
    }
}
