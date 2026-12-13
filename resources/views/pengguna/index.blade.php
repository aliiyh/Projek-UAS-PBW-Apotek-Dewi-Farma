@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('content')
@include('partials.page-header', ['heading' => 'Manajemen Pengguna', 'description' => 'Kelola akun Admin dan Owner.', 'actionUrl' => route('pengguna.create'), 'actionLabel' => 'Tambah Pengguna'])
<div class="page-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>No.</th><th>Username</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($pengguna as $item)
                <tr>
                    <td>{{ $pengguna->firstItem() + $loop->index }}</td>
                    <td>{{ $item->username }}</td>
                    <td>{{ $item->email }}</td>
                    <td><span class="badge {{ strtolower($item->role) === 'owner' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($item->role) }}</span></td>
                    <td class="text-nowrap">
                        <a href="{{ route('pengguna.edit', $item->id_user) }}" class="btn btn-sm btn-outline-success">Edit</a>
                        @if(!$item->is(auth()->user()))
                        <form action="{{ route('pengguna.destroy', $item->id_user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                @include('partials.empty-state', ['colspan' => 5, 'message' => 'Belum ada akun pengguna.'])
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pengguna->links() }}
</div>
@endsection
