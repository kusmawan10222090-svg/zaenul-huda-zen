<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalonSantriController;
use App\Http\Controllers\DashboardAdminController; 
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\VerifikasiKartuController;
use App\Http\Controllers\KonfirmasiController;
use App\Http\Controllers\RegisterSantriController;
use App\Http\Controllers\PembayaranController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\AdministrasiController;
use App\Http\Controllers\StrukturAdminController;
use App\Http\Controllers\AdminController;
/*
|--------------------------------------------------------------------------
| 1. HALAMAN UTAMA / BERANDA PONPES
|--------------------------------------------------------------------------
*/
Route::get('/', [InformasiController::class, 'index']);

Route::get('/beranda', function () {
    return redirect('/');
});

/*
|--------------------------------------------------------------------------
| 2. HALAMAN STRUKTUR & KEGIATAN
|--------------------------------------------------------------------------
*/
Route::get('/struktur/pimpinan', [StrukturController::class, 'pimpinan'])->name('struktur.pimpinan');
Route::get('/struktur/dewan-kiai', [StrukturController::class, 'dewanKiai'])->name('struktur.dewan-kiai');
Route::get('/struktur/pengurus', [StrukturController::class, 'pengurus'])->name('struktur.pengurus');
Route::get('/struktur/santriyah', [StrukturController::class, 'santriyah'])->name('struktur.santriyah');

// TAMBAHKAN RUTE KEGIATAN UNTUK MENGATASI ERROR SEBELUMNYA:
// Rute untuk galeri kegiatan publik dan detailnya
Route::get('/kegiatan/{jenis}', function ($jenis) {
    return view('kegiatan-detail', ['jenis' => $jenis]);
})->name('kegiatan.detail');

// Rute untuk menampilkan detail kegiatan di halaman publik (Frontend)
Route::get('/kegiatan/{jenis}', [KegiatanController::class, 'detail'])->name('kegiatan.detail');

// Rute untuk dashboard admin kelola galeri kegiatan
Route::get('/admin/kegiatan', [KegiatanController::class, 'editAdmin'])->name('admin.kegiatan');
Route::put('/admin/kegiatan/update-all', [KegiatanController::class, 'updateAll'])->name('kegiatan.update.all');
Route::delete('/admin/hapus-foto/{id}', [App\Http\Controllers\KegiatanController::class, 'hapusFoto'])->name('admin.hapusFoto');

// Route untuk memproses update dari admin
Route::post('/informasi/update', [InformasiController::class, 'update'])->name('informasi.update');
/*
|--------------------------------------------------------------------------
| 2. ALUR REGISTER SANTRI (PENDAFTARAN AKUN)
|--------------------------------------------------------------------------
*/
Route::get('/register-santri', function () {
    if (session('santri_login') === true) {
        return redirect('/dashboard-calon-santri'); 
    }
    return view('register-santri'); 
});

Route::post('/register-santri-proses', [RegisterSantriController::class, 'registerProses']);

Route::get('/pendaftaran-sukses', function () {
    return view('sukses-akun'); 
})->name('register.success');

/*
|--------------------------------------------------------------------------
| 3. ALUR LOGIN SANTRI, LUPA SANDI, & LUPA EMAIL
|--------------------------------------------------------------------------
*/
Route::get('/login-santri', function () {
    if (session('santri_login') === true) {
        return redirect('/dashboard-calon-santri'); 
    }
    return view('login-santri');
});
Route::post('/login-santri-proses', [CalonSantriController::class, 'login']);

// Rute Halaman Pemulihan Akun (Lupa Sandi & Lupa Email)
Route::get('/lupa-sandi', function () {
    if (session('santri_login') === true) {
        return redirect('/dashboard-calon-santri');
    }
    return view('lupa-sandi'); 
});

// Rute Proses Backend Pemulihan Akun
Route::post('/lupa-sandi-proses', [CalonSantriController::class, 'lupaSandiProses'])->name('lupa-sandi.proses');
Route::post('/lupa-email-proses', [CalonSantriController::class, 'lupaEmailProses'])->name('lupa-email.proses');

