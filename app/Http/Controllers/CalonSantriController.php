<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonSantri; 
use App\Models\SettingPengumuman; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http; 
use Illuminate\Support\Facades\Log;  
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class CalonSantriController extends Controller
{
   public function index()
{
    if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
    
    $calon_santri = CalonSantri::select(
                'id', 
                'nama as nama_lengkap', 
                'email_santri as email', 
                'status',   // Ini status persetujuan (pending/disetujui)
                'status_santri',   // Tipe Santri (BARU/PINDAHAN)
                'status_kartu',    // Status Scan Kartu
                'status_verifikasi',
                'jam_scan',
                'tgl_scan',
                'jenis_kelamin', 
                'nomor_nik as nik', 
                'nomor_kk as no_kk', 
                'no_hp_santri as hp_santri', 
                'upload_kartu_keluarga as kk',
                'tanggal_daftar_pesantren' 
            )
            ->where('nomor_nik', '!=', '0000000000000000')
            ->where('nomor_nik', '!=', '-')
            ->whereNotNull('nomor_nik')
            ->orderBy('id', 'desc')
            ->paginate(35);

    return view('promie.calon-santri', compact('calon_santri'));
}

    public function konfirmasiHalaman()
    {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        
        $calon_santri = CalonSantri::select('id', 'nama as nama_lengkap', 'email_santri as email', 'status', 'jenis_kelamin')
                        ->whereIn('status', ['pending', 'Pending', 'PENDING'])
                        ->where('nomor_nik', '!=', '0000000000000000')
                        ->where('nomor_nik', '!=', '-')
                        ->whereNotNull('nomor_nik')
                        ->orderBy('id', 'desc')
                        ->paginate(35);

        return view('promie.konfirmasi-pendaftaran', compact('calon_santri'));
    }

    public function konfirmasiAksi($id, $aksi)
    {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        
        $santri = CalonSantri::where('id', $id)->firstOrFail();

        if ($aksi == 'setuju') {
            $santri->status = 'disetujui';
            $pesan = '✨ Pendaftaran ' . $santri->nama . ' berhasil disetujui!'; 
        } elseif ($aksi == 'tolak') {
            $santri->status = 'ditolak';
            $pesan = '❌ Pendaftaran ' . $santri->nama . ' telah ditolak untuk perbaikan.'; 
        }

        $santri->save();
        return back()->with('sukses', $pesan);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:santris,email_santri', 
            'password'     => [
                'required',
                'min:8',
                'regex:/[a-zA-Z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email ini sudah terdaftar.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal harus 8 karakter.',
            'password.regex'        => 'Password harus mengandung kombinasi huruf dan angka.',
        ]);

        $santri = new CalonSantri();
        $santri->nama           = $request->nama_lengkap;
        $santri->email_santri = $request->email;
        $santri->password     = bcrypt($request->password);
        $santri->status       = 'pending';
        $santri->status_santri = 'BARU';

        $santri->jenis_kelamin = '-';
        $santri->agama = '-';
        $santri->tempat_lahir = '-';
        $santri->tanggal_lahir = '1970-01-01';
        $santri->cita_cita = '-';
        $santri->hobi = '-';
        $santri->nomor_kk = '0000000000000000';
        $santri->nomor_nik = '0000000000000000';
        $santri->jumlah_saudara = '-';
        $santri->anak_ke = '-';
        $santri->no_hp_santri = '-';
        $santri->asal_sekolah = '-';
        $santri->tanggal_daftar_pesantren = '1970-01-01';
        $santri->yang_membiayai = '-';
        $santri->provinsi = '-';
        $santri->kabupaten_kota = '-';
        $santri->kecamatan = '-';
        $santri->desa_kelurahan = '-';
        $santri->alamat_kampung = '-';
        $santri->rt_rw = '-';
        
        $santri->nama_ayah = '-';
        $santri->pekerjaan_ayah = '-';
        $santri->penghasilan_rata_rata_perbulan = '-';
        
        $santri->nama_ibu = '-';
        $santri->pekerjaan_ibu = '-';
        $santri->penghasilan_perbulan = '-';
        $santri->nomor_hp_orang_tua = '-';

        $santri->kode_pos = '-';
        $santri->upload_kartu_keluarga = '-';
        $santri->save();

        session([
            'santri_login' => true, 
            'santri_id'    => $santri->id,
            'santri_nama'  => $santri->nama,
            'santri_email' => $santri->email_santri
        ]);
        session()->save();

        return redirect('/dashboard-calon-santri')->with('sukses', 'Registrasi sukses! Silakan lengkapi formulir pendaftaran Anda.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $santri = CalonSantri::where('email_santri', $request->email)->first();

        if ($santri && Hash::check($request->password, $santri->password)) {
            session()->forget('admin_login');
            session()->regenerate();
            
            session([
                'santri_login' => true, 
                'santri_id'    => $santri->id,
                'santri_nama'  => $santri->nama 
            ]);
            session()->save();
            
            if (empty($santri->nomor_nik) || $santri->nomor_nik === '0000000000000000' || $santri->nomor_nik === '-') {
                return redirect('/dashboard-calon-santri')->with('sukses', 'Selamat datang! Silakan lengkapi formulir pendaftaran Anda terlebih dahulu.');
            }

            return redirect('/dashboard-calon-santri')->with('sukses', 'Selamat datang kembali di Portal Santri Ponpes Zaenul Huda Zen!');
        }

        return back()->with('gagal', 'Email atau Password salah, mohon periksa kembali!')->withInput();
    }

    public function tampilkanFormulir()
    {
        if (!session()->has('santri_id') || !session('santri_login')) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu.');
        }

        $santri = CalonSantri::where('id', session('santri_id'))->first();

        if (!$santri) {
            session()->forget(['santri_login', 'santri_id', 'santri_nama']);
            return redirect('/login-santri')->with('gagal', 'Akun pendaftaran Anda tidak valid atau telah dihapus.');
        }

        $santri->nama_lengkap = $santri->nama;
        $statusCurrent = strtolower(trim($santri->status));

        if ($statusCurrent == 'ditolak') {
            session()->flash('gagal', 'Maaf, berkas pendaftaran Anda membutuhkan perbaikan berkas. Selesaikan di bawah ini.');
        }

        return view('promie.formulir', compact('santri'));
    }

    public function simpanFormulir(Request $request, $id)
    {
        if (!session()->has('santri_id')) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu.');
        }

        try {
            $santri = CalonSantri::where('id', session('santri_id'))->where('id', $id)->firstOrFail();
            
            $apakahSantriPerbaikan = (strtolower(trim($santri->status)) == 'ditolak');

            $aturanUploadKK = (!empty($santri->upload_kartu_keluarga) && $santri->upload_kartu_keluarga !== '-')
                ? 'nullable|mimes:jpeg,png,jpg,pdf|max:102400'
                : 'required|mimes:jpeg,png,jpg,pdf|max:102400';

            $aturanUploadFoto = (!empty($santri->foto) && $santri->foto !== '-')
                ? 'nullable|image|mimes:jpeg,png,jpg|max:5120'
                : 'required|image|mimes:jpeg,png,jpg|max:5120';

            $request->validate([
                'nama_lengkap'  => 'required|string|max:255',
                'jenis_kelamin' => 'required|string',
                'nomor_kk'      => 'required|numeric|digits:16',
                'nomor_nik'     => 'required|numeric|digits:16',
                'no_hp_santri'  => 'required',
                'kabupaten_kota_santri' => 'required_without:kabupaten_kota|string',
                'upload_kartu_keluarga' => $aturanUploadKK,
                'foto'                  => $aturanUploadFoto,
            ]);

            $namaFileKK = $santri->upload_kartu_keluarga; 
            if ($request->hasFile('upload_kartu_keluarga')) {
                $file = $request->file('upload_kartu_keluarga');
                $folder = public_path('uploads/kk');
                if (!is_dir($folder)) mkdir($folder, 0777, true);
                $namaFileKK = 'kk_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($folder, $namaFileKK);
            }

            $namaFileFoto = $santri->foto; 
            if ($request->hasFile('foto')) {
                $fileFoto = $request->file('foto');
                $folderFoto = public_path('uploads/foto');
                if (!is_dir($folderFoto)) mkdir($folderFoto, 0777, true);

                $prefix = $apakahSantriPerbaikan ? 'FOTO_REVISI_' : 'FOTO_';
                $namaFileFoto = $prefix . $request->nomor_kk . '_' . time() . '.' . $fileFoto->getClientOriginalExtension();
                $fileFoto->move($folderFoto, $namaFileFoto);
            }

            $santri->status_santri  = $request->status_santri; 
            $santri->nama           = $request->nama_lengkap; 
            $santri->jenis_kelamin  = $request->jenis_kelamin; 
            $santri->tempat_lahir   = $request->tempat_lahir;
            $santri->tanggal_lahir  = $request->tanggal_lahir; 
            $santri->agama          = $request->agama;
            $santri->cita_cita      = $request->cita_cita;
            $santri->hobi           = $request->hobi;
            $santri->nomor_kk       = $request->nomor_kk; 
            $santri->nomor_nik      = $request->nomor_nik;   
            $santri->jumlah_saudara = $request->jumlah_saudara;
            $santri->anak_ke        = $request->anak_ke;
            $santri->no_hp_santri   = $request->no_hp_santri; 
            $santri->email_santri   = $request->email_santri;
            $santri->asal_sekolah   = $request->asal_sekolah;
            $santri->tanggal_daftar_pesantren = $request->tanggal_daftar_pesantren;
            $santri->yang_membiayai = $request->yang_membiayai;
            $santri->provinsi       = $request->provinsi ?? $request->provinsi_santri;
            $santri->kabupaten_kota = $request->kabupaten_kota ?? $request->kabupaten_kota_santri ?? $request->kabupaten_santri;
            $santri->kecamatan      = $request->kecamatan ?? $request->kecamatan_santri;
            $santri->desa_kelurahan = $request->desa_kelurahan ?? $request->desa_santri;
            $santri->alamat_kampung = $request->alamat_kampung ?? $request->alamat_santri;
            $santri->rt_rw          = $request->rt_rw ?? $request->rtrw_santri;
            $santri->kode_pos       = $request->kode_pos;
            
            $santri->nama_ayah      = $request->nama_ayah;
            $santri->pekerjaan_ayah = $request->pekerjaan_ayah;
            $santri->penghasilan_rata_rata_perbulan = $request->penghasilan_rata_rata_perbulan;

            $santri->nama_ibu       = $request->nama_ibu;
            $santri->pekerjaan_ibu  = $request->pekerjaan_ibu;
            $santri->penghasilan_perbulan = $request->penghasilan_perbulan;
            $santri->nomor_hp_orang_tua = $request->nomor_hp_orang_tua;
            
            $santri->upload_kartu_keluarga = $namaFileKK; 
            $santri->foto = $namaFileFoto; 

            $statusInput = strtoupper(trim($request->input('status_pendaftaran') ?? $request->input('status_santri')));

            if ($statusInput === 'PINDAHAN') {
                $santri->nama_pesantren_asal   = $request->get('nama_pesantren_asal');
                $santri->alamat_pesantren_asal = $request->get('alamat_pesantren_asal');
                $santri->alasan_pindah         = $request->get('alasan_pindah');
            } else {
                $santri->nama_pesantren_asal   = '-';
                $santri->alamat_pesantren_asal = '-';
                $santri->alasan_pindah         = '-';
            }

           // HANYA ubah ke pending jika statusnya BUKAN 'disetujui'
            if ($santri->status !== 'disetujui') {
                $santri->status = 'pending';
            }
            $santri->save();

            if ($apakahSantriPerbaikan) {
                try {
                    $nomorPanitia = '085871372704'; 
                    $tokenFonnte = 'TOKEN_FONNTE_KAMU_DISINI'; 
                    
                    $pesanWA = "📢 *NOTIF PERBAIKAN BERKAS PMB*\n\n" .
                               "Calon santri atas nama *{$santri->nama}* baru saja mengirimkan *Perbaikan Berkas*.\n\n" .
                               "📱 No. HP Santri: {$santri->no_hp_santri}\n" .
                               "🌐 Silakan cek kembali berkas perbaikannya di Dashboard Admin.";

                    Http::withHeaders(['Authorization' => $tokenFonnte])->post('https://api.fonnte.com/send', [
                        'target' => $nomorPanitia,
                        'message' => $pesanWA,
                    ]);
                } catch (\Exception $e) {
                    Log::error("Gagal kirim WA Fonnte: " . $e->getMessage());
                }

                return redirect()->back()->with('sukses', '✨ Dokumen perbaikan berkas berhasil dikirim! Mohon tunggu konfirmasi selanjutnya dari panitia.');
            }

            return redirect()->route('santri.cetak-kartu', $santri->id)
                ->with('sukses', 'Formulir berhasil dikirim! Berikut adalah QR Code dan Kartu Peserta Anda.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput()->with('gagal', 'Ada data inputan form yang tidak sesuai kriteria.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('gagal', 'Gagal simpan ke database! Error: ' . $e->getMessage());
        }
    }

    public function uploadBuktiPembayaran(Request $request)
    {
        if (!session()->has('santri_id') || !session('santri_login')) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'tanggal_transfer' => 'required|date',
            'bukti_transaksi'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $santri = CalonSantri::find(session('santri_id'));
        if (!$santri) return redirect('/dashboard-calon-santri')->with('gagal', 'Data santri tidak ditemukan.');

        $namaFile = null;
        if ($request->hasFile('bukti_transaksi')) {
            $file = $request->file('bukti_transaksi');
            $folder = public_path('uploads/pembayaran');
            if (!is_dir($folder)) mkdir($folder, 0777, true);

            $namaFile = 'bukti_' . $santri->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaFile);
            
            $santri->bukti_transaksi = $namaFile;
        }

        $santri->status_pembayaran = 'menunggu_verifikasi';
        $santri->save();

        return redirect('/santri/pembayaran')->with('sukses', 'Bukti pembayaran berhasil dikirim!');
    }

    public function updateAdminPembayaran(Request $request, $id)
    {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');

        $santri = CalonSantri::findOrFail($id);

        $santri->status_pendaftaran = $request->input('status_pendaftaran');
        $santri->nominal_pendaftaran = $request->input('nominal_pendaftaran', 0);

        $santri->status_syahriah = $request->input('status_syahriah');
        $santri->nominal_syahriah = $request->input('nominal_syahriah', 0);

        $santri->status_meja = $request->input('status_meja');
        $santri->nominal_meja = $request->input('nominal_meja', 0);

        $santri->status_kitab = $request->input('status_kitab');
        $santri->nominal_kitab = $request->input('nominal_kitab', 0);

        $santri->status_jas = $request->input('status_jas');
        $santri->nominal_jas = $request->input('nominal_jas', 0);

        $santri->status_infaq = $request->input('status_infaq');
        $santri->nominal_infaq = $request->input('nominal_infaq', 0);

        $santri->status_lemari = $request->input('status_lemari');
        $santri->nominal_lemari = $request->input('nominal_lemari', 0);

        $santri->status_kasur = $request->input('status_kasur');
        $santri->nominal_kasur = $request->input('nominal_kasur', 0);

        $santri->jumlah_sudah_dibayar = $request->input('jumlah_sudah_dibayar', 0);
        $santri->status_pembayaran = $request->input('status_pembayaran', $santri->status_pembayaran);

        $santri->save();

        return redirect()->back()->with('sukses', 'Rincian administrasi pembayaran santri berhasil diperbarui!');
    }

    public function loginAdmin(Request $request)
    {
        $request->validate(['username' => 'required', 'password' => 'required']);

        if ($request->username == 'admin' && $request->password == 'admin123') {
            session(['admin_login' => true]);
            return redirect('/dashboard');
        }
        return redirect('/login-admin')->with('gagal', 'Username atau Password salah!');
    }

    public function informasiPersyaratan() {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return view('promie.informasi-persyaratan');
    }

    public function settingPengumuman()
    {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        $status_saklar = DB::table('settings')->where('key', 'status_pengumuman')->value('value');
        return view('promie.setting-pengumuman', compact('status_saklar'));
    }

    public function simpanSaklarPengumuman(Request $request)
    {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');

        DB::table('settings')->where('key', 'status_pengumuman')->update([
            'value' => $request->input('status_pengumuman'),
            'updated_at' => now()
        ]);
        return redirect()->back()->with('berhasil', 'Saklar pengumuman berhasil diperbarui!');
    }
    public function kelas() {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return view('promie.kelas');
    }

    public function pembagianKelas() {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return view('promie.pembagian-kelas');
    }

    public function laporanPengumuman() {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        $data_santri = CalonSantri::whereIn('status', ['DITERIMA', 'disetujui', 'terdaftar'])->get();
        return view('promie.laporan-pengumuman', compact('data_santri'));
    }

    public function cetakKartu($id)
    {
        if (!session()->has('santri_id') || !session('santri_login') || session('santri_id') != $id) {
            return redirect('/dashboard-calon-santri')->with('gagal', 'Akses ditolak!');
        }

        $santri = CalonSantri::findOrFail($id);
        $santri->nama_lengkap = $santri->nama;

        return view('cetak-kartu', compact('santri'));
    }

    public function detailSantri($id)
    {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');

        $santri = CalonSantri::findOrFail($id);
        $santri->nama_lengkap = $santri->nama;
        $santri->hp_ortu       = $santri->nomor_hp_orang_tua;
        $santri->penghasilan   = $santri->penghasilan_rata_rata_perbulan;
        $santri->alamat        = $santri->alamat_kampung;

        $viewName = collect(['promie.detail-santri', 'admin-detail-santri', 'detail-santri'])
                    ->first(fn($view) => view()->exists($view));

        if (!$viewName) {
            return "<div style='padding:50px; font-family:sans-serif; text-align:center;'><h2>📄 File Template Detail Belum Dibuat!</h2></div>";
        }
        return view($viewName, compact('santri'));
    }

    public function infoPengumuman($tab = 'ucapan')
    {
        if (session('santri_login') !== true || !session()->has('santri_id')) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu!');
        }

        $santri = CalonSantri::findOrFail(session('santri_id'));
        $setting = SettingPengumuman::first(); 
        $status_saklar = $setting ? $setting->status : 'tutup'; 
        $santri->nama_lengkap = $santri->nama;

        return view('promie.informasi-pengumuman', compact('santri', 'status_saklar', 'setting', 'tab'));
    }

    public function simpanVerifikasi(Request $request)
    {
        $request->validate([
            'santri_id'         => 'required|exists:santris,id', 
            'status_verifikasi' => 'required|in:terverifikasi,belum_verifikasi',
        ]);

        $santri = CalonSantri::findOrFail($request->santri_id);
        $santri->status_verifikasi = ($request->status_verifikasi == 'terverifikasi') ? 'terverifikasi' : 'belum verifikasi';
        $santri->save();

        return redirect()->back()->with('sukses', 'Status verifikasi berhasil diperbarui!');
    }
        
    public function revisi(Request $request, $id)
    {
        if (!session('admin_login')) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        
        $catatan = $request->input('catatan_revisi');
        if (empty(trim($catatan))) return redirect()->back()->with('gagal', 'Catatan perbaikan tidak boleh kosong!');

        $santri = CalonSantri::findOrFail($id);
        $santri->status_santri = 'revisi'; 
        $santri->catatan_revisi = $catatan; 
        $santri->save();

        return redirect()->back()->with('sukses', '🛑 Berkas ' . $santri->nama . ' berhasil diubah menjadi Perbaikan Berkas.');
    }
        
    public function verifikasiAkun($id)
    {
        $santri = CalonSantri::findOrFail($id);
        $santri->status = 'setuju'; 
        $santri->save();

        return redirect()->back()->with('sukses', 'Akun ' . $santri->nama . ' berhasil diverifikasi!');
    }

   public function updatePerbaikan(Request $request, $id)
{
    if ($request->status_santri === 'BARU') {
        $request->merge([
            'nama_pesantren_asal' => null,
            'alamat_pesantren' => null,
            'alasan_pindah' => null,
        ]);
    }

    return $this->simpanFormulir($request, $id);
}

    public function update_status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:valid,revisi,ditolak',
            'status_kk' => 'required',
            'status_foto' => 'required',
            'catatan_admin' => 'nullable|string',
            'catatan_revisi' => 'nullable|string',
        ]);

        $santri = CalonSantri::findOrFail($id); 
        $statusInput = $request->status;

        if ($statusInput === 'valid') {
            $santri->status_berkas = 'valid';          
            $santri->verifikasi_status = 'diverifikasi'; 
            $santri->status_verifikasi_berkas = 'Lulus'; 
            $santri->status = 'disetujui'; 
            $santri->catatan_revisi = null; 
        } elseif ($statusInput === 'revisi') {
            $santri->status_berkas = 'revisi';
            $santri->verifikasi_status = 'belum'; 
            $santri->status_verifikasi_berkas = 'Revisi'; 
            $santri->status = 'pending'; 
            $santri->catatan_revisi = $request->catatan_revisi; 
        } elseif ($statusInput === 'ditolak') {
            $santri->status_berkas = 'ditolak';
            $santri->verifikasi_status = 'ditolak';
            $santri->status_verifikasi_berkas = 'Ditolak';
            $santri->status = 'ditolak';
        }

        if(Schema::hasColumn('santris', 'status_kk') || Schema::hasColumn('calon_santris', 'status_kk')) {
            $santri->status_kk = $request->status_kk;
            $santri->status_foto = $request->status_foto;
        }
        
        $santri->catatan_admin = $request->catatan_admin;
        $santri->save();

        return redirect()->back()->with('sukses', 'Status berkas dan pendaftaran santri berhasil diperbarui!');
    }

    public function halamanPembayaranSantri()
    {
        if (!session()->has('santri_id') || !session('santri_login')) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu.');
        }

        $santri = CalonSantri::findOrFail(session('santri_id'));
        $santri->nama_lengkap = $santri->nama;

        return view('promie.santri-pembayaran', compact('santri'));
    }

    public function simpanInfaq(Request $request)
    {
        $request->validate([
            'santri_id' => 'required',
            'nominal_infaq' => 'required|numeric|min:0',
        ]);

        // Menggunakan CalonSantri (atau ganti Santri jika model Anda bernama Santri)
        $santri = CalonSantri::findOrFail($request->santri_id);

        // Simpan nominal ke kolom nominal_infaq
        $santri->nominal_infaq = $request->nominal_infaq;
        
        // Opsional: ganti status infaq jika diperlukan
        // $santri->status_infaq = 'Lunas'; 
        
        $santri->save();

        return response()->json([
            'success' => true,
            'message' => 'Nominal Infaq berhasil diperbarui!',
            'nominal' => $santri->nominal_infaq
        ]);
    }

    public function uploadBukti(Request $request)
{
    // 1. Tangkap metode pembayaran dari input dropdown form
    $metode = $request->input('metode_pembayaran', 'Transfer Bank');

    // 2. Validasi dinamis
    $rules = [
        'metode_pembayaran' => 'required|string',
    ];

    if ($metode === 'Transfer Bank') {
        $rules['bukti_transfer'] = 'required|image|mimes:jpeg,png,jpg|max:5120';
    } else {
        $rules['bukti_transfer'] = 'nullable|image|mimes:jpeg,png,jpg|max:5120';
    }

    $request->validate($rules);

    $id_santri = session('santri_id');
    $namaFile = null;

    // 3. Simpan file jika ada yang di-upload
    if ($request->hasFile('bukti_transfer')) {
        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
        $namaFile = basename($path);
    }

    // Ambil data pembayaran lama jika ada
    $pembayaranLama = Pembayaran::where('santri_id', $id_santri)->first();
    $fotoSimpan = $namaFile ?? ($pembayaranLama->bukti_transfer ?? null);

    // 4. SIMPAN HANYA KE TABEL 'pembayarans' (Tempat yang benar)
    Pembayaran::updateOrCreate(
        ['santri_id' => $id_santri],
        [
            'metode_pembayaran' => $metode,
            'bukti_transfer'    => $fotoSimpan,
            'status_pembayaran' => 'Menunggu Konfirmasi'
        ]
    );

    return redirect()->back()->with('sukses', 'Metode & bukti pembayaran berhasil dikirim!');
}
public function lupaSandiProses(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:santris,email_santri', 
        // Validasi sandi: wajib 8 karakter, mengandung huruf besar (A-Z) dan angka (0-9)
        'password_baru' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
    ], [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.exists' => 'Email tidak terdaftar sebagai calon santri.',
        'password_baru.required' => 'Kata sandi baru wajib diisi.',
        'password_baru.min' => 'Kata sandi minimal harus 8 karakter.',
        'password_baru.regex' => 'Kata sandi harus mengandung setidaknya satu huruf kapital dan satu angka.',
    ]);

    // Cek data santri berdasarkan kolom 'email_santri' di tabel 'santris'
    $santri = CalonSantri::where('email_santri', $request->email)->first();

    if (!$santri) {
        return back()->with('gagal', 'Email tidak ditemukan.');
    }

    // SIMPAN PASSWORD BARU DARI INPUT USER YANG DI-HASH
    $santri->password = \Illuminate\Support\Facades\Hash::make($request->password_baru);
    $santri->save();

    // Pesan sukses
    return back()->with('sukses', 'Kata sandi berhasil diubah! Silakan login menggunakan kata sandi baru Anda.');
}

public function lupaEmailProses(Request $request)
{
    $request->validate([
        'nik' => 'required',
    ], [
        'nik.required' => 'Nomor NIK wajib diisi.',
    ]);

    // Cari santri berdasarkan NIK (sesuaikan 'nomor_nik' jika di database Anda bernama 'nik')
    $santri = CalonSantri::where('nomor_nik', $request->nik)->first();

    if (!$santri) {
        return back()->with('gagal', 'Data dengan NIK tersebut tidak ditemukan.');
    }

    // Langsung tampilkan email yang terdaftar di pesan sukses
    return back()->with('sukses', 'Data ditemukan! Email yang terdaftar adalah: ' . $santri->email_santri);
}
}
