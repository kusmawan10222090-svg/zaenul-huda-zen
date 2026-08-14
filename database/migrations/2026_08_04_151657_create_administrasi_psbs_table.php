<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('administrasi_psbs', function (Blueprint $table) {
            $table->id();
            $table->string('kategori')->nullable();          // Kolom untuk kategori: 'pokok' atau 'fasilitas'
            $table->string('jenis_pembayaran')->nullable(); // Kolom untuk jenis pembayaran
            $table->string('biaya')->nullable();            // Kolom untuk nominal biaya (bisa angka atau teks)
            $table->timestamps();
        });

        // Masukkan data awal secara otomatis saat migrasi dijalankan (tanpa kolom keterangan)
        DB::table('administrasi_psbs')->insert([
            ['kategori' => 'pokok', 'jenis_pembayaran' => 'Biaya pendaftaran santri baru', 'biaya' => '200000', 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pokok', 'jenis_pembayaran' => 'Syahriah bulanan', 'biaya' => '450000', 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pokok', 'jenis_pembayaran' => 'Meja belajar', 'biaya' => '50000', 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pokok', 'jenis_pembayaran' => 'Kitab umum', 'biaya' => '50000', 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pokok', 'jenis_pembayaran' => 'Jas almamater', 'biaya' => '185000', 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pokok', 'jenis_pembayaran' => 'Infaq bangunan', 'biaya' => 'Seikhlasnya', 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'fasilitas', 'jenis_pembayaran' => 'Lemari pakaian', 'biaya' => '500000', 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'fasilitas', 'jenis_pembayaran' => 'Kasur', 'biaya' => '200000', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrasi_psbs');
    }
};