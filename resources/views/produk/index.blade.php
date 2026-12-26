@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')

@include('partials.page-header', [
    'heading' => 'Data Produk',
    'description' => 'Kelola informasi obat dan produk yang tersedia di apotek.',
    'actionUrl' => route('produk.create'),
    'actionLabel' => 'Tambah Produk'
])

<div class="page-card">

    {{-- PENCARIAN DAN FILTER PRODUK --}}
    <form method="GET" class="row g-2 mb-3">

        <div class="col-md-5">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Cari kode atau nama produk..."
            >
        </div>

        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua kategori</option>

                @foreach(($kategori ?? collect()) as $item)
                    <option
                        value="{{ $item->id_kategori }}"
                        @selected(request('kategori') == $item->id_kategori)
                    >
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-green">
                <i class="bi bi-search me-1"></i>
                Cari
            </button>

            <a href="{{ route('produk.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    {{-- TABEL DATA PRODUK --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse(($produk ?? collect()) as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->kode_produk }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->nama_produk }}
                        </td>

                        <td>
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            {{ $item->satuan }}
                        </td>

                        <td>
                            Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->stok }}
                        </td>

                       <td>
                            @if($item->stok == 0)
                                <span class="badge bg-danger">
                                    Stok Kosong
                                </span>
                            @elseif($item->stok < 10)
                                <span class="badge bg-warning text-dark">
                                    Stok Menipis
                                </span>
                            @else
                                <span class="badge bg-success">
                                    Tersedia
                                </span>
                            @endif
                        </td>

                        {{-- AKSI PRODUK --}}
                        <td class="text-nowrap">

                            {{-- EDIT --}}
                            <a
                                href="{{ route('produk.edit', $item->id_produk) }}"
                                class="btn btn-sm btn-outline-success"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            {{-- HAPUS KHUSUS OWNER --}}
                            @if(strtolower(auth()->user()->role ?? '') === 'owner')

                                <form
                                    action="{{ route('produk.destroy', $item->id_produk) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus produk ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    @include('partials.empty-state', [
                        'colspan' => 9,
                        'message' => 'Data produk belum tersedia.'
                    ])

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    @if(isset($produk) && method_exists($produk, 'links'))
        <div class="mt-3">
            {{ $produk->links() }}
        </div>
    @endif

</div>

@endsection
