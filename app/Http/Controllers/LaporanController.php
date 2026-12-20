<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Mengambil data transaksi berdasarkan periode.
    private function queryLaporan($dari, $sampai)
    {
        return Penjualan::with('user')
            ->whereDate('tanggal_transaksi', '>=', $dari)
            ->whereDate('tanggal_transaksi', '<=', $sampai)
            ->latest('tanggal_transaksi');
    }

    // Menampilkan halaman laporan penjualan.
    public function index(Request $request)
    {
        $dari = $request->input(
            'dari',
            today()->startOfMonth()->toDateString()
        );

        $sampai = $request->input(
            'sampai',
            today()->toDateString()
        );

        // Mengambil data dan menghitung ringkasan laporan.
        $query = $this->queryLaporan($dari, $sampai);

        $totalPendapatan = (clone $query)->sum('total_pembayaran');
        $jumlahTransaksi = (clone $query)->count();

        $rataRataTransaksi = $jumlahTransaksi > 0
            ? $totalPendapatan / $jumlahTransaksi
            : 0;

        // Mengambil seluruh transaksi untuk kebutuhan cetak.
        $semuaLaporan = (clone $query)->get();

        // Data tabel website tetap menggunakan pagination.
        $laporan = (clone $query)->paginate(15)->withQueryString();

       return view('laporan.index', compact(
            'dari',
            'sampai',
            'totalPendapatan',
            'jumlahTransaksi',
            'rataRataTransaksi',
            'laporan',
            'semuaLaporan'
        ));
    }

    // Mengekspor seluruh transaksi ke file CSV.
    public function export(Request $request)
    {
        $dari = $request->input(
            'dari',
            today()->startOfMonth()->toDateString()
        );

        $sampai = $request->input(
            'sampai',
            today()->toDateString()
        );

        // Mengambil seluruh transaksi, bukan hanya 15 data.
        $laporan = $this->queryLaporan($dari, $sampai)->get();

        // Menghitung ringkasan laporan.
        $totalPendapatan = $laporan->sum('total_pembayaran');
        $jumlahTransaksi = $laporan->count();

        $rataRataTransaksi = $jumlahTransaksi > 0
            ? $totalPendapatan / $jumlahTransaksi
            : 0;

        // Menentukan nama file berdasarkan periode.
        $namaFile = 'Laporan-Penjualan-' . $dari
            . '-sampai-' . $sampai . '.csv';

        return response()->streamDownload(function () use (
            $laporan,
            $dari,
            $sampai,
            $totalPendapatan,
            $jumlahTransaksi,
            $rataRataTransaksi
        ) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter terbaca dengan baik di Excel.
            fwrite($file, "\xEF\xBB\xBF");

            // Identitas dan periode laporan.
            fputcsv($file, ['APOTEK DEWI FARMA'], ';');
            fputcsv($file, ['LAPORAN PENJUALAN'], ';');
            fputcsv($file, ['Periode', $dari . ' - ' . $sampai], ';');
            fputcsv($file, [], ';');

            // Ringkasan laporan.
            fputcsv($file, ['RINGKASAN LAPORAN'], ';');
            fputcsv($file, ['Total Pendapatan', $totalPendapatan], ';');
            fputcsv($file, ['Jumlah Transaksi', $jumlahTransaksi], ';');
            fputcsv($file, ['Rata-rata Transaksi', $rataRataTransaksi], ';');
            fputcsv($file, [], ';');

            // Judul kolom rincian transaksi.
            fputcsv($file, [
                'No.',
                'Tanggal',
                'Nomor Transaksi',
                'Kasir',
                'Metode Pembayaran',
                'Total Pembayaran'
            ], ';');

            // Memasukkan seluruh transaksi ke file CSV.
            foreach ($laporan as $index => $item) {
                $tanggal = $item->tanggal_transaksi
                    ? $item->tanggal_transaksi->format('d/m/Y H:i')
                    : '-';

                fputcsv($file, [
                    $index + 1,
                    $tanggal,
                    $item->nomor_transaksi ?? '-',
                    $item->user->username ?? '-',
                    ucfirst($item->metode_pembayaran ?? '-'),
                    $item->total_pembayaran ?? 0
                ], ';');
            }

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
