<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonSantri; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\Mail\StatusPendaftaranSantriMail;
use Carbon\Carbon;

class DashboardAdminController extends Controller
{
    // =========================================================================
    // I. PANEL DASHBOARD UTAMA ADMIN
    // =========================================================================

    public function adminDashboard()
    {
        // HANYA mengambil data yang nama atau NIK-nya tidak kosong / bukan default sampah
        $all_santri = CalonSantri::whereNotNull('nama')
                        ->where('nama', '!=', '')
                        ->where('nomor_nik', '!=', '0')
                        ->orderBy('created_at', 'desc')
                        ->get();

        $statistik = [
            // Hitung total hanya untuk data valid yang sudah mengisi pendaftaran
            'total'      => CalonSantri::whereNotNull('nama')->where('nama', '!=', '')->count(),
            'pending'    => CalonSantri::whereIn('status', ['pending', 'menunggu', 'proses'])->whereNotNull('nama')->count(),
            'disetujui'  => CalonSantri::where('status', 'disetujui')->count(),
            'ditolak'    => CalonSantri::where('status', 'ditolak')->count(),
            'perbaikan'  => CalonSantri::where(function($q) {
                            $q->where('status_berkas', 'revisi')
                              ->orWhere('status_administrasi', 'perbaikan');
                           })->count(),
            'sudah_scan' => CalonSantri::whereRaw("status_kartu = 'sudah' OR tgl_scan IS NOT NULL")->count(),
        ];

        return view('promie.admin-dashboard', compact('all_santri', 'statistik'));
    }

    public function detailSantri($id)
    {
        $santri = CalonSantri::findOrFail($id);
        return view('promie.detail-santri', compact('santri'));
    }

    public function qrSantri($id)
    {
        if (!session('admin_login')) {
            return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        }

        $santri = CalonSantri::findOrFail($id);

        return response()->view('promie.qr-santri', compact('santri'));
    }

    // =========================================================================
    // II. PROSES SCAN & VERIFIKASI KARTU
    // =========================================================================

    public function verifikasiKartu(Request $request)
{
    $search = $request->input('search');
    $peserta = null;

    if ($search) {
        // 1. Cari data santri berdasarkan No. Peserta, NIK, atau ID
        $peserta = CalonSantri::where('no_peserta', $search)
                    ->orWhere('nomor_nik', $search)
                    ->orWhere('id', $search)
                    ->first();

        // 2. Jika santri ditemukan, LANGSUNG VERIFIKASI & SINKRONKAN OTOMATIS
        if ($peserta) {
            // Ambil waktu realtime Asia/Jakarta
            $waktuSekarang = Carbon::now('Asia/Jakarta');

            if ($peserta->status_kartu !== 'sudah') {
                // Update status verifikasi & catat jam scan realtime WIB
                $peserta->status_kartu      = 'sudah';
                $peserta->status_verifikasi = 'terverifikasi';
                
                // Gunakan format() langsung untuk memastikan string jam tepat (HH:mm:ss)
                $peserta->tgl_scan          = $waktuSekarang->format('Y-m-d'); 
                $peserta->jam_scan          = $waktuSekarang->format('H:i:s');
                $peserta->save();

                // Format tampilan tanggal & jam untuk notifikasi
                $jamFormatted = $waktuSekarang->format('H:i');
                $tglFormatted = $waktuSekarang->format('d-m-Y');

                // Notifikasi Sukses Baru Scan
                session()->flash('success', '✨ <b>Kartu Berhasil Discan!</b> Santri <b>' . e($peserta->nama) . '</b> terverifikasi pada <b>' . $tglFormatted . ' jam ' . $jamFormatted . ' WIB</b>.');
            } else {
                // Format jam lama jika sudah pernah scan (mencegah error parse)
                $tglFormat = $peserta->tgl_scan ? Carbon::parse($peserta->tgl_scan)->format('d-m-Y') : '-';
                $jamFormat = $peserta->jam_scan ? Carbon::parse($peserta->jam_scan)->format('H:i') : '-';

                // Notifikasi jika ternyata sudah pernah discan sebelumnya
                session()->flash('success', 'ℹ️ Santri <b>' . e($peserta->nama) . '</b> sudah pernah diverifikasi sebelumnya pada <b>' . $tglFormat . ' jam ' . $jamFormat . ' WIB</b>.');
            }
        } else {
            // Notifikasi jika data QR/Input tidak ada di database
            session()->flash('error', '❌ Peserta dengan kata kunci <b>' . e($search) . '</b> tidak ditemukan.');
        }
    }

    return view('admin.verifikasi_kartu', compact('peserta', 'search'));
}

