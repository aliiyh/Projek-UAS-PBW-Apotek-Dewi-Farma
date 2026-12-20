@extends('layouts.app')

@section('title', 'Arsip Penjualan')

@section('content')

@include('partials.page-header', [
    'heading' => 'Arsip Penjualan',
    'description' => 'Lihat transaksi penjualan yang telah melewati periode aktif.',
    'actionUrl' => route('penjualan.index'),
    'actionLabel' => 'Kembali ke Penjualan'
])

<div class="page-card">

    {{-- Informasi periode arsip --}}
    <div class="alert alert-info mb-4">
        <i class="bi bi-archive me-1"></i>
        Menampilkan transaksi penjualan yang lebih lama dari
        <strong>{{ $periode ?? 3 }} bulan</strong>
        periode aktif.
        Data transaksi tetap tersimpan di database.
    </div>

    {{-- Filter transaksi arsip --}}
    <form method="GET" action="{{ route('penjualan.arsip') }}" class="row g-2 mb-4">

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

                <a href="{{ route('penjualan.arsip') }}" class="btn btn-light border">
                    Reset
                </a>
            </div>
        </div>

    </form>

    {{-- Tabel transaksi arsip --}}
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
                        'message' => 'Belum ada transaksi penjualan yang masuk arsip.'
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
