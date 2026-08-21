<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->nullable();
            $table->string('metode_pembayaran')->nullable();
            $table->string('bukti_transfer')->nullable(); // Tambahkan baris ini
            $table->decimal('jumlah', 12, 2)->nullable();
            $table->string('status_pembayaran')->default('belum setuju'); // Sesuaikan dengan controller
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};