    // Method cadangan jika ingin ubah status manual via dropdown
    public function prosesVerifikasiKartu(Request $request, $id)
    {
        $santri = CalonSantri::findOrFail($id);
        
        $statusInput = $request->input('status'); 

        if ($statusInput === 'sudah') {
            $waktuSekarang              = Carbon::now('Asia/Jakarta');
            $santri->status_kartu       = 'sudah';
            $santri->status_verifikasi  = 'terverifikasi';
            $santri->tgl_scan           = $waktuSekarang->toDateString();
            $santri->jam_scan           = $waktuSekarang->toTimeString();
        } else {
            $santri->status_kartu       = 'belum';
            $santri->status_verifikasi  = 'belum verifikasi';
            $santri->tgl_scan           = null;
            $santri->jam_scan           = null;
        }

        $santri->save();

        return redirect()->back()->with('success', '✨ Status verifikasi kartu peserta berhasil diperbarui!');
    }

    public function indexVerifikasiKartu(Request $request)
    {
        $search = $request->input('search');
        $peserta = null;
        $hasilScan = false;

        if ($search) {
            $hasilScan = true;
            $numericId = (int) preg_replace('/[^0-9]/', '', $search); 
            $cleanId = ltrim(substr($search, -4), '0');

            $peserta = CalonSantri::where('id', $numericId)
                         ->orWhere('id', $numericId % 10000)
                         ->orWhere('id', $cleanId)
                         ->orWhere('nama', 'like', "%{$search}%")
                         ->orWhere('nomor_nik', 'like', "%{$search}%")
                         ->first();
        } else {
            $peserta = CalonSantri::orderBy('id', 'desc')->first();
        }

        if ($hasilScan && $peserta && $peserta->status_kartu !== 'sudah') {
            $waktuSekarang = Carbon::now('Asia/Jakarta');

            $peserta->status_kartu = 'sudah';
            $peserta->status_verifikasi = 'terverifikasi';
            $peserta->tgl_scan = $waktuSekarang->toDateString();
            $peserta->jam_scan = $waktuSekarang->toTimeString();
            $peserta->save();

            session()->flash('success', 'Kartu peserta <strong>' . e($peserta->nama) . '</strong> berhasil diverifikasi pada <strong>' . $waktuSekarang->format('d-m-Y H:i') . ' WIB</strong>.');
        }

        return view('promie.verifikasi-kartu', compact('peserta', 'search'));
    }

    public function prosesScanQr($id)
    {
        $santri = CalonSantri::findOrFail($id);
        
        $santri->status_verifikasi = 'terverifikasi';
        $santri->save();

        return redirect()->route('admin.calon-santri')->with('sukses', '✨ Status verifikasi ' . $santri->nama . ' berhasil diperbarui!');
    }

    // =========================================================================
    // III. VERIFIKASI BERKAS & HASIL SELEKSI
    // =========================================================================

    public function konfirmasiPendaftaran($id, $aksi)
    {
        $santri = CalonSantri::findOrFail($id);
        $statusEmail = 'Diperbarui';

        if ($aksi == 'setuju') {
            $santri->status = 'disetujui';
            $santri->status_berkas = 'valid';
            $santri->status_administrasi = 'lulus'; 
            $pesan = '✨ Berhasil menyetujui berkas pendaftaran ' . $santri->nama;
            $statusEmail = 'Disetujui';
        } elseif ($aksi == 'tolak') {
            $santri->status = 'ditolak';
            $santri->status_berkas = 'ditolak';
            $santri->status_administrasi = 'ditolak'; 
            $pesan = '❌ Berkas pendaftaran ' . $santri->nama . ' ditolak untuk diperbaiki.';
            $statusEmail = 'Ditolak';
        } else {
            return redirect()->back()->with('error', 'Aksi tidak valid!');
        }

        $santri->save();
        $this->kirimEmailStatusPendaftaran($santri, $statusEmail, $pesan);
        return redirect()->back()->with('sukses', $pesan);
    }

