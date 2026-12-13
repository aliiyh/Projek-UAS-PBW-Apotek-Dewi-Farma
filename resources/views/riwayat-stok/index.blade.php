
@extends('layouts.app')

@section('title', 'Riwayat Stok')

@section('content')
    @include('partials.page-header', [
        'heading' => 'Riwayat Stok',
        'description' => 'Telusuri setiap perubahan stok produk.'
    ])

    <div class="page-card">

        {{-- Filter Riwayat Stok --}}
        <form method="GET" action="{{ url()->current() }}" class="row g-2 mb-3">

            <div class="col-md-4">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    class="form-control"
                    placeholder="Cari kode atau nama produk..."
                >
            </div>

            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option value="">Semua Transaksi</option>
                    <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>
                        Stok Masuk
                    </option>
                    <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>
                        Stok Keluar
                    </option>
                    <option value="barang_rusak" {{ request('jenis') == 'barang_rusak' ? 'selected' : '' }}>
                        Barang Rusak
                    </option>
                    <option value="kedaluwarsa" {{ request('jenis') == 'kedaluwarsa' ? 'selected' : '' }}>
                        Kedaluwarsa
                    </option>
                </select>
            </div>

            <div class="col-md-3">
                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                    class="form-control"
                >
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-green">
                    <i class="bi bi-funnel"></i> Filter
                </button>
            </div>

            <div class="col-auto">
                <a href="{{ url()->current() }}" class="btn btn-light border">
                    Reset
                </a>
            </div>

        </form>

        {{-- Tabel Riwayat Stok --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jenis Transaksi</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Stok Sebelum</th>
                        <th>Stok Sesudah</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($riwayat ?? collect()) as $item)
                        <tr>
                            <td>
                                {{ ($riwayat->firstItem() ?? 0) + $loop->index }}
                            </td>

                            <td>
                                {{ optional($item->tanggal)->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->produk->nama_produk ?? '-' }}
                            </td>

                            <td>
                                @php
                                    $jenis = $item->jenis_transaksi;
                                @endphp

                                @if($jenis == 'masuk')
                                    <span class="badge bg-success">Stok Masuk</span>
                                @elseif($jenis == 'keluar')
                                    <span class="badge bg-primary">Stok Keluar</span>
                                @elseif($jenis == 'barang_rusak')
                                    <span class="badge bg-danger">Barang Rusak</span>
                                @elseif($jenis == 'kedaluwarsa')
                                    <span class="badge bg-warning text-dark">Kedaluwarsa</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $jenis ?? '-')) }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-success fw-semibold">
                                {{ $item->jumlah_masuk ?? 0 }}
                            </td>

                            <td class="text-danger fw-semibold">
                                {{ $item->jumlah_keluar ?? 0 }}
                            </td>

                            <td>{{ $item->stok_sebelum ?? 0 }}</td>

                            <td>{{ $item->stok_sesudah ?? 0 }}</td>

                            <td>
                                {{ $item->user->username ?? '-' }}
                            </td>

                            <td>
                                {{ $item->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        @include('partials.empty-state', ['colspan' => 10])
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if(isset($riwayat) && method_exists($riwayat, 'links'))
            <div class="mt-3">
                {{ $riwayat->appends(request()->query())->links() }}
            </div>
        @endif

    </div>
@endsection
