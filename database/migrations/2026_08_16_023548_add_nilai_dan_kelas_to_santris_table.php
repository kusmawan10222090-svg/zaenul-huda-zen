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
    Schema::table('santris', function (Blueprint $table) {
        $table->string('nilai_alquran')->nullable();
        $table->string('nilai_kitab')->nullable();
        $table->string('kelas')->nullable();
    });
}

public function down(): void
{
    Schema::table('santris', function (Blueprint $table) {
        $table->dropColumn(['nilai_alquran', 'nilai_kitab', 'kelas']);
    });
}
};
