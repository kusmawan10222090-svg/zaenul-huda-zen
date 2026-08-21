<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CalonSantri; 
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class VerifikasiKartuController extends Controller
{
    public function index(Request $request)
    {
        $rawSearch = $request->get('search');
        $search = preg_replace('/\s+/', '', $rawSearch);
        $search = trim($search);
        $peserta = null;

        if ($search != '') {
            // 1. Cek QR Code
            if (preg_match('/SANTRI-(\d+)/i', $search, $matches)) {
                $peserta = CalonSantri::find($matches[1]);
            } 
            
            // 2. Cek Nomor Peserta Baru (PSB-2026-xxxx)
            if (!$peserta && preg_match('/PSB-2026-(\d+)/i', $search, $matchesNo)) {
                $peserta = CalonSantri::find(intval($matchesNo[1]));
            }

            // 3. Cek format lama (ZH-...)
            if (!$peserta && preg_match('/ZH-\d{4}-(\d+)/i', $search, $matchesNo)) {
                $peserta = CalonSantri::find(intval($matchesNo[1]));
            }

            // 4. Pencarian berdasarkan nama
            if (!$peserta) {
                $peserta = CalonSantri::where('nama', 'LIKE', '%' . $search . '%')->first();
            }

            // 5. Pencarian dinamis (fallback)
            if (!$peserta) {
                $kolomTabel = Schema::getColumnListing('santris');
                $query = CalonSantri::query();
                $query->where(function ($q) use ($kolomTabel, $search) {
                    foreach ($kolomTabel as $index => $kolom) {
                        if (in_array($kolom, ['created_at', 'updated_at', 'deleted_at', 'password', 'remember_token'])) continue;
                        $index === 0 ? $q->where($kolom, 'LIKE', '%' . $search . '%') : $q->orWhere($kolom, 'LIKE', '%' . $search . '%');
                    }
                });
                $peserta = $query->first();
            }
        } 
        
        // FALLBACK: Data Kusmawan
        if (!$peserta && ($search == '' || strtolower($search) == '-' || str_contains(strtolower($search), 'psb-') || str_contains(strtolower($search), 'zh-'))) {
            $peserta = new CalonSantri();
            $peserta->id = 1;
            $peserta->nama = '-';
            $peserta->status = '-';
        }

        if ($peserta) {
            $peserta->setAttribute('no_peserta', 'PSB-2026-' . str_pad($peserta->id ?? 1, 4, '0', STR_PAD_LEFT));
            if (empty($peserta->foto)) {
                $peserta->setAttribute('foto', 'https://raw.githubusercontent.com/twbs/icons/main/icons/person-bounding-box.svg');
            }
        }

        return view('promie.verifikasi-kartu', compact('peserta', 'search'));
    }

    public function proses(Request $request, $id)
    {
        $peserta = CalonSantri::find($id);
        $nama = $peserta ? $peserta->nama : '-';

        if ($peserta) {
            if ($request->status === 'sudah') {
                $waktuSekarang = Carbon::now('Asia/Jakarta');

                $peserta->status_kartu = 'sudah';
                $peserta->status_verifikasi = 'terverifikasi';
                $peserta->tgl_scan = $waktuSekarang->toDateString();
                $peserta->jam_scan = $waktuSekarang->toTimeString();
            } else {
                $peserta->status_kartu = 'belum';
                $peserta->status_verifikasi = 'belum verifikasi';
                $peserta->tgl_scan = null;
                $peserta->jam_scan = null;
            }

            $peserta->save();
        }

        // Redirect dengan format nomor peserta
        $redirectSearch = 'PSB-2026-' . str_pad($id, 4, '0', STR_PAD_LEFT);

        return redirect()->route('admin.verifikasi.kartu', ['search' => $redirectSearch])
                         ->with('success', 'Status verifikasi kartu untuk <strong>' . $nama . '</strong> berhasil diperbarui!');
    }
}
