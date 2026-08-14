<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StrukturPesantren;

class StrukturController extends Controller
{
    public function pimpinan()
    {
        $title = 'Pimpinan Pesantren';
        $data = StrukturPesantren::whereIn('kategori', ['Pimpinan Pesantren', 'Istri Pimpinan'])->get();
        return view('struktur-detail', compact('title', 'data'));
    }

    public function dewanKiai()
    {
        $title = 'Dewan Kiai';
        $data = StrukturPesantren::whereIn('kategori', ['Dewan Kiai', 'Istri Dewan Kiai'])->get();
        return view('struktur-detail', compact('title', 'data'));
    }

    public function pengurus()
    {
        $title = 'Pengurus Pesantren';
        $dataPutra = StrukturPesantren::where('kategori', 'Pengurus Putra')->get();
        $dataPutri = StrukturPesantren::where('kategori', 'Pengurus Santriyah')->get();
        return view('struktur-detail', compact('title', 'dataPutra', 'dataPutri'));
    }

    public function santriyah()
    {
        $title = 'Pengurus Santriyah';
        $dataPutri = StrukturPesantren::where('kategori', 'Pengurus Santriyah')->get();
        return view('struktur-detail', compact('title', 'dataPutri'));
    }

    public function indexAdmin()
    {
        $struktur = StrukturPesantren::all();
        return view('promie.struktur-admin', compact('struktur'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/struktur'), $filename);
            $fotoPath = 'images/struktur/' . $filename;
        }

        StrukturPesantren::create([
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoPath,
        ]);

        return redirect()->back()->with('sukses', 'Data pengurus baru berhasil ditambahkan!');
    }

    public function update(Request $request)
    {
        foreach ($request->id as $key => $id) {
            $item = StrukturPesantren::find($id);
            if ($item) {
                $item->update([
                    'nama' => $request->nama[$key],
                    'jabatan' => $request->jabatan[$key],
                    'deskripsi' => $request->deskripsi[$key],
                ]);

                if ($request->hasFile("foto.{$key}")) {
                    $file = $request->file("foto.{$key}");
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('images/struktur'), $filename);
                    $item->update(['foto' => 'images/struktur/' . $filename]);
                }
            }
        }

        return redirect()->back()->with('sukses', 'Data Struktur Pesantren berhasil diperbarui!');
    }
}