
@extends('layouts.app')

@section('title', 'Pengaturan Arsip')

@section('content')

@include('partials.page-header', [
    'heading' => 'Pengaturan Arsip',
    'description' => 'Atur periode penyimpanan tampilan data operasional.'
])

{{-- Informasi pengarsipan --}}
<div class="page-card mb-4">
    <h6 class="fw-bold mb-2">Tentang Pengarsipan Otomatis</h6>
    <p class="text-muted mb-0">
        Data operasional yang melewati periode aktif akan ditampilkan
        dalam menu arsip. Data lama tetap tersimpan di database dan
        dapat dibuka kembali melalui website.
    </p>
</div>

{{-- Form pengaturan periode --}}
<div class="page-card">
    <h6 class="fw-bold mb-3">Periode Pengarsipan</h6>

    <form action="{{ route('pengaturan-arsip.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="periode_bulan" class="form-label">
                Pilih Periode Pengarsipan Otomatis
            </label>

            <select name="periode_bulan" id="periode_bulan"
                class="form-select" required>

                <option value="1"
                    {{ old('periode_bulan', $pengaturan->periode_bulan ?? 3) == 1 ? 'selected' : '' }}>
                    1 Bulan
                </option>

                <option value="3"
                    {{ old('periode_bulan', $pengaturan->periode_bulan ?? 3) == 3 ? 'selected' : '' }}>
                    3 Bulan
                </option>

                <option value="6"
                    {{ old('periode_bulan', $pengaturan->periode_bulan ?? 3) == 6 ? 'selected' : '' }}>
                    6 Bulan
                </option>

                <option value="12"
                    {{ old('periode_bulan', $pengaturan->periode_bulan ?? 3) == 12 ? 'selected' : '' }}>
                    12 Bulan
                </option>
            </select>

            @error('periode_bulan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>
            Pengaturan ini berlaku untuk data operasional.
            Data Produk dan Kategori tidak termasuk dalam pengarsipan.
        </div>

        <button type="submit" class="btn btn-green">
            <i class="bi bi-save me-1"></i>
            Simpan Pengaturan
        </button>
    </form>
</div>

@endsection
