
@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')

@include('partials.page-header', [
    'heading' => 'Transaksi Penjualan Baru',
    'description' => 'Cari produk, masukkan jumlah pembelian, dan periksa total pembayaran.'
])

@php
    $daftarProduk = $produk->map(function ($item) {
        return [
            'id' => $item->id_produk,
            'nama' => $item->nama_produk,
            'kode' => $item->kode_produk,
            'harga' => (float) $item->harga_jual,
            'stok' => (int) $item->stok,
        ];
    })->values();
@endphp

<form method="POST" action="{{ route('penjualan.store') }}" id="form-penjualan">
    @csrf

    <div class="page-card mb-4">
        <h5 class="fw-bold mb-3">Produk yang Dibeli</h5>

        <div id="daftar-produk"></div>

        <button type="button" class="btn btn-outline-success mt-3"
            id="tambah-produk">
            + Tambah Produk
        </button>
    </div>

    <div class="page-card">
        <h5 class="fw-bold mb-3">Ringkasan Pembayaran</h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="form-select" required>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer">Transfer</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Debit">Debit</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Total Pembayaran</label>
                <h3 class="text-success fw-bold" id="total-pembayaran">
                    Rp 0
                </h3>
            </div>
        </div>

        <hr>

        <button type="submit" class="btn btn-green">
            Simpan Transaksi
        </button>

        <a href="{{ route('penjualan.index') }}"
            class="btn btn-light border">Batal</a>
    </div>
</form>

<template id="template-produk">
    <div class="border rounded p-3 mb-3 baris-produk">
        <div class="d-flex justify-content-between mb-3">
            <strong>Produk <span class="nomor-produk"></span></strong>

            <button type="button"
                class="btn btn-sm btn-outline-danger hapus-produk">
                Hapus
            </button>
        </div>

        <div class="row g-3">
            <div class="col-md-6 posisi-pencarian">
                <label class="form-label">Cari Nama Produk</label>

                <input type="text"
                    class="form-control cari-produk"
                    placeholder="Ketik nama produk."
                    autocomplete="off">

                <input type="hidden" class="id-produk">

                <div class="hasil-pencarian list-group mt-1"
                    style="position:relative; z-index:10;"></div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Harga Satuan</label>
                <input type="text" class="form-control harga-produk"
                    readonly placeholder="Rp 0">
            </div>

            <div class="col-md-3">
                <label class="form-label">Stok Tersedia</label>
                <input type="text" class="form-control stok-produk"
                    readonly placeholder="0">
            </div>

            <div class="col-md-6">
                <label class="form-label">Jumlah Pembelian</label>
                <input type="number" min="1" value="1"
                    class="form-control jumlah-produk" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label">Subtotal</label>
                <input type="text" class="form-control subtotal-produk"
                    readonly value="Rp 0">
            </div>
        </div>
    </div>
