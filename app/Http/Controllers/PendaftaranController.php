<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // Tambahkan ini di atas

class PendaftaranController extends Controller
{
    // ====== 1. FUNGSI BARU UNTUK MENAMPILKAN FORMULIR + AUTO FILL ======
    public function tampilFormulir()
    {
        // Kita ambil data santri yang login berdasarkan ID atau Email dari Session/Auth
        // Contoh: Mengambil data santri yang sedang login saat ini
        $santriLogin = Auth::user(); 

        // Cari data lengkapnya di database tabel calon_santri
        $pendaftaran = DB::table('calon_santri')
            ->where('email', $santriLogin->email ?? session('email_santri'))
            ->first();

        // Lempar data ke file formulir.blade.php
        return view('promie.formulir', compact('pendaftaran'));
    }


    // ====== 2. FUNGSI MILIK ABANG YANG TADI (UNTUK DAFTAR AKUN) ======
    public function registerSantri(Request $request)
    {
        // CEK DATA DARI FORM
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // SIMPAN KE DATABASE
        DB::table('calon_santri')->insert([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect('/login-santri')
            ->with('sukses', 'Akun berhasil dibuat');
    }
}
