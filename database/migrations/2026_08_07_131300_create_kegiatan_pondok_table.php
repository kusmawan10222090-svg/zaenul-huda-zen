<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Utama Kegiatan Pondok
        Schema::create('kegiatan_pondok', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug');
            $table->text('deskripsi_atau_detail')->nullable();
            // Kolom 'foto' tunggal sudah dihapus karena diganti dengan tabel relasi banyak foto di bawah
            $table->timestamps();
        });

        // 2. Tabel Relasi untuk Menyimpan Banyak Foto Dokumentasi (Bisa menampung hingga 100+ foto per kegiatan)
        Schema::create('dokumentasi_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_pondok_id')->constrained('kegiatan_pondok')->onDelete('cascade');
            $table->string('foto');
            $table->string('keterangan')->nullable(); // <-- Kolom keterangan untuk teks di bawah foto
            $table->timestamps();
        });

        // 3. Seeder Data Awal Kegiatan
        DB::table('kegiatan_pondok')->insert([
            [
                'judul' => 'Kegiatan Harian Santri',
                'slug' => 'harian',
                'deskripsi_atau_detail' => 'Berikut adalah rangkaian jadwal dan rutinitas kegiatan harian santri di lingkungan Pondok Pesantren.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Kegiatan Mingguan Santri',
                'slug' => 'mingguan',
                'deskripsi_atau_detail' => 'Kegiatan mingguan yang rutin dilaksanakan untuk melatih kebersamaan dan keterampilan santri.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Kegiatan Bulanan Santri',
                'slug' => 'bulanan',
                'deskripsi_atau_detail' => 'Agenda rutin bulanan yang diselenggarakan oleh pengurus pesantren.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Kegiatan Tahunan Santri',
                'slug' => 'tahunan',
                'deskripsi_atau_detail' => 'Agenda besar tahunan pondok pesantren.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_kegiatan');
        Schema::dropIfExists('kegiatan_pondok');
    }
};