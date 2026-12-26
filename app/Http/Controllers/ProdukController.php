<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori')->orderByDesc('updated_at');
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('nama_produk', 'like', '%'.$request->q.'%')
                ->orWhere('kode_produk', 'like', '%'.$request->q.'%'));
        }
        $filterKategori = $request->input('kategori', $request->input('id_kategori'));
        if ($filterKategori) $query->where('id_kategori', $filterKategori);
        $produk = $query->paginate(10)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();
        return view('produk.index', compact('produk', 'kategori'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        return view('produk.create', compact('kategori'));
    }

    /** Menghasilkan kode berikutnya berdasarkan awalan, misalnya OB -> OB0001. */
    public function suggestCode(Request $request)
    {
        $validated = $request->validate([
            'prefix' => ['required', 'string', 'min:1', 'max:10', 'regex:/^[A-Za-z]+$/'],
        ]);

        $prefix = strtoupper($validated['prefix']);
        $codes = Produk::query()
            ->whereRaw('UPPER(kode_produk) LIKE ?', [$prefix.'%'])
            ->pluck('kode_produk');

        $highest = 0;
        foreach ($codes as $code) {
            if (preg_match('/^'.preg_quote($prefix, '/').'([0-9]+)$/i', trim($code), $match)) {
                $highest = max($highest, (int) $match[1]);
            }
        }

        $next = $highest + 1;
        $suggested = $prefix.str_pad((string) $next, 3, '0', STR_PAD_LEFT);

        return response()->json([
            'kode' => $suggested,
            'prefix' => $prefix,
            'nomor_terakhir' => $highest > 0 ? $prefix.str_pad((string) $highest, 3, '0', STR_PAD_LEFT) : null,
        ]);
    }

    /** Memeriksa apakah kode sudah terdaftar. */
    public function checkCode(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50'],
        ]);

        $existing = Produk::query()
            ->whereRaw('UPPER(kode_produk) = ?', [strtoupper(trim($validated['kode']))])
            ->first(['nama_produk', 'kode_produk']);

        return response()->json([
            'available' => $existing === null,
            'nama_produk' => $existing?->nama_produk,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'kode_produk' => ['required', 'string', 'max:50', 'unique:produk,kode_produk'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
        ], [
            'kode_produk.unique' => 'Kode produk tersebut sudah digunakan. Silakan gunakan kode lain.',
        ]);
        $data['kode_produk'] = strtoupper(trim($data['kode_produk']));
        $data['stok'] = 0;
        Produk::create($data);
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan. Tambahkan stok melalui menu Stok Masuk.');
    }

    public function show(Produk $produk)
    {
        $produk->load(['kategori', 'batch' => fn ($q) => $q->latest('tanggal_masuk')]);
        return view('produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        return view('produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'kode_produk' => ['required', 'string', 'max:50', Rule::unique('produk', 'kode_produk')->ignore($produk->id_produk, 'id_produk')],
            'nama_produk' => ['required', 'string', 'max:150'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
        ], [
            'kode_produk.unique' => 'Kode produk tersebut sudah digunakan. Silakan gunakan kode lain.',
        ]);
        $data['kode_produk'] = strtoupper(trim($data['kode_produk']));
        $produk->update($data);
        return redirect()->route('produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->batch()->exists() || $produk->detailPenjualan()->exists() || $produk->riwayatStok()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah memiliki batch atau riwayat transaksi.');
        }
        $produk->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
