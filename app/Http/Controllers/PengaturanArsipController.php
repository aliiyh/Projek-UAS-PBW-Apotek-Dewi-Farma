<?php

namespace App\Http\Controllers;

use App\Models\PengaturanArsip;
use Illuminate\Http\Request;

class PengaturanArsipController extends Controller
{
    // Menampilkan halaman pengaturan arsip.
    public function index()
    {
        // Mengambil pengaturan arsip yang sudah tersimpan.
        $pengaturan = PengaturanArsip::first();

        // Mengirim data pengaturan ke halaman.
        return view('pengaturan-arsip.index', compact('pengaturan'));
    }

    // Menyimpan perubahan periode pengarsipan.
    public function update(Request $request)
    {
        // Memastikan periode sesuai pilihan yang tersedia.
        $request->validate([
            'periode_bulan' => 'required|in:1,3,6,12',
        ], [
            'periode_bulan.required' => 'Silakan pilih periode pengarsipan.',
            'periode_bulan.in' => 'Pilihan periode pengarsipan tidak valid.',
        ]);

        // Mengambil atau membuat satu data pengaturan.
        $pengaturan = PengaturanArsip::firstOrCreate(
            [],
            ['periode_bulan' => 3]
        );

        // Menyimpan periode yang dipilih Owner.
        $pengaturan->update([
            'periode_bulan' => $request->periode_bulan,
        ]);

        return redirect()
            ->route('pengaturan-arsip.index')
            ->with('success', 'Pengaturan periode arsip berhasil diperbarui.');
    }
}
