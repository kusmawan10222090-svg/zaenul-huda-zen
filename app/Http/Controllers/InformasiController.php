<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiPsb; 
use App\Models\AdministrasiPsb; // <-- Ditambahkan agar variabel $administrasi dikenali

class InformasiController extends Controller
{
    // 1. Menampilkan di halaman utama (Frontend)
    public function index() {
        $informasi = InformasiPsb::all(); 
        $administrasi = AdministrasiPsb::all(); // <-- Mengambil data administrasi dari database
        
        $set = (object) [
            'nama_ponpes' => 'Pesantren Zaenul Huda',
            'no_telp'     => '6281234567890',
            'alamat'      => 'Jl. Pesantren No. 1 contoh'
        ];
    
       return view('beranda', compact('informasi', 'administrasi', 'set')); 
    }

    // 2. Menampilkan halaman admin kelola informasi (FUNGSI YANG HILANG)
    public function editAdmin() {
        $informasi = InformasiPsb::all();
        
        // Memanggil file view yang berada di folder resources/views/promie/
        return view('promie.informasi-persyaratan', compact('informasi')); 
    }

    // 3. Menyimpan perubahan secara massal dari form admin
    public function updateAll(Request $request) {
        $ids = $request->input('id', []);
        
        foreach ($ids as $key => $id) {
            InformasiPsb::where('id', $id)->update([
                'judul_bagian' => $request->input('judul_bagian')[$key],
                'isi_konten'   => $request->input('isi_konten')[$key],
            ]);
        }

        return redirect()->back()->with('success', 'Semua konten berhasil diperbarui!');
    }
}