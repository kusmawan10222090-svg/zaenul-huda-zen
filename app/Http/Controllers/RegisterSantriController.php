<?php

namespace App\Http\Controllers;

use App\Models\CalonSantri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterSantriController extends Controller
{
    public function registerProses(Request $request)
    {
        // 1. Validasi disamakan dengan name="nama_lengkap" dari HTML
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|string|email|max:255|unique:santris,email_santri',
            'password'     => 'required|string|min:8',
        ]);

        // 2. Simpan ke database (kolom 'nama' di DB diisi dari $request->nama_lengkap)
        $santri = CalonSantri::create([
            'nama'         => $request->nama_lengkap, 
            'email_santri' => $request->email,
            'password'     => Hash::make($request->password),
            'status'       => 'draft',
        ]);

        // 3. Set sesi login manual untuk santri
        session([
            'santri_login' => true,
            'santri_id'    => $santri->id,
            'santri_nama'  => $santri->nama
        ]);

        // 4. Alihkan ke dashboard calon santri
        return redirect('/dashboard-calon-santri')->with('sukses', 'Akun berhasil dibuat! Silakan isi formulir pendaftaran.');
    }
}