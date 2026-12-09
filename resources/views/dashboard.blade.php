{{-- MENGGUNAKAN LAYOUT UTAMA WEBSITE --}}
@extends('layouts.app')

{{-- MENGATUR JUDUL HALAMAN --}}
@section('title', 'Dashboard')

{{-- MEMULAI ISI HALAMAN --}}
@section('content')

{{-- MENAMBAHKAN JUDUL DASHBOARD --}}
<div class="mb-4">

    <h4 class="fw-bold">Dashboard</h4>

    <p class="text-muted">
        Selamat datang di Website Apotek Dewi Farma😊
        Selamat Bekerja!
    </p>

</div>


{{-- ==========================================
     MENAMBAHKAN KARTU RINGKASAN DASHBOARD
     ========================================== --}}

<div class="row g-3 mb-4">

    {{-- KARTU TOTAL PENJUALAN --}}
    <div class="col-md-3">
        <div class="stat-card">

            <i class="bi bi-cash-stack fs-3 text-success"></i>

            <p class="text-muted mt-3 mb-1">
                Penjualan Hari Ini
            </p>

            <h4>Rp 0</h4>

        </div>
    </div>


    {{-- KARTU JUMLAH TRANSAKSI --}}
    <div class="col-md-3">
        <div class="stat-card">

            <i class="bi bi-receipt fs-3 text-primary"></i>

            <p class="text-muted mt-3 mb-1">
                Jumlah Transaksi
            </p>

            <h4>0</h4>

        </div>
    </div>


    {{-- KARTU STOK PRODUK --}}
    <div class="col-md-3">
        <div class="stat-card">

            <i class="bi bi-box-seam fs-3 text-warning"></i>

            <p class="text-muted mt-3 mb-1">
                Stok Menipis
            </p>

            <h4>0 Produk</h4>

        </div>
    </div>


    {{-- KARTU PRODUK KEDALUWARSA --}}
    <div class="col-md-3">
        <div class="stat-card">

            <i class="bi bi-calendar-x fs-3 text-danger"></i>

            <p class="text-muted mt-3 mb-1">
                Hampir Kedaluwarsa
            </p>

            <h4>0 Produk</h4>

        </div>
    </div>

</div>


{{-- ==========================================
     MENAMBAHKAN INFORMASI PERINGATAN
     ========================================== --}}

<div class="page-card mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-exclamation-circle"></i>
        Informasi Stok Apotek
    </h5>

    {{-- INFORMASI STOK MENIPIS --}}
    <div class="alert alert-warning">
        Belum ada data stok menipis.
    </div>

    {{-- INFORMASI KEDALUWARSA --}}
    <div class="alert alert-success">
        Belum ada data produk kedaluwarsa.
    </div>

</div>


{{-- ==========================================
     MENAMBAHKAN MENU UTAMA DASHBOARD
     ========================================== --}}

<h5 class="fw-bold mb-3">Menu Utama</h5>

<div class="row g-3">

    {{-- MENU DATA PRODUK --}}
    <div class="col-md-4">

        <a href="{{ route('produk.index') }}" class="text-decoration-none">

            <div class="stat-card">

                <i class="bi bi-box-seam fs-3 text-success"></i>

                <h6 class="mt-3 text-dark">
                    Data Produk
                </h6>

                <p class="text-muted small">
                    Mengelola data produk apotek.
                </p>

            </div>

        </a>

    </div>


    {{-- MENU KATEGORI --}}
    <div class="col-md-4">

        <a href="{{ route('kategori.index') }}" class="text-decoration-none">

            <div class="stat-card">

                <i class="bi bi-tags fs-3 text-success"></i>

                <h6 class="mt-3 text-dark">
                    Kategori Produk
                </h6>

                <p class="text-muted small">
                    Mengelola kategori produk.
                </p>

            </div>

        </a>

    </div>


    {{-- MENU PENJUALAN --}}
    <div class="col-md-4">

        <a href="{{ route('penjualan.index') }}" class="text-decoration-none">

            <div class="stat-card">

                <i class="bi bi-cart-check fs-3 text-success"></i>

                <h6 class="mt-3 text-dark">
                    Penjualan
                </h6>

                <p class="text-muted small">
                    Mengelola transaksi penjualan.
                </p>

            </div>

        </a>

    </div>


    {{-- MENU BATCH PRODUK --}}
    <div class="col-md-4">

        <a href="{{ route('batch.index') }}" class="text-decoration-none">

            <div class="stat-card">

                <i class="bi bi-boxes fs-3 text-success"></i>

                <h6 class="mt-3 text-dark">
                    Batch Produk
                </h6>

                <p class="text-muted small">
                    Mengelola tanggal masuk dan kedaluwarsa produk.
                </p>

            </div>

        </a>

    </div>


    {{-- MENU RIWAYAT STOK --}}
    <div class="col-md-4">

        <a href="{{ route('riwayat.index') }}" class="text-decoration-none">

            <div class="stat-card">

                <i class="bi bi-clock-history fs-3 text-success"></i>

                <h6 class="mt-3 text-dark">
                    Riwayat Stok
                </h6>

                <p class="text-muted small">
                    Melihat perubahan stok produk.
                </p>

            </div>

        </a>

    </div>


    {{-- MENU LAPORAN --}}
    <div class="col-md-4">

        <a href="{{ route('laporan.index') }}" class="text-decoration-none">

            <div class="stat-card">

                <i class="bi bi-file-earmark-bar-graph fs-3 text-success"></i>

                <h6 class="mt-3 text-dark">
                    Laporan
                </h6>

                <p class="text-muted small">
                    Melihat laporan operasional apotek.
                </p>

            </div>

        </a>

    </div>

</div>

@endsection