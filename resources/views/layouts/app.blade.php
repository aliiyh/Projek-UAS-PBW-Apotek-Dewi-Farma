<!DOCTYPE html>
<html lang="id">

<head>

    {{-- MENGATUR KARAKTER DAN RESPONSIVE WEBSITE --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- MENGATUR JUDUL WEBSITE --}}
    <title>@yield('title') | Apotek Dewi Farma</title>

    {{-- MENGHUBUNGKAN BOOTSTRAP UNTUK DESAIN WEBSITE --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- MENAMBAHKAN ICON WEBSITE --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- MENGHUBUNGKAN FILE CSS UNTUK MENGATUR TAMPILAN --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    {{-- PENGATURAN TAMBAHAN KHUSUS LAYOUT UTAMA --}}
    <style>

        /* MENGATUR TAMPILAN DASAR WEBSITE */
        body {
            margin: 0;
            font-family: var(--font-utama, Arial, sans-serif);
            background: var(--warna-background, #f5f8f6);
        }

        /* MENGATUR SIDEBAR DI SEBELAH KIRI */
        .sidebar {
            width: var(--sidebar-width, 250px);
            min-height: 100vh;
            background: var(--warna-utama, #176b45);
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
            z-index: 1000;
        }

        /* MENGATUR NAMA APOTEK PADA SIDEBAR */
        .brand {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        /* MENGATUR MENU NAVIGASI */
        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 7px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }

        /* MENGATUR WARNA MENU KETIKA DIPILIH */
        .sidebar a:hover,
        .sidebar a.active {
            background: white;
            color: var(--warna-utama, #176b45);
        }

        /* MENGATUR AREA KONTEN UTAMA */
        .main-content {
            margin-left: var(--sidebar-width, 250px);
            padding: 25px;
        }

        /* MENGATUR HEADER WEBSITE */
        .topbar {
            background: white;
            padding: 17px 22px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        /* MENGATUR TAMPILAN HP */
        @media(max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .sidebar .brand span,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                text-align: center;
            }

            .main-content {
                margin-left: 70px;
                padding: 12px;
            }

            .topbar {
                flex-wrap: wrap;
                gap: 10px;
            }
        }

    </style>

</head>

<body>

    {{-- ==========================================
         MENAMBAHKAN SIDEBAR NAVIGASI
         ========================================== --}}

    <div class="sidebar">

        {{-- LOGO DAN NAMA APOTEK --}}
        <div class="brand">
            <i class="bi bi-capsule"></i>
            <span>APOTEK DEWI FARMA</span>
        </div>

        {{-- MENU DASHBOARD --}}
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span> Dashboard</span>
        </a>

        <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i><span> Data Produk</span>
        </a>

        <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i><span> Kategori</span>
        </a>

        <a href="{{ route('batch.index') }}" class="{{ request()->routeIs('batch.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i><span> Batch Produk</span>
        </a>

        <a href="{{ route('batch.create') }}" class="{{ request()->routeIs('stok-masuk.*') || request()->routeIs('batch.create') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down"></i><span> Stok Masuk</span>
        </a>

        <a href="{{ route('barang-rusak.index') }}" class="{{ request()->routeIs('barang-rusak.*') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle"></i><span> Barang Rusak</span>
        </a>

        <a href="{{ route('kedaluwarsa.index') }}" class="{{ request()->routeIs('kedaluwarsa.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-x"></i><span> Kedaluwarsa</span>
        </a>

        <a href="{{ route('penjualan.index') }}" class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
            <i class="bi bi-cart"></i><span> Penjualan</span>
        </a>

        <a href="{{ route('riwayat.index') }}" class="{{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i><span> Riwayat Stok</span>
        </a>

       
        @if(strtolower(auth()->user()->role ?? '') === 'owner')

            {{-- MENU LAPORAN PENJUALAN --}}
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i><span> Laporan Penjualan</span>
            </a>

            {{-- MENU MANAJEMEN PENGGUNA --}}
            <a href="{{ route('pengguna.index') }}" class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span> Manajemen Pengguna</span>
            </a>

            {{-- MENU PENGATURAN ARSIP --}}
            <a href="{{ route('pengaturan-arsip.index') }}" class="{{ request()->routeIs('pengaturan-arsip.*') ? 'active' : '' }}">
                <i class="bi bi-archive"></i><span> Pengaturan Arsip</span>
            </a>

        @endif
        
    </div>


    {{-- ==========================================
         MENAMBAHKAN AREA KONTEN UTAMA
         ========================================== --}}

    <div class="main-content">

        {{-- MENAMBAHKAN HEADER WEBSITE --}}
        <div class="topbar">

            {{-- MENAMPILKAN NAMA DAN TANGGAL --}}
            <div>
                <strong>APOTEK DEWI FARMA</strong>
                <div class="small text-muted">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>

            {{-- MENAMPILKAN INFORMASI PENGGUNA --}}
            <div class="d-flex align-items-center gap-3">

                <span>
                    <i class="bi bi-person-circle"></i>

                    {{-- MENAMPILKAN USERNAME YANG LOGIN --}}
                    {{ auth()->user()->username ?? 'Pengguna' }} <small class="text-muted">({{ ucfirst(strtolower(auth()->user()->role ?? '')) === 'Karyawan' ? 'Admin' : ucfirst(auth()->user()->role ?? '') }})</small>
                </span>

                {{-- MENAMBAHKAN TOMBOL LOGOUT --}}
                <form action="{{ route('logout') }}" method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin keluar dari sistem Apotek Dewi Farma?')">
                @csrf

                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </div>


        {{-- MENAMPILKAN ISI SETIAP HALAMAN --}}
        @yield('content')


    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('error'))
            Swal.fire({
                icon: 'warning',
                title: 'Produk Tidak Dapat Dihapus',
                text: @json(session('error')),
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#3085d6'
            });
        @elseif (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonText: 'OK',
                confirmButtonColor: '#198754'
            });
        @endif
    </script>

    {{-- MENGHUBUNGKAN JAVASCRIPT BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- MENYEDIAKAN TEMPAT JAVASCRIPT TAMBAHAN --}}
    @yield('scripts')

</body>
</html>