<?php

namespace App\Http\Controllers;

use App\Models\BatchProduk;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Models\PengaturanArsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    // Mengambil batas tanggal berdasarkan pengaturan Owner.
    private function getBatasTanggal()
    {
        $pengaturan = PengaturanArsip::first();
        $periode = $pengaturan->periode_bulan ?? 3;

        return [
            'periode' => $periode,
            'batasTanggal' => now()->subMonths($periode)->toDateString(),
        ];
    }

    // Membuat query dasar transaksi penjualan beserta filternya.
    private function queryPenjualan(Request $request)
    {
        $query = Penjualan::with('user')
            ->withCount('detailPenjualan')
            ->latest('tanggal_transaksi');

        // Filter berdasarkan nomor transaksi.
        if ($request->filled('q')) {
            $query->where(
                'nomor_transaksi',
                'like',
                '%' . $request->q . '%'
            );
        }

        // Filter berdasarkan tanggal awal.
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari);
        }

        // Filter berdasarkan tanggal akhir.
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai);
        }

        return $query;
    }

    // Menampilkan transaksi penjualan dalam periode aktif.
    public function index(Request $request)
    {
        $pengaturan = $this->getBatasTanggal();

        $penjualan = $this->queryPenjualan($request)
            ->whereDate('tanggal_transaksi', '>=', $pengaturan['batasTanggal'])
            ->paginate(12)
            ->withQueryString();

        $periode = $pengaturan['periode'];

        return view('penjualan.index', compact('penjualan', 'periode'));
    }

    // Menampilkan transaksi penjualan yang sudah masuk arsip.
    public function arsip(Request $request)
    {
        $pengaturan = $this->getBatasTanggal();

        $penjualan = $this->queryPenjualan($request)
            ->whereDate('tanggal_transaksi', '<', $pengaturan['batasTanggal'])
            ->paginate(12)
            ->withQueryString();

        $periode = $pengaturan['periode'];

        return view('penjualan.arsip', compact('penjualan', 'periode'));
    }

    // Menampilkan halaman tambah transaksi.
    public function create()
    {
        $produk = Produk::where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('penjualan.create', compact('produk'));
    }

    // Menyimpan transaksi penjualan dan memperbarui stok.
    public function store(Request $request)
    {
        $data = $request->validate([
            'metode_pembayaran' => [
                'required',
                Rule::in(['Tunai', 'Transfer', 'QRIS', 'Debit'])
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_produk' => ['required', 'exists:produk,id_produk'],
            'items.*.jumlah' => ['required', 'integer', 'min:0'],
        ]);

        $jumlahDipilih = collect($data['items'])->sum(
            fn ($item) => (int) ($item['jumlah'] ?? 0)
        );

        if ($jumlahDipilih < 1) {
            throw ValidationException::withMessages([
                'items' => 'Masukkan jumlah minimal satu produk untuk transaksi.'
            ]);
        }

        $idPenjualan = DB::transaction(function () use ($data) {

            // Membuat nomor transaksi otomatis.
            $nomor = 'DF-' . now()->format('YmdHis') . '-'
                . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            // Membuat data transaksi penjualan.
            $penjualan = Penjualan::create([
                'id_user' => auth()->id(),
                'nomor_transaksi' => $nomor,
                'tanggal_transaksi' => now(),
                'total_pembayaran' => 0,
                'metode_pembayaran' => $data['metode_pembayaran'],
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {

                $qty = (int) $item['jumlah'];

                if ($qty < 1) {
                    continue;
                }

                // Mengunci data produk agar stok tidak berubah bersamaan.
                $produk = Produk::where('id_produk', $item['id_produk'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($qty > (int) $produk->stok) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok ' . $produk->nama_produk . ' tidak mencukupi.'
                    ]);
                }

                $sisa = $qty;

                // Mengambil batch yang masih memiliki stok dan belum kedaluwarsa.
                $batchList = BatchProduk::where('id_produk', $produk->id_produk)
                    ->where('stok_tersedia', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('tanggal_exp')
                            ->orWhereDate('tanggal_exp', '>=', today());
                    })
                    ->orderByRaw('tanggal_exp IS NULL ASC')
                    ->orderBy('tanggal_exp')
                    ->orderBy('tanggal_masuk')
                    ->lockForUpdate()
                    ->get();

                if ($batchList->sum('stok_tersedia') < $qty) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok batch layak jual untuk '
                            . $produk->nama_produk . ' tidak mencukupi.'
                    ]);
                }

                $total += $qty * (float) $produk->harga_jual;

                // Mengurangi stok berdasarkan batch yang digunakan.
                foreach ($batchList as $batch) {

                    if ($sisa <= 0) {
                        break;
                    }

                    $ambil = min($sisa, (int) $batch->stok_tersedia);
                    $stokSebelum = (int) $produk->stok;

                    $batch->decrement('stok_tersedia', $ambil);
                    $produk->decrement('stok', $ambil);

                    // Menyimpan detail transaksi penjualan.
                    DetailPenjualan::create([
                        'id_penjualan' => $penjualan->id_penjualan,
                        'id_produk' => $produk->id_produk,
                        'id_batch_produk' => $batch->id_batch_produk,
                        'jumlah' => $ambil,
                        'harga_jual' => $produk->harga_jual,
                        'subtotal' => $ambil * (float) $produk->harga_jual,
                    ]);

                    // Mencatat perubahan stok.
                    RiwayatStok::create([
                        'id_produk' => $produk->id_produk,
                        'id_batch_produk' => $batch->id_batch_produk,
                        'id_user' => auth()->id(),
                        'tanggal' => now(),
                        'jenis_transaksi' => 'penjualan',
                        'jumlah_masuk' => 0,
                        'jumlah_keluar' => $ambil,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSebelum - $ambil,
                        'keterangan' => 'Penjualan ' . $nomor,
                    ]);

                    $sisa -= $ambil;
                }
            }

            // Menyimpan total pembayaran transaksi.
            $penjualan->update([
                'total_pembayaran' => $total
            ]);

            return $penjualan->id_penjualan;
        });

        return redirect()
            ->route('penjualan.show', $idPenjualan)
            ->with('success', 'Transaksi berhasil disimpan dan stok telah diperbarui.');
    }

    // Menampilkan detail transaksi penjualan.
    public function show(Penjualan $penjualan)
    {
        $penjualan->load([
            'user',
            'detailPenjualan.produk',
            'detailPenjualan.batch'
        ]);

        return view('penjualan.show', compact('penjualan'));
    }
}
