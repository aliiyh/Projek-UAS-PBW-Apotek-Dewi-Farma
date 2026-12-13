<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Primary key tabel users
    protected $primaryKey = 'id_user';

    // Kolom yang boleh diisi
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    // Kolom yang disembunyikan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Konfigurasi tipe data
    protected $casts = [
        'password' => 'hashed',
    ];

    // Satu pengguna dapat memiliki banyak transaksi penjualan
public function penjualan()
{
    return $this->hasMany(Penjualan::class, 'id_user', 'id_user');
}

// Satu pengguna dapat memiliki banyak riwayat stok
public function riwayatStok()
{
    return $this->hasMany(RiwayatStok::class, 'id_user', 'id_user');
}

}
