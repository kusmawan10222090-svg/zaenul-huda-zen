<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\DokumentasiKegiatan; // <--- PASTIKAN BARIS INI ADA

class KegiatanPondok extends Model
{
    protected $table = 'kegiatan_pondok';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi_atau_detail',
    ];

    public function dokumentasi(): HasMany
    {
        return $this->hasMany(DokumentasiKegiatan::class, 'kegiatan_pondok_id');
    }
}