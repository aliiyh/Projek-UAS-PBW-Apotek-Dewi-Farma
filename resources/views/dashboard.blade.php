@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- JUDUL DASHBOARD --}}
<div class="mb-4">
    <h4 class="fw-bold">Dashboard</h4>
    <p class="text-muted">
        Selamat datang di Website Apotek Dewi Farma.
        Selamat bekerja!
    </p>
</div>


{{-- RINGKASAN DATA --}}
<div class="row g-3 mb-4">

    {{-- PENJUALAN HARI INI: OWNER SAJA --}}
    @if($isOwner)
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-cash-stack fs-3 text-success"></i>

                <p class="text-muted mt-3 mb-1">
                    Penjualan Hari Ini
                </p>

                <h4>
                    Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    @endif

    {{-- JUMLAH TRANSAKSI --}}
    <div class="{{ $isOwner ? 'col-md-3' : 'col-md-4' }}">
        <div class="stat-card">
            <i class="bi bi-receipt fs-3 text-primary"></i>

            <p class="text-muted mt-3 mb-1">
                Jumlah Transaksi
            </p>

            <h4>{{ $jumlahTransaksi }}</h4>
        </div>
    </div>

    {{-- STOK MENIPIS --}}
    <div class="{{ $isOwner ? 'col-md-3' : 'col-md-4' }}">
        <div class="stat-card">
            <i class="bi bi-box-seam fs-3 text-warning"></i>

            <p class="text-muted mt-3 mb-1">
                Stok Menipis
            </p>

            <h4>{{ $stokMenipis->count() }} Produk</h4>
        </div>
    </div>

    {{-- HAMPIR KEDALUWARSA --}}
    <div class="{{ $isOwner ? 'col-md-3' : 'col-md-4' }}">
        <div class="stat-card">
            <i class="bi bi-calendar-x fs-3 text-danger"></i>

            <p class="text-muted mt-3 mb-1">
                Hampir Kedaluwarsa
            </p>

            <h4>{{ $hampirKedaluwarsa->count() }} Batch</h4>
        </div>
    </div>

</div>

{{-- INFORMASI STOK --}}
<div class="page-card mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-exclamation-circle"></i>
        Informasi Stok Apotek
    </h5>

    {{-- DAFTAR STOK MENIPIS --}}
    <h6 class="fw-semibold text-warning">
        <i class="bi bi-exclamation-triangle"></i>
        Produk dengan Stok Menipis
    </h6>

    @if($stokMenipis->isEmpty())

        <div class="alert alert-success">
            Tidak ada produk dengan stok menipis.
        </div>

    @else

        <div class="table-responsive mb-4">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($stokMenipis as $index => $produk)

                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $produk->kode_produk }}</td>
                            <td>{{ $produk->nama_produk }}</td>
                            <td>
                                {{ $produk->kategori->nama_kategori ?? '-' }}
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $produk->stok }}
                                </span>
                            </td>
                            <td>{{ $produk->satuan }}</td>
                        </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

    {{-- DAFTAR HAMPIR KEDALUWARSA --}}
    <h6 class="fw-semibold text-danger">
        <i class="bi bi-calendar-x"></i>
        Produk Hampir Kedaluwarsa
    </h6>

    @if($hampirKedaluwarsa->isEmpty())

        <div class="alert alert-success">
            Tidak ada batch produk yang hampir kedaluwarsa.
        </div>

    @else

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Tanggal Masuk</th>
                        <th>Tanggal Kedaluwarsa</th>
                        <th>Stok Tersedia</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($hampirKedaluwarsa as $index => $batch)

                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ $batch->produk->nama_produk ?? '-' }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($batch->tanggal_masuk)->format('d-m-Y') }}
                            </td>
                            <td>
                                <span class="badge bg-danger">
                                    {{ \Carbon\Carbon::parse($batch->tanggal_exp)->format('d-m-Y') }}
                                </span>
                            </td>
                            <td>{{ $batch->stok_tersedia }}</td>
                        </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection