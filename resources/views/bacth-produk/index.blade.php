
@extends('layouts.app')

@section('title', 'Batch Produk')

@section('content')

@include('partials.page-header', [
    'heading' => 'Batch Produk',
    'description' => 'Pantau jumlah stok per batch, tanggal masuk, dan tanggal kedaluwarsa.',
    'actionUrl' => route('batch.create'),
    'actionLabel' => 'Tambah Batch'
])

<div class="page-card">

    {{-- FORM PENCARIAN DAN FILTER --}}
    <form method="GET" class="row g-2 mb-3">

        <div class="col-md-5">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Cari nama produk..."
            >
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">

                <option value="" @selected(request('status') == '')>
                    Semua batch
                </option>

                <option value="aktif" @selected(request('status') == 'aktif')>
                    Masih tersedia
                </option>

                <option value="habis" @selected(request('status') == 'habis')>
                    Stok habis
                </option>

            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-green">
                <i class="bi bi-funnel me-1"></i>
                Filter
            </button>

            <a
                href="{{ route('batch.index') }}"
                class="btn btn-outline-secondary"
            >
                Reset
            </a>
        </div>

    </form>

    {{-- TABEL DATA BATCH --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

          <thead>
                <tr>
                    <th>No.</th>
                    <th>Produk</th>
                    <th>Jumlah Awal</th>
                    <th>Stok Tersedia</th>
                    <th>Tanggal Masuk</th>
                    <th>Kedaluwarsa</th>
                    <th>Pemasok</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

                @forelse(($batch ?? collect()) as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->produk->nama_produk ?? '-' }}
                        </td>

                        <td>
                            {{ $item->jumlah_awal }}
                        </td>

                        <td>
                            @if($item->stok_tersedia > 0)
                                <span class="badge bg-success">
                                    {{ $item->stok_tersedia }}
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    0
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ optional($item->tanggal_masuk)->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            {{ optional($item->tanggal_exp)->format('d/m/Y') ?? 'Tidak dicantumkan' }}
                        </td>

                        <td>
                            {{ $item->pemasok->nama_pemasok ?? '-' }}
                        </td>

                        <td>
                            {{ $item->keterangan ?? '-' }}
                        </td>

                    </tr>

                @empty

                    @include('partials.empty-state', [
                        'colspan' => 7,
                        'message' => 'Data batch belum tersedia.'
                    ])

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    @if(isset($batch) && method_exists($batch, 'links'))
        <div class="mt-3">
            {{ $batch->links() }}
        </div>
    @endif

</div>

@endsection
