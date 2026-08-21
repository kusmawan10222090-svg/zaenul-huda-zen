<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonSantri; // Sesuai dengan nama file di folder Models

class AdminController extends Controller
{
    public function seleksiKelas()
    {
        // Menggunakan CalonSantri sesuai nama Model Anda
        $santris = CalonSantri::all(); 

        return view('promie.admin-seleksi-kelas', compact('santris'));
    }

    public function updateTesSantri(Request $request, $id)
    {
        $santri = CalonSantri::findOrFail($id);
        
        $santri->nilai_alquran = $request->nilai_alquran;
        $santri->nilai_kitab = $request->nilai_kitab;
        $santri->kelas = $request->kelas;
        
        // Tambahkan baris ini agar status seleksi otomatis menjadi 'lulus'
        $santri->status_seleksi = 'lulus'; 
        
        $santri->save();

        return redirect()->back()->with('success', 'Data tes & penempatan berhasil disimpan!');
    }
}