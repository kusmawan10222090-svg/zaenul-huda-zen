<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonSantri; // Model data santri
use App\Models\Pembayaran;  // Model data pembayaran

class KonfirmasiController extends Controller
{
    public function index()
    {
        // Mengambil data calon santri dengan pagination
        $calon_santri = CalonSantri::paginate(10);
        
        // Mengarahkan ke file view konfirmasi pendaftaran
        return view('promie.konfirmasi-pendaftaran', compact('calon_santri'));
    }

    // FUNGSI UNTUK VERIFIKASI LANGSUNG SISA AKUN
    public function verifikasiAkun($id)
    {
        // 1. Cari data berdasarkan ID
        $santri = CalonSantri::findOrFail($id);

        // 2. Ubah status menjadi 'setuju'
        $santri->status = 'setuju';
        $santri->save();

        // 3. Kembalikan ke halaman tabel dengan pesan sukses
        return redirect()->back()->with('sukses', 'Akun ' . $santri->nama . ' berhasil diverifikasi!');
    }

    // FUNGSI UNTUK MENYIMPAN UPLOAD BUKTI TRANSFER & METODE PEMBAYARAN DARI SANTRI
    public function uploadBukti(Request $request)
    {
        // 1. Tangkap metode pembayaran dari form
        $metode = $request->input('metode_pembayaran', 'Transfer Bank');

        // 2. Validasi input
        $rules = [
            'metode_pembayaran' => 'required|string',
        ];

        if ($metode === 'Transfer Bank') {
            $rules['bukti_transfer'] = 'required|image|mimes:jpeg,jpg,png|max:5120';
        } else {
            $rules['bukti_transfer'] = 'nullable|image|mimes:jpeg,jpg,png|max:5120';
        }

        $request->validate($rules);

        $id_santri = session('santri_id');
        $namaFile = null;

        // 3. Simpan file jika ada yang di-upload
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('bukti_transfer', $namaFile, 'public');
        }

        // Ambil data pembayaran lama jika ada
        $pembayaranLama = Pembayaran::where('santri_id', $id_santri)->first();
        $fotoSimpan = $namaFile ?? ($pembayaranLama->bukti_transfer ?? null);

        // Pertahankan status pembayaran lama jika sudah ada, agar tidak otomatis mereset jadi 'belum setuju'
        $statusPembayaranBaru = $pembayaranLama ? $pembayaranLama->status_pembayaran : 'belum setuju';

        // 4. SIMPAN/UPDATE KE TABEL 'pembayarans' TANPA MERUSAK STATUS LAMA
        Pembayaran::updateOrCreate(
            ['santri_id' => $id_santri],
            [
                'metode_pembayaran' => $metode,
                'bukti_transfer'    => $fotoSimpan,
                'status_pembayaran' => $statusPembayaranBaru
            ]
        );

        return redirect()->back()->with('sukses', 'Metode & bukti pembayaran berhasil dikirim!');
    }

    // FUNGSI AJAX UNTUK MEMPERBARUI STATUS PEMBAYARAN DI PANEL ADMIN
    public function updateStatusAjax(Request $request, $id)
    {
        // Simpan atau perbarui langsung ke tabel 'pembayarans' berdasarkan santri_id
        \App\Models\Pembayaran::updateOrCreate(
            ['santri_id' => $id],
            ['status_pembayaran' => $request->status]
        );

        return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui!']);
    }

    // FUNGSI BARU UNTUK MENYIMPAN KEPUTUSAN ADMIN (SETUJU / REVISI) & CATATAN
    public function simpanKeputusan(Request $request, $id)
    {
        // 1. Validasi input dari form admin
        $request->validate([
            'status' => 'required|string',
            'catatan_admin' => 'nullable|string',
        ]);

        // 2. Cari data calon santri berdasarkan ID
        $santri = CalonSantri::findOrFail($id);

        // 3. Update status dan catatan
        $santri->status = $request->status; // Menyimpan status (misal: 'valid' atau 'revisi')
        $santri->catatan_admin = $request->catatan_admin;
        $santri->save();

        // 4. Arahkan kembali ke halaman daftar/tabel utama setelah tersimpan
        return redirect()->route('admin.konfirmasi.index')->with('sukses', 'Keputusan formulir berhasil disimpan!');
    }
}