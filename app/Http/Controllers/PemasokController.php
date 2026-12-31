<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PemasokController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pemasok' => [
                'required',
                'string',
                'max:150',
            ],
        ]);

        // Cek nama pemasok tanpa membedakan huruf besar dan kecil
        $namaPemasok = trim($data['nama_pemasok']);

        $sudahAda = Pemasok::whereRaw(
            'LOWER(TRIM(nama_pemasok)) = LOWER(?)',
            [$namaPemasok]
        )->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'nama_pemasok' => 'Nama pemasok sudah terdaftar.',
            ]);
        }

        $pemasok = Pemasok::create([
            'nama_pemasok' => $namaPemasok,
        ]);

        return redirect()
            ->route('batch.create', [
                'pemasok_id' => $pemasok->id_pemasok
            ])
            ->with('success', 'Pemasok berhasil ditambahkan.');
    }
}
