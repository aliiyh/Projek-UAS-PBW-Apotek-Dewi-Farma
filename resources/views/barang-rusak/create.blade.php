
@extends('layouts.app')

@section('title', 'Catat Barang Rusak')

@section('content')
@include('partials.page-header', [
    'heading' => 'Catat Barang Rusak',
    'description' => 'Catat jumlah produk yang rusak dan tidak dapat dijual.'
])

<div class="page-card">
    <form method="POST" action="{{ route('barang-rusak.store') }}">
        @csrf

        <div class="row g-3">

            {{-- PENCARIAN PRODUK --}}
            <div class="col-md-6">
                <label class="form-label">Produk</label>

                <input
                    type="text"
                    id="cari-produk-rusak"
                    class="form-control"
                    placeholder="Ketik nama atau kode produk..."
                    autocomplete="off"
                    required
                >

                <input
                    type="hidden"
                    name="id_produk"
                    id="id-produk-rusak"
                >

                <div
                    id="hasil-produk-rusak"
                    class="list-group mt-1"
                    style="display:none; max-height:220px; overflow-y:auto;"
                >
                </div>

                <small
                    id="status-produk-rusak"
                    class="text-muted"
                >
                    Ketik nama produk untuk mencari.
                </small>
            </div>

            {{-- PILIH BATCH --}}
            <div class="col-md-6">
                <label class="form-label">Batch</label>

                <select
                    id="pilih-batch-rusak"
                    name="id_batch_produk"
                    class="form-select"
                    required
                >
                    <option value="">Pilih batch</option>

                    @foreach(($batch ?? collect()) as $item)
                        <option
                            value="{{ $item->id_batch_produk }}"
                            data-produk-id="{{ $item->id_produk }}"
                        >
                            {{ $item->produk->nama_produk ?? 'Produk' }}
                            — Batch #{{ $item->id_batch_produk }}
                            (Stok {{ $item->stok_tersedia }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- JUMLAH RUSAK --}}
            <div class="col-md-6">
                <label class="form-label">Jumlah Rusak</label>

                <input
                    type="number"
                    min="1"
                    name="jumlah_keluar"
                    class="form-control"
                    required
                >
            </div>

            {{-- TANGGAL --}}
            <div class="col-md-6">
                <label class="form-label">Tanggal</label>

                <input
                    type="date"
                    name="tanggal"
                    class="form-control"
                    value="{{ now()->toDateString() }}"
                    required
                >
            </div>

            {{-- KETERANGAN --}}
            <div class="col-12">
                <label class="form-label">Keterangan / Penyebab</label>

                <textarea
                    name="keterangan"
                    class="form-control"
                    rows="3"
                    required
                ></textarea>
            </div>

        </div>

        <button type="submit" class="btn btn-green mt-4">
            Simpan Catatan
        </button>

        <a
            href="{{ route('barang-rusak.index') }}"
            class="btn btn-light border mt-4"
        >
            Batal
        </a>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('cari-produk-rusak');
    const hiddenId = document.getElementById('id-produk-rusak');
    const hasil = document.getElementById('hasil-produk-rusak');
    const status = document.getElementById('status-produk-rusak');
    const batch = document.getElementById('pilih-batch-rusak');

    if (!input || !hiddenId || !hasil || !batch) return;

    const produk = [
        @foreach(($produk ?? collect()) as $item)
            {
                id: @json($item->id_produk),
                nama: @json($item->nama_produk),
                kode: @json($item->kode_produk),
                stok: @json($item->stok)
            },
        @endforeach
    ];

    function sembunyikanHasil() {
        hasil.style.display = 'none';
    }

    function filterBatch(idProduk) {
        batch.value = '';

        Array.from(batch.options).forEach((option, index) => {
            if (index === 0) return;

            option.hidden = option.dataset.produkId !== String(idProduk);
        });
    }

    function pilihProduk(item) {
        input.value = item.nama;
        hiddenId.value = item.id;

        status.textContent = 'Produk dipilih: ' + item.nama;
        status.className = 'text-success';

        filterBatch(item.id);
        sembunyikanHasil();
    }

    function tampilkanHasil(data) {
        hasil.innerHTML = '';

        if (data.length === 0) {
            const kosong = document.createElement('div');
            kosong.className = 'list-group-item text-muted';
            kosong.textContent = 'Produk tidak ditemukan.';
            hasil.appendChild(kosong);
            hasil.style.display = 'block';
            return;
        }

        data.forEach(function (item) {
            const tombol = document.createElement('button');

            tombol.type = 'button';
            tombol.className = 'list-group-item list-group-item-action';

            tombol.textContent =
                item.nama +
                ' (' + item.kode + ') — Stok ' + item.stok;

            tombol.addEventListener('click', function () {
                pilihProduk(item);
            });

            hasil.appendChild(tombol);
        });

        hasil.style.display = 'block';
    }

    input.addEventListener('input', function () {
        const kata = input.value.trim().toLowerCase();

        hiddenId.value = '';
        batch.value = '';

        Array.from(batch.options).forEach((option, index) => {
            if (index > 0) option.hidden = true;
        });

        status.textContent = 'Pilih produk dari hasil pencarian.';
        status.className = 'text-muted';

        if (kata.length === 0) {
            sembunyikanHasil();
            return;
        }

        const cocok = produk.filter(function (item) {
            return (
                String(item.nama).toLowerCase().includes(kata) ||
                String(item.kode ?? '').toLowerCase().includes(kata)
            );
        });

        tampilkanHasil(cocok);
    });

    input.addEventListener('focus', function () {
        if (input.value.trim() !== '' && hiddenId.value === '') {
            input.dispatchEvent(new Event('input'));
        }
    });

    document.addEventListener('click', function (event) {
        if (
            !input.contains(event.target) &&
            !hasil.contains(event.target)
        ) {
            sembunyikanHasil();
        }
    });

});
</script>
@endsection