    public function updateStatusUjian(Request $request, $id)
    {
        $request->validate([
            'status_administrasi'  => 'required|string|max:50',
            'status_tes_quran'     => 'required|string|max:50',
            'status_tes_wawancara' => 'required|string|max:50',
            'status_tes_kitab'     => 'nullable|string|max:50',
            'catatan_perbaikan'    => 'nullable|string|max:1000',
        ]);

        $santri = CalonSantri::findOrFail($id);
        
        $santri->status_administrasi  = $request->input('status_administrasi');
        $santri->status_tes_quran     = $request->input('status_tes_quran');
        $santri->status_tes_wawancara = $request->input('status_tes_wawancara');
        
        if ($request->has('status_tes_kitab')) {
            $santri->status_tes_kitab = $request->input('status_tes_kitab');
        }

        $isPindahan = (strtolower($santri->status_santri ?? '') === 'pindahan' || 
                       strtolower($santri->jenis_pendaftaran ?? '') === 'pindahan' || 
                       str_contains(strtolower($santri->program ?? ''), 'pindahan'));

        $lulusAdmin = strtolower($santri->status_administrasi) === 'lulus';
        $lulusQuran = strtolower($santri->status_tes_quran) === 'lulus';
        $lulusWawancara = strtolower($santri->status_tes_wawancara) === 'lulus';
        
        $lulusKitab = !$isPindahan || (strtolower($santri->status_tes_kitab) === 'lulus');

        if ($lulusAdmin && $lulusQuran && $lulusWawancara && $lulusKitab) {
            $santri->status = 'disetujui';
        } else {
            $santri->status = 'pending';
        }

        $santri->save();

        $statusAdministrasiBaru = strtolower(trim((string) $santri->status_administrasi));
        $catatanPerbaikan = trim((string) $request->input('catatan_perbaikan', ''));

        if ($statusAdministrasiBaru === 'perbaikan') {
            $pesanEmail = 'Admin meminta perbaikan pada berkas atau data pendaftaran Anda.';
            if ($catatanPerbaikan !== '') {
                $pesanEmail .= ' Catatan admin: ' . $catatanPerbaikan;
            }
            $this->kirimEmailStatusPendaftaran($santri, 'Perlu Perbaikan', $pesanEmail);
        } else {
            $this->kirimEmailStatusPendaftaran(
                $santri,
                'Hasil Seleksi Diperbarui',
                'Status kelayakan hasil tes seleksi Anda telah diperbarui oleh admin. Silakan cek dashboard santri untuk melihat detail terbaru.'
            );
        }

        return redirect()->back()->with('sukses', '🎉 Berhasil memperbarui status kelayakan hasil tes seleksi untuk ' . $santri->nama);
    }

    public function prosesRevisi(Request $request, $id)
    {
        $request->validate([
            'catatan_revisi' => 'required|string',
        ]);

        $santri = CalonSantri::findOrFail($id);

        $santri->status = 'pending'; 
        $santri->status_berkas = 'revisi';
        $santri->status_administrasi = 'perbaikan'; 
        $santri->catatan_revisi = $request->catatan_revisi;
        $santri->save();

        return redirect()->back()->with('sukses', 'Permintaan perbaikan berkas berhasil dikirim ke calon santri!');
    }

   public function indexAdministrasi(Request $request)
{
    $filter = $request->query('filter');
    
    // Gunakan Eloquent Model CalonSantri + Eager Loading relasi pembayaran
    $query = CalonSantri::with('pembayaran');

    if ($filter == 'verifikasi') {
        $query->where('status', 'Menunggu Verifikasi');
    } elseif ($filter == 'riwayat') {
        $query->whereIn('status', ['Lunas', 'Ditolak']);
    } elseif ($filter == 'kwitansi') {
        $query->where('status', 'Lunas');
    }

    // Ambil data santri
    $santris = $query->orderBy('id', 'desc')->get();

    // Kirim $santris (dan tetap kirim $data_santri untuk kompatibilitas jika dibutuhkan)
    return view('promie.administrasi-pembayaran', [
        'santris'     => $santris,
        'data_santri' => $santris
    ]);
}

    public function verifikasiAdministrasi($id, $status)
    {
        DB::table('santris')
            ->where('id', $id)
            ->update([
                'status' => $status,
                'updated_at' => now()
            ]);

        return redirect()->back()->with('sukses', 'Status pembayaran berhasil diperbarui menjadi: ' . $status);
    }

    // =========================================================================
    // V. PANEL PORTAL DASHBOARD SANTRI
    // =========================================================================