/*
|--------------------------------------------------------------------------
| 4. DASHBOARD SANTRI, FORMULIR, PERBAIKAN, & CETAK (PROTEKSI SESSION)
|--------------------------------------------------------------------------
*/
Route::group([], function () {

    $bukanSantri = function() {
        return session('santri_login') !== true;
    };

    Route::get('/dashboard-calon-santri', function () use ($bukanSantri) {
        if ($bukanSantri()) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang!');
        }
        return app(DashboardAdminController::class)->santriDashboard();
    })->name('santri.dashboard');

    Route::get('/santri/info-pengumuman/{tab?}', function ($tab = 'informasi') use ($bukanSantri) {
        if ($bukanSantri()) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu!');
        }
        
        $id_santri = session('santri_id');
        $santri = \App\Models\CalonSantri::find($id_santri);
        
        if (!$santri) {
            return redirect('/dashboard-calon-santri')->with('gagal', 'Data pendaftaran tidak ditemukan.');
        }
        
        $status_saklar = \Illuminate\Support\Facades\DB::table('settings')
            ->where('key', 'status_pengumuman')
            ->value('value') ?? 'tutup';

        $aksesPengumumanTerbuka = ($status_saklar === 'buka');

        $settings_raw = \Illuminate\Support\Facades\DB::table('settings')
            ->pluck('value', 'key')
            ->toArray();

        $default_settings = [
            'text_informasi'    => 'Belum ada informasi umum mengenai daftar ulang.',
            'text_ucapan'       => 'Belum ada informasi ucapan selamat.',
            'text_jadwal'       => 'Belum ada informasi jadwal daftar ulang.',
            'text_syarat'       => 'Belum ada informasi persyaratan.',
            'text_pembayaran'   => 'Belum ada informasi rincian pembayaran.',
            'text_perlengkapan' => 'Belum ada informasi daftar perlengkapan.',
            'text_peraturan'    => 'Belum ada informasi peraturan pondok.',
            'text_masuk_pondok' => 'Belum ada informasi jadwal masuk pondok.',
            'text_kontak'       => 'Belum ada informasi kontak panitia.'
        ];

        $final_settings = array_merge($default_settings, $settings_raw);
        $setting = (object) $final_settings;
        $currentTab = $tab;

        return view('promie.informasi-pengumuman', compact(
            'santri', 
            'aksesPengumumanTerbuka', 
            'setting', 
            'currentTab'
        ));
    })->name('santri.pengumuman');

    Route::get('/santri/pembayaran', function () use ($bukanSantri) {
        if ($bukanSantri()) return redirect('/login-santri');
        $id_santri = session('santri_id');
        $santri = \App\Models\CalonSantri::find($id_santri);
        $pembayaran = \App\Models\Pembayaran::where('santri_id', $id_santri)->first();
        return view('promie.santri-pembayaran', compact('santri', 'pembayaran'));
    })->name('santri.pembayaran');

    Route::get('/santri/formulir', function () use ($bukanSantri) {
        if ($bukanSantri()) return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang!');
        return app(CalonSantriController::class)->tampilkanFormulir();
    })->name('santri.formulir');

    Route::get('/santri/daftar', function () {
        return redirect()->route('santri.formulir');
    });

    Route::get('/formulir-sukses', function () use ($bukanSantri) {
        if ($bukanSantri()) return redirect('/login-santri');
        return view('promie.formulir-sukses');
    })->name('formulir.success');

    Route::post('/simpan-formulir', function () use ($bukanSantri) {
        if ($bukanSantri()) return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang!');
        $id_santri = session('santri_id'); 
        return app(CalonSantriController::class)->simpanFormulir(request(), $id_santri);
    })->name('santri.simpan-formulir');

    Route::post('/santri/pembayaran/upload', function () use ($bukanSantri) {
        if ($bukanSantri()) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang!');
        }
        return app(KonfirmasiController::class)->uploadBukti(request());
    })->name('santri.pembayaran.upload');
    
    Route::get('/santri/perbaikan-data', function () use ($bukanSantri) {
        if ($bukanSantri()) return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang!');
        $id_santri = session('santri_id');
        $santri = \App\Models\CalonSantri::find($id_santri);
        return view('promie.formulir', compact('santri'));
    })->name('santri.formulir-perbaikan');

    Route::put('/perbaikan-dokumen/{id}', function ($id) use ($bukanSantri) {
        if ($bukanSantri()) return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang!');
        return app(DashboardAdminController::class)->perbaikanDokumen(request(), $id);
    })->name('santri.perbaikan-dokumen');

    Route::get('/cetak-kartu/{id}', function ($id) use ($bukanSantri) {
        if ($bukanSantri()) return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang!');
        $santri = \App\Models\CalonSantri::findOrFail($id);
        
        if (view()->exists('promie.cetak-kartu')) {
            return view('promie.cetak-kartu', compact('santri'));
        } elseif (view()->exists('promie.cetak')) {
            return view('promie.cetak', compact('santri'));
        } else {
            return view('cetak-kartu', compact('santri'));
        }
    })->name('santri.cetak-kartu');

    Route::post('/santri/infaq/simpan', [CalonSantriController::class, 'simpanInfaq'])->name('santri.infaq.simpan');
});

