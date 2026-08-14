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
            $table->string('status_pendaftaran')->nullable();
            $table->decimal('nominal_pendaftaran', 12, 2)->default(0);
            
            $table->string('status_syahriah')->nullable();
            $table->decimal('nominal_syahriah', 12, 2)->default(0);
            
            $table->string('status_meja')->nullable();
            $table->decimal('nominal_meja', 12, 2)->default(0);
            
            $table->string('status_kitab')->nullable();
            $table->decimal('nominal_kitab', 12, 2)->default(0);
            
            $table->string('status_jas')->nullable();
            $table->decimal('nominal_jas', 12, 2)->default(0);
            
            $table->string('status_infaq')->nullable();
            $table->decimal('nominal_infaq', 12, 2)->default(0);
            
            $table->string('status_lemari')->nullable();
            $table->decimal('nominal_lemari', 12, 2)->default(0);
            
            $table->string('status_kasur')->nullable();
            $table->decimal('nominal_kasur', 12, 2)->default(0);
            
            $table->decimal('jumlah_sudah_dibayar', 12, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn([
                'status_pendaftaran', 'nominal_pendaftaran',
                'status_syahriah', 'nominal_syahriah',
                'status_meja', 'nominal_meja',
                'status_kitab', 'nominal_kitab',
                'status_jas', 'nominal_jas',
                'status_infaq', 'nominal_infaq',
                'status_lemari', 'nominal_lemari',
                'status_kasur', 'nominal_kasur',
                'jumlah_sudah_dibayar'
            ]);
        });
    }
};