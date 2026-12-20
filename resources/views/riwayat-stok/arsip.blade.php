@extends('layouts.app')

@section('title', 'Arsip Riwayat Stok')

@section('content')

    {{-- JUDUL HALAMAN ARSIP RIWAYAT STOK --}}
    @include('partials.page-header', [
        'heading' => 'Arsip Riwayat Stok',
        'description' => 'Lihat riwayat perubahan stok yang sudah melewati periode aktif.'
    ])

    <div class="page-card">

        {{-- INFORMASI PERIODE ARSIP --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <span class="fw-semibold">Data yang diarsipkan:</span>
                <span class="badge bg-secondary">
                    Lebih dari {{ $periode ?? 3 }} Bulan
                </span>
            </div>

            <a href="{{ route('riwayat.index') }}" class="btn btn-outline-success">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Riwayat Stok
            </a>
        </div>

        {{-- KETERANGAN ARSIP --}}
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>
            Data pada halaman ini tetap tersimpan di database.
            Pengarsipan hanya mengatur tampilan data berdasarkan periode yang ditentukan Owner.
        </div>

        {{-- FILTER ARSIP RIWAYAT STOK --}}
        <form method="GET" action="{{ url()->current() }}" class="row g-2 mb-3">

            {{-- PENCARIAN BERDASARKAN KODE ATAU NAMA PRODUK --}}
            <div class="col-md-4">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    class="form-control"
                    placeholder="Cari kode atau nama produk..."
                >
            </div>

            {{-- FILTER BERDASARKAN JENIS TRANSAKSI --}}
            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option value="">Semua Transaksi</option>
                    <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>
                        Stok Masuk
                    </option>
                    <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>
                        Stok Keluar
                    </option>
                    <option value="rusak" {{ request('jenis') == 'rusak' ? 'selected' : '' }}>
                        Barang Rusak
                    </option>
                    <option value="kedaluwarsa" {{ request('jenis') == 'kedaluwarsa' ? 'selected' : '' }}>
                        Kedaluwarsa
                    </option>
                </select>
            </div>

            {{-- FILTER BERDASARKAN TANGGAL --}}
            <div class="col-md-3">
                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                    class="form-control"
                >
            </div>

            {{-- TOMBOL FILTER --}}
            <div class="col-auto">
                <button type="submit" class="btn btn-green">
                    <i class="bi bi-funnel"></i> Filter
                </button>
            </div>

            {{-- TOMBOL RESET FILTER --}}
            <div class="col-auto">
                <a href="{{ url()->current() }}" class="btn btn-light border">
                    Reset
                </a>
            </div>

        </form>

        {{-- TABEL ARSIP RIWAYAT STOK --}}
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
                            {{-- NOMOR URUT DATA --}}
                            <td>
                                {{ ($riwayat->firstItem() ?? 0) + $loop->index }}
                            </td>

                            {{-- TANGGAL TRANSAKSI --}}
                            <td>
                                {{ optional($item->tanggal)->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            {{-- NAMA PRODUK --}}
                            <td class="fw-semibold">
                                {{ $item->produk->nama_produk ?? '-' }}
                            </td>

                            {{-- JENIS TRANSAKSI --}}
                            <td>
                                @php
                                    $jenis = $item->jenis_transaksi;
                                @endphp

                                @if($jenis == 'barang_masuk' || $jenis == 'masuk')
                                    <span class="badge bg-success">Stok Masuk</span>
                                @elseif($jenis == 'penjualan' || $jenis == 'keluar')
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

                            {{-- JUMLAH STOK MASUK --}}
                            <td class="text-success fw-semibold">
                                {{ $item->jumlah_masuk ?? 0 }}
                            </td>

                            {{-- JUMLAH STOK KELUAR --}}
                            <td class="text-danger fw-semibold">
                                {{ $item->jumlah_keluar ?? 0 }}
                            </td>

                            {{-- STOK SEBELUM TRANSAKSI --}}
                            <td>{{ $item->stok_sebelum ?? 0 }}</td>

                            {{-- STOK SESUDAH TRANSAKSI --}}
                            <td>{{ $item->stok_sesudah ?? 0 }}</td>

                            {{-- NAMA PETUGAS --}}
                            <td>
                                {{ $item->user->username ?? '-' }}
                            </td>

                            {{-- KETERANGAN TRANSAKSI --}}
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

        {{-- PAGINATION MENGGUNAKAN BOOTSTRAP 5 --}}
        @if(isset($riwayat) && method_exists($riwayat, 'links'))
            <div class="mt-3">
                {{ $riwayat->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

@endsection