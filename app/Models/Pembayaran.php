<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans'; // Sesuaikan dengan tabel database Anda

    protected $fillable = [
        'santri_id',
        'metode_pembayaran', // <--- Wajib ada di sini agar metode pembayaran tersimpan!
        'bukti_transfer',
        'status_pembayaran',
        'status_verifikasi',
        'nominal_pembayaran',
        'infak_bangunan'
    ];

    /**
     * Relasi balik ke Model CalonSantri (belongsTo)
     */
    public function santri()
    {
        return $this->belongsTo(CalonSantri::class, 'santri_id', 'id');
    }
}