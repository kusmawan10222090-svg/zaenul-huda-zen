<?php

// Ini adalah Controller tiruan Laravel untuk project Zaenul Huda Zen
class PendaftaranController 
{
    // 1. Fungsi untuk menampilkan halaman form pendaftaran
    public function index() {
        // Di Laravel, ini artinya memanggil file resources/views/daftar.blade.php
        return "Menampilkan halaman daftar.blade.php"; 
    }

    // 2. Fungsi untuk menangkap data ketika tombol "Kirim" diklik
    public function store() {
        // Di Laravel, kita menangkap data berdasarkan atribut name="..." yang ada di HTML
        $desa   = $_POST['desa'];   // Menangkap input DESA/KELURAHAN
        $alamat = $_POST['alamat']; // Menangkap input ALAMAT KAMPUNG/DUSUN

        // Di sini nanti Laravel akan memasukkan datanya ke database MySQL secara otomatis
        // Contoh perintah aslinya nanti: DB::table('pendaftar')->insert([...]);

        return "Data Desa: " . $desa . " dan Alamat: " . $alamat . " Berhasil Disimpan ke Database!";
    }
}