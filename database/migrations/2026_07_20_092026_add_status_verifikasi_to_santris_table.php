<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('santris', function (Blueprint $table) {
        if (!Schema::hasColumn('santris', 'status_verifikasi')) {
            $table->string('status_verifikasi')->default('belum');
        }
        if (!Schema::hasColumn('santris', 'status_kartu')) {
            $table->string('status_kartu')->default('belum');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            // Menghapus kolom jika migrasi di-rollback
            $table->dropColumn('status_verifikasi');
        });
    }
};