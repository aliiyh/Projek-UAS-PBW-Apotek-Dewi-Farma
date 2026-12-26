<?php

namespace App\Http\Controllers;

use App\Models\BatchProduk;
use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Pemasok;

class BatchProdukController extends Controller
{
    public function index(Request $request)
    {
       $query = BatchProduk::with(['produk', 'pemasok'])
        ->orderByRaw('tanggal_exp IS NULL, tanggal_exp ASC')
        ->orderByDesc('tanggal_masuk');
        if ($request->filled('q')) $query->whereHas('produk', fn ($q) => $q->where('nama_produk', 'like', '%'.$request->q.'%')->orWhere('kode_produk', 'like', '%'.$request->q.'%'));
       if ($request->status === 'habis') {
    $query->where('stok_tersedia', 0);
        } elseif ($request->status === 'semua') {
        } else {
            $query->where('stok_tersedia', '>', 0);
        }
        $batch = $query->paginate(12)->withQueryString();
        return view('bacth-produk.index', compact('batch'));
    }

    public function create()
    {
        $produk = Produk::with('kategori')
            ->orderBy('nama_produk')
            ->get();

        $pemasok = Pemasok::orderBy('nama_pemasok')->get();

        return view('stok-masuk.create', compact('produk', 'pemasok'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'id_produk' => ['required', 'exists:produk,id_produk'],
        'id_pemasok' => ['required', 'exists:pemasok,id_pemasok'],
        'jumlah' => ['required', 'integer', 'min:1'],
        'tanggal_masuk' => ['required', 'date'],
        'tanggal_exp' => ['required', 'date', 'after_or_equal:tanggal_masuk'],
        'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data) {
            $produk = Produk::where('id_produk', $data['id_produk'])->lockForUpdate()->firstOrFail();
            $sebelum = (int) $produk->stok;
            $batch = BatchProduk::create([
                'id_produk' => $produk->id_produk,
                'id_pemasok' => $data['id_pemasok'],
                'jumlah_awal' => $data['jumlah'],
                'stok_tersedia' => $data['jumlah'],
                'tanggal_masuk' => $data['tanggal_masuk'],
                'tanggal_exp' => $data['tanggal_exp'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
            ]);
            $produk->increment('stok', $data['jumlah']);
            RiwayatStok::create([
                'id_produk' => $produk->id_produk,
                'id_batch_produk' => $batch->id_batch_produk,
                'id_user' => auth()->id(),
                'tanggal' => $data['tanggal_masuk'],
                'jenis_transaksi' => 'barang_masuk',
                'jumlah_masuk' => $data['jumlah'],
                'jumlah_keluar' => 0,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sebelum + $data['jumlah'],
                'keterangan' => $data['keterangan'] ?? 'Penerimaan stok baru',
            ]);
        });
        return redirect()->route('batch.index')->with('success', 'Stok masuk berhasil dicatat.');
    }

    public function koreksiStok(Request $request, BatchProduk $batch)
    {
        $data = $request->validate([
            'jenis' => ['required', Rule::in(['barang_rusak', 'kedaluwarsa'])],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ]);
        DB::transaction(function () use ($data, $batch) {
            $batch = BatchProduk::where('id_batch_produk', $batch->id_batch_produk)->lockForUpdate()->firstOrFail();
            if ($data['jenis'] === 'kedaluwarsa' && (!$batch->tanggal_exp || $batch->tanggal_exp->gte(today()))) {
                throw ValidationException::withMessages(['jenis' => 'Batch belum mencapai tanggal kedaluwarsa.']);
            }
            if ($data['jumlah'] > $batch->stok_tersedia) throw ValidationException::withMessages(['jumlah' => 'Jumlah melebihi stok batch yang tersedia.']);
            $produk = Produk::where('id_produk', $batch->id_produk)->lockForUpdate()->firstOrFail();
            $sebelum = (int) $produk->stok;
            $batch->decrement('stok_tersedia', $data['jumlah']);
            $produk->decrement('stok', $data['jumlah']);
            RiwayatStok::create([
                'id_produk' => $produk->id_produk, 'id_batch_produk' => $batch->id_batch_produk,
                'id_user' => auth()->id(), 'tanggal' => now(), 'jenis_transaksi' => $data['jenis'],
                'jumlah_masuk' => 0, 'jumlah_keluar' => $data['jumlah'],
                'stok_sebelum' => $sebelum, 'stok_sesudah' => $sebelum - $data['jumlah'],
                'keterangan' => $data['keterangan'],
            ]);
        });
        return back()->with('success', 'Koreksi stok berhasil dicatat.');
    }
}