    public function santriDashboard()
    {
        $santri = CalonSantri::with('pembayaran')->find(session('santri_id'));

        if (!$santri) {
            return redirect('/santri/formulir')->with('info', 'Silakan lengkapi formulir pendaftaran santri terlebih dahulu.');
        }

        $nikSekarang = $santri->nomor_nik ?? '';
        $statusPendaftaran = (empty($nikSekarang) || $nikSekarang === '-' || $nikSekarang === '0000000000000000')
            ? 'baru'
            : strtolower($santri->status ?? 'pending');

        $statusBerkas = strtolower($santri->status_berkas ?? '');
        $statusAdmin = strtolower($santri->status_administrasi ?? 'menunggu');
        $statusQuran = strtolower($santri->status_tes_quran ?? 'menunggu');
        $statusWawancara = strtolower($santri->status_tes_wawancara ?? 'menunggu');
        $statusKitab = strtolower($santri->status_tes_kitab ?? 'menunggu');
        $statusSeleksi = strtolower($santri->status_seleksi ?? '');
        $statusDaftarUlang = strtolower($santri->status_daftar_ulang ?? '');
        $statusKartu = strtolower($santri->status_kartu ?? '');
        $pembayaran = $santri->pembayaran;
        $statusBayar = strtolower($pembayaran->status_pembayaran ?? $santri->status_pembayaran ?? $santri->status_bayar ?? '');

        $isPindahan = strtolower($santri->status_santri ?? '') === 'pindahan' || !empty($santri->nama_pesantren_asal);
        $isButuhRevisi = in_array($statusPendaftaran, ['ditolak', 'revisi'], true)
                         || in_array($statusBerkas, ['revisi', 'ditolak'], true)
                         || in_array($statusAdmin, ['perbaikan', 'ditolak', 'tidak_lulus'], true)
                         || !empty($santri->catatan_revisi);

        $isBerkasDisetujui = in_array($statusPendaftaran, ['disetujui', 'diterima', 'terdaftar'], true)
                             || in_array($statusBerkas, ['valid', 'lulus'], true)
                             || $statusAdmin === 'lulus';
        $bolehCetakKartu = $isBerkasDisetujui;

        $step2Status = (!empty($santri->tempat_lahir) && $santri->tempat_lahir !== '-') ? 'success' : 'default';
        $step3Status = $isBerkasDisetujui ? 'success' : ($isButuhRevisi ? 'danger' : ($step2Status === 'success' ? 'warning' : 'default'));
        $step4Status = in_array($statusBayar, ['lunas', 'selesai', 'valid', 'diterima'], true)
            ? 'success'
            : (in_array($statusBayar, ['belum lunas', 'sebagian', 'cicilan', 'belum_lunas', 'proses', 'menunggu konfirmasi', 'belum setuju'], true) ? 'warning' : 'default');

        $sudahScanKartu = $statusKartu === 'sudah' || !empty($santri->tgl_scan);
        $step5Status = ($sudahScanKartu || in_array($statusDaftarUlang, ['lunas', 'selesai', 'diterima'], true))
            ? 'success'
            : (in_array($statusDaftarUlang, ['proses', 'menunggu'], true) || $step4Status === 'success' ? 'warning' : 'default');

        $isLulusUjian = $statusAdmin === 'lulus'
                        && $statusQuran === 'lulus'
                        && $statusWawancara === 'lulus'
                        && (!$isPindahan || $statusKitab === 'lulus');
        $step6Status = ($isLulusUjian || in_array($statusSeleksi, ['lulus', 'selesai', 'diterima'], true))
            ? 'success'
            : (in_array($statusSeleksi, ['proses', 'ujian', 'jadwal'], true) || $step5Status === 'success' ? 'warning' : 'default');

        $steps = [
            1 => ['title' => 'Verifikasi Akun', 'desc' => 'Akun pendaftaran berhasil dibuat dan aktif.', 'status' => 'success', 'label' => 'Selesai'],
            2 => ['title' => 'Pengisian Formulir', 'desc' => 'Melengkapi data diri dan dokumen pendukung.', 'status' => $step2Status, 'label' => $step2Status === 'success' ? 'Selesai' : 'Belum'],
            3 => ['title' => 'Verifikasi Berkas', 'desc' => 'Pemeriksaan kelayakan dokumen pendaftaran, KK, dan biodata.', 'status' => $step3Status, 'label' => $step3Status === 'success' ? 'Selesai' : ($step3Status === 'danger' ? 'Revisi' : ($step3Status === 'warning' ? 'Proses' : 'Belum'))],
            4 => ['title' => 'Status Pembayaran', 'desc' => 'Status pembayaran calon santri.', 'status' => $step4Status, 'label' => $step4Status === 'success' ? 'Selesai' : ($step4Status === 'warning' ? 'Proses' : 'Belum')],
            5 => ['title' => 'Daftar Ulang', 'desc' => 'Scan kartu peserta dan penyelesaian administrasi asrama.', 'status' => $step5Status, 'label' => $step5Status === 'success' ? 'Selesai' : ($step5Status === 'warning' ? 'Proses' : 'Belum')],
            6 => ['title' => 'Tes Calon Santri', 'desc' => 'Ujian kelancaran Al-Qur\'an, wawancara, dan seleksi kitab.', 'status' => $step6Status, 'label' => $step6Status === 'success' ? 'Selesai' : ($step6Status === 'warning' ? 'Proses' : 'Belum')],
        ];

        $status_saklar = DB::table('settings')->where('key', 'status_pengumuman')->value('value') ?? 'tutup';

        $settings_raw = DB::table('settings')->pluck('value', 'key')->toArray();
        $default_settings = [
            'text_pembayaran' => 'Pembayaran administrasi awal pendaftaran dapat dikoordinasikan langsung melalui sekretariat panitia pondok pesantren Zaenul Huda.',
        ];
        $setting = (object) array_merge($default_settings, $settings_raw);

        return view('promie.dashboard-calon-santri', compact(
            'santri',
            'pembayaran',
            'status_saklar',
            'setting',
            'isButuhRevisi',
            'statusPendaftaran',
            'bolehCetakKartu',
            'steps'
        ));
    }

