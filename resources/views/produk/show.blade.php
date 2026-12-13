
@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')

@include('partials.page-header', [
    'heading' => 'Detail Produk',
    'description' => 'Informasi produk dan stok per batch.'
])

{{-- Informasi produk --}}
<div class="page-card mb-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-box-seam me-2 text-success"></i>
            Informasi Produk
        </h6>

        <span class="badge bg-light text-dark border">
            {{ $produk->kode_produk }}
        </span>
    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <small class="text-muted d-block mb-1">
                Kode Produk
            </small>

            <div class="fw-semibold">
                {{ $produk->kode_produk }}
            </div>
        </div>

        <div class="col-md-6">
            <small class="text-muted d-block mb-1">
                Nama Produk
            </small>

            <div class="fw-semibold">
                {{ $produk->nama_produk }}
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-muted d-block mb-1">
                Kategori
            </small>

            <div>
                {{ $produk->kategori->nama_kategori ?? '-' }}
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-muted d-block mb-1">
                Harga Jual
            </small>

            <div class="fw-semibold">
                Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-muted d-block mb-1">
                Stok Total
            </small>

            <div class="fw-semibold">
                {{ number_format($produk->stok, 0, ',', '.') }}
                {{ $produk->satuan }}
            </div>
        </div>

    </div>

    {{-- Tombol aksi --}}
    <div class="d-flex flex-wrap gap-2 mt-4">

        <a
            href="{{ route('produk.edit', $produk->id_produk) }}"
            class="btn btn-green"
        >
            <i class="bi bi-pencil me-1"></i>
            Edit Produk
        </a>

        <a
            href="{{ route('produk.index') }}"
            class="btn btn-light border"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>

</div>

{{-- Rincian batch --}}
<div class="page-card">

    <div class="mb-3">
        <h6 class="fw-bold mb-1">
            <i class="bi bi-layers me-2 text-success"></i>
            Rincian Batch Produk
        </h6>

        <small class="text-muted">
            Informasi stok berdasarkan tanggal masuk dan kedaluwarsa setiap batch.
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Batch</th>
                    <th>Tanggal Masuk</th>
                    <th>Kedaluwarsa</th>
                    <th>Stok Tersedia</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produk->batch as $item)

                    <tr>
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td class="fw-semibold">
                            #{{ $item->id_batch_produk }}
                        </td>

                        <td>
                            {{ optional($item->tanggal_masuk)->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            {{ optional($item->tanggal_exp)->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            @if($item->stok_tersedia > 0)
                                <span class="badge bg-success">
                                    {{ number_format($item->stok_tersedia, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    0
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                            Belum ada batch stok untuk produk ini.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
