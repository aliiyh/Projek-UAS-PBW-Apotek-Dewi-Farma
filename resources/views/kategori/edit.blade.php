@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
@include('partials.page-header', ['heading' => 'Edit Kategori', 'description' => 'Perbarui nama kategori produk.'])
<div class="page-card" style="max-width:640px">
    <form method="POST" action="{{ route('kategori.update', $kategori->id_kategori) }}">
        @csrf @method('PUT')
        <label class="form-label">Nama Kategori</label>
        <input name="nama_kategori" class="form-control mb-3" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required maxlength="100">
        <button class="btn btn-green">Simpan Perubahan</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-light border">Batal</a>
    </form>
</div>
@endsection
