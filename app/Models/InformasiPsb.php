<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiPsb extends Model
{
    protected $table = 'informasi_psbs'; // Nama tabel di database
    
    protected $fillable = [
        'judul_bagian',
        'isi_konten',
    ];
}