/*
|--------------------------------------------------------------------------
| RUTE LIHAT BUKTI TRANSFER / KWITANSI (AUTO-SEARCH ALL STORAGE)
|--------------------------------------------------------------------------
*/
Route::get('/lihat-bukti/{filename}', function ($filename) {
    $cleanFilename = basename($filename);

    $locations = [
        storage_path('app/public/bukti_transfer/' . $cleanFilename),
        storage_path('app/public/bukti_kwitansi/' . $cleanFilename),
        storage_path('app/public/' . $cleanFilename),
        storage_path('app/' . $cleanFilename),
    ];

    foreach ($locations as $loc) {
        if (file_exists($loc) && !is_dir($loc)) {
            $file = file_get_contents($loc);
            $type = mime_content_type($loc);
            return Response::make($file, 200)->header("Content-Type", $type);
        }
    }

    $storageAppPath = storage_path('app');
    $directory = new RecursiveDirectoryIterator($storageAppPath);
    $iterator = new RecursiveIteratorIterator($directory);

    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getFilename() === $cleanFilename) {
            $filePath = $file->getPathname();
            $contents = file_get_contents($filePath);
            $type = mime_content_type($filePath);
            return Response::make($contents, 200)->header("Content-Type", $type);
        }
    }

    abort(404, 'File gambar ' . $cleanFilename . ' tidak ditemukan di direktori storage.');
})->name('lihat.bukti');

Route::get('/bukti-kwitansi/{filename}', function ($filename) {
    return redirect()->route('lihat.bukti', ['filename' => $filename]);
})->name('bukti.show');

/*
|--------------------------------------------------------------------------
| 5. LOGOUT SANTRI
|--------------------------------------------------------------------------
*/
Route::get('/logout-santri', function () {
    session()->forget(['santri_login', 'santri_id', 'santri_nama']);
    return redirect('/login-santri')->with('sukses', 'Anda telah logout.');
});

Route::post('/logout', function () {
    session()->forget(['santri_login', 'santri_id', 'santri_nama']);
    return redirect('/login-santri');
})->name('logout');