    // =========================================================================
    // VI. HALAMAN PERBAIKAN DOKUMEN & UPDATE STATUS
    // =========================================================================

    public function tampilFormPerbaikan($id)
    {
        $santri = CalonSantri::findOrFail($id);
        return view('promie.perbaikan', compact('santri'));
    }

    public function perbaikanDokumen(Request $request, $id)
    {
        $santri = CalonSantri::findOrFail($id);
        
        $request->validate([
            'upload_kartu_keluarga' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5000',
            'foto'                  => 'nullable|file|mimes:jpeg,png,jpg|max:5000',
        ]);

        $nikAman = $request->input('nomor_nik') ?? $santri->nomor_nik ?? time();
        $namaFileKk = $santri->upload_kartu_keluarga;
        $namaFileFoto = $santri->foto; 

        if ($request->hasFile('upload_kartu_keluarga') && $request->file('upload_kartu_keluarga')->isValid()) {
            if ($santri->upload_kartu_keluarga && $santri->upload_kartu_keluarga !== '-' && file_exists(public_path('uploads/kk/' . $santri->upload_kartu_keluarga))) {
                @unlink(public_path('uploads/kk/' . $santri->upload_kartu_keluarga));
            }
            $fileKk = $request->file('upload_kartu_keluarga');
            $namaFileKk = 'KK_' . $nikAman . '_' . time() . '.' . $fileKk->getClientOriginalExtension();
            $fileKk->move(public_path('uploads/kk'), $namaFileKk);
        }

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            if ($santri->foto && $santri->foto !== '-' && file_exists(public_path('uploads/foto/' . $santri->foto))) {
                @unlink(public_path('uploads/foto/' . $santri->foto));
            }
            $fileFoto = $request->file('foto');
            $namaFileFoto = 'FOTO_' . $nikAman . '_' . time() . '.' . $fileFoto->getClientOriginalExtension();
            $fileFoto->move(public_path('uploads/foto'), $namaFileFoto);
        }

