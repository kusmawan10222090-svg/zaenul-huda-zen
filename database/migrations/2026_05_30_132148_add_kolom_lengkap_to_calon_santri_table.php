<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('status_santri', 20)->default('BARU');
            $table->string('nama', 150);
            $table->string('jenis_kelamin', 20)->nullable();
            $table->string('agama', 30)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('cita_cita', 100)->nullable();
            $table->string('hobi', 100)->nullable();
            $table->string('nomor_kk', 16)->nullable();
            $table->string('nomor_nik', 16)->nullable();
            $table->string('jumlah_saudara', 20)->nullable();
            $table->string('anak_ke', 20)->nullable();
            $table->string('no_hp_santri', 20)->nullable();
            $table->string('email_santri', 100)->unique();
            $table->string('password', 255);
            $table->string('asal_sekolah', 150)->nullable();
            $table->date('tanggal_daftar_pesantren')->nullable();
            $table->string('yang_membiayai', 50)->nullable();

            // DOMISILI
            $table->string('provinsi', 100)->nullable();
            $table->string('kabupaten_kota', 100)->nullable(); 
            $table->string('kecamatan', 100)->nullable();
            $table->string('desa_kelurahan', 100)->nullable();
            $table->string('alamat_kampung', 255)->nullable();
            $table->string('rt_rw', 20)->nullable();

            // ORANG TUA
            $table->string('nama_ayah', 150)->nullable();
            $table->string('pekerjaan_ayah', 100)->nullable();
            $table->string('penghasilan_rata_rata_perbulan', 50)->nullable();
            $table->string('nama_ibu', 150)->nullable();
            $table->string('pekerjaan_ibu', 100)->nullable();
            $table->string('penghasilan_perbulan', 50)->nullable();
            $table->string('nomor_hp_orang_tua', 20)->nullable();

            // PINDAHAN
            $table->string('nama_pesantren_asal', 150)->nullable();
            $table->text('alamat_pesantren_asal')->nullable();
            $table->string('alasan_pindah', 255)->nullable();

            // BERKAS
            $table->string('kode_pos', 10)->nullable();
            $table->string('upload_kartu_keluarga', 255)->nullable();

            // STATUS SELEKSI
            $table->string('status', 50)->default('draft');
            $table->text('catatan_revisi')->nullable();
            $table->string('status_pembayaran', 50)->default('belum_bayar');
            $table->string('status_administrasi', 50)->default('Belum');
            $table->string('status_tes_quran', 50)->default('Menunggu');
            $table->string('status_tes_wawancara', 50)->default('Menunggu');
            $table->string('status_tes_kitab', 50)->default('Menunggu');

            $table->timestamps();
        });

        // BUAT TABEL SETTINGS
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 191)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // ISI DATA SETTINGS BAWAAN
        DB::table('settings')->insert([
            ['key' => 'status_pengumuman', 'value' => 'tutup', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_kelulusan', 'value' => 'Selamat! Anda dinyatakan LULUS seleksi penerimaan santri baru.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_informasi', 'value' => 'Panduan awal prosedur daftar ulang santri.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_tes_kitab', 'value' => 'Materi yang diujikan untuk santri pindahan meliputi ketepatan membaca kitab gundul.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_jadwal', 'value' => 'Pendaftaran ulang dilaksanakan pada tanggal 1 s/d 10 Juli 2026.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_syarat', 'value' => 'Membawa berkas scan asli Kartu Keluarga (KK).', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_pembayaran', 'value' => 'Rincian biaya masuk dan nomor rekening resmi yayasan.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_perlengkapan', 'value' => 'Daftar perlengkapan pakaian ibadah yang wajib dibawa.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_peraturan', 'value' => 'Tata tertib dan peraturan santri selama berada di dalam asrama.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_masuk_pondok', 'value' => 'Jadwal kedatangan santri baru ke asrama.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'text_kontak', 'value' => 'Nomor layanan WhatsApp resmi panitia PSB.', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('santris');
        Schema::dropIfExists('settings');
    }
};