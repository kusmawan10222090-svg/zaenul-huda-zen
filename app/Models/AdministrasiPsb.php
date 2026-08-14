<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdministrasiPsb extends Model
{
    protected $fillable = [
        'kategori',
        'jenis_pembayaran',
        'biaya',
    ];
}