        $santri->status_santri                  = $request->status_pendaftaran;
        $santri->nama                           = $request->nama; 
        $santri->jenis_kelamin                  = $request->jenis_kelamin;
        $santri->agama                          = $request->agama;
        $santri->tempat_lahir                   = $request->tempat_lahir;
        $santri->tanggal_lahir                  = $request->tanggal_lahir ?: null;
        $santri->cita_cita                      = $request->cita_cita;
        $santri->hobi                           = $request->hobi;
        $santri->nomor_kk                       = $request->nomor_kk ?: null;
        $santri->nomor_nik                      = $request->nomor_nik ?: null;
        $santri->jumlah_saudara                 = $request->jumlah_saudara ?? 0;
        $santri->anak_ke                        = $request->anak_ke ?? 0;
        $santri->no_hp_santri                   = $request->no_hp;
        $santri->email_santri                   = $request->email_santri;
        $santri->asal_sekolah                   = $request->asal_sekolah;
        $santri->tanggal_daftar_pesantren       = $request->tanggal_daftar ?: null;
        $santri->yang_membiayai                 = $request->yang_membiayai;
        $santri->provinsi                       = $request->provinsi_santri;
        $santri->kabupaten_kota                 = $request->kabupaten_kota_santri;
        $santri->kecamatan                      = $request->kecamatan_santri;
        $santri->desa_kelurahan                 = $request->desa_santri;
        $santri->alamat_kampung                 = $request->alamat_santri;
        $santri->rt_rw                          = $request->rtrw_santri;
        $santri->nama_ayah                      = $request->nama_ayah;
        $santri->pekerjaan_ayah                 = $request->pekerjaan_ayah;
        $santri->penghasilan_rata_rata_perbulan = $request->penghasilan_ayah;
        $santri->nama_ibu                       = $request->nama_ibu;
        $santri->pekerjaan_ibu                  = $request->pekerjaan_ibu;
        $santri->penghasilan_perbulan           = $request->penghasilan_ibu;
        $santri->nomor_hp_orang_tua             = $request->no_hp_ortu;
        $santri->kode_pos                       = $request->kode_pos;
        
        $santri->nama_pesantren_asal            = $request->nama_pesantren_asal;
        $santri->alamat_pesantren_asal          = $request->alamat_pesantren_asal;
        $santri->alasan_pindah                  = $request->alasan_pindah;
        
        $santri->upload_kartu_keluarga          = $namaFileKk;
        $santri->foto                           = $namaFileFoto; 
        
        $santri->status                         = 'pending';
        $santri->status_berkas                  = 'pending'; 
        $santri->status_administrasi            = 'menunggu'; 
        $santri->catatan_revisi                 = null;

        $santri->save();

