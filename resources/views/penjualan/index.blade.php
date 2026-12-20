@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')

@include('partials.page-header', [
    'heading' => 'Transaksi Penjualan',
    'description' => 'Lihat dan kelola transaksi penjualan apotek.',
    'actionUrl' => route('penjualan.create'),
    'actionLabel' => 'Transaksi Baru'
])

<div class="page-card">

    {{-- INFORMASI PERIODE AKTIF DAN TOMBOL ARSIP --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div class="text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Menampilkan transaksi dalam periode aktif
            <strong>{{ $periode ?? 3 }} bulan terakhir.</strong>
        </div>

        <a href="{{ route('penjualan.arsip') }}"
        class="btn btn-outline-secondary">
            <i class="bi bi-archive me-1"></i>
            Arsip Penjualan
        </a>

    </div>

    {{-- Filter transaksi --}}
    <form method="GET" action="{{ route('penjualan.index') }}" class="row g-2 mb-4">

        <div class="col-md-4">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Cari nomor transaksi..."
            >
        </div>

        <div class="col-md-3">
            <label for="dari" class="visually-hidden">Dari tanggal</label>
            <input
                type="date"
                id="dari"
                name="dari"
                value="{{ request('dari') }}"
                class="form-control"
                title="Dari tanggal"
            >
        </div>

        <div class="col-md-3">
            <label for="sampai" class="visually-hidden">Sampai tanggal</label>
            <input
                type="date"
                id="sampai"
                name="sampai"
                value="{{ request('sampai') }}"
                class="form-control"
                title="Sampai tanggal"
            >
        </div>

        <div class="col-auto">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-green">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('penjualan.index') }}" class="btn btn-light border">
                    Reset
                </a>
            </div>
        </div>

    </form>

    {{-- Tabel transaksi --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Metode Pembayaran</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse(($penjualan ?? collect()) as $item)

                    <tr>
                        <td>
                            {{ method_exists($penjualan, 'firstItem') ? $penjualan->firstItem() + $loop->index : $loop->iteration }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->nomor_transaksi }}
                        </td>

                        <td>
                            {{ optional($item->tanggal_transaksi)->format('d/m/Y H:i') ?? '-' }}
                        </td>

                        <td>
                            {{ $item->user->username ?? '-' }}
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ ucfirst($item->metode_pembayaran ?? '-') }}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            Rp {{ number_format($item->total_pembayaran, 0, ',', '.') }}
                        </td>

                        <td>
                            <a
                                href="{{ route('penjualan.show', $item->id_penjualan) }}"
                                class="btn btn-sm btn-outline-success"
                                title="Lihat Detail Transaksi"
                            >
                                <i class="bi bi-eye me-1"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    @include('partials.empty-state', [
                        'colspan' => 7,
                        'message' => 'Belum ada transaksi penjualan.'
                    ])

                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @if(isset($penjualan) && method_exists($penjualan, 'links'))
        <div class="mt-3">
            {{ $penjualan->links() }}
        </div>
    @endif

</div>

@endsection