/*
|--------------------------------------------------------------------------
| 6. PANEL LOGIN ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/login-admin', function () {
    return view('login-admin'); 
});
Route::post('/login-admin-proses', [CalonSantriController::class, 'loginAdmin']);

/*
|--------------------------------------------------------------------------
| 7. AREA PANEL UTAMA ADMIN (PROTEKSI SESSION ADMIN)
|--------------------------------------------------------------------------
*/
Route::group([], function () {

    $bukanAdmin = function() {
        return session('admin_login') !== true;
    };

    Route::get('/dashboard', function () use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(DashboardAdminController::class)->adminDashboard();
    })->name('admin.dashboard');

    Route::get('/konfirmasi-pendaftaran/{id}/{aksi}', function($id, $aksi) use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(DashboardAdminController::class)->konfirmasiPendaftaran($id, $aksi);
    })->name('admin.konfirmasi-aksi');

    Route::get('/admin/administrasi-pembayaran', [DashboardAdminController::class, 'indexAdministrasi']);

    Route::put('/admin/administrasi-pembayaran/{id}', [DashboardAdminController::class, 'updateAdministrasi'])->name('pembayaran.update');

    Route::get('/admin/administrasi-pembayaran/konfirmasi/{id}/{status}', [DashboardAdminController::class, 'verifikasiAdministrasi'])->name('admin.verifikasi-administrasi');
    
    Route::post('/admin/pembayaran/update-status/{id}', [KonfirmasiController::class, 'updateStatusAjax'])->name('admin.pembayaran.update-status');

    Route::post('/admin/administrasi-pembayaran/update-status', function (\Illuminate\Http\Request $request) use ($bukanAdmin) {
        if ($bukanAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $pembayaran = \App\Models\Pembayaran::firstOrNew(['santri_id' => $request->santri_id]);
        $pembayaran->status_pembayaran = $request->status;
        $pembayaran->save();

        return response()->json(['success' => true, 'message' => 'Status berhasil diubah!']);
    });

    Route::get('/calon-santri', function() use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(CalonSantriController::class)->index();
    })->name('admin.calon-santri');

    Route::get('/calon-santri/qr/{id}', [DashboardAdminController::class, 'qrSantri'])->name('admin.qr-santri');
    
    Route::get('/detail-santri/{id}', [DashboardAdminController::class, 'detailSantri'])->name('admin.detail-santri');
    
    Route::put('/admin/santri/{id}/revisi', function($id) use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(DashboardAdminController::class)->prosesRevisi(request(), $id);
    })->name('admin.santri.revisi');

    Route::get('/santri/perbaikan/{id}', [DashboardAdminController::class, 'tampilFormPerbaikan'])->name('santri.perbaikan.form');
    Route::post('/santri/perbaikan/{id}', [DashboardAdminController::class, 'perbaikanDokumen'])->name('santri.perbaikan.submit');

    Route::get('/konfirmasi-akun-calon-santri', [KonfirmasiController::class, 'index'])->name('konfirmasi.index');
    Route::get('/verifikasi-akun-proses/{id}', [KonfirmasiController::class, 'verifikasiAkun'])->name('admin.verifikasi.akun');

    Route::get('/informasi-persyaratan', function() use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(CalonSantriController::class)->informasiPersyaratan();
    })->name('admin.informasi-persyaratan');
    
    Route::put('/admin/santri/update-status/{id}', [DashboardAdminController::class, 'updateStatus'])
        ->name('admin.santri.update_status');

    Route::post('/verifikasi-dokumen/{id}', [DashboardAdminController::class, 'verifikasiDokumen'])->name('admin.verifikasi-dokumen');

    Route::get('/data-pendaftar-ringkas', function(\Illuminate\Http\Request $request) use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin');

        $status = $request->input('status');
        $query = \App\Models\CalonSantri::query();

        $statistik = [
            'total'    => \App\Models\CalonSantri::count(),
            'menunggu'   => \App\Models\CalonSantri::where('status', 'pending')->count(),
            'disetujui'  => \App\Models\CalonSantri::where('status', 'disetujui')->count(),
            'perbaikan'  => \App\Models\CalonSantri::where(function($q) {
                                $q->where('status_berkas', 'revisi')
                                  ->orWhere('status_administrasi', 'perbaikan');
                           })->count(),
            'sudah_scan' => \App\Models\CalonSantri::where('status_kartu', 'sudah')->count(),
        ];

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
            $query->where('status_kartu', 'sudah');
        } 

        $santris = $query->latest()->paginate(10)->withQueryString(); 

        return view('promie.tabel-ringkas', compact('santris', 'statistik', 'status'));
    })->name('pendaftar.index');

    Route::get('/setting-pengumuman', [DashboardAdminController::class, 'settingPengumuman'])->name('admin.setting-pengumuman');
    Route::post('/setting-pengumuman/update', [DashboardAdminController::class, 'updateSaklar'])->name('admin.update-saklar');

    Route::post('/admin/santri/update-status-ujian/{id}', [DashboardAdminController::class, 'updateStatusUjian'])->name('admin.update-status-ujian');

    Route::get('/kelas', function() use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(CalonSantriController::class)->kelas();
    });

    Route::get('/pembagian-kelas', function() use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(CalonSantriController::class)->pembagianKelas();
    });

    Route::get('/admin/laporan-pengumuman', function() use ($bukanAdmin) {
    if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
    return app(CalonSantriController::class)->laporanPengumuman();
});
    
    
    Route::get('/admin/verifikasi-kartu', function() use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(DashboardAdminController::class)->indexVerifikasiKartu(request());
    })->name('admin.verifikasi.kartu');

    Route::post('/admin/verifikasi-kartu/{id}/proses', function($id) use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(DashboardAdminController::class)->prosesVerifikasiKartu(request(), $id);
    })->name('admin.verifikasi.kartu.proses');

    Route::put('/admin/santri/update-scan/{id}', function($id) use ($bukanAdmin) {
        if ($bukanAdmin()) return redirect('/login-admin')->with('gagal', 'Silakan login terlebih dahulu.');
        return app(DashboardAdminController::class)->updateScan(request(), $id);
    })->name('admin.santri.update_scan');

    // Route untuk menampilkan halaman admin kelola informasi
    Route::get('/informasi-persyaratan', [InformasiController::class, 'editAdmin'])->name('admin.informasi-persyaratan');

    // Route untuk memproses penyimpanan / update data (Pastikan name-nya sama persis)
    Route::put('/informasi-persyaratan/update-all', [InformasiController::class, 'updateAll'])->name('informasi.update.all');

    // Rute Administrasi PSB