        return redirect('/cetak-kartu/' . $id)->with('sukses', '🚀 Data berhasil disimpan dan diperbarui!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'      => 'required|string', 
            'status_kk'   => 'nullable|string',
            'status_foto' => 'nullable|string',
        ]);

        $santri = CalonSantri::findOrFail($id);
        $inputStatus = strtolower($request->input('status'));
        
        $pesanSukses = '✨ Hasil verifikasi berkas dokumen santri berhasil diperbarui!';

        if (in_array($inputStatus, ['diterima', 'valid', 'lulus', 'disetujui'])) {
            $santri->status              = 'disetujui';
            $santri->status_berkas       = 'valid';
            $santri->status_administrasi = 'lulus'; 
            $santri->catatan_revisi      = null; 
            
            $pesanSukses = '✅ Berkas pendaftaran calon santri telah divalidasi dan Berhasil Disetujui!';
        } 
        elseif (in_array($inputStatus, ['revisi', 'perbaikan', 'pending'])) {
            $santri->status              = 'pending'; 
            $santri->status_berkas       = 'revisi';
            $santri->status_administrasi = 'perbaikan'; 
            $santri->catatan_revisi      = $request->input('catatan_revisi') ?? $request->input('catatan_admin');
            
            $pesanSukses = '⚠️ Berkas pendaftaran telah Ditangguhkan dan Terkirim untuk Melakukan Perbaikan!';
        } 
        elseif ($inputStatus === 'ditolak') {
            $santri->status              = 'ditolak';
            $santri->status_berkas       = 'ditolak';
            $santri->status_administrasi = 'tidak_lulus';
            $santri->catatan_revisi      = $request->input('catatan_revisi') ?? $request->input('catatan_admin');
            
            $pesanSukses = '❌ Berkas pendaftaran calon santri telah Ditolak!';
        }

        if (Schema::hasColumn('santris', 'status_verifikasi_kk') || Schema::hasColumn('calon_santris', 'status_verifikasi_kk')) {
            $santri->status_verifikasi_kk   = $request->input('status_kk', 'ada');
            $santri->status_verifikasi_foto = $request->input('status_foto', 'ada');
        }

        $santri->save();

        $statusEmail = ucfirst($santri->status);
        $pesanEmail = "Status pemeriksaan berkas kelayakan pendaftaran Anda telah diperbarui menjadi: " . $statusEmail;
        if (!empty($santri->catatan_revisi)) {
            $pesanEmail .= ". Catatan Admin: " . $santri->catatan_revisi;
        }
        
        if (method_exists($this, 'kirimEmailStatusPendaftaran')) {
            $this->kirimEmailStatusPendaftaran($santri, $statusEmail, $pesanEmail);
        }

        return redirect()->back()->with('sukses', $pesanSukses);
    }

    // =========================================================================
    // VII. PANEL KONTROL SAKLAR & KIRIM EMAIL
    // =========================================================================

    public function settingPengumuman()
    {
        $settings_raw = DB::table('settings')->pluck('value', 'key')->toArray();
        $status_saklar = $settings_raw['status_pengumuman'] ?? 'tutup';
          
        $default_settings = [
            'text_informasi'    => '',
            'text_jadwal'       => '',
            'text_syarat'       => '',
            'text_perlengkapan' => '',
            'text_peraturan'    => '',
            'text_masuk_pondok' => '',
            'text_kontak'       => '',
        ];

        $konten = array_merge($default_settings, $settings_raw);
        $setting = (object) $konten;

        return view('promie.setting-pengumuman', compact('setting', 'status_saklar', 'konten'));
    }

    private function kirimEmailStatusPendaftaran(CalonSantri $santri, string $status, string $pesan): void
    {
        if (empty($santri->email_santri)) {
            return;
        }

        try {
            Mail::to($santri->email_santri)->send(
                new StatusPendaftaranSantriMail(
                    $santri->nama ?? 'Calon Santri',
                    $status,
                    $pesan,
                    url('/dashboard-calon-santri')
                )
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email status pendaftaran santri.', [
                'santri_id' => $santri->id ?? null,
                'email' => $santri->email_santri ?? null,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function updateSaklar(Request $request)
    {
        $statusSakelar = $request->has('status_pengumuman') ? 'buka' : 'tutup';

        $data = [
            'status_pengumuman' => $statusSakelar,
            'text_informasi'    => $request->input('text_informasi'),
            'text_jadwal'       => $request->input('text_jadwal'),
            'text_syarat'       => $request->input('text_syarat'),
            'text_pembayaran'   => $request->input('text_pembayaran'),
            'text_perlengkapan' => $request->input('text_perlengkapan'),
            'text_peraturan'    => $request->input('text_peraturan'),
            'text_masuk_pondok' => $request->input('text_masuk_pondok'),
            'text_kontak'       => $request->input('text_kontak'),
        ];

        foreach ($data as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $value ?? '',
                    'updated_at' => now()
                ]
            );
        }

        return redirect()->back()->with('berhasil', 'Saklar publikasi dan seluruh konten informasi berhasil diperbarui!');
    }

    // =========================================================================
    // VIII. DATA PENDAFTAR RINGKAS & TABEL SCAN
    // =========================================================================

    public function dataPendaftarRingkas(Request $request)
    {
        if (method_exists($this, 'bukanAdmin') && $this->bukanAdmin()) {
            return redirect('/login-admin');
        }

        $status = $request->input('status');
        $query = CalonSantri::query();

        // 1. Hitung Statistik menggunakan Raw SQL
        $statistik = [
            'total'      => CalonSantri::count(),
            'menunggu'   => CalonSantri::where('status', 'pending')->count(),
            'disetujui'  => CalonSantri::where('status', 'disetujui')->count(),
            'perbaikan'  => CalonSantri::where(function($q) {
                                $q->where('status_berkas', 'revisi')
                                  ->orWhere('status_administrasi', 'perbaikan');
                           })->count(),
            'sudah_scan' => CalonSantri::whereRaw("status_kartu = 'sudah' OR tgl_scan IS NOT NULL")->count(),
        ];

        // 2. Filter berdasarkan parameter status yang dikirim dari URL
        if ($status == 'menunggu') {
            $query->where('status', 'pending');
        } elseif ($status == 'disetujui') {
            $query->where('status', 'disetujui');
        } elseif ($status == 'ditolak' || $status == 'perbaikan') {
            $query->where(function($q) {
                $q->where('status_berkas', 'revisi')
                  ->orWhere('status_administrasi', 'perbaikan');
            });
        } elseif ($status == 'sudah_scan') {
            $query->whereRaw("status_kartu = 'sudah' OR tgl_scan IS NOT NULL");
        } 

        $santris = $query->orderBy('tgl_scan', 'desc')
                         ->orderBy('jam_scan', 'desc')
                         ->paginate(10)
                         ->withQueryString();

        return view('promie.tabel-ringkas', compact('santris', 'statistik', 'status'));
    }

    // =========================================================================
// IX. UPDATE RINCIAN ADMINISTRASI PEMBAYARAN SANTRI
// =========================================================================

public function updateAdministrasi(Request $request, $id)
{
$request->merge([
        'tanggal_bayar_hari'  => str_replace(['.', ','], '', $request->input('tanggal_bayar_hari')),
        'tanggal_bayar_bulan' => str_replace(['.', ','], '', $request->input('tanggal_bayar_bulan')),
        'tanggal_bayar_tahun' => str_replace(['.', ','], '', $request->input('tanggal_bayar_tahun')),
    ]);

    $santri = CalonSantri::findOrFail($id);

    // 2. VALIDASI DENGAN ATURAN YANG BENAR (Jangan taruh str_replace di sini)
    $request->validate([
        'tanggal_bayar_hari'  => 'nullable|digits_between:1,2',
        'tanggal_bayar_bulan' => 'nullable|digits_between:1,2',
        'tanggal_bayar_tahun' => 'nullable|digits:4',
    ]);

    $tanggalBayar = null;
    $hariBayar = $request->input('tanggal_bayar_hari');
    $bulanBayar = $request->input('tanggal_bayar_bulan');
    $tahunBayar = $request->input('tanggal_bayar_tahun');
    $adaTanggalBayar = $hariBayar || $bulanBayar || $tahunBayar;

    if ($adaTanggalBayar) {
        $hariBayar = str_pad((string) $hariBayar, 2, '0', STR_PAD_LEFT);
        $bulanBayar = str_pad((string) $bulanBayar, 2, '0', STR_PAD_LEFT);
        $tanggalInput = "{$hariBayar}-{$bulanBayar}-{$tahunBayar}";

        try {
            $tanggal = Carbon::createFromFormat('d-m-Y', $tanggalInput);
            $tanggalBayar = $tanggal->format('d-m-Y') === $tanggalInput ? $tanggal->format('Y-m-d') : null;
        } catch (\Exception $e) {
            $tanggalBayar = null;
        }

        if (!$tanggalBayar) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['tanggal_bayar' => 'Tanggal pembayaran tidak valid. Isi tanggal, bulan, dan tahun dengan benar.']);
        }
    }

    // Helper untuk membersihkan format Rp/titik dan menangani nilai kosong/null
    $cleanNumber = function ($val) {
        if (is_null($val) || $val === '') {
            return 0;
        }
        return (int) str_replace(['Rp', '.', ' '], '', $val);
    };

    // Ambil input status dan nominal masing-masing komponen
    $items = [
        'pendaftaran' => ['status' => $request->input('status_pendaftaran'), 'nominal' => $cleanNumber($request->input('nominal_pendaftaran'))],
        'syahriah'    => ['status' => $request->input('status_syahriah'), 'nominal' => $cleanNumber($request->input('nominal_syahriah'))],
        'meja'        => ['status' => $request->input('status_meja'), 'nominal' => $cleanNumber($request->input('nominal_meja'))],
        'kitab'       => ['status' => $request->input('status_kitab'), 'nominal' => $cleanNumber($request->input('nominal_kitab'))],
        'jas'         => ['status' => $request->input('status_jas'), 'nominal' => $cleanNumber($request->input('nominal_jas'))],
        'infaq'       => ['status' => $request->input('status_infaq'), 'nominal' => $cleanNumber($request->input('nominal_infaq'))],
        'lemari'      => ['status' => $request->input('status_lemari'), 'nominal' => $cleanNumber($request->input('nominal_lemari'))],
        'kasur'       => ['status' => $request->input('status_kasur'), 'nominal' => $cleanNumber($request->input('nominal_kasur'))],
    ];

    $totalSudahDibayar = 0;

    foreach ($items as $key => $data) {
        $santri->{"status_{$key}"} = $data['status'];
        $santri->{"nominal_{$key}"} = $data['nominal'];

        if ($data['status'] === 'Lunas') {
            $totalSudahDibayar += $data['nominal'];
        }
    }

    $inputDibayar = $cleanNumber($request->input('jumlah_sudah_dibayar'));
    $santri->jumlah_sudah_dibayar = $inputDibayar > 0 ? $inputDibayar : $totalSudahDibayar;
    $santri->tanggal_bayar = $tanggalBayar;

    $santri->save();

    return redirect()->back()->with('sukses', '✨ Rincian administrasi pembayaran berhasil diperbarui!');
}


}
