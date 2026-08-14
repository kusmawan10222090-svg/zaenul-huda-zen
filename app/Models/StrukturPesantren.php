<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrukturPesantren extends Model
{
    // Tambahkan baris di bawah ini
    protected $fillable = [
        'kategori', 
        'nama', 
        'jabatan', 
        'deskripsi', 
        'foto'
    ];
}