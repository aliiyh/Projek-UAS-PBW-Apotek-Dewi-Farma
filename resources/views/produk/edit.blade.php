@extends('layouts.app')
@section('title','Edit Produk')
@section('content')
@include('partials.page-header',['heading'=>'Edit Produk','description'=>'Perbarui informasi produk.'])
<div class="page-card">
    <form method="POST" action="{{ route('produk.update',$produk->id_produk) }}">@csrf @method('PUT') @include('produk._form',['buttonLabel'=>'Simpan Perubahan'])</form>
</div>
@endsection
