<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatStok extends Model
{
    use HasFactory;

    protected $table = 'riwayat_stok';
    protected $primaryKey = 'id_riwayat_stok';

    protected $fillable = [
        'id_produk',
        'id_batch_produk',
        'id_user',
        'tanggal',
        'jenis_transaksi',
        'jumlah_masuk',
        'jumlah_keluar',
        'stok_sebelum',
        'stok_sesudah',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'jumlah_masuk' => 'integer',
        'jumlah_keluar' => 'integer',
        'stok_sebelum' => 'integer',
        'stok_sesudah' => 'integer',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function batch()
    {
        return $this->belongsTo(BatchProduk::class, 'id_batch_produk', 'id_batch_produk');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}