</template>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const produkTersedia = @json($daftarProduk);
    const daftar = document.getElementById('daftar-produk');
    const template = document.getElementById('template-produk');
    const totalElement = document.getElementById('total-pembayaran');

    const rupiah = angka =>
        'Rp ' + Number(angka).toLocaleString('id-ID');

    function hitungTotal() {
        let total = 0;

        daftar.querySelectorAll('.baris-produk').forEach(baris => {
            const id = baris.querySelector('.id-produk').value;
            const produk = produkTersedia.find(p => String(p.id) === String(id));
            const jumlah = Number(
                baris.querySelector('.jumlah-produk').value || 0
            );

            const subtotal = produk ? produk.harga * jumlah : 0;

            baris.querySelector('.subtotal-produk').value = rupiah(subtotal);

            total += subtotal;
        });

        totalElement.textContent = rupiah(total);
    }

    function perbaruiNamaInput() {
        daftar.querySelectorAll('.baris-produk').forEach((baris, index) => {
            baris.querySelector('.nomor-produk').textContent = index + 1;
            baris.querySelector('.id-produk').name =
                `items[${index}][id_produk]`;
            baris.querySelector('.jumlah-produk').name =
                `items[${index}][jumlah]`;
        });
    }

    function pilihProduk(baris, produk) {
        baris.querySelector('.cari-produk').value =
            produk.nama + ' (' + produk.kode + ')';

        baris.querySelector('.id-produk').value = produk.id;
        baris.querySelector('.harga-produk').value = rupiah(produk.harga);
        baris.querySelector('.stok-produk').value = produk.stok;

        const jumlah = baris.querySelector('.jumlah-produk');
        jumlah.disabled = false;
        jumlah.max = produk.stok;
        jumlah.value = 1;

        baris.querySelector('.hasil-pencarian').innerHTML = '';

        hitungTotal();
    }

    function tambahBaris() {
        const baris = template.content.firstElementChild.cloneNode(true);

        daftar.appendChild(baris);

        const pencarian = baris.querySelector('.cari-produk');
        const hasil = baris.querySelector('.hasil-pencarian');
        const jumlah = baris.querySelector('.jumlah-produk');

        pencarian.addEventListener('input', function () {
            const kata = pencarian.value.trim().toLowerCase();

            baris.querySelector('.id-produk').value = '';
            baris.querySelector('.harga-produk').value = '';
            baris.querySelector('.stok-produk').value = '';
            jumlah.value = 1;
            jumlah.disabled = true;

            hitungTotal();
            hasil.innerHTML = '';

            if (kata.length === 0) return;

            const ditemukan = produkTersedia.filter(produk =>
                produk.nama.toLowerCase().includes(kata) ||
                produk.kode.toLowerCase().includes(kata)
            );

            if (ditemukan.length === 0) {
                const pesan = document.createElement('div');
                pesan.className = 'list-group-item text-muted';
                pesan.textContent = 'Produk tidak ditemukan.';
                hasil.appendChild(pesan);
                return;
            }

            ditemukan.forEach(produk => {
                const tombol = document.createElement('button');

                tombol.type = 'button';
                tombol.className = 'list-group-item list-group-item-action';

                const nama = document.createElement('strong');
                nama.textContent = produk.nama;

                const detail = document.createElement('small');
                detail.className = 'd-block text-muted';
                detail.textContent =
                    produk.kode + ' | ' + rupiah(produk.harga) +
                    ' | Stok: ' + produk.stok;

                tombol.appendChild(nama);
                tombol.appendChild(detail);

                tombol.addEventListener('click', function () {
                    pilihProduk(baris, produk);
                });

                hasil.appendChild(tombol);
            });
        });

        jumlah.addEventListener('input', function () {
            const produk = produkTersedia.find(p =>
                String(p.id) === baris.querySelector('.id-produk').value
            );

            if (produk && Number(jumlah.value) > produk.stok) {
                jumlah.value = produk.stok;
            }

            hitungTotal();
        });

        baris.querySelector('.hapus-produk')
            .addEventListener('click', function () {
                baris.remove();
                perbaruiNamaInput();
                hitungTotal();
            });

        perbaruiNamaInput();
    }

    document.getElementById('tambah-produk')
        .addEventListener('click', tambahBaris);

    document.getElementById('form-penjualan')
        .addEventListener('submit', function (event) {
            let valid = true;

            daftar.querySelectorAll('.baris-produk').forEach(baris => {
                const id = baris.querySelector('.id-produk').value;
                const jumlah = Number(
                    baris.querySelector('.jumlah-produk').value
                );

                const produk = produkTersedia.find(p =>
                    String(p.id) === String(id)
                );

                if (!produk || jumlah < 1 || jumlah > produk.stok) {
                    valid = false;
                }
            });

            if (!valid || daftar.querySelectorAll('.baris-produk').length === 0) {
                event.preventDefault();
                alert('Pilih produk dan masukkan jumlah pembelian yang valid.');
            }
        });

    tambahBaris();
});
</script>
@endsection
