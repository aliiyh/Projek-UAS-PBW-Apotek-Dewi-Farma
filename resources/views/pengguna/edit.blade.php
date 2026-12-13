@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('content')
@include('partials.page-header', ['heading' => 'Edit Pengguna', 'description' => 'Perbarui data akun dan hak akses.'])
<div class="page-card">
    <form method="POST" action="{{ route('pengguna.update', $pengguna->id_user) }}">@csrf @method('PUT') @include('pengguna._form')</form>
</div>
@endsection
