<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pembayaran;

class CalonSantri extends Model
{
    // Nama tabel database
    protected $table = 'santris'; 

    // WAJIB DAFTARKAN SEMUA KOLOM YANG BISA DIISI DI SINI:
    protected $fillable = [
        'nama',           
        'nama_lengkap',   
        'email_santri',
        'password',
        'status',
        'status_santri',
        'jenis_kelamin',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'cita_cita',
        'hobi',
        'nomor_kk',
        'nomor_nik',
        'jumlah_saudara',
        'anak_ke',
        'no_hp_santri',
        'asal_sekolah',
        'tanggal_daftar_pesantren',
        'yang_membiayai',
        'provinsi',
        'kabupaten_kota',
        'kecamatan',
        'desa_kelurahan',
        'alamat_kampung',
        'rt_rw',
        'nama_ayah',
        'pekerjaan_ayah',
        'penghasilan_rata_rata_perbulan',
        'nama_ibu',
        'pekerjaan_ibu',
        'penghasilan_perbulan',
        'nomor_hp_orang_tua',
        'nama_pesantren_asal',
        'alamat_pesantren_asal',
        'alasan_pindah',
        'kode_pos',
        'upload_kartu_keluarga',
        'foto',
        'catatan_revisi',
        'status_kartu',
        'tgl_scan',
        'jam_scan',
        'tanggal_bayar',
        'petugas',
        'status_verifikasi',
        'waktu_verifikasi'
    ];

    /**
     * Relasi ke Tabel Pembayaran (hasOne)
     * Menghubungkan id santri dengan santri_id di tabel pembayarans
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'santri_id', 'id');
    }
}
