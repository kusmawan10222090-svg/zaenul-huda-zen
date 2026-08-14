<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdministrasiPsb;

class AdministrasiController extends Controller
{
    // Menampilkan halaman admin untuk edit administrasi
    public function editAdmin() {
        $administrasi = AdministrasiPsb::all();
        return view('promie.administrasi-psb', compact('administrasi'));
    }

    // Menyimpan perubahan dari admin secara massal
    public function updateAll(Request $request) {
        $ids = $request->input('id', []);
        
        if($ids) {
            foreach ($ids as $key => $id) {
                AdministrasiPsb::where('id', $id)->update([
                    'kategori'         => $request->input('kategori')[$key],
                    'jenis_pembayaran' => $request->input('jenis_pembayaran')[$key],
                    'biaya'            => $request->input('biaya')[$key],
                ]);
            }
        }

        return redirect()->back()->with('success', 'Data administrasi PSB berhasil diperbarui!');
    }

    // Menyimpan data administrasi baru dari modal tambah
    public function store(Request $request) {
        $request->validate([
            'kategori' => 'required',
            'jenis_pembayaran' => 'required|string|max:255',
            'biaya' => 'required|string|max:255',
        ]);

        AdministrasiPsb::create([
            'kategori' => $request->kategori,
            'jenis_pembayaran' => $request->jenis_pembayaran,
            'biaya' => $request->biaya,
        ]);

        return redirect()->back()->with('success', 'Data administrasi baru berhasil ditambahkan!');
    }

    public function destroy($id)
{
    // Ubah bagian ini:
    $item = \App\Models\AdministrasiPsb::findOrFail($id); 
    
    $item->delete();

    return redirect()->back()->with('success', 'Data berhasil dihapus!');
}
}