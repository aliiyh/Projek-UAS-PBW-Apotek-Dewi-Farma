
@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')

@include('partials.page-header', [
    'heading' => 'Kategori Produk',
    'description' => 'Kelompokkan produk agar lebih mudah dikelola.'
])

<div class="row g-4">

    {{-- Form tambah kategori --}}
    <div class="col-lg-4">
        <div class="page-card">

            <h6 class="fw-bold mb-3">Tambah Kategori</h6>

            <form method="POST" action="{{ route('kategori.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="nama_kategori" class="form-label">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        id="nama_kategori"
                        name="nama_kategori"
                        class="form-control @error('nama_kategori') is-invalid @enderror"
                        placeholder="Contoh: Obat Bebas"
                        value="{{ old('nama_kategori') }}"
                        required
                    >

                    @error('nama_kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-green w-100">
                    <i class="bi bi-plus-lg me-1"></i>
                    Simpan Kategori
                </button>
            </form>

        </div>
    </div>

    {{-- Daftar kategori --}}
    <div class="col-lg-8">
        <div class="page-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Daftar Kategori</h6>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse(($kategori ?? collect()) as $item)
                            <tr>
                                <td>
                                    {{ method_exists($kategori, 'firstItem') ? $kategori->firstItem() + $loop->index : $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->nama_kategori }}
                                </td>

                                <td>
                                    {{ $item->produk_count ?? $item->produk->count() ?? 0 }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        {{-- Edit kategori --}}
                                        <a
                                            href="{{ route('kategori.edit', $item->id_kategori) }}"
                                            class="btn btn-sm btn-outline-success"
                                            title="Edit Kategori"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Hapus kategori khusus Owner --}}
                                        @if(strtolower(auth()->user()->role ?? '') === 'owner')
                                            <form
                                                action="{{ route('kategori.destroy', $item->id_kategori) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus Kategori"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            @include('partials.empty-state', [
                                'colspan' => 4,
                                'message' => 'Belum ada kategori produk.'
                            ])
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination jika menggunakan paginate() --}}
            @if(method_exists($kategori, 'links'))
                <div class="mt-3">
                    {{ $kategori->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

@endsection
