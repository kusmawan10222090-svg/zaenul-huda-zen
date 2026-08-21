<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Pendaftaran Santri Baru - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: #198754; color: white; }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); border-radius: 8px; margin-bottom: 5px; font-size: 14px; padding: 10px 15px; text-decoration: none; display: block; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { color: white; background: rgba(255,255,255,0.15); font-weight: 600; }
        .step-circle { width: 40px; height: 40px; background-color: #e9ecef; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #6c757d; margin: 0 auto 8px; }
        .step-item.active .step-circle { background-color: #0a7242; color: white; }
        .step-line { flex-grow: 1; height: 3px; background-color: #e9ecef; margin-top: 20px; }
        .step-line.active { background-color: #198754; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 col-lg-2 sidebar p-3 d-flex flex-column">
            <div class="my-3 px-2">
                <h4 class="fw-bold m-0 text-white"><i class="bi bi-stars text-warning me-1"></i> Zaenul Huda Zen</h4>
                <small class="text-white-50 small" style="font-size: 12px;">Sistem Informasi Santri</small>
            </div>
            <hr class="text-white-50 my-2">
            
            <ul class="nav flex-column flex-grow-1">
                <li class="nav-item">
                    <a class="nav-link active" href="/dashboard-calon-santri">
                        <i class="bi bi-speedometer2 me-2"></i> Dasbor Utama
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/cetak-kartu/' . session('santri_id')) }}" target="_blank">
                        <i class="bi bi-qr-code-scan me-2"></i> Cetak Kartu Pendaftaran
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('santri.formulir-perbaikan') }}">
                        <i class="bi bi-pencil-square me-2"></i> Perbaikan Data Formulir
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/santri/formulir">
                        <i class="bi bi-file-earmark-text me-2"></i> Isi Formulir Data
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/santri/pembayaran">
                        <i class="bi bi-wallet2 me-2"></i> Info Pembayaran
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('santri.pengumuman') }}">
                        <i class="bi bi-info-circle me-2"></i> Info Kelulusan
                    </a>
                </li>
            </ul>
            
            <hr class="text-white-50 my-2">
            
            <a href="#" class="btn btn-danger btn-sm w-100 rounded-3 mb-2 fw-bold" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar / Logout
            </a>
            <form id="logout-form" action="/logout" method="POST" class="d-none">@csrf</form>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <strong>Berhasil!</strong> {{ session('sukses') }}
                    <button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card card-portal border-0 rounded-4 text-white mb-4 shadow-sm" style="background: linear-gradient(135deg, #198754, #0f5132);">
                <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h3 class="fw-bold mb-1">Assalamualaikum, {{ $santri->nama ?? 'Calon Santri' }}!</h3>
                        <p class="mb-0 opacity-75 small">NIK: {{ $santri->nomor_nik ?? '-' }} | No. Pendaftaran: #{{ str_pad($santri->id ?? 0, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <span class="badge bg-light text-success px-3 py-2 rounded-pill fw-bold">
                            <i class="bi bi-circle-fill text-warning me-1 small"></i> Akun Aktif & Dalam Proses
                        </span>
                    </div>
                </div>
            </div>

            <div class="card border-0 rounded-4 p-4 shadow-sm bg-white mb-4">
                <h6 class="fw-bold text-success border-start border-3 border-success ps-2 mb-4">PROSES TAHAPAN PENDAFTARAN</h6>
                <div class="d-flex align-items-center justify-content-between text-center mx-auto w-100" style="max-width: 800px;">
                    <div class="step-item active">
                        <div class="step-circle"><i class="bi bi-check"></i></div>
                        <span class="small fw-bold text-success">Daftar Akun</span>
                    </div>
                    <div class="step-line active"></div>
                    <div class="step-item active">
                        <div class="step-circle"><i class="bi bi-check"></i></div>
                        <span class="small fw-bold text-success">Isi Formulir</span>
                    </div>
                    <div class="step-line active"></div>
                    <div class="step-item active">
                        <div class="step-circle"><i class="bi bi-check"></i></div>
                        <span class="small fw-bold text-success">Validasi Berkas</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step-item">
                        <div class="step-circle">4</div>
                        <span class="small text-muted">Ujian Seleksi</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step-item">
                        <div class="step-circle">5</div>
                        <span class="small text-muted">Pengumuman</span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-lg-8">
                    
                    @if(true) {{-- Nanti kalau sudah selesai testing tinggal ganti menjadi: @if(($santri->status ?? '') == 'ditolak') --}}
                        <div class="card border-0 rounded-4 shadow-sm mb-4" style="background-color: #fff3cd; border-left: 5px solid #ffc107 !important;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-warning-emphasis d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-exclamation-triangle-fill text-warning"></i> Perbaikan Dokumen Diperlukan
                                </h5>
                                <p class="text-dark small mb-3" style="line-height: 1.6;">
                                    Mohon maaf, berkas pendaftaran atau data **Kartu Keluarga (KK)** Anda sebelumnya ditolak oleh panitia karena ada data yang tidak sesuai atau dokumen kurang jelas. Silakan klik tombol di bawah untuk membuka kembali formulir dan memperbaiki data Anda:
                                </p>
                                
                                <a href="{{ route('santri.formulir-perbaikan') }}" class="btn btn-danger btn-sm px-4 fw-bold rounded-pill shadow-sm">
                                    <i class="bi bi-pencil-square me-1"></i> Buka Formulir Perbaikan Data
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
                        <h6 class="fw-bold text-muted mb-0"><i class="bi bi-folder2-open me-2 text-warning"></i> STATUS VERIFIKASI BERKAS PENDAFTARAN</h6>
                        <hr>
                        <p class="small text-muted mb-0">Berkas pendaftaran Anda sedang dalam antrean verifikasi manual oleh sistem dan panitia pondok pesantren. Pantau terus halaman ini secara berkala.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
                        <h6 class="fw-bold text-muted mb-3"><i class="bi bi-person-bounding-box me-2 text-primary"></i> DATA RINGKAS</h6>
                        <table class="table table-borderless table-sm small mb-0">
                            <tr>
                                <td class="text-muted py-2" style="width: 35%;">Nama:</td>
                                <td class="fw-bold text-success text-end py-2">{{ $santri->nama ?? 'angga' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-2">Status KK:</td>
                                <td class="text-end py-2">
                                    <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">Perlu Revisi</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
