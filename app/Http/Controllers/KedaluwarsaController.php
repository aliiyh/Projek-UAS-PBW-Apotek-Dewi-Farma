<?php

namespace App\Http\Controllers;

use App\Models\BatchProduk;
use Illuminate\Http\Request;

class KedaluwarsaController extends Controller
{
    public function index(Request $request)
    {
        $query = BatchProduk::with('produk')->whereNotNull('tanggal_exp')->where('stok_tersedia', '>', 0);
        if ($request->status === 'expired') $query->whereDate('tanggal_exp', '<', today());
        elseif ($request->status === 'soon') $query->whereDate('tanggal_exp', '>=', today())->whereDate('tanggal_exp', '<=', today()->addDays(30));
        else $query->whereDate('tanggal_exp', '<=', today()->addDays(30));
        $kedaluwarsa = $query->orderBy('tanggal_exp')->paginate(15)->withQueryString();
        return view('kedaluwarsa.index', compact('kedaluwarsa'));
    }
}
