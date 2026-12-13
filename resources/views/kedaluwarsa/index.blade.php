
@extends('layouts.app')

@section('title', 'Barang Kedaluwarsa')

@section('content')

@include('partials.page-header', [
    'heading' => 'Barang Kedaluwarsa',
    'description' => 'Pantau batch yang sudah atau segera mencapai tanggal kedaluwarsa.'
])

<div class="page-card">

    {{-- Filter status --}}
    <form method="GET" class="row g-2 mb-4">

        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="expired" @selected(request('status') === 'expired')>
                    Sudah Kedaluwarsa
                </option>
                <option value="soon" @selected(request('status') === 'soon')>
                    Segera Kedaluwarsa
                </option>
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-green">
                <i class="bi bi-funnel me-1"></i>
                Terapkan
            </button>

            <a href="{{ route('kedaluwarsa.index') }}" class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    {{-- Tabel barang kedaluwarsa --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Produk</th>
                    <th>Tanggal Kedaluwarsa</th>
                    <th>Sisa Hari</th>
                    <th>Stok Batch</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse(($kedaluwarsa ?? collect()) as $item)

                    @php
                        $sisaHari = now()
                            ->startOfDay()
                            ->diffInDays($item->tanggal_exp, false);
                    @endphp

                    <tr>
                        {{-- Nomor --}}
                        <td>
                            {{ method_exists($kedaluwarsa, 'firstItem') ? $kedaluwarsa->firstItem() + $loop->index : $loop->iteration }}
                        </td>

                        {{-- Nama produk --}}
                        <td class="fw-semibold">
                            {{ $item->produk->nama_produk ?? '-' }}
                        </td>

                        {{-- Tanggal kedaluwarsa --}}
                        <td>
                            {{ optional($item->tanggal_exp)->format('d/m/Y') ?? '-' }}
                        </td>

                        {{-- Sisa hari --}}
                        <td>
                            @if($sisaHari < 0)
                                <span class="text-danger fw-semibold">
                                    Lewat {{ abs($sisaHari) }} hari
                                </span>
                            @elseif($sisaHari == 0)
                                <span class="text-danger fw-semibold">
                                    Hari ini
                                </span>
                            @else
                                {{ $sisaHari }} hari
                            @endif
                        </td>

                        {{-- Stok batch --}}
                        <td>
                            <span class="fw-semibold">
                                {{ $item->stok_tersedia }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td>
                            @if($sisaHari < 0)
                                <span class="badge bg-danger">
                                    Kedaluwarsa
                                </span>
                            @elseif($sisaHari == 0)
                                <span class="badge bg-danger">
                                    Kedaluwarsa Hari Ini
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Segera Kedaluwarsa
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td>
                            @if($sisaHari <= 0 && $item->stok_tersedia > 0)

                                <form
                                    method="POST"
                                    action="{{ route('batch.koreksi', $item->id_batch_produk) }}"
                                    class="d-flex align-items-center gap-1"
                                    onsubmit="return confirm('Catat stok batch ini sebagai barang kedaluwarsa?')"
                                >
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="jenis"
                                        value="kedaluwarsa"
                                    >

                                    <input
                                        type="number"
                                        name="jumlah"
                                        min="1"
                                        max="{{ $item->stok_tersedia }}"
                                        value="{{ $item->stok_tersedia }}"
                                        class="form-control form-control-sm"
                                        style="width: 85px;"
                                        required
                                    >

                                    <input
                                        type="hidden"
                                        name="keterangan"
                                        value="Stok ditarik karena telah kedaluwarsa"
                                    >

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-box-arrow-up me-1"></i>
                                        Tarik
                                    </button>
                                </form>

                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    @include('partials.empty-state', [
                        'colspan' => 7,
                        'message' => 'Tidak ada batch kedaluwarsa atau mendekati kedaluwarsa.'
                    ])
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($kedaluwarsa, 'links'))
        <div class="mt-3">
            {{ $kedaluwarsa->links() }}
        </div>
    @endif

</div>

@endsection
