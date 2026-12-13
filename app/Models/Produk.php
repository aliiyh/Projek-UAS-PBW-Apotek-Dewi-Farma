<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'kode_produk',
        'nama_produk',
        'satuan',
        'harga_jual',
        'stok',
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
        'stok' => 'integer',
    ];

    // Produk terhubung dengan satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // Satu produk dapat memiliki banyak batch
    public function batch()
    {
        return $this->hasMany(BatchProduk::class, 'id_produk', 'id_produk');
    }

    // Satu produk dapat memiliki banyak riwayat stok
    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'id_produk', 'id_produk');
    }

    // Satu produk dapat muncul pada banyak detail penjualan
    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_produk', 'id_produk');
    }
}