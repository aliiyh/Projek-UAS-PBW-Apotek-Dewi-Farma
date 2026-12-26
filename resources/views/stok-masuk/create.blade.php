
@extends('layouts.app')

@section('title', 'Stok Masuk')

@section('content')

@include('partials.page-header', [
    'heading' => 'Stok Masuk',
    'description' => 'Catat penerimaan produk sebagai batch baru.'
])

<div class="page-card">
    <form method="POST" action="{{ route('stok-masuk.store') }}" id="form-stok-masuk">
        @csrf

        <div class="row g-3">

            {{-- AUTOCOMPLETE PRODUK --}}
            <div class="col-md-6">
                <label class="form-label" for="cari-produk">
                    Produk
                </label>

                <div class="position-relative">
                    <input
                        type="text"
                        id="cari-produk"
                        class="form-control"
                        placeholder="Cari nama atau kode produk..."
                        autocomplete="off"
                        required
                    >

                    <input
                        type="hidden"
                        name="id_produk"
                        id="id_produk"
                        value="{{ old('id_produk') }}"
                    >
                    
                    <div
                        id="hasil-produk"
                        class="list-group position-absolute w-100 shadow-sm"
                        style="z-index: 1050; display: none; max-height: 250px; overflow-y: auto;"
                    ></div>
                </div>

                <small class="text-muted">
                    Ketik nama atau kode produk, kemudian pilih hasil pencarian.
                </small>
            </div>

            {{-- JUMLAH MASUK --}}
            <div class="col-md-6">
                <label class="form-label">Jumlah Masuk</label>
                <input
                    type="number"
                    min="1"
                    name="jumlah"
                    class="form-control"
                    value="{{ old('jumlah') }}"
                    required
                >
            </div>

            {{-- TANGGAL MASUK --}}
            <div class="col-md-6">
                <label class="form-label">Tanggal Masuk</label>
                <input
                    type="date"
                    name="tanggal_masuk"
                    class="form-control"
                    value="{{ old('tanggal_masuk', now()->toDateString()) }}"
                    required
                >
            </div>

            {{-- TANGGAL KEDALUWARSA --}}
            <div class="col-md-6">
                <label class="form-label">
                    Tanggal Kedaluwarsa
                </label>
                <input
                    type="date"
                    name="tanggal_exp"
                    class="form-control @error('tanggal_exp') is-invalid @enderror"
                    value="{{ old('tanggal_exp') }}"
                    required
                >
                @error('tanggal_exp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            {{-- PEMASOK --}}
            <div class="col-md-6">
                <label class="form-label" for="id_pemasok">
                    Pemasok
                </label>

                <div class="input-group">
                    <select
                        name="id_pemasok"
                        id="id_pemasok"
                        class="form-select @error('id_pemasok') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih pemasok</option>

                        @foreach($pemasok as $item)
                            <option
                                value="{{ $item->id_pemasok }}"
                                @selected(
                                    old('id_pemasok', request('pemasok_id')) == $item->id_pemasok
                                )
                            >
                                {{ $item->nama_pemasok }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="button"
                        class="btn btn-outline-success"
                        data-bs-toggle="modal"
                        data-bs-target="#modalPemasok"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Tambah Pemasok
                    </button>
                </div>

                @error('id_pemasok')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- KETERANGAN --}}
            <div class="col-12">
                <label class="form-label">Keterangan</label>
                <textarea
                    name="keterangan"
                    class="form-control"
                    rows="3"
                    placeholder="Nomor faktur atau catatan penerimaan"
                >{{ old('keterangan') }}</textarea>
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-green">
                Simpan Stok Masuk
            </button>

            <a href="{{ route('batch.index') }}" class="btn btn-light border">
                Batal
            </a>
        </div>
    </form>
</div>

    {{-- MODAL TAMBAH PEMASOK --}}
    <div class="modal fade" id="modalPemasok" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form method="POST" action="{{ route('pemasok.store') }}">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pemasok</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Nama Pemasok</label>
                            <input
                                type="text"
                                name="nama_pemasok"
                                class="form-control"
                                maxlength="150"
                                placeholder="Masukkan nama pemasok"
                                required
                            >
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>

                        <button type="submit" class="btn btn-green">
                            Simpan Pemasok
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection


@section('scripts')

@php
    $produkUntukJs = ($produk ?? collect())->map(function ($item) {
        return [
            'id' => $item->id_produk,
            'nama' => $item->nama_produk,
            'kode' => $item->kode_produk,
            'kategori' => optional($item->kategori)->nama_kategori ?? 'Tanpa kategori',
        ];
    })->values();
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Data produk dari Laravel
    const produk = @json($produkUntukJs);

    const input = document.getElementById('cari-produk');
    const idProduk = document.getElementById('id_produk');
    const hasil = document.getElementById('hasil-produk');
    const form = document.getElementById('form-stok-masuk');

    function tampilkanHasil() {
        const kata = input.value.trim().toLowerCase();

        hasil.innerHTML = '';
        idProduk.value = '';

        if (!kata) {
            hasil.style.display = 'none';
            return;
        }

        const ditemukan = produk.filter(item =>
            item.nama.toLowerCase().includes(kata) ||
            item.kode.toLowerCase().includes(kata) ||
            item.kategori.toLowerCase().includes(kata)
        );

        if (ditemukan.length === 0) {
            const kosong = document.createElement('div');
            kosong.className = 'list-group-item text-muted';
            kosong.textContent = 'Produk tidak ditemukan.';
            hasil.appendChild(kosong);
        } else {
            ditemukan.forEach(item => {
                const tombol = document.createElement('button');

                tombol.type = 'button';
                tombol.className = 'list-group-item list-group-item-action';

                const nama = document.createElement('strong');
                nama.textContent = item.nama;

                const detail = document.createElement('small');
                detail.className = 'd-block text-muted';
                detail.textContent = item.kode + ' | ' + item.kategori;

                tombol.appendChild(nama);
                tombol.appendChild(detail);

                tombol.addEventListener('click', function () {
                    input.value = item.nama + ' (' + item.kode + ')';
                    idProduk.value = item.id;
                    hasil.style.display = 'none';
                });

                hasil.appendChild(tombol);
            });
        }

        hasil.style.display = 'block';
    }

    input.addEventListener('input', tampilkanHasil);

    input.addEventListener('focus', function () {
        if (this.value.trim()) {
            tampilkanHasil();
        }
    });

    document.addEventListener('click', function (event) {
        if (!input.contains(event.target) && !hasil.contains(event.target)) {
            hasil.style.display = 'none';
        }
    });

    form.addEventListener('submit', function (event) {
        if (!idProduk.value) {
            event.preventDefault();
            alert('Silakan cari dan pilih produk terlebih dahulu.');
            input.focus();
        }
    });

    // Mengembalikan produk jika validasi sebelumnya gagal
    const produkLama = produk.find(item =>
        String(item.id) === String(idProduk.value)
    );

    if (produkLama) {
        input.value = produkLama.nama + ' (' + produkLama.kode + ')';
    }

});
</script>

@endsection
