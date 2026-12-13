<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $pengguna = User::orderBy('username')->paginate(12);
        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'owner'])],
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('pengguna.index')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $pengguna)
    {
        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($pengguna->id_user, 'id_user')],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id_user, 'id_user')],
            'role' => ['required', Rule::in(['admin', 'owner'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Jangan sampai sistem kehilangan seluruh akun Owner.
        if (strtolower((string) $pengguna->role) === 'owner' && $data['role'] !== 'owner'
            && User::whereRaw('LOWER(role) = ?', ['owner'])->count() <= 1) {
            return back()->withInput()->withErrors(['role' => 'Minimal harus ada satu akun Owner.']);
        }

        // Owner tidak boleh menurunkan role akun yang sedang dipakai hingga kehilangan akses.
        if ($pengguna->is(auth()->user()) && $data['role'] !== 'owner') {
            return back()->withInput()->withErrors(['role' => 'Role akun yang sedang digunakan tidak dapat diubah menjadi Admin.']);
        }

        $pengguna->update($data);
        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->is(auth()->user())) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if (strtolower((string) $pengguna->role) === 'owner' && User::whereRaw('LOWER(role) = ?', ['owner'])->count() <= 1) {
            return back()->with('error', 'Akun Owner terakhir tidak dapat dihapus.');
        }

        if ($pengguna->penjualan()->exists() || $pengguna->riwayatStok()->exists()) {
            return back()->with('error', 'Akun tidak dapat dihapus karena sudah memiliki riwayat transaksi atau stok.');
        }

        $pengguna->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