Route::get('/administrasi-PSB', [AdministrasiController::class, 'editAdmin'])->name('admin.administrasi');
Route::put('/administrasi-PSB/update-all', [AdministrasiController::class, 'updateAll'])->name('administrasi.update.all');
Route::post('/administrasi-PSB/store', [AdministrasiController::class, 'store'])->name('administrasi.store');
Route::delete('/administrasi/{id}', [AdministrasiController::class, 'destroy'])->name('administrasi.destroy');
// Rute Publik Struktur Pesantren (pastikan menggunakan tanda hubung '-' sesuai di beranda.blade.php)
Route::get('/struktur/pimpinan', [StrukturController::class, 'pimpinan'])->name('struktur.pimpinan');
Route::get('/struktur/dewan-kiai', [StrukturController::class, 'dewanKiai'])->name('struktur.dewan-kiai');
Route::get('/struktur/pengurus', [StrukturController::class, 'pengurus'])->name('struktur.pengurus');
Route::get('/struktur/santriyah', [StrukturController::class, 'santriyah'])->name('struktur.santriyah');

// Rute Admin Struktur Pesantren
Route::get('/promie/struktur-admin', [StrukturController::class, 'indexAdmin'])->name('struktur.admin');
Route::post('/promie/struktur-store', [StrukturController::class, 'store'])->name('struktur.store');
Route::put('/promie/struktur-update', [StrukturController::class, 'update'])->name('struktur.update');
});

/*
|--------------------------------------------------------------------------
| 8. LOGOUT ADMIN
|--------------------------------------------------------------------------
*/
Route::any('/logout-admin', function () {
    return redirect('/login-admin')->with('sukses', 'Anda telah logout dari panel admin.');
});