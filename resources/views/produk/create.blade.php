@extends('layouts.app')
@section('title','Tambah Produk')
@section('content')
@include('partials.page-header',['heading'=>'Tambah Produk','description'=>'Masukkan informasi produk baru.'])
<div class="page-card">
    <form method="POST" action="{{ route('produk.store') }}">@csrf @include('produk._form',['buttonLabel'=>'Simpan Produk'])</form>
</div>
@endsection
