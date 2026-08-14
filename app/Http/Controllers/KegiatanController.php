<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KegiatanPondok;       // <-- INI WAJIB ADA AGAR TIDAK ERROR
use App\Models\DokumentasiKegiatan; // <-- INI WAJIB ADA AGAR TIDAK ERROR

class KegiatanController extends Controller
{
    public function detail($jenis)
    {
        // Memuat kegiatan beserta relasi dokumentasi fotonya berdasarkan slug
        $kegiatan = KegiatanPondok::with('dokumentasi')->where('slug', $jenis)->first();
        
        return view('kegiatan-detail', compact('jenis', 'kegiatan'));
    }

    public function editAdmin()
    {
        $kegiatan = KegiatanPondok::with('dokumentasi')->get();
        return view('promie.kegiatan-admin', compact('kegiatan')); 
    }

    public function updateAll(Request $request)
    {
        $ids = $request->input('id', []);
        
        if($ids) {
            foreach ($ids as $key => $id) {
                $kegiatan = KegiatanPondok::find($id);
                
                if ($kegiatan) {
                    // Update data teks saja
                    $kegiatan->update([
                        'judul' => $request->input('judul')[$key],
                        'deskripsi_atau_detail' => $request->input('deskripsi_atau_detail')[$key],
                    ]);

                    // Tangani upload banyak foto sekaligus untuk baris ini
                    if ($request->hasFile("foto.{$key}")) {
                        $files = $request->file("foto.{$key}");
                        
                        foreach ($files as $file) {
                            if ($file->isValid()) {
                                $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                                $file->move(public_path('images/kegiatan'), $filename);
                                
                                // Simpan ke tabel relasi 'dokumentasi_kegiatan'
                                DokumentasiKegiatan::create([
                                    'kegiatan_pondok_id' => $kegiatan->id,
                                    'foto' => 'images/kegiatan/' . $filename,
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // --- PROSES UPDATE KETERANGAN FOTO ---
        if ($request->has('keterangan')) {
            foreach ($request->input('keterangan') as $idDokumentasi => $teksKeterangan) {
                $dokumentasi = DokumentasiKegiatan::find($idDokumentasi);
                if ($dokumentasi) {
                    $dokumentasi->update([
                        'keterangan' => $teksKeterangan
                    ]);
                }
            }
        }

        return redirect()->back()->with('sukses', 'Perubahan dan dokumentasi berhasil disimpan!');
    }

    public function hapusFoto($id)
    {
        $dokumentasi = DokumentasiKegiatan::find($id);

        if ($dokumentasi) {
            // Hapus file fisik dari folder public
            $pathFile = public_path($dokumentasi->foto);
            if (file_exists($pathFile)) {
                @unlink($pathFile);
            }

            // Hapus record dari database
            $dokumentasi->delete();
            
            return redirect()->back()->with('sukses', 'Foto berhasil dihapus!');
        }

        return redirect()->back()->with('error', 'Foto tidak ditemukan!');
    }
}