<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\CalonSantri; 

class LoginSantriController extends Controller
{
    // Menampilkan halaman form login santri
    public function index()
    {
        return view('login-santri'); 
    }

    // Memproses data ketika tombol LOGIN diklik
    public function loginSantriProses(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cari data santri berdasarkan email di database
        $santri = CalonSantri::where('email_santri', $request->email)->first();

        // 3. Cek apakah santri terdaftar dan password-nya cocok
        if ($santri && Hash::check($request->password, $santri->password)) {
            session()->regenerate();
            
            // Simpan session khusus santri agar tidak bentrok dengan admin
            session([
                'santri_login' => true,
                'santri_id'    => $santri->id,
                'santri_nama'  => $santri->nama,
            ]);
            session()->save();

            // 🚀 KEMBALI KE DASHBOARD UTAMA: Langsung masuk ke /dashboard-calon-santri
            // Supaya santri (seperti Angga) bisa melihat status verifikasi berkas dan ringkasan datanya
            return redirect('/dashboard-calon-santri')->with('sukses', 'Selamat datang kembali!');
        }

        // Jika data tidak cocok, kembalikan dengan pesan error
        return redirect()->back()->with('gagal', 'Email atau Password salah, Bang!');
    }

    // Proses Logout Santri
    public function logout()
    {
        session()->forget(['santri_login', 'santri_id', 'santri_nama']);
        return redirect('/login-santri')->with('sukses', 'Berhasil keluar akun.');
    }
}
