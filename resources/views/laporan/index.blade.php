@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')

@include('partials.page-header', [
    'heading' => 'Laporan Penjualan',
    'description' => 'Ringkasan transaksi dan pendapatan berdasarkan periode.'
])

{{-- Filter periode laporan --}}
<div class="page-card mb-4">

    <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 align-items-end">

        <div class="col-md-4">
            <label for="dari" class="form-label">
                Dari Tanggal
            </label>

            <input
                type="date"
                id="dari"
                name="dari"
                class="form-control"
                value="{{ request('dari') }}"
            >
        </div>

        <div class="col-md-4">
            <label for="sampai" class="form-label">
                Sampai Tanggal
            </label>

            <input
                type="date"
                id="sampai"
                name="sampai"
                class="form-control"
                value="{{ request('sampai') }}"
            >
        </div>

        <div class="col-md-4">
            <div class="d-flex flex-wrap gap-2">

                <button type="submit" class="btn btn-green">
                    <i class="bi bi-funnel me-1"></i>
                    Tampilkan Laporan
                </button>

                <a href="{{ route('laporan.index') }}" class="btn btn-light border">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset
                </a>

            </div>
        </div>

    </form>

</div>

{{-- Ringkasan laporan --}}
<div class="row g-3 mb-4">

    {{-- Total pendapatan --}}
    <div class="col-md-4">
        <div class="stat-card h-100">

            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Total Pendapatan</div>
                <i class="bi bi-wallet2 text-success fs-4"></i>
            </div>

            <h4 class="mt-3 fw-bold">
                Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
            </h4>

            <small class="text-muted">
                Sesuai periode terpilih
            </small>

        </div>
    </div>

    {{-- Jumlah transaksi --}}
    <div class="col-md-4">
        <div class="stat-card h-100">

            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Jumlah Transaksi</div>
                <i class="bi bi-receipt text-success fs-4"></i>
            </div>

            <h4 class="mt-3 fw-bold">
                {{ number_format($jumlahTransaksi ?? 0, 0, ',', '.') }}
            </h4>

            <small class="text-muted">
                Transaksi tercatat
            </small>

        </div>
    </div>

    {{-- Rata-rata transaksi --}}
    <div class="col-md-4">
        <div class="stat-card h-100">

            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Rata-rata Transaksi</div>
                <i class="bi bi-graph-up-arrow text-success fs-4"></i>
            </div>

            <h4 class="mt-3 fw-bold">
                Rp {{ number_format($rataRataTransaksi ?? 0, 0, ',', '.') }}
            </h4>

            <small class="text-muted">
                Pendapatan dibagi jumlah transaksi
            </small>

        </div>
    </div>

</div>

{{-- Rincian penjualan --}}
<div class="page-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

        <div>
            <h6 class="fw-bold mb-1">Rincian Penjualan</h6>
            <small class="text-muted">
                Daftar transaksi berdasarkan periode yang dipilih.
            </small>
        </div>

       <div class="d-flex flex-wrap gap-2">

    {{-- Tombol Export CSV --}}
    <a
        href="{{ route('laporan.export', request()->query()) }}"
        class="btn btn-success btn-sm"
    >
        <i class="bi bi-file-earmark-excel me-1"></i>
        Export Excel (CSV)
    </a>

    {{-- Tombol Cetak Laporan --}}
    <button
    type="button"
    onclick="printLaporan()"
    class="btn btn-outline-success btn-sm"
>
    <i class="bi bi-printer me-1"></i>
    Cetak Laporan
    </button>

</div>

    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Nomor Transaksi</th>
                    <th>Kasir</th>
                    <th>Metode Pembayaran</th>
                    <th>Total Pembayaran</th>
                </tr>
            </thead>

            <tbody>
                @forelse(($laporan ?? collect()) as $item)

                    <tr>
                        <td>
                            {{ method_exists($laporan, 'firstItem') ? $laporan->firstItem() + $loop->index : $loop->iteration }}
                        </td>

                        <td>
                            {{ optional($item->tanggal_transaksi)->format('d/m/Y H:i') ?? '-' }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->nomor_transaksi }}
                        </td>

                        <td>
                            {{ $item->user->username ?? '-' }}
                        </td>

                        <td>
                            {{ ucfirst($item->metode_pembayaran ?? '-') }}
                        </td>

                        <td class="fw-semibold">
                            Rp {{ number_format($item->total_pembayaran, 0, ',', '.') }}
                        </td>
                    </tr>

                @empty

                    @include('partials.empty-state', [
                        'colspan' => 6,
                        'message' => 'Belum ada transaksi pada periode ini.'
                    ])

                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @if(isset($laporan) && method_exists($laporan, 'links'))
        <div class="mt-3">
            {{ $laporan->links() }}
        </div>
    @endif

</div>


{{-- Tampilan khusus saat laporan dicetak --}}
<div id="print-area">

    <div class="print-header">
        <h2>APOTEK DEWI FARMA</h2>
        <h3>LAPORAN PENJUALAN</h3>

        <p>
            Periode:
            {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }}
            -
            {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}
        </p>
    </div>

    {{-- Tabel rincian seluruh transaksi --}}
    <table class="print-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nomor Transaksi</th>
                <th>Kasir</th>
                <th>Metode Pembayaran</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse($semuaLaporan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ optional($item->tanggal_transaksi)->format('d/m/Y H:i') ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nomor_transaksi ?? '-' }}
                    </td>

                    <td>
                        {{ $item->user->username ?? '-' }}
                    </td>

                    <td>
                        {{ ucfirst($item->metode_pembayaran ?? '-') }}
                    </td>

                    <td class="text-end">
                        Rp {{ number_format($item->total_pembayaran ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

{{-- Pengaturan tampilan cetak --}}
<style>
    /* Area cetak disembunyikan pada halaman website */
    #print-area {
        display: none;
    }

    
@media print {

    @page {
        size: A4 landscape;
        margin: 12mm;
    }

    /* Mengatur ulang ukuran halaman cetak */
    html,
    body {
        height: 0 !important;
        min-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
    }

    /* Menyembunyikan tampilan website */
    body * {
        visibility: hidden !important;
    }

    /* Menampilkan area laporan saja */
    #print-area,
    #print-area * {
        visibility: visible !important;
    }

    /* Menghilangkan ruang layout website */
    #print-area {
        display: block !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        color: #000 !important;
        background: #fff !important;
        font-family: Arial, sans-serif;
    }

    /* Judul laporan */
    .print-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .print-header h2 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .print-header h3 {
        font-size: 15px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .print-header p {
        font-size: 12px;
        margin-bottom: 0;
    }

    /* Tabel transaksi */
    .print-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
    }

    .print-table th,
    .print-table td {
        border: 1px solid #333;
        padding: 7px;
        text-align: left;
    }

    .print-table th {
        background: #e8e8e8 !important;
        font-weight: bold;
        text-align: center;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .print-table td:first-child {
        text-align: center;
    }

    .print-table tr {
        page-break-inside: avoid;
        break-inside: avoid;
    }
}
</style>


<script>
    function printLaporan() {
        // Mengambil isi khusus laporan.
        const areaLaporan = document.getElementById('print-area');

        if (!areaLaporan) {
            alert('Area laporan tidak ditemukan.');
            return;
        }

        // Membuka jendela khusus untuk mencetak.
        const jendelaCetak = window.open('', '_blank');

        if (!jendelaCetak) {
            alert('Izinkan pop-up pada browser untuk mencetak laporan.');
            return;
        }

        // Menyiapkan dokumen cetak mandiri.
        jendelaCetak.document.open();
        jendelaCetak.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Laporan Penjualan - Apotek Dewi Farma</title>

                <style>
                    @page {
                        size: A4 landscape;
                        margin: 12mm;
                    }

                    body {
                        font-family: Arial, sans-serif;
                        color: #000;
                        background: #fff;
                    }

                    .print-header {
                        text-align: center;
                        margin-bottom: 20px;
                    }

                    .print-header h2 {
                        font-size: 18px;
                        margin-bottom: 5px;
                    }

                    .print-header h3 {
                        font-size: 15px;
                        margin-bottom: 8px;
                    }

                    .print-header p {
                        font-size: 12px;
                    }

                    .print-table {
                        width: 100%;
                        border-collapse: collapse;
                        font-size: 11px;
                    }

                    .print-table th,
                    .print-table td {
                        border: 1px solid #333;
                        padding: 7px;
                    }

                    .print-table th {
                        background: #e8e8e8;
                        text-align: center;
                    }

                    .print-table td:first-child {
                        text-align: center;
                    }

                    .print-table tr {
                        break-inside: avoid;
                        page-break-inside: avoid;
                    }
                </style>
            </head>

            <body>
                ${areaLaporan.innerHTML}
            </body>
            </html>
        `);

        jendelaCetak.document.close();

        // Menunggu dokumen siap sebelum membuka pratinjau.
        jendelaCetak.onload = function () {
            jendelaCetak.focus();
            jendelaCetak.print();
        };
    }
</script>

@endsection
