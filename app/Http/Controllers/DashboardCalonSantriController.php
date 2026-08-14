<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi - Ponpes Zaenul Huda Zen</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { 
            background: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
            overflow-x: hidden;
        }
        /* STYLING SIDEBAR */
        .sidebar-wrapper {
            background: #146c43;
            min-height: 100vh;
            color: white;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            z-index: 100;
            transition: all 0.3s;
        }
        .sidebar-brand {
            padding: 24px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li button, .sidebar-menu li a {
            display: flex;
            align-items: center;
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            padding: 12px 24px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .sidebar-menu li a:hover, .sidebar-menu li button:hover,
        .sidebar-menu li button.active, .sidebar-menu li.active a {
            background: #198754;
            color: white;
        }
        .sidebar-menu li button.active {
            border-left: 4px solid #ffffff;
            font-weight: bold;
        }
        
        /* STYLING KONTEN UTAMA */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            transition: all 0.3s;
        }
        .topbar {
            background: white;
            padding: 15px 30px;
            margin-bottom: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        }
        .card-portal {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .hero-banner {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            border-radius: 15px;
        }
        .qr-box {
            background: #ffffff;
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            padding: 20px;
            position: relative;
        }
        .qr-locked {
            filter: blur(4px);
            opacity: 0.3;
        }
        .lock-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            text-align: center;
            width: 100%;
        }
        .data-box-custom {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 12px 15px;
        }
        .nav-pay .nav-link.active {
            background-color: #198754 !important;
            color: white;
        }
        .nav-pay .nav-link {
            color: #198754;
            font-weight: 500;
        }

        /* Responsive Mobile */
        @media (max-width: 991.98px) {
            .sidebar-wrapper { margin-left: -260px; }
            .sidebar-wrapper.active { margin-left: 0; }
            .main-content { margin-left: 0; }
            .main-content.active { margin-left: 260px; }
        }
    </style>
</head>
<body>

    <div class="sidebar-wrapper" id="sidebar">
        <div class="sidebar-brand">
            <h5 class="fw-bold m-0 text-uppercase text-white">Zaenul Huda Zen</h5>
            <small class="text-white-50" style="font-size: 11px;">Portal Santri Baru</small>
        </div>
        
        <ul class="sidebar-menu nav flex-column" id="menuTab" role="tablist">
            <li>
                <button class="nav-link active" id="tab-dashboard-btn" data-bs-toggle="tab" data-bs-target="#panel-dashboard" type="button" role="tab">
                    <i class="bi bi-grid-1x2-fill me-3"></i> Dashboard
                </button>
            </li>

            @if($santri->status == 'disetujui' || $santri->status == 'terdaftar' || $santri->status == 'DITERIMA')
                <li>
                    <a href="{{ route('santri.cetak-kartu', $santri->id) }}" target="_blank">
                        <i class="bi bi-qr-code-scan me-3"></i> Cetak Kartu Pendaftaran
                    </a>
                </li>
                <li>
                    <a href="{{ route('santri.formulir') }}">
                        <i class="bi bi-pencil-square me-3"></i> Perbaikan Data Formulir
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('santri.formulir') }}">
                        <i class="bi bi-file-earmark-text-fill me-3"></i> Formulir Pendaftaran
                    </a>
                </li>
            @endif

            @if(isset($status_saklar) && $status_saklar == 'buka')
                <hr class="text-white-50 my-2 mx-3">
                <li class="px-4 text-warning small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px; padding-top: 5px; padding-bottom: 5px;">Informasi Kelulusan</li>
                <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#panel-dashboard" type="button"><i class="bi bi-award me-3 text-warning"></i> Ucapan Selamat</button></li>
                
                <li>
                    <button class="nav-link" id="tab-pembayaran-btn" data-bs-toggle="tab" data-bs-target="#panel-pembayaran" type="button" role="tab">
                        <i class="bi bi-cash-stack me-3 text-white"></i> Informasi Pembayaran
                    </button>
                </li>
                
                <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#panel-dashboard" type="button"><i class="bi bi-calendar-event me-3"></i> Jadwal Daftar Ulang</button></li>
                <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#panel-dashboard" type="button"><i class="bi bi-box-seam me-3"></i> Daftar Perlengkapan</button></li>
                <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#panel-dashboard" type="button"><i class="bi bi-shield-exclamation me-3"></i> Peraturan Pondok</button></li>
            @endif

            <hr class="text-white-50 my-3 mx-3">
            <li>
                <a href="#" class="text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-3"></i> Keluar / Logout
                </a>
                <form id="logout-form" action="/logout" method="POST" class="d-none">@csrf</form>
            </li>
        </ul>
    </div>

    <div class="main-content" id="main-content">
        
        <div class="topbar d-flex justify-content-between align-items-center">
            <button class="btn btn-success d-lg-none" id="sidebarToggle">
                <i class="bi bi-list"></i> Menu
            </button>
            <div class="d-none d-lg-block">
                <span class="text-muted">Status pengumuman Masuk:</span> 
                <strong class="text-success text-uppercase">Ponpes Zaenul Huda</strong>
            </div>
            <div>
                <span class="badge bg-success py-2 px-3"><i class="bi bi-circle-fill text-warning me-1"></i> Akun Aktif</span>
            </div>
        </div>
        
        @if (session('sukses'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                ✨ <strong>Berhasil!</strong> {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="tab-content" id="menuTabContent">
            
            <div class="tab-pane fade show active" id="panel-dashboard" role="tabpanel">
                <div class="card hero-banner p-4 mb-4 border-0 shadow-sm">
                    <div class="card-body p-2">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="fw-bold mb-2">Halo, {{ $nama_tampilan ?? 'Calon ' . $santri->nama }}!</h2>
                                <p class="opacity-75 mb-3">Pantau terus status pendaftaran berkas administrasi Anda di sini.</p>
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                    <span class="small fw-semibold">Status Pendaftaran saat ini:</span>
                                    @if(isset($status_saklar) && $status_saklar == 'buka')
                                        @if($santri->status == 'disetujui' || $santri->status == 'terdaftar' || $santri->status == 'DITERIMA')
                                            <span class="badge bg-white text-success py-2 px-3 rounded-pill fw-bold text-uppercase shadow-sm">🎉 DITERIMA (LULUS SELEKSI)</span>
                                        @elseif($santri->status == 'ditolak' || $santri->status == 'DITOLAK')
                                            <span class="badge bg-danger text-white py-2 px-3 rounded-pill fw-bold text-uppercase shadow-sm">❌ BELUM LULUS SELEKSI</span>
                                        @else
                                            <span class="badge bg-warning text-dark py-2 px-3 rounded-pill fw-bold text-uppercase shadow-sm">⏳ SEDANG DIVERIFIKASI</span>
                                        @endif
                                    @else
                                        <span class="badge bg-warning text-dark py-2 px-3 rounded-pill fw-bold text-uppercase shadow-sm">⏳ SEDANG DALAM PROSES SELEKSI</span>
                                    @endif
                                </div>
                            </div>
                            @if($santri->status != 'disetujui' && $santri->status != 'terdaftar' && $santri->status != 'DITERIMA')
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="{{ route('santri.formulir') }}" class="btn btn-light btn-lg text-success fw-bold rounded-pill px-4 shadow-sm py-2 fs-6">
                                    <i class="bi bi-pencil-square me-1"></i> Isi / Edit Formulir
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card card-portal p-4 bg-white text-center shadow-sm h-100">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-qr-code-scan me-1 text-success"></i> Kartu Digital</h5>
                            <hr class="text-muted opacity-25">
                            <div class="qr-box mb-3 mx-auto" style="max-width: 240px;">
                                @if(isset($status_saklar) && $status_saklar == 'buka' && ($santri->status == 'disetujui' || $santri->status == 'terdaftar' || $santri->status == 'DITERIMA'))
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=ID:{{ $santri->id }}" alt="QR" class="img-fluid">
                                @else
                                    <div class="lock-overlay"><i class="bi bi-lock-fill fs-1 text-warning"></i></div>
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=locked" alt="Locked" class="img-fluid qr-locked">
                                @endif
                            </div>
                            <button class="btn btn-secondary w-100 rounded-pill fw-bold py-2" disabled>Cetak Kartu</button>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card card-portal p-4 bg-white shadow-sm h-100">
                            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-folder-check text-success me-2"></i>Ringkasan Formulir Santri</h5>
                            <div class="row g-3">
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Nama Lengkap:</small> <span class="fw-bold d-block">{{ $santri->nama ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Status Pendaftaran:</small> <span class="fw-bold d-block text-uppercase">{{ $santri->status_santri ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Jenis Kelamin:</small> <span class="fw-bold d-block">{{ $santri->jenis_kelamin ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Tempat, Tanggal Lahir:</small> <span class="fw-bold d-block">{{ trim(($santri->tempat_lahir ?? '-') . ', ' . ($santri->tanggal_lahir ?? '-'), ', ') }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">NIK:</small> <span class="fw-bold d-block">{{ $santri->nomor_nik ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">No. KK:</small> <span class="fw-bold d-block">{{ $santri->nomor_kk ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">No. HP Santri:</small> <span class="fw-bold d-block">{{ $santri->no_hp_santri ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Asal Sekolah:</small> <span class="fw-bold d-block">{{ $santri->asal_sekolah ?? '-' }}</span></div></div>
                                <div class="col-md-12"><div class="data-box-custom"><small class="text-muted">Alamat Domisili:</small> <span class="fw-bold d-block">{{ trim(($santri->alamat_kampung ?? '-') . ' | ' . ($santri->desa_kelurahan ?? '-') . ' | ' . ($santri->kecamatan ?? '-') . ' | ' . ($santri->kabupaten_kota ?? '-') . ' | ' . ($santri->provinsi ?? '-'), ' | ') }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Nama Ayah:</small> <span class="fw-bold d-block">{{ $santri->nama_ayah ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Nama Ibu:</small> <span class="fw-bold d-block">{{ $santri->nama_ibu ?? '-' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">NIK / KK Tersimpan:</small> <span class="fw-bold d-block">{{ !empty($santri->upload_kartu_keluarga) && $santri->upload_kartu_keluarga !== '-' ? 'Sudah ada' : 'Belum diunggah' }}</span></div></div>
                                <div class="col-md-6"><div class="data-box-custom"><small class="text-muted">Kode Pos:</small> <span class="fw-bold d-block">{{ $santri->kode_pos ?? '-' }}</span></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="panel-pembayaran" role="tabpanel">
                <div class="card card-portal p-4 bg-white shadow-sm">
                    <h5 class="fw-bold text-success border-start border-3 border-success ps-2 mb-4">
                        <i class="bi bi-wallet2 me-2"></i> INFORMASI ADMINISTRASI PEMBAYARAN SANTRI
                    </h5>

                    <ul class="nav nav-pills nav-pay mb-4 bg-light p-2 rounded-3 gap-2" id="pills-tab-pembayaran" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active rounded-3" id="sub-ringkasan" data-bs-toggle="pill" data-bs-target="#sub-panel-ringkasan" type="button"><i class="bi bi-grid-1x2-fill me-1"></i> Status Utama</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link rounded-3" id="sub-tagihan" data-bs-toggle="pill" data-bs-target="#sub-panel-tagihan" type="button"><i class="bi bi-list-columns-reverse me-1"></i> Rincian Tagihan</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link rounded-3" id="sub-upload" data-bs-toggle="pill" data-bs-target="#sub-panel-upload" type="button"><i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Bukti & Rekening</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="sub-panel-ringkasan" role="tabpanel">
                            <table class="table table-borderless align-middle">
                                <tr class="border-bottom border-light">
                                    <td class="text-muted py-3" style="width: 35%;">Nama Calon Santri</td>
                                    <td class="fw-bold text-dark py-3">: {{ $santri->nama }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-3">Status Keuangan</td>
                                    <td class="py-3">: <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold"><i class="bi bi-clock-history me-1"></i> Menunggu Konfirmasi / Belum Lunas</span></td>
                                </tr>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="sub-panel-tagihan" role="tabpanel">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light"><tr><th>Komponen Biaya</th><th class="text-end">Jumlah</th></tr></thead>
                                <tbody>
                                    <tr><td>Biaya Pendaftaran</td><td class="text-end">Rp 250.000</td></tr>
                                    <tr><td>Biaya Daftar Ulang & Atribut</td><td class="text-end">Rp 3.200.000</td></tr>
                                    <tr class="table-success fw-bold"><td>Total Pembayaran</td><td class="text-end text-success">Rp 3.450.000</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="sub-panel-upload" role="tabpanel">
                            <div class="p-3 bg-light rounded-3 mb-3 border-start border-3 border-success">
                                <strong>Bank Syariah Indonesia (BSI)</strong><br>
                                No. Rekening: <span class="fw-bold text-success">7722-1234-56</span> (An. Ponpes Zaenul Huda Zen)
                            </div>
                            <form action="/santri/pembayaran/upload" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Tanggal Transfer</label>
                                        <input type="date" name="tanggal_transfer" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">File Bukti Transaksi</label>
                                        <input type="file" name="bukti_transaksi" class="form-control" accept="image/*,application/pdf" required>
                                    </div>
                                    <div class="col-12 text-end"><button type="submit" class="btn btn-success rounded-3 btn-sm"><i class="bi bi-send me-1"></i>Kirim Bukti</button></div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">
                    <div class="alert alert-info border-0 rounded-3 d-flex align-items-start gap-3 p-3 mb-0">
                        <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
                        <div>
                            <strong class="d-block mb-1">Catatan Keuangan Panitia:</strong>
                            <span class="small text-secondary">{!! $setting->text_pembayaran ?? 'Pembayaran administrasi awal pendaftaran dapat dikoordinasikan langsung melalui sekretariat panitia pondok pesantren Zaenul Huda.' !!}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Logic Toggle Sidebar Mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                mainContent.classList.toggle('active');
            });
        }
    </script>
</body>
</html>
