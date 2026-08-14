<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumentasiKegiatan extends Model
{
    protected $table = 'dokumentasi_kegiatan';

    protected $fillable = [
        'kegiatan_pondok_id',
        'foto',
        'keterangan', // <-- Tambahkan ini
    ];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(KegiatanPondok::class, 'kegiatan_pondok_id');
    }
}