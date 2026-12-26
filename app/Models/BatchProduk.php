<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BatchProduk extends Model
{
    use HasFactory;

    protected $table = 'batch_produk';
    protected $primaryKey = 'id_batch_produk';

    protected $fillable = [
        'id_produk',
        'id_pemasok',
        'jumlah_awal',
        'stok_tersedia',
        'tanggal_masuk',
        'tanggal_exp',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_exp' => 'date',
        'jumlah_awal' => 'integer',
        'stok_tersedia' => 'integer',
    ];

    public function produk()
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk'
        );
    }

    public function pemasok()
    {
        return $this->belongsTo(
            Pemasok::class,
            'id_pemasok',
            'id_pemasok'
        );
    }

    public function riwayatStok()
    {
        return $this->hasMany(
            RiwayatStok::class,
            'id_batch_produk',
            'id_batch_produk'
        );
    }

    public function detailPenjualan()
    {
        return $this->hasMany(
            DetailPenjualan::class,
            'id_batch_produk',
            'id_batch_produk'
        );
    }
}
