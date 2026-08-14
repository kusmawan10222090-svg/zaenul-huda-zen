<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('struktur_pesantrens', function (Blueprint $table) {
            $table->id();
            $table->string('kategori'); // Pimpinan Pesantren, Dewan Kiai, Pengurus Pesantren
            $table->string('nama');     // Nama lengkap beserta gelar
            $table->string('jabatan');  // Jabatan atau keterangan
            $table->text('deskripsi')->nullable(); // Deskripsi atau keterangan tambahan
            $table->string('foto')->nullable(); // Path foto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('struktur_pesantrens');
    }
};