<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanArsip extends Model
{
    protected $table = 'pengaturan_arsip';

    protected $fillable = [
        'periode_bulan',
    ];
}
