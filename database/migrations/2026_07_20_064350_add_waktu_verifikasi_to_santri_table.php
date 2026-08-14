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
       // Pastikan nama tabel di sini adalah 'santris'
Schema::table('santris', function (Blueprint $table) {
    $table->timestamp('waktu_verifikasi')->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->dropColumn('waktu_verifikasi');
        });
    }
};
