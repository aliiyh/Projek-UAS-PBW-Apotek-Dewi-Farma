<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pemasok' => ['required', 'string', 'max:150'],
        ]);

        $pemasok = Pemasok::create($data);

        return redirect()
            ->route('batch.create', ['pemasok_id' => $pemasok->id_pemasok])
            ->with('success', 'Pemasok berhasil ditambahkan.');
    }
}
