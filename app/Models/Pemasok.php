<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    protected $table = 'pemasok';
    protected $primaryKey = 'id_pemasok';

    protected $fillable = [
        'nama_pemasok',
    ];

    public function batchProduk()
    {
        return $this->hasMany(
            BatchProduk::class,
            'id_pemasok',
            'id_pemasok'
        );
    }
}