
@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')

@include('partials.page-header', [
    'heading' => 'Detail Transaksi',
    'description' => 'Rincian produk dan pembayaran transaksi.'
])

{{-- Informasi transaksi --}}
<div class="page-card mb-4">

    <h6 class="fw-bold mb-3">
        <i class="bi bi-receipt me-2 text-success"></i>
        Informasi Transaksi
    </h6>

    <div class="row g-4">

        <div class="col-md-4">
            <small class="text-muted d-block mb-1">
                Nomor Transaksi
            </small>

            <div class="fw-bold">
                {{ $penjualan->nomor_transaksi }}
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-muted d-block mb-1">
                Tanggal Transaksi
            </small>

            <div class="fw-semibold">
                {{ optional($penjualan->tanggal_transaksi)->format('d/m/Y H:i') ?? '-' }}
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-muted d-block mb-1">
                Kasir
            </small>

            <div class="fw-semibold">
                {{ $penjualan->user->username ?? '-' }}
            </div>
        </div>

    </div>

</div>

{{-- Rincian produk --}}
<div class="page-card">

    <div class="mb-3">
        <h6 class="fw-bold mb-1">Rincian Produk</h6>

        <small class="text-muted">
            Daftar produk yang tercatat dalam transaksi ini.
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penjualan->detailPenjualan as $detail)

                    <tr>
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td class="fw-semibold">
                            {{ $detail->produk->nama_produk ?? '-' }}
                        </td>

                        <td>
                            {{ $detail->jumlah }}
                        </td>

                        <td>
                            Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}
                        </td>

                        <td class="fw-semibold">
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>

                @empty

                    @include('partials.empty-state', [
                        'colspan' => 5,
                        'message' => 'Tidak ada rincian produk pada transaksi ini.'
                    ])

                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Ringkasan pembayaran --}}
    <div class="row justify-content-end mt-4">
        <div class="col-md-5 col-lg-4">

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Metode Pembayaran</span>

                <span class="fw-semibold">
                    {{ ucfirst($penjualan->metode_pembayaran ?? '-') }}
                </span>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="fw-bold">Total Pembayaran</span>

                <h5 class="fw-bold text-success mb-0">
                    Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}
                </h5>
            </div>

        </div>
    </div>

    {{-- Tombol kembali --}}
    <div class="d-flex justify-content-end">
        <a href="{{ route('penjualan.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

</div>

@endsection
