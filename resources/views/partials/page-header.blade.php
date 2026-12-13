
{{-- Header halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <h4 class="fw-bold mb-1">
            {{ $heading ?? 'Halaman' }}
        </h4>

        <p class="text-muted mb-0">
            {{ $description ?? 'Kelola data Apotek Dewi Farma.' }}
        </p>
    </div>

    {{-- Tombol aksi --}}
    @isset($actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-green">
            <i class="bi bi-plus-lg me-1"></i>
            {{ $actionLabel ?? 'Tambah Data' }}
        </a>
    @endisset

</div>

{{-- Notifikasi berhasil --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">

        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Tutup"
        ></button>

    </div>
@endif

{{-- Notifikasi kesalahan validasi --}}
@if($errors->any())
    <div class="alert alert-danger" role="alert">

        <div class="fw-semibold">
            <i class="bi bi-exclamation-circle me-2"></i>
            Periksa kembali input:
        </div>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif
