<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasi_psbs', function (Blueprint $table) {
            $table->id();
            $table->string('judul_bagian')->nullable();
            $table->text('isi_konten')->nullable();
            $table->timestamps();
        });

        // Menambahkan data awal termasuk Hubungi Admin
        DB::table('informasi_psbs')->insert([
            [
                'judul_bagian' => 'Persyaratan Pendaftaran',
                'isi_konten' => 'Menyerahkan fotokopi ijazah, akta kelahiran, dan kartu keluarga.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul_bagian' => 'Alur Pendaftaran',
                'isi_konten' => '1. Mendaftar online\n2. Melengkapi berkas\n3. Tes seleksi\n4. Daftar ulang.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul_bagian' => 'Jadwal Pendaftaran',
                'isi_konten' => 'Gelombang 1: Januari - Maret\nGelombang 2: April - Juni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul_bagian' => 'Hubungi Admin / Bantuan',
                'isi_konten' => 'Jika ada kendala pendaftaran, silakan hubungi admin melalui WhatsApp di nomor 081234567890.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('informasi_psbs');
    }
};