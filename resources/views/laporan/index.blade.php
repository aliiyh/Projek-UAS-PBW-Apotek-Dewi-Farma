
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

        <button
            type="button"
            onclick="window.print()"
            class="btn btn-outline-success btn-sm"
        >
            <i class="bi bi-printer me-1"></i>
            Cetak Laporan
        </button>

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

@endsection
