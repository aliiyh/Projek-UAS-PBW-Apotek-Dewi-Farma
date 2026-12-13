
@extends('layouts.app')

@section('title', 'Barang Rusak')

@section('content')

@include('partials.page-header', [
    'heading' => 'Barang Rusak',
    'description' => 'Daftar pencatatan produk rusak atau tidak layak jual.',
    'actionUrl' => route('barang-rusak.create'),
    'actionLabel' => 'Catat Barang Rusak'
])

{{-- Informasi halaman --}}
<div class="alert alert-warning d-flex align-items-start gap-2">
    <i class="bi bi-info-circle mt-1"></i>
    <div>
        Data barang rusak ditampilkan berdasarkan riwayat stok
        dengan jenis transaksi <strong>barang_rusak</strong>.
        Pengurangan stok dilakukan saat proses pencatatan barang rusak,
        bukan dari halaman ini.
    </div>
</div>

{{-- Tabel barang rusak --}}
<div class="page-card">

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Jumlah Rusak</th>
                    <th>Batch</th>
                    <th>Petugas</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse(($barangRusak ?? collect()) as $item)
                    <tr>
                        <td>
                            {{ $barangRusak->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ optional($item->tanggal)->format('d/m/Y H:i') ?? '-' }}
                        </td>

                        <td>
                            <span class="fw-semibold">
                                {{ $item->produk->nama_produk ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-danger">
                                {{ $item->jumlah_keluar }}
                            </span>
                        </td>

                        <td>
                            {{ $item->batch->id_batch_produk ?? '-' }}
                        </td>

                        <td>
                            {{ $item->user->username ?? '-' }}
                        </td>

                        <td>
                            {{ $item->keterangan ?? '-' }}
                        </td>
                    </tr>
                @empty
                    @include('partials.empty-state', [
                        'colspan' => 7,
                        'message' => 'Belum ada catatan barang rusak.'
                    ])
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($barangRusak, 'links'))
        <div class="mt-3">
            {{ $barangRusak->links() }}
        </div>
    @endif

</div>

@endsection
