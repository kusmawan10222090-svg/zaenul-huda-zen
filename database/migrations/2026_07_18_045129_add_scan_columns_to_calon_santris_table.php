<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('santris', function (Blueprint $table) {
        $table->date('tgl_scan')->nullable();
        $table->time('jam_scan')->nullable();
        $table->string('petugas')->nullable(); // Menambahkan kolom petugas
    });
}

public function down()
{
    Schema::table('santris', function (Blueprint $table) {
        $table->dropColumn(['tgl_scan', 'jam_scan', 'petugas']);
    });
}
};
