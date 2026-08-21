<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Kelulusan & Daftar Ulang</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #333;
            font-size: 0.82rem;
        }

        /* SIDEBAR HIJAU PORTAL - TIGHT & COMPACT SPACING */
        .sidebar-portal {
            background-color: #0c683c; /* Hijau Khas Pondok */
            color: #ffffff;
            min-height: 100vh;
            border-radius: 0 16px 16px 0;
            padding: 12px 10px;
        }

        .sidebar-brand-title {
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.1;
        }

        .sidebar-brand-sub {
            font-size: 0.68rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .sidebar-portal .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 0.78rem;
            padding: 6px 10px;
            border-radius: 6px;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
        }

        .sidebar-portal .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .sidebar-portal .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            font-weight: 700;
            box-shadow: inset 3px 0 0 #ffffff;
            padding-left: 10px;
        }

        .sidebar-portal .nav-link i {
            font-size: 0.9rem;
            margin-right: 6px;
        }

        /* CARD CONTENT STYLE */
        .info-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
            background-color: #ffffff;
            padding: 24px;
        }

        .info-list {
            list-style-type: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .info-list li {
            margin-bottom: 8px;
            display: flex;
            align-items: start;
            gap: 8px;
        }

        /* CHECKLIST SELEKSI STYLE */
        .requirement-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 12px;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }
        
        .requirement-box.success {
            border-left: 4px solid #198754;
            background-color: #f4faf6;
            border-color: #d1e7dd;
        }

        /* ANIMASI ROTASI JAM PASIR */
        @keyframes rotateHourglass {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(180deg); }
            100% { transform: rotate(360deg); }
        }

        .spinning-hourglass {
            animation: rotateHourglass 2.5s infinite ease-in-out;
            display: inline-block;
        }

        /* ANIMASI PING DENYUT WARNA */
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.4); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(25, 135, 84, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
        }

        .pulse-box {
            animation: pulse 2s infinite;
        }

        .mobile-bottom-nav {
            display: none;
        }

        .mobile-account-icon {
            display: none;
        }

        @media (max-width: 767.98px) {
            body {
                background: #f5f7f8;
                font-size: 0.74rem;
                padding-bottom: 76px;
            }

            .sidebar-portal {
                min-height: auto;
                height: 48px;
                border-radius: 0;
                padding: 0 12px;
                background: linear-gradient(90deg, #08743f, #0b6b3d);
                box-shadow: 0 3px 12px rgba(6, 78, 43, 0.22);
                display: flex !important;
                flex-direction: row !important;
                align-items: center;
                justify-content: space-between !important;
            }

            .sidebar-portal .brand-section {
                border-bottom: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .sidebar-portal .brand-section::before {
                content: "\F479";
                font-family: "bootstrap-icons";
                font-size: 1.05rem;
                line-height: 1;
            }

            .sidebar-brand-title {
                font-size: 0.74rem;
                line-height: 1;
                white-space: nowrap;
            }

            .sidebar-portal nav,
            .sidebar-portal > div:last-child {
                display: none !important;
            }

            .mobile-account-icon {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                color: #ffffff;
                font-size: 1.2rem;
            }

            .mobile-account-icon::after {
                content: "\F282";
                font-family: "bootstrap-icons";
                font-size: 0.7rem;
            }

            .content-panel {
                padding: 10px 6px 18px !important;
            }

            .portal-header-card {
                border-radius: 5px !important;
                padding: 8px 9px !important;
                margin-bottom: 8px !important;
                box-shadow: 0 1px 8px rgba(15, 23, 42, 0.06) !important;
            }

            .portal-header-card > span:first-child {
                font-size: 0.68rem !important;
                line-height: 1.2;
            }

            .portal-header-card .badge {
                font-size: 0.52rem !important;
                padding: 0.22rem 0.42rem !important;
                white-space: nowrap;
            }

            .info-card {
                border-radius: 7px;
                padding: 18px 14px;
                box-shadow: 0 2px 14px rgba(15, 23, 42, 0.05);
            }

            .info-card.text-center {
                min-height: calc(100vh - 185px);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 28px 22px !important;
            }

            .lock-icon-wrapper {
                width: 54px !important;
                height: 54px !important;
                margin-bottom: 16px !important;
            }

            .lock-icon-wrapper i {
                font-size: 1.65rem !important;
            }

            .info-card h4,
            .info-card h5 {
                font-size: 0.9rem !important;
                line-height: 1.25;
            }

            .info-card p,
            .info-card .text-secondary,
            .info-card .text-muted {
                font-size: 0.66rem !important;
                line-height: 1.55 !important;
            }

            .info-card .badge {
                font-size: 0.58rem !important;
                line-height: 1.2;
                white-space: normal;
            }

            .requirement-box {
                padding: 10px 11px;
            }

            .requirement-box .badge {
                margin-left: 8px;
            }

            .mobile-bottom-nav {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 1040;
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                min-height: 58px;
                padding: 5px 4px calc(5px + env(safe-area-inset-bottom));
                background: #08743f;
                border-top: 1px solid rgba(255, 255, 255, 0.16);
                box-shadow: -8px 22px rgba(6, 78, 43, 0.22);
            }

            .mobile-bottom-nav a {
                min-width: 0;
                color: rgba(255, 255, 255, 0.82);
                text-decoration: none;
                font-size: 0.48rem;
                font-weight: 700;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
            }

            .mobile-bottom-nav i {
                font-size: 0.95rem;
            }

            .mobile-bottom-nav a.active {
                color: #ffffff;
            }

            .mobile-bottom-nav a.active i {
                width: 28px;
                height: 22px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.14);
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

@php
    // Inisialisasi Tab Aktif Default
    $currentTab = $currentTab ?? 'kelulusan';

    // Ambil status pendaftaran utama santri
    $statusSantri = strtolower($santri?->status ?? 'pending');
    
    // Deteksi Saklar Publikasi secara bersih dari variabel rute
    $isAksesTerbuka = (isset($aksesPengumumanTerbuka) && $aksesPengumumanTerbuka === true);

    // Deteksi tipe santri pindahan
    $isPindahan = (strtolower($santri?->status_santri ?? '') === 'pindahan' || 
                   strtolower($santri?->jenis_pendaftaran ?? '') === 'pindahan' || 
                   str_contains(strtolower($santri?->program ?? ''), 'pindahan'));

    // Logika Kelulusan 3 Pilar Utama
    $isAdministrasiLulus = (strtolower($santri?->status_administrasi ?? '') === 'lulus' || $statusSantri === 'disetujui' || $statusSantri === 'terdaftar' || $statusSantri === 'lulus');
    $isQuranLulus = (strtolower($santri?->status_tes_quran ?? '') === 'lulus' || $statusSantri === 'disetujui' || $statusSantri === 'terdaftar' || $statusSantri === 'lulus');
    $isWawancaraLulus = (strtolower($santri?->status_tes_wawancara ?? '') === 'lulus' || $statusSantri === 'disetujui' || $statusSantri === 'terdaftar' || $statusSantri === 'lulus');
    
    // Pilar ke-4: Membaca Kitab Kuning (Hanya dihitung jika santri merupakan pindahan)
    $isKitabLulus = !$isPindahan || (strtolower($santri?->status_tes_kitab ?? '') === 'lulus' || $statusSantri === 'disetujui' || $statusSantri === 'terdaftar' || $statusSantri === 'lulus');

    // Syarat lulus mutlak
    $isLulus = ($isAdministrasiLulus && $isQuranLulus && $isWawancaraLulus && $isKitabLulus);
    
    // Proteksi URL: Jika belum lulus, paksa tab aktif hanya boleh kelulusan atau panduan kitab pindahan
    if (!$isLulus) {
        if ($currentTab !== 'kelulusan' && $currentTab !== 'kitab_panduan') {
            $currentTab = 'kelulusan';
        }
    }
@endphp

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <!-- ======================================================= -->
        <!-- SISI KIRI: SIDEBAR NAVIGASI (ADAPTIF MENURUT KELULUSAN) -->
        <!-- ======================================================= -->
        <div class="col-12 col-md-4 col-lg-3">
            <div class="sidebar-portal d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Sidebar -->
                    <div class="brand-section border-bottom border-white border-opacity-10 pb-2 mb-2 px-1">
                        <div class="sidebar-brand-title">Info Pengumuman PSB</div>
                    </div>
                    <span class="mobile-account-icon" aria-hidden="true"><i class="bi bi-person-circle"></i></span>

                    <!-- Menu Navigasi Dinamis -->
                    <nav class="nav flex-column">
                        <!-- Menu "Status Kelulusan" SELALU MUNCUL untuk siapa saja -->
                        <a href="{{ url('/santri/info-pengumuman/kelulusan') }}" class="nav-link {{ $currentTab == 'kelulusan' ? 'active' : '' }}">
                            <i class="bi bi-award"></i> Status Pendaftaran
                        </a>
                        @if($isLulus)
                            <a href="{{ url('/santri/info-pengumuman/informasi') }}" class="nav-link {{ $currentTab == 'informasi' ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-text"></i> Informasi Daftar Ulang
                            </a>
                            <a href="{{ url('/santri/info-pengumuman/jadwal') }}" class="nav-link {{ $currentTab == 'jadwal' ? 'active' : '' }}">
                                <i class="bi bi-calendar-event"></i> Jadwal Daftar Ulang
                            </a>
                            <a href="{{ url('/santri/info-pengumuman/persyaratan') }}" class="nav-link {{ $currentTab == 'persyaratan' ? 'active' : '' }}">
                                <i class="bi bi-folder-check"></i> Persyaratan
                            </a>
                            <a href="{{ url('/santri/info-pengumuman/perlengkapan') }}" class="nav-link {{ $currentTab == 'perlengkapan' ? 'active' : '' }}">
                                <i class="bi bi-box-seam"></i> Daftar Perlengkapan
                            </a>
                            <a href="{{ url('/santri/info-pengumuman/peraturan') }}" class="nav-link {{ $currentTab == 'peraturan' ? 'active' : '' }}">
                                <i class="bi bi-shield-exclamation"></i> Peraturan Pondok
                            </a>
                            <a href="{{ url('/santri/info-pengumuman/masuk') }}" class="nav-link {{ $currentTab == 'masuk' ? 'active' : '' }}">
                                <i class="bi bi-door-open"></i> Jadwal Masuk
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- Tombol Kembali Dashboard -->
                <div class="pt-2 border-top border-white border-opacity-10 mt-3">
                    <a href="{{ route('santri.dashboard') }}" class="btn btn-danger w-100 fw-bold rounded-3 py-1-5 d-flex align-items-center justify-content-center gap-2" style="font-size: 0.75rem; background-color: #dc3545; border: none;">
                        <i class="bi bi-box-arrow-left"></i> Kembali 
                    </a>
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- SISI KANAN: PANEL ISI KONTEN TAB                        -->
        <!-- ======================================================= -->
        <div class="col-12 col-md-8 col-lg-9 p-4 content-panel">
            
            <!-- HEADER PORTAL -->
            <div class="card border-0 shadow-sm rounded-3 p-3 mb-4 bg-white d-flex flex-row justify-content-between align-items-center portal-header-card">
                <span class="fw-bold text-dark" style="font-size: 0.95rem;">Pengumuman Calon Santri Baru</span>
                <span class="badge bg-success px-3 py-1-5 rounded-pill d-flex align-items-center gap-1.5" style="font-size: 0.72rem; font-weight: 600;">
                    <i class="bi bi-circle-fill text-white" style="font-size: 0.45rem;"></i> Akun aktif & terkoneksi
                </span>
            </div>

            <!-- TAB-CONTENT -->
            <div class="tab-content" id="nav-tabContent">
                
                @if($isAksesTerbuka)
                    <div class="tab-pane fade {{ $currentTab == 'kelulusan' ? 'show active' : '' }}" id="tab-kelulusan" role="tabpanel">
                        <div class="info-card">
                            
                            @if($isLulus)
                                <!-- ======================================================= -->
                                <!-- 1A. TAMPILAN JIKA SANTRI SUDAH LULUS (BERJARAK RAPAT KE ATAS) -->
                                <!-- ======================================================= -->
                                <div class="text-center pt-0 pb-2 mb-3">
                                    <div class="mb-2 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width: 58px; height: 58px;">
                                        <i class="bi bi-award-fill" style="font-size: 1.9rem;"></i>
                                    </div>
                                    <h4 class="fw-bold text-success mb-1" style="font-size: 1.25rem;">SELAMAT! pendaftaran Anda telah diterima</h4>
                                    <p class="text-muted mx-auto mb-0" style="max-width: 520px; font-size: 0.8rem; line-height: 1.5;">
                                        Berdasarkan koordinasi Panitia Penerimaan Santri Baru (PSB) Pondok Pesantren Zaenul Huda Zen, Anda dinyatakan memenuhi syarat pendaftaran.
                                    </p>
                                </div>

                                <hr class="my-3 text-muted">
                                <div class="mb-2">
                                    <h5 class="fw-bold text-dark mb-1" style="font-size: 0.92rem;">Syarat Pendaftaran Santri Baru</h5>
                                    <p class="text-muted mb-2.5" style="font-size: 0.76rem;">Seluruh syarat pendaftaran telah diverifikasi oleh panitia PSB:</p>
                                    
                                    <!-- CONTAINER DAFTAR SYARAT DENGAN FLEXBOX VERTIKAL YANG RAPAT KE ATAS -->
                                    <div class="d-flex flex-column gap-2">
                                        <!-- Administrasi -->
                                        <div class="requirement-box success d-flex align-items-center justify-content-between m-0">
                                            <div class="d-flex align-items-center gap-3">
                                                <i class="bi bi-patch-check-fill text-success fs-4"></i>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.85rem;">1. Berkas Pendaftaran</h6>
                                                    <span class="text-muted d-block" style="font-size: 0.75rem;">Berkas pendaftaran lengkap, sah, dan valid sesuai berkas fisik.</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-success rounded-pill px-3 py-1 text-nowrap">Diterima</span>
                                        </div>

                                        <!-- Verifikasi Identitas -->
                                        <div class="requirement-box success d-flex align-items-center justify-content-between m-0">
                                            <div class="d-flex align-items-center gap-3">
                                                <i class="bi bi-patch-check-fill text-success fs-4"></i>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.85rem;">2. Verifikasi Identitas</h6>
                                                    <span class="text-muted d-block" style="font-size: 0.75rem;">Data identitas calon santri telah diperiksa dan dinyatakan sesuai.</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-success rounded-pill px-3 py-1 text-nowrap">Diterima</span>
                                        </div>

                                        <!-- Status Pembayaran -->
                                        <div class="requirement-box success d-flex align-items-center justify-content-between m-0">
                                            <div class="d-flex align-items-center gap-3">
                                                <i class="bi bi-patch-check-fill text-success fs-4"></i>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.85rem;">3. Status Pembayaran</h6>
                                                    <span class="text-muted d-block" style="font-size: 0.75rem;">Pembayaran administrasi telah diterima.</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-success rounded-pill px-3 py-1 text-nowrap">Lunas</span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- ======================================================= -->
                                <!-- 1B. TAMPILAN JIKA BELUM LULUS / PROSES / REVISI / GAGAL -->
                                <!-- ======================================================= -->
                                <div class="text-center pt-0 pb-3">
                                    
                                    @if($statusSantri === 'ditolak')
                                        <!-- REVISI DATA / DITOLAK -->
                                        <div class="mb-3 d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle pulse-box" style="width: 64px; height: 64px;">
                                            <i class="bi bi-exclamation-triangle-fill" style="font-size: 2rem;"></i>
                                        </div>
                                        <h4 class="fw-bold text-danger mb-2" style="font-size: 1.2rem;">DOKUMEN MEMBUTUHKAN PERBAIKAN</h4>
                                        <p class="text-muted mx-auto mb-3" style="max-width: 490px; font-size: 0.82rem; line-height: 1.6;">
                                            Status berkas pendaftaran Anda saat ini ditangguhkan sementara, Silakan perbaiki data secepatnya.
                                        </p>
                                        <div class="mb-3">
                                            <a href="{{ route('santri.formulir-perbaikan') }}" class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill shadow-sm small" style="font-size: 0.8rem;">
                                                <i class="bi bi-pencil-square me-1"></i> Perbaiki Dokumen Sekarang
                                            </a>
                                        </div>
                                        <span class="text-warning-emphasis small d-block fw-bold mb-3"><i class="bi bi-exclamation-circle"></i> Setelah berkas diperbaiki, Panitia akan memvalidasi ulang.</span>

                                    @elseif($statusSantri === 'gagal' || $statusSantri === 'tidak_lulus' || $statusSantri === 'tidak lulus')
                                        <!-- TIDAK LULUS SELEKSI -->
                                        <div class="mb-3 d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle" style="width: 64px; height: 64px;">
                                            <i class="bi bi-x-circle-fill" style="font-size: 2rem;"></i>
                                        </div>
                                        <h4 class="fw-bold text-danger mb-2" style="font-size: 1.2rem;">MOHON MAAF, Berkas Anda Perlu Diperbaiki.</h4>
                                        <p class="text-muted mx-auto mb-3" style="max-width: 490px; font-size: 0.82rem; line-height: 1.6;">
                                            Berkas pendaftaran Anda dinyatakan tidak memenuhi syarat untuk diterima sebagai calon santri baru. Silakan hubungi panitia untuk informasi lebih lanjut.
                                        </p>
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1-5 rounded-pill mb-3" style="font-size: 0.72rem; font-weight: 600;">
                                            <i class="bi bi-info-circle me-1"></i> Status Hasil: Perbaikan Berkas
                                        </span>

                                    @else
                                        <!-- PROSES PENILAIAN SELEKSI (SEDANG BERJALAN) -->
                                        <div class="mb-3 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle pulse-box" style="width: 64px; height: 64px;">
                                            <i class="bi bi-hourglass-split spinning-hourglass text-success" style="font-size: 2rem;"></i>
                                        </div>
                                        <h4 class="fw-bold text-success mb-2" style="font-size: 1.2rem;">Pendaftaran Sedang Ditinjau</h4>
                                        <p class="text-muted mx-auto mb-3" style="max-width: 490px; font-size: 0.82rem; line-height: 1.6;">
                                            Berkas pendaftaran Anda telah diterima oleh panitia PSB. Saat ini, berkas Anda sedang ditinjau secara manual oleh tim seleksi. Mohon bersabar menunggu pengumuman resmi.
                                        </p>
                                        <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-10 rounded-3 text-start d-inline-block mx-auto mb-3" style="max-width: 490px; font-size: 0.78rem; line-height: 1.45;">
                                            <div class="d-flex align-items-center gap-2 text-success fw-bold mb-1">
                                                <i class="bi bi-activity"></i> Status: Sedang Ditinjau
                                            </div>
                                            <span class="text-muted d-block">
                                                @if($isPindahan)
                                                    Sebagai santri bertipe <strong>Pindahan</strong>, silakan klik menu "Panduan Tes Kitab" di sebelah kiri untuk mempelajari kisi-kisi ujian kitab kuning selagi menunggu pengumuman resmi dirilis.
                                                @else
                                                    Persiapkan diri Anda dengan baik untuk uji kelayakan lisan membaca Al-Qur'an dan wawancara kepribadian. Tetap berdoa ya!
                                                @endif
                                            </span>
                                        </div>
                                    @endif

                                    <hr class="my-3 text-muted border-dashed">
                                </div>
                            @endif

                        </div>
                    </div>

                    <!-- TAB 2: PANDUAN TES KITAB (KHUSUS PINDAHAN) -->
                    @if($isPindahan)
                        <div class="tab-pane fade {{ $currentTab == 'kitab_panduan' ? 'show active' : '' }}" id="tab-kitab_panduan" role="tabpanel">
                            <div class="info-card">
                                <h5 class="text-success fw-bold d-flex align-items-center gap-2 border-bottom pb-3 mb-3" style="font-size: 0.95rem;">
                                    <i class="bi bi-book-half me-2"></i>Panduan & Kisi-Kisi Materi Tes Kitab Kuning
                                </h5>
                                <div class="text-secondary" style="font-size: 0.82rem; line-height: 1.6; text-align: justify;">
                                    {!! $setting->text_tes_kitab ?? 'Panduan materi ujian membaca kitab kuning belum diisi oleh panitia.' !!}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- TAB-TAB LAINNYA YANG HANYA BISA DIAKSES SETELAH LULUS -->
                    @if($isLulus)
                        <!-- TAB INFORMASI -->
                        <div class="tab-pane fade {{ $currentTab == 'informasi' ? 'show active' : '' }}" id="tab-informasi" role="tabpanel">
                            <div class="info-card">
                                <h5 class="text-success fw-bold d-flex align-items-center gap-2 border-bottom pb-3 mb-3" style="font-size: 0.95rem;">
                                    <i class="bi bi-file-earmark-text-fill me-2"></i>Panduan Informasi Daftar Ulang
                                </h5>
                                <div class="text-secondary" style="font-size: 0.82rem; line-height: 1.6; text-align: justify;">
                                    {!! $setting->text_informasi ?? 'Panduan awal prosedur daftar ulang santri belum diisi oleh panitia.' !!}
                                </div>
                            </div>
                        </div>

                        <!-- TAB JADWAL -->
                        <div class="tab-pane fade {{ $currentTab == 'jadwal' ? 'show active' : '' }}" id="tab-jadwal" role="tabpanel">
                            <div class="info-card">
                                <h5 class="text-success fw-bold d-flex align-items-center gap-2 border-bottom pb-3 mb-3" style="font-size: 0.95rem;">
                                    <i class="bi bi-calendar-check-fill me-2"></i>Jadwal Daftar Ulang
                                </h5>
                                <div class="text-secondary" style="font-size: 0.82rem; line-height: 1.6;">
                                    {!! $setting->text_jadwal ?? '
                                    <ul class="info-list" style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                                        <li style="margin-bottom: 8px;"><i class="bi bi-clock-history text-success me-2"></i><strong>Pelaksanaan:</strong> 1 Juli s/d 10 Juli 2026</li>
                                        <li style="margin-bottom: 8px;"><i class="bi bi-hourglass-split text-success me-2"></i><strong>Waktu pelayanan:</strong> 08.00 - 15.00 WIB</li>
                                        <li style="margin-bottom: 0;"><i class="bi bi-geo-alt-fill text-success me-2"></i><strong>Tempat:</strong> Kantor Sekretariat PSB Ponpes Zaenul Huda Zen</li>
                                    </ul>' !!}
                                </div>
                            </div>
                        </div>

                        <!-- TAB PERSYARATAN -->
                        <div class="tab-pane fade {{ $currentTab == 'persyaratan' ? 'show active' : '' }}" id="tab-persyaratan" role="tabpanel">
                            <div class="info-card">
                                <h5 class="text-success fw-bold d-flex align-items-center gap-2 border-bottom pb-3 mb-3" style="font-size: 0.95rem;">
                                    <i class="bi bi-folder-check me-2"></i>Persyaratan Daftar Ulang
                                </h5>
                                <div class="text-secondary" style="font-size: 0.82rem; line-height: 1.6;">
                                    {!! $setting->text_syarat ?? '
                                    <ul class="info-list" style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                                        <li style="margin-bottom: 8px;"><i class="bi bi-check2-circle text-success me-2"></i>Membawa cetak Kartu Pendaftaran resmi.</li>
                                        <li style="margin-bottom: 8px;"><i class="bi bi-check2-circle text-success me-2"></i>Fotokopi Kartu Keluarga (KK) (2 lembar).</li>
                                        <li style="margin-bottom: 8px;"><i class="bi bi-check2-circle text-success me-2"></i>Pas foto terbaru ukuran 3x4 latar belakang biru (2 lembar).</li>
                                    </ul>' !!}
                                </div>
                            </div>
                        </div>

                        <!-- TAB PERLENGKAPAN -->
                        <div class="tab-pane fade {{ $currentTab == 'perlengkapan' ? 'show active' : '' }}" id="tab-perlengkapan" role="tabpanel">
                            <div class="info-card">
                                <h5 class="text-success fw-bold d-flex align-items-center gap-2 border-bottom pb-3 mb-3" style="font-size: 0.95rem;">
                                    <i class="bi bi-box-seam me-2"></i>Daftar Perlengkapan Santri
                                </h5>
                                <div class="text-secondary" style="font-size: 0.82rem; line-height: 1.6;">
                                    {!! $setting->text_perlengkapan ?? '
                                    <ul class="info-list" style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                                        <li style="margin-bottom: 8px;"><i class="bi bi-check2-square text-success me-2"></i>Pakaian ibadah (Baju koko putih untuk santri putra / Gamis gelap untuk putri).</li>
                                        <li style="margin-bottom: 8px;"><i class="bi bi-check2-square text-success me-2"></i>Peralatan mandi dan mencuci pribadi yang ditaruh di dalam wadah ringkas.</li>
                                        <li style="margin-bottom: 8px;"><i class="bi bi-check2-square text-success me-2"></i>Alat tulis, buku tulis, and Al-Qur\'an terjemahan ukuran sedang.</li>
                                        <li style="margin-bottom: 0;"><i class="bi bi-check2-square text-success me-2"></i>Perlengkapan tidur (Kasur lipat busa single dan bantal kecil).</li>
                                    </ul>' !!}
                                </div>
                            </div>
                        </div>

                        <!-- TAB PERATURAN -->
                        <div class="tab-pane fade {{ $currentTab == 'peraturan' ? 'show active' : '' }}" id="tab-peraturan" role="tabpanel">
                            <div class="info-card">
                                <h5 class="text-success fw-bold d-flex align-items-center gap-2 border-bottom pb-3 mb-3" style="font-size: 0.95rem;">
                                    <i class="bi bi-shield-exclamation me-2"></i>Peraturan Pondok Pesantren
                                </h5>
                                <div class="text-secondary" style="font-size: 0.82rem; line-height: 1.6;">
                                    {!! $setting->text_peraturan ?? '
                                    <ul class="info-list" style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                                        <li style="margin-bottom: 8px;"><i class="bi bi-exclamation-triangle text-success me-2"></i>Santri dilarang keras membawa alat komunikasi elektronik (HP/Laptop) kecuali izin tertulis pengasuh.</li>
                                        <li style="margin-bottom: 8px;"><i class="bi bi-exclamation-triangle text-success me-2"></i>Wajib mengikuti seluruh rangkaian kegiatan shalat berjamaah dan pengajian kitab tepat waktu.</li>
                                        <li style="margin-bottom: 0;"><i class="bi bi-exclamation-triangle text-success me-2"></i>Ketentuan besukan santri diatur berkala hanya pada hari libur resmi pondok.</li>
                                    </ul>' !!}
                                </div>
                            </div>
                        </div>

                        <!-- TAB JADWAL MASUK -->
                        <div class="tab-pane fade {{ $currentTab == 'masuk' ? 'show active' : '' }}" id="tab-masuk" role="tabpanel">
                            <div class="info-card">
                                <h5 class="text-success fw-bold d-flex align-items-center gap-2 border-bottom pb-3 mb-3" style="font-size: 0.95rem;">
                                    <i class="bi bi-door-open me-2"></i>Jadwal Masuk Pondok
                                </h5>
                                <div class="text-secondary" style="font-size: 0.82rem; line-height: 1.6;">
                                    {!! $setting->text_masuk_pondok ?? '
                                    <ul class="info-list" style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                                        <li style="margin-bottom: 8px;"><i class="bi bi-calendar-event text-success me-2"></i><strong>Kedatangan Santri Baru:</strong> Minggu, 15 Juli 2026.</li>
                                        <li style="margin-bottom: 8px;"><i class="bi bi-clock text-success me-2"></i><strong>Batas Akhir Check-in Asrama:</strong> Pukul 16.00 WIB.</li>
                                        <li style="margin-bottom: 0;"><i class="bi bi-people text-success me-2"></i>Diharapkan santri diantar langsung oleh orang tua/wali kandung untuk serah terima pengasuhan.</li>
                                    </ul>' !!}
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <!-- TAMPILAN ELEGAN JIKA PUBLIKASI PENGUMUMAN DIKUNCI / NONAKTIF -->
                    @foreach(['kelulusan', 'kitab_panduan', 'informasi', 'jadwal', 'persyaratan', 'pembayaran', 'perlengkapan', 'peraturan', 'masuk'] as $tab)
                        <div class="tab-pane fade {{ $currentTab == $tab ? 'show active' : '' }}" id="tab-{{ $tab }}" role="tabpanel">
                            <div class="info-card text-center py-5 px-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03); background-color: #ffffff;">
                                <div class="lock-icon-wrapper mb-3 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle" style="width: 60px; height: 60px;">
                                    <i class="bi bi-shield-lock-fill" style="font-size: 1.8rem;"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-2" style="font-size: 1rem;">Pengumuman Belum Dipublikasikan</h5>
                                <p class="text-muted mx-auto mb-0" style="max-width: 480px; font-size: 0.8rem; line-height: 1.6;">
                                    Mohon maaf, panitia penerimaan santri baru belum membuka secara resmi status publikasi pendaftaran serta panduan daftar ulang. Silakan periksa kembali halaman ini secara berkala nanti.
                                </p>
                                <div class="mt-4">
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-1-5 rounded-pill" style="font-size: 0.72rem; font-weight: 600;">
                                        <i class="bi bi-clock me-1"></i> Menunggu Aktivasi Panitia
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>
    </div>
</div>

<nav class="mobile-bottom-nav d-md-none" aria-label="Navigasi santri">
    <a href="{{ route('santri.dashboard') }}">
        <i class="bi bi-house-door-fill"></i>
        <span>Beranda</span>
    </a>
    <a href="{{ route('santri.dashboard') }}">
        <i class="bi bi-person-vcard-fill"></i>
        <span>Status</span>
    </a>
    <a class="active" href="{{ url('/santri/info-pengumuman/kelulusan') }}">
        <i class="bi bi-megaphone-fill"></i>
        <span>Pengumuman</span>
    </a>
    <a href="{{ url('/santri/info-pengumuman/jadwal') }}">
        <i class="bi bi-calendar2-check-fill"></i>
        <span>Daftar Ulang</span>
    </a>
    <a href="{{ route('santri.dashboard') }}">
        <i class="bi bi-three-dots"></i>
        <span>Lainnya</span>
    </a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>