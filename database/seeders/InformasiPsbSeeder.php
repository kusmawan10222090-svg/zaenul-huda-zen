<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InformasiPsb;

class InformasiPsbSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan data awal informasi PSB
        InformasiPsb::insert([
            [
                'judul_bagian' => 'Persyaratan',
                'isi_konten'   => 'Fotokopi KK, FOTO 4X3 dan dokumen pendukung lainnya.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'judul_bagian' => 'Alur Pendaftaran',
                'isi_konten'   => 'Register akun → Login → Lengkapi formulir → Upload berkas → Verifikasi admin.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'judul_bagian' => 'Jadwal Pendaftaran',
                'isi_konten'   => 'Dibuka setiap hari Semesteran Pengumuman.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'judul_bagian' => 'Pengumuman',
                'isi_konten'   => 'Informasi kegiatan penerimaan santri baru.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'judul_bagian' => 'Bantuan Admin',
                'isi_konten'   => 'Hubungi admin apabila mengalami kendala saat melakukan pendaftaran.',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}