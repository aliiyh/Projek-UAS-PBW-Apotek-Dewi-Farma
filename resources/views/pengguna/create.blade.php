@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('content')
@include('partials.page-header', ['heading' => 'Tambah Pengguna', 'description' => 'Buat akun dengan role Admin atau Owner.'])
<div class="page-card">
    <form method="POST" action="{{ route('pengguna.store') }}">@csrf @include('pengguna._form')</form>
</div>
@endsection
