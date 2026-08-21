<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Santri Baru - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        
        /* SIDEBAR CONFIG */
        .sidebar { min-height: 100vh; background: #198754; color: white; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); border-radius: 6px; margin-bottom: 1px; font-size: 13px; padding: 6px 10px; text-decoration: none; display: block; }
        .sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.08); color: #ffffff; }
        .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: #ffffff; font-weight: 600; }
        
        /* CARD BUTUH BANTUAN MINI DI SIDEBAR */
        .help-box { background: #212529; border-radius: 12px; padding: 12px; margin-top: auto; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.1); }
        .help-box h6 { font-size: 13px; color: #fff; font-weight: 600; margin-bottom: 4px; }
        .help-box p { font-size: 11px; color: #adb5bd; margin-bottom: 10px; line-height: 1.4; }
        .help-box .btn-wa { background: #198754; color: white; font-size: 12px; font-weight: 600; padding: 6px 10px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; transition: 0.2s; }
        .help-box .btn-wa:hover { background: #157347; color: white; }

        /* Custom helper untuk list data ringkas hlm detail */
        .info-detail-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px dashed #e9ecef; }
        .info-detail-row:last-child { border-bottom: none; }

        /* ELEGAN TIMELINE DESIGN FOR MONITORING (JARAK ANTAR ITEM SUPER DEKAT & DESIGN PREMIUM) */
        .timeline-monitoring { position: relative; padding-left: 35px; margin-bottom: 0; }
        .timeline-monitoring::before { content: ""; position: absolute; left: 12px; top: 10px; bottom: 10px; width: 2px; background: #e9ecef; }
        
        .timeline-item { position: relative; padding-bottom: 15px !important; }
        .timeline-item:last-child { padding-bottom: 0 !important; }
        .timeline-dot { position: absolute; left: -35px; top: 0px; width: 26px; height: 26px; border-radius: 50%; background: #ffffff; border: 2.5px solid #cbd5e1; display: flex; align-items: center; justify-content: center; font-size: 12px; z-index: 2; transition: all 0.3s ease; color: #94a3b8; }
        
        /* 🟢 STATUS SELESAI (ACTIVE) */
        .timeline-item.active .timeline-dot { border-color: #198754; background: #e8f5e9; color: #198754; font-weight: bold; }
        .timeline-item.active .timeline-title { color: #198754 !important; font-weight: 700; }
        
        /* 🟡 STATUS SEDANG PROSES (WARNING) */
        .timeline-item.warning .timeline-dot { border-color: #ffc107; background: #fffdf5; color: #d39e00; font-weight: bold; }
        .timeline-item.warning .timeline-title { color: #b58900 !important; font-weight: 700; }
        
        /* 🔴 STATUS DI TOLAK / GAGAL (DANGER) */
        .timeline-item.danger .timeline-dot { border-color: #dc3545; background: #fdf5f5; color: #dc3545; font-weight: bold; }
        .timeline-item.danger .timeline-title { color: #dc3545 !important; font-weight: 700; }

        /* ⚪ STATUS BELUM DIMULAI (DEFAULT/MUTED) */
        .timeline-item .timeline-title { color: #64748b; font-weight: 600; font-size: 13.5px; }

        /* STYLE BANNER BIRU MODERN */
        .banner-perlu-isi { background-color: #e0f2fe; border: 1px solid #bae6fd; }
        .banner-perlu-isi h5 { color: #0f172a; font-weight: 700; font-size: 1.15rem; }
        .banner-perlu-isi p { color: #334155; font-size: 14px; }
        .banner-perlu-isi .btn-mulai { background-color: #2563eb; color: #ffffff; font-weight: 600; border-radius: 12px; transition: all 0.2s ease-in-out; border: none; }
        .banner-perlu-isi .btn-mulai:hover { background-color: #1d4ed8; color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }

        .dashboard-page { min-height: 100vh; }
        .mobile-scroll-nav { scrollbar-width: none; }
        .mobile-scroll-nav::-webkit-scrollbar { display: none; }
        .mobile-user-avatar,
        .mobile-bottom-nav,
        .mobile-help-card,
        .mobile-logout-form { display: none; }
        .timeline-step { min-width: 0; }
        .timeline-step-body { min-width: 0; }

        @media (max-width: 767.98px) {
            body {
                background-color: #f6f2e8;
                padding-bottom: 82px;
            }
            .dashboard-page { padding-left: 0; padding-right: 0; }
            .dashboard-layout { margin-left: 0; margin-right: 0; }
            .dashboard-sidebar,
            .dashboard-content {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .sidebar {
                min-height: auto;
                position: relative;
                z-index: 2;
                display: block;
                padding: 26px 14px 74px !important;
                border-radius: 0 0 28px 28px;
                background: radial-gradient(circle at 15% 0%, rgba(255,255,255,0.15), transparent 28%), linear-gradient(145deg, #178f5a, #0b5a3b 70%);
                box-shadow: 0 14px 28px rgba(45, 56, 38, 0.20);
            }
            .sidebar .my-3 {
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }
            .sidebar h6 {
                font-size: 0.92rem !important;
                line-height: 1.25 !important;
                align-items: center !important;
                justify-content: center;
                text-align: center;
            }
            .sidebar h6 .bi { display: none; }
            .sidebar hr { display: none; }
            .mobile-user-avatar {
                position: absolute;
                right: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 38px;
                height: 38px;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: rgba(255,255,255,0.84);
                color: #0f5132;
                border: 2px solid rgba(255,255,255,0.55);
                box-shadow: 0 6px 14px rgba(0,0,0,0.18);
            }
            .sidebar .nav {
                display: none;
            }
            .sidebar > div:last-child {
                display: none;
            }

            .dashboard-content {
                padding: 0 9px 12px !important;
                margin-top: -64px;
                position: relative;
                z-index: 3;
            }
            .dashboard-content > .alert { margin-top: 0; }
            .welcome-card {
                border-radius: 8px !important;
                background: linear-gradient(135deg, #168251, #0e6a43) !important;
                color: #ffffff !important;
                box-shadow: 0 5px 14px rgba(30, 58, 39, 0.24) !important;
                margin-bottom: 0 !important;
            }
            .welcome-card-body {
                align-items: flex-start !important;
                gap: 5px;
                padding: 10px 11px !important;
                display: block !important;
            }
            .welcome-card h3 {
                font-size: 0.98rem !important;
                line-height: 1.25;
                color: #ffffff;
            }
            .welcome-meta {
                display: none;
            }
            .welcome-status {
                display: block;
                margin-top: 3px !important;
            }
            .welcome-status .badge {
                font-size: 0.6rem;
                padding: 0.22rem 0.4rem !important;
                border-radius: 4px !important;
                box-shadow: none;
            }
            .welcome-status .badge.bg-light,
            .welcome-status .badge.bg-white {
                background: #f0fff2 !important;
                color: #198754 !important;
                border: 1px solid #cfe9c0 !important;
            }

            .dashboard-content > .card:not(.welcome-card),
            .dashboard-content > a.banner-perlu-isi,
            .dashboard-content > .mobile-help-card {
                border-radius: 10px !important;
                box-shadow: 0 3px 12px rgba(88, 84, 68, 0.13) !important;
            }
            .dashboard-content > .card:not(.welcome-card):first-of-type {
                margin-top: 10px;
            }

            .card .card-body,
            .card.p-3 {
                padding: 10px 11px !important;
            }
            .dashboard-content > .card:not(.welcome-card) h6 {
                font-size: 0.76rem !important;
                line-height: 1.25;
            }
            .dashboard-content > .card:not(.welcome-card) p {
                font-size: 0.62rem !important;
                line-height: 1.35;
            }

            .banner-perlu-isi { border-radius: 10px !important; margin-top: 12px; }
            .banner-perlu-isi h5 { font-size: 0.92rem !important; }
            .banner-perlu-isi .btn-mulai { width: 100%; justify-content: center; }

            .timeline-container { display: grid; gap: 2px; }
            .timeline-step {
                align-items: flex-start !important;
                gap: 7px;
                padding: 5px 0 !important;
            }
            .timeline-step-icon {
                width: 18px;
                padding-top: 0;
                line-height: 1;
            }
            .timeline-step-icon i { font-size: 0.92rem !important; }
            .timeline-step-body { padding-left: 0 !important; padding-right: 0 !important; }
            .timeline-step-body h6 { font-size: 0.72rem !important; line-height: 1.15; }
            .timeline-step-body p {
                font-size: 0.57rem !important;
                line-height: 1.25;
                padding-right: 2px;
            }
            .timeline-step-badge .badge {
                font-size: 0.52rem !important;
                padding: 0.28rem 0.42rem !important;
                white-space: nowrap;
            }

            .mobile-help-card {
                display: block;
                background: #20282d;
                border: 1px solid rgba(255,255,255,0.08);
                padding: 11px 12px;
                margin-top: 10px;
            }
            .mobile-help-card h6 {
                color: #ffffff;
                font-size: 0.76rem;
                margin-bottom: 2px;
            }
            .mobile-help-card p {
                color: #c9d1d5;
                font-size: 0.59rem;
                line-height: 1.35;
                margin-bottom: 9px;
            }
            .mobile-help-actions {
                display: grid;
                grid-template-columns: 1fr;
                gap: 0;
            }
            .mobile-help-card .btn-wa {
                min-height: 34px;
                border: 0;
                border-radius: 6px;
                color: #ffffff;
                background: #198754;
                font-size: 0.72rem;
                font-weight: 700;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                text-decoration: none;
            }
            .mobile-help-card .btn-call {
                display: none;
            }

            .mobile-logout-form {
                display: block;
                margin-top: 8px;
                margin-bottom: 4px;
            }
            .mobile-logout-form button {
                width: 100%;
                min-height: 34px;
                border: 0;
                border-radius: 8px;
                background: #e63244;
                color: #ffffff;
                font-size: 0.7rem;
                font-weight: 800;
                box-shadow: 0 3px 10px rgba(180, 40, 55, 0.22);
            }

            .mobile-bottom-nav {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 1040;
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                min-height: 58px;
                padding: 5px 4px calc(5px + env(safe-area-inset-bottom));
                background: rgba(255, 255, 255, 0.98);
                border-top: 1px solid #e9e6dd;
                box-shadow: 0 -6px 20px rgba(58, 55, 43, 0.12);
                backdrop-filter: blur(10px);
            }
            .mobile-bottom-nav.has-qr {
                grid-template-columns: repeat(5, 1fr);
            }
            .mobile-bottom-nav a {
                color: #74736d;
                text-decoration: none;
                font-size: 0.54rem;
                font-weight: 700;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
            }
            .mobile-bottom-nav i { font-size: 0.98rem; }
            .mobile-bottom-nav a.active { color: #198754; }
            .mobile-bottom-nav a.active i {
                width: 26px;
                height: 22px;
                border-radius: 999px;
                background: #eaf6ee;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .pb-2.border-bottom.mb-2 h5 { font-size: 0.76rem !important; }
            .pb-2.border-bottom.mb-2 p {
                line-height: 1.35;
                font-size: 0.56rem !important;
            }

            .dashboard-content .card-body > .row.align-items-center {
                align-items: flex-start !important;
                margin-bottom: 9px !important;
                padding-bottom: 8px;
                border-bottom: 1px dashed #edf0e8;
            }
            .dashboard-content .card-body > .row.align-items-center:last-child {
                border-bottom: 0;
                margin-bottom: 0 !important;
                padding-bottom: 0;
            }
            .dashboard-content .card-body > .row.align-items-center > .col-5,
            .dashboard-content .card-body > .row.align-items-center > .col-auto,
            .dashboard-content .card-body > .row.align-items-center > .col {
                flex: 0 0 100%;
                max-width: 100%;
                width: 100%;
            }
            .dashboard-content .card-body > .row.align-items-center > .col-5 {
                font-size: 0.62rem;
                margin-bottom: 2px;
            }
            .dashboard-content .card-body > .row.align-items-center > .col-auto {
                display: none;
            }
            .dashboard-content .card-body > .row.align-items-center > .col {
                font-size: 0.72rem;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }
        }

        @media (max-width: 380px) {
            .dashboard-content { padding: 10px !important; }
            .welcome-card h3 { font-size: 0.9rem !important; }
            .timeline-step-body h6 { font-size: 0.68rem !important; }
            .timeline-step-body p { font-size: 0.54rem !important; }
            .timeline-step-badge .badge { font-size: 0.49rem !important; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="container-fluid dashboard-page">
    <div class="row dashboard-layout">
        
        @php
            /* Menentukan status pemetaan tab pendaftaran calon santri */
            if (request()->is('santri/formulir*') || request()->get('page') === 'formulir') {
                $currentPage = 'formulir';
            } elseif (request()->get('page') === 'data-ringkas') {
                $currentPage = 'data-ringkas';
            } elseif (request()->get('page') === 'perbaikan-berkas') {
                $currentPage = 'perbaikan-berkas';
            } else {
                $currentPage = 'dashboard';
            }
            
            /* Penyelarasan logika pendaftar baru */
            $nikSekarang = $santri?->nomor_nik ?? '';
            if (empty($nikSekarang) || $nikSekarang === '-' || $nikSekarang === '0000000000000000') {
                $statusPendaftaran = 'baru';
            } else {
                $statusPendaftaran = strtolower($santri?->status ?? 'pending');
            }

            /* Validasi status kelulusan seleksi */
            $statusAdminStr = strtolower($santri?->status_administrasi ?? 'menunggu');
            $statusQuranStr = strtolower($santri?->status_tes_quran ?? 'menunggu');
            $statusWawancaraStr = strtolower($santri?->status_tes_wawancara ?? 'menunggu');
            $statusKitabStr = strtolower($santri?->status_tes_kitab ?? 'menunggu');

            $isPindahan = (isset($santri->status_santri) && strtolower($santri->status_santri) === 'pindahan') || 
                          (!empty($santri->nama_pesantren_asal));

            $isButuhRevisi = ($statusPendaftaran === 'ditolak' || 
                              $statusAdminStr === 'ditolak' || 
                              $statusAdminStr === 'perbaikan');

            $isLulusQuran = ($statusQuranStr === 'lulus');
            $isLulusWawancara = ($statusWawancaraStr === 'lulus');
            $isLulusKitab = !$isPindahan || ($statusKitabStr === 'lulus');
            $isLulusAdministrasi = ($statusAdminStr === 'lulus');

            $isLulusUjian = ($isLulusAdministrasi && $isLulusQuran && $isLulusWawancara && $isLulusKitab);
        @endphp

        <!-- ======================================================= -->
        <!-- AREA SIDEBAR KIRI                                       -->
        <!-- ======================================================= -->
        <div class="col-md-3 col-lg-2 sidebar dashboard-sidebar p-3">
            <div>
                <div class="my-3">
                    <h6 class="fw-bold m-0 text-white d-flex align-items-start gap-2" style="font-size: 20px; letter-spacing: 0.3px; line-height: 1.4;">
                        <i class="bi bi-sparkles text-warning fs-6"></i> 
                        <div>
                        Sistem Informasi PSB  <br>
                        </div>
                    </h6>
                    <span class="mobile-user-avatar" aria-hidden="true">
                        <i class="bi bi-person-circle"></i>
                    </span>
                </div>
                <hr class="text-white-50 my-2">
                
                <ul class="nav flex-column mobile-scroll-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ $currentPage === 'dashboard' ? 'active' : '' }}" href="?page=dashboard">
                            <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard Utama
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ $currentPage === 'data-ringkas' ? 'active' : '' }}" href="?page=data-ringkas">
                            <i class="bi bi-person-bounding-box me-2"></i> Data Ringkas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->is('santri/pembayaran*') ? 'active' : '' }}" href="/santri/pembayaran">
                            <i class="bi bi-wallet2 me-2"></i> Info Pembayaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('santri.pengumuman') }}">
                            <i class="bi bi-info-circle-fill me-2"></i> Info Pengumuman
                        </a>
                    </li>
                 @php
    $dataSantri = \App\Models\CalonSantri::find(session('santri_id'));
@endphp

{{-- Menunya HANYA muncul jika tempat_lahir sudah terisi (artinya form sudah dikirim) --}}
@if($dataSantri && !empty($dataSantri->tempat_lahir) && $dataSantri->tempat_lahir !== '-')
    <li class="nav-item">
        <a class="nav-link text-white {{ request()->routeIs('santri.cetak-kartu') ? 'active' : '' }}"
           href="{{ route('santri.cetak-kartu', session('santri_id')) }}">
            <i class="bi bi-qr-code me-2"></i>
            QR Code Pendaftaran
        </a>
    </li>
@endif
                    @if($statusPendaftaran === 'lunas' || $statusPendaftaran === 'terdaftar')
                        <li class="nav-item mt-1">
                            <a class="nav-link text-warning fw-bold border border-warning border-opacity-25" href="{{ route('santri.cetak-kartu', $santri->id ?? session('santri_id')) }}" target="_blank" style="background: rgba(255, 193, 7, 0.05);">
                                <i class="bi bi-printer me-2"></i> Cetak Kartu
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
            

            <div>
                <div class="help-box">
                    <h6><i class="bi bi-headset text-warning me-1"></i> Butuh Bantuan?</h6>
                    <p>Hubungi panitia jika mengalami kendala sistem</p>
                    <a href="https://wa.me/628587137204" target="_blank" class="btn-wa">
                        <i class="bi bi-whatsapp"></i> Chat Panitia
                    </a>
                </div>

                <form id="logout-form" action="/logout" method="POST" class="w-100 m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100 rounded-3 mb-2 fw-bold py-2 d-flex align-items-center justify-content-center gap-1" style="font-size: 13px; border: none;">
                        <i class="bi bi-box-arrow-left me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- AREA KONTEN UTAMA                                       -->
        <!-- ======================================================= -->
        <div class="col-md-9 col-lg-10 dashboard-content p-3">
            
            <!-- NOTIFIKASI ALERT BERHASIL DAFTAR AKUN / UPDATE DATA -->
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 p-3 mb-3" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-patch-check-fill fs-4 me-2 text-success"></i>
                        <div>
                            <strong class="d-block" style="font-size: 0.9rem;">✨ Berhasil!</strong>
                            <span style="font-size: 0.8rem;">{{ session('sukses') }}</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close py-3" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- HEADER SELAMAT DATANG DENGAN BADGE STATUS -->
            <div class="card welcome-card border-0 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #198754, #0f5132); margin-bottom: 6px !important;">
                <div class="card-body welcome-card-body p-3 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h3 class="fw-bold mb-1" style="font-size: 1.35rem;">Assalamualaikum, {{ $santri?->nama ?? 'Calon Santri Baru' }}!</h3>
                        <p class="welcome-meta mb-0 text-white small">NIK: {{ ($santri?->nomor_nik === '0000000000000000' || $santri?->nomor_nik === '-') ? 'Belum Diisi' : ($santri?->nomor_nik ?? '-') }} | No. Pendaftaran: #{{ isset($santri?->id) ? str_pad($santri->id, 4, '0', STR_PAD_LEFT) : '0000' }}</p>
                    </div>
                    <div class="welcome-status mt-2 mt-md-0">
                        @if($statusPendaftaran === 'disetujui' || $statusPendaftaran === 'terdaftar')
                            <span class="badge bg-light text-success px-3 py-2 rounded-pill fw-bold">
                                <i class="bi bi-circle-fill text-success me-1 small"></i> Akun Identitas Valid
                            </span>
                        @elseif($isButuhRevisi)
                            <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold">
                                <i class="bi bi-exclamation-triangle-fill me-1 small"></i> Butuh Perbaikan
                            </span>
                        @elseif($statusPendaftaran === 'baru')
                            <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold border">
                                <i class="bi bi-star-fill text-warning me-1 small"></i> Pengguna Baru
                            </span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                                <i class="bi bi-clock-history me-1 small"></i> Menunggu Verifikasi
                            </span>
                        @endif
                    </div>
                </div>
            </div>

           <!-- TAMPILAN VIEW DATA RINGKAS -->
@if($currentPage === 'data-ringkas')
    <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
        <!-- Header Card -->
        <div class="d-flex align-items-center mb-4 pb-2 border-bottom">
            <div class="bg-success-subtle text-success p-2 rounded-3 me-2" style="line-height: 1;">
                <i class="bi bi-person-bounding-box fs-4"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark m-0">Ringkasan Profil Calon Santri Baru</h5>
            </div>
        </div>
        
        <!-- Body Card -->
        <div class="card-body p-0">
            <!-- Baris 1: Nama Lengkap -->
            <div class="row align-items-center mb-3">
                <div class="col-5 col-md-4 text-muted fw-medium">
                    <i class="bi bi-person me-2 text-success"></i>Nama Lengkap
                </div>
                <div class="col-auto px-0 text-dark fw-semibold">:</div>
                <div class="col text-dark fw-bold">
                    {{ $santri?->nama_lengkap ? Str::title($santri->nama_lengkap) : ($santri?->nama ? Str::title($santri->nama) : 'Belum Mengisi Data') }}
                </div>
            </div>

            <!-- Baris 2: Jenis Kelamin -->
            <div class="row align-items-center mb-3">
                <div class="col-5 col-md-4 text-muted fw-medium">
                    <i class="bi bi-gender-ambiguous me-2 text-success"></i>Jenis Kelamin
                </div>
                <div class="col-auto px-0 text-dark fw-semibold">:</div>
                <div class="col text-dark fw-semibold">
                    @php
                        $jk = strtolower(trim($santri?->jenis_kelamin ?? ''));
                    @endphp

                    @if(empty($jk) || $jk === '-' || $jk === 'belum diisi')
                        <span class="text-muted">Belum Diisi</span>
                    @elseif($jk === 'perempuan' || $jk === 'p')
                        Perempuan
                    @elseif($jk === 'laki-laki' || $jk === 'l' || $jk === 'laki laki')
                        Laki-laki
                    @else
                        {{ Str::title($santri->jenis_kelamin) }}
                    @endif
                </div>
            </div>

            <!-- Baris 3: Status Santri (Baru / Pindahan) -->
            <div class="row align-items-center mb-3">
                <div class="col-5 col-md-4 text-muted fw-medium">
                    <i class="bi bi-person-badge-fill me-2 text-success"></i>Status Santri
                </div>
                <div class="col-auto px-0 text-dark fw-semibold">:</div>
                <div class="col text-dark fw-semibold">
                    @php
                        $sttsSantri = strtolower(trim($santri?->status_santri ?? ''));
                    @endphp
                    
                    @if($sttsSantri === 'pindahan' || $sttsSantri === 'pindah')
                        <span class="badge bg-info text-dark rounded-pill px-3 py-1 fw-bold" style="font-size: 11px;">SANTRI PINDAHAN</span>
                    @else
                        <span class="badge bg-secondary text-white rounded-pill px-3 py-1 fw-bold" style="font-size: 11px;">SANTRI BARU</span>
                    @endif
                </div>
            </div>

            <!-- Baris 4: Tanggal Pendaftaran -->
            <div class="row align-items-center mb-3">
                <div class="col-5 col-md-4 text-muted fw-medium">
                    <i class="bi bi-calendar-event me-2 text-success"></i>Tgl Registrasi
                </div>
                <div class="col-auto px-0 text-dark fw-semibold">:</div>
                <div class="col text-dark fw-semibold">
                    @php
                        $tgl = $santri?->tanggal_daftar_pesantren ?? $santri?->created_at ?? null;
                    @endphp
                    @if($tgl && $tgl !== '1970-01-01')
                        {{ \Carbon\Carbon::parse($tgl)->locale('id')->translatedFormat('d F Y') }}
                    @else
                        {{ date('d F Y') }}
                    @endif
                </div>
            </div>

            <!-- Baris 5: Status Berkas / Pendaftaran -->
            <div class="row align-items-center">
                <div class="col-5 col-md-4 text-muted fw-medium">
                    <i class="bi bi-shield-check me-2 text-success"></i>Status Berkas
                </div>
                <div class="col-auto px-0 text-dark fw-semibold">:</div>
                <div class="col d-flex align-items-center">
                    @php
                        // Menggunakan field 'status' dari Controller untuk verifikasi berkas
                        $statusBerkas = strtolower(trim($santri?->status ?? 'pending'));
                    @endphp

                    @if($statusBerkas === 'ditolak')
                        <span class="badge bg-danger rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">Perlu Perbaikan</span>
                    @elseif($statusBerkas === 'disetujui' || $statusBerkas === 'setuju' || $statusBerkas === 'terdaftar' || $statusBerkas === 'aktif')
                        <span class="badge bg-success rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">Diverifikasi</span>
                    @else
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">Dalam Antrean Review</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
      <!-- TAMPILAN VIEW PERBAIKAN BERKAS (SINKRON 100% KK & PAS FOTO 3x4) -->
      @elseif($currentPage === 'perbaikan-berkas')
          <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
              <div class="d-flex align-items-center mb-4 pb-2 border-bottom">
                  <div class="bg-danger-subtle text-danger p-2 rounded-3 me-2" style="line-height: 1;">
                      <i class="bi bi-pencil-square fs-4"></i>
                  </div>
                  <div>
                      <h5 class="fw-bold text-dark m-0">Formulir Perbaikan Dokumen & Data</h5>
                      <p class="text-muted small mb-0">Unggah kembali dokumen atau perbarui data Anda sesuai dengan instruksi perbaikan dari tim penilai admin.</p>
                  </div>
              </div>

              <!-- FORM PERBAIKAN DOKUMEN (SINKRON KE CONTROLLER & METHOD PUT) -->
              <form action="{{ route('santri.perbaikan-dokumen', $santri->id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                  
                  <!-- 📢 KOTAK INSTRUKSI DINAMIS DARI ADMIN -->
                  <div class="p-3 bg-danger bg-opacity-10 text-danger-emphasis rounded-3 border border-danger border-opacity-20 mb-4" style="font-size: 0.85rem; line-height: 1.45;">
                      <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Instruksi Perbaikan dari Admin:</div>
                      <div class="p-2 bg-white rounded border border-danger border-opacity-10 text-dark fw-semibold font-monospace" style="font-size: 0.8rem;">
                          {{ $santri->catatan_revisi ?? 'Harap unggah kembali berkas Anda dengan format yang sesuai.' }}
                      </div>
                  </div>

                  <div class="row">
                      <!-- 📑 INPUT 1: KARTU KELUARGA (Hanya tampil/wajib diisi jika admin meminta revisi KK) -->
                      @if(empty($santri->catatan_revisi) || str_contains(strtolower($santri->catatan_revisi), 'keluarga') || str_contains(strtolower($santri->catatan_revisi), 'kk'))
                      <div class="col-md-6 mb-4">
                          <div class="p-3 border rounded-3 h-100">
                              <label class="form-label small fw-bold text-dark"><i class="bi bi-file-earmark-text text-danger me-1"></i> Perbarui Scan Kartu Keluarga</label>
                              <p class="text-muted" style="font-size: 11px;">Format: JPG/PNG/PDF, Max 2MB</p>
                              <input type="file" name="upload_kartu_keluarga" class="form-control rounded-3 mb-3">

                              @php
                                  $kkTerakhir = $santri?->upload_kartu_keluarga ?? null;
                                  $kkTerakhirAda = !empty($kkTerakhir) && $kkTerakhir !== '-' && file_exists(public_path('uploads/kk/' . $kkTerakhir));
                              @endphp

                              @if($kkTerakhirAda)
                                  <div class="p-2 border rounded-2 bg-light text-center">
                                      <div class="text-secondary small mb-1" style="font-size: 11px;">Preview KK Sebelumnya:</div>
                                      <img src="{{ asset('uploads/kk/' . $kkTerakhir) }}" class="img-fluid rounded-1" alt="KK Terakhir" style="max-height: 120px; object-fit: contain;">
                                  </div>
                              @endif
                          </div>
                      </div>
                      @endif

                      <!-- 📸 INPUT 2: PAS FOTO 3X4 (Hanya tampil/wajib diisi jika admin meminta revisi Pas Foto) -->
                      @if(empty($santri->catatan_revisi) || str_contains(strtolower($santri->catatan_revisi), 'foto') || str_contains(strtolower($santri->catatan_revisi), 'pas foto'))
                      <div class="col-md-6 mb-4">
                          <div class="p-3 border rounded-3 h-100">
                              <label class="form-label small fw-bold text-dark"><i class="bi bi-image text-danger me-1"></i> Perbarui Pas Foto Formal (3x4)</label>
                              <p class="text-muted" style="font-size: 11px;">Format: JPG/PNG, Ukuran Presisi, Max 2MB</p>
                              <input type="file" name="foto" class="form-control rounded-3 mb-3">

                              @php
                                  $fotoTerakhir = $santri?->foto ?? null;
                                  $fotoTerakhirAda = !empty($fotoTerakhir) && $fotoTerakhir !== '-' && file_exists(storage_path('app/public/' . $fotoTerakhir));
                              @endphp

                              @if($fotoTerakhirAda)
                                  <div class="p-2 border rounded-2 bg-light text-center">
                                      <div class="text-secondary small mb-1" style="font-size: 11px;">Preview Foto Sebelumnya:</div>
                                      <img src="{{ asset('storage/' . $fotoTerakhir) }}" class="img-fluid rounded-1" alt="Foto Terakhir" style="max-height: 120px; width: 90px; object-fit: cover;">
                                  </div>
                              @endif
                          </div>
                      </div>
                      @endif
                  </div>

                  <div class="text-end mt-3 pt-2 border-top">
                      <button type="submit" class="btn btn-danger rounded-pill px-5 py-2.5 fw-bold shadow-sm">
                          <i class="bi bi-cloud-arrow-up-fill me-2"></i> Kirim Pembaruan Berkas
                      </button>
                  </div>
              </form>
          </div>

            <!-- TAMPILAN DEFAULT DASHBOARD -->
            @else
                @if($statusPendaftaran === 'baru')
                    <a href="{{ route('santri.formulir') }}"
                       class="banner-perlu-isi rounded-4 p-3 shadow-sm mb-2 d-block text-decoration-none"
                       aria-label="Mulai isi formulir pendaftaran"
                       style="border: 1px solid #bae6fd; cursor: pointer; position: relative; z-index: 10001; pointer-events: auto; display: block;">
                        <h5 class="d-flex align-items-center gap-2 mb-1" style="font-size: 1.05rem; color: #0f172a;">
                            <span>??</span> Silakan Isi Formulir Pendaftaran
                        </h5>
                        <p class="mb-3 small" style="line-height: 1.4; color: #334155;">
                            Akun Anda berhasil dibuat. Untuk memulai seleksi administrasi, harap lengkapi formulir biodata.
                        </p>
                        <span class="btn btn-mulai px-4 py-2 fw-bold d-inline-flex align-items-center gap-2"
                           style="font-size: 13px; border-radius: 10px; position: relative; z-index: 3; color: white; text-decoration: none; pointer-events: none;">
                            Mulai Isi Formulir Sekarang <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                @endif

                @if($statusPendaftaran === 'pending' && !$isButuhRevisi)
                    <div class="card border-0 rounded-4 shadow-sm" style="background-color: #fff3cd; border-left: 6px solid #ffc107 !important; margin-bottom: 6px !important;">
                        <div class="card-body p-2.5">
                            <h6 class="fw-bold text-warning-emphasis d-flex align-items-center gap-2 mb-1 fs-6" style="font-size: 0.9rem !important;">
                                ⏳ Berkas Dalam Antrean Verifikasi
                            </h6>
                            <p class="text-dark small mb-0" style="line-height: 1.4; font-size: 12.5px;">
                                Terima kasih telah mengisi formulir pendaftaran. Berkas Anda saat ini sedang dalam antrean verifikasi manual oleh sistem dan panitia pondok pesantren.
                            </p>
                        </div>
                    </div>
                @elseif($statusPendaftaran === 'disetujui' || $statusPendaftaran === 'terdaftar')
                    <div class="card border-0 rounded-4 shadow-sm" style="background-color: #d1e7dd; border-left: 6px solid #198754 !important; margin-bottom: 6px !important;">
                        <div class="card-body p-2.5">
                            <h6 class="fw-bold text-success d-flex align-items-center gap-2 mb-1 fs-6" style="font-size: 0.9rem !important;">
                                🎉 Selamat! Berkas Anda Diterima
                            </h6>
                            <p class="text-dark small mb-0" style="line-height: 1.4; font-size: 12.5px;">
                                Pendaftaran Anda telah dikonfirmasi oleh admin.
                            </p>
                        </div>
                    </div>
             @elseif($isButuhRevisi)
    <div class="card border-0 rounded-4 shadow-sm" style="background-color: #f8d7da; border-left: 6px solid #dc3545 !important; margin-bottom: 6px !important;">
        <div class="card-body p-3"> <!-- p-2.5 diganti p-3 agar standar -->
            <h6 class="fw-bold text-danger d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-exclamation-triangle-fill"></i> Dokumen Perlu Diperbaiki
            </h6>
            
            @if(!empty($santri->catatan_revisi))
                <div class="p-2 my-2 rounded-3 bg-white text-dark small border-start border-3 border-danger">
                    <strong>Catatan Admin:</strong> "{{ $santri->catatan_revisi }}"
                </div>
            @endif

            <p class="text-dark small mb-2" style="line-height: 1.4;">
                Admin meminta perbaikan, silakan buka formulir perbaikan untuk mengirim ulang data.
            </p>
            
            <a href="{{ route('santri.dashboard', ['page' => 'perbaikan-berkas']) }}" class="btn btn-danger btn-sm px-3 fw-bold rounded-pill shadow-sm">
            <i class="bi bi-pencil-square"></i> Buka Formulir Perbaikan
            </a>
        </div>
    </div>
@endif

               <div class="card border-0 rounded-4 p-3 shadow-sm bg-white">
    <div class="pb-2 border-bottom mb-2">
        <h5 class="fw-bold text-dark mb-1" style="font-size: 1rem;">
            <i class="bi bi-shield-check text-success me-1"></i> Progres Pendaftaran
        </h5>
        <p class="text-muted small mb-0">Tahapan pelacakan dokumen administrasi pendaftaran secara real-time.</p>
    </div>

    @php
        // ... (biarkan logika PHP Anda yang sudah ada di sini tetap sama) ...
        $statusUtama  = strtolower($santri->status ?? '');
        $statusBerkas = strtolower($santri->status_berkas ?? '');
        $statusAdmin  = strtolower($santri->status_administrasi ?? '');
        $statusBayar  = strtolower($santri->status_pembayaran ?? $santri->status_bayar ?? '');
        $statusSeleksi = strtolower($santri->status_seleksi ?? '');
        $statusDaftarUlang = strtolower($santri->status_daftar_ulang ?? '');
        $statusKartu = strtolower($santri->status_kartu ?? '');
        $sudahScanKartu = $statusKartu === 'sudah' || !empty($santri->tgl_scan);

        $totalTagihan  = $santri->total_tagihan ?? 0; 
        $jumlahDibayar = $santri->jumlah_sudah_dibayar ?? ($pembayaran->jumlah ?? 0);

        if ($santri && !empty($santri->tempat_lahir) && $santri->tempat_lahir !== '-') {
            $step2Status = 'success'; $step2Label  = 'Selesai';
        } else {
            $step2Status = 'default'; $step2Label  = 'Belum';
        }

        if (in_array($statusUtama, ['disetujui', 'diterima', 'terdaftar']) || in_array($statusBerkas, ['valid', 'lulus'])) {
            $step3Status = 'success'; $step3Label  = 'Selesai';
        } elseif ($statusBerkas === 'revisi' || $statusAdmin === 'perbaikan') {
            $step3Status = 'danger'; $step3Label  = 'Revisi';
        } elseif ($step2Status === 'success') {
            $step3Status = 'warning'; $step3Label  = 'Proses';
        } else {
            $step3Status = 'default'; $step3Label  = 'Belum';
        }

    
    // Ambil status pembayaran melalui relasi tabel pembayarans
    $statusBayar = strtolower(optional($santri->pembayaran)->status_pembayaran ?? '');

    // Logika Langkah ke-4
    if (in_array($statusBayar, ['lunas', 'selesai', 'valid', 'diterima'])) {
        $step4Status = 'success';
        $step4Label  = 'Selesai';
    } elseif (in_array($statusBayar, ['belum lunas', 'sebagian', 'cicilan', 'belum_lunas', 'proses'])) {
        $step4Status = 'warning';
        $step4Label  = 'Belum Lunas';
    } else {
        $step4Status = 'default';
        $step4Label  = 'Belum';
    }

        if ($sudahScanKartu || in_array($statusDaftarUlang, ['lunas', 'selesai', 'diterima'])) {
            $step5Status = 'success'; $step5Label  = 'Selesai';
        } elseif (in_array($statusDaftarUlang, ['proses', 'menunggu']) || $step4Status === 'success') {
            $step5Status = 'warning'; $step5Label  = 'Proses';
        } else {
            $step5Status = 'default'; $step5Label  = 'Belum';
        }

        if (in_array($statusSeleksi, ['lulus', 'selesai', 'diterima'])) {
            $step6Status = 'success'; $step6Label  = 'Selesai';
        } elseif (in_array($statusSeleksi, ['proses', 'ujian', 'jadwal']) || $step5Status === 'success') {
            $step6Status = 'warning'; $step6Label  = 'Proses';
        } else {
            $step6Status = 'default'; $step6Label  = 'Belum';
        }

        $steps = [
            1 => ['title' => 'Verifikasi Akun', 'desc' => 'Akun pendaftaran berhasil dibuat dan aktif.', 'status' => 'success', 'label' => 'Selesai'],
            2 => ['title' => 'Pengisian Formulir', 'desc' => 'Melengkapi data diri dan dokumen pendukung.', 'status' => $step2Status, 'label' => $step2Label],
            3 => ['title' => 'Verifikasi Berkas', 'desc' => 'Pemeriksaan kelayakan dokumen pendaftaran, KK, dan biodata.', 'status' => $step3Status, 'label' => $step3Label],
            4 => ['title' => 'Status Pembayaran ', 'desc' => 'Status pembayaran calon santri.', 'status' => $step4Status, 'label' => $step4Label],
            5 => ['title' => 'Daftar Ulang', 'desc' => 'Melakukan scan kartu peserta dan penyelesaian administrasi asrama.', 'status' => $step5Status, 'label' => $step5Label],
            6 => ['title' => 'Tes Calon Santri', 'desc' => 'Ujian kelancaran Al-Qur\'an, dan seleksi kitab.', 'status' => $step6Status, 'label' => $step6Label],
           
        ];
    @endphp

    <div class="timeline-container">
        @foreach($steps as $key => $item)
        <div class="timeline-step d-flex align-items-center py-1"> 
            <!-- Icon Kiri -->
            <div class="timeline-step-icon flex-shrink-0">
                @if($item['status'] == 'success')
                    <i class="bi bi-check-circle-fill text-success {{ $key == 4 ? 'step-4-icon' : '' }}" style="font-size: 1.1rem;"></i>
                @elseif($item['status'] == 'danger')
                    <i class="bi bi-x-circle-fill text-danger {{ $key == 4 ? 'step-4-icon' : '' }}" style="font-size: 1.1rem;"></i>
                @elseif($item['status'] == 'warning')
                    <i class="bi bi-hourglass-split text-warning {{ $key == 4 ? 'step-4-icon' : '' }}" style="font-size: 1.1rem;"></i>
                @else
                    <i class="bi bi-circle text-secondary {{ $key == 4 ? 'step-4-icon' : '' }}" style="font-size: 1.1rem;"></i>
                @endif
            </div>

            <!-- Teks Tengah -->
            <div class="timeline-step-body flex-grow-1 px-2">
                <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem;">{{ $key }}. {{ $item['title'] }}</h6>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ $item['desc'] }}</p>
            </div>

            <!-- Badge Kanan -->
            <div class="timeline-step-badge flex-shrink-0">
                @php
                    $badgeClass = match($item['status']) {
                        'success' => 'bg-success-subtle text-success',
                        'danger' => 'bg-danger-subtle text-danger',
                        'warning' => 'bg-warning-subtle text-warning',
                        default => 'bg-light text-secondary border'
                    };
                @endphp
                <span class="badge {{ $badgeClass }} rounded-pill px-2 {{ $key == 4 ? 'step-4-badge' : '' }}" style="font-size: 0.7rem;">{{ $item['label'] }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
<div class="mobile-help-card d-md-none">
    <h6 class="fw-bold">
        <i class="bi bi-question-circle text-warning me-1"></i> Butuh Bantuan?
    </h6>
    <p>Hubungi panitia jika mengalami kendala sistem</p>
    <div class="mobile-help-actions">
        <a href="https://wa.me/628587137204" target="_blank" class="btn-wa">
            <i class="bi bi-whatsapp"></i> Chat Panitia
        </a>
        <a href="tel:+628587137204" class="btn-call" aria-label="Telepon panitia">
            <i class="bi bi-telephone"></i>
        </a>
    </div>
</div>
<form action="/logout" method="POST" class="mobile-logout-form d-md-none">
    @csrf
    <button type="submit">
        <i class="bi bi-box-arrow-left me-1"></i> Logout
    </button>
</form>
            @endif
        </div>
    </div>
</div>
<nav class="mobile-bottom-nav {{ ($dataSantri && !empty($dataSantri->tempat_lahir) && $dataSantri->tempat_lahir !== '-') ? 'has-qr' : '' }} d-md-none" aria-label="Navigasi santri">
    <a class="{{ $currentPage === 'dashboard' ? 'active' : '' }}" href="?page=dashboard">
        <i class="bi bi-house-door-fill"></i>
        <span>Dashboard</span>
    </a>
    <a class="{{ $currentPage === 'data-ringkas' ? 'active' : '' }}" href="?page=data-ringkas">
        <i class="bi bi-person-fill"></i>
        <span>Profil</span>
    </a>
    <a class="{{ request()->is('santri/pembayaran*') ? 'active' : '' }}" href="/santri/pembayaran">
        <i class="bi bi-credit-card-2-front-fill"></i>
        <span>Pembayaran</span>
    </a>
    <a class="{{ request()->routeIs('santri.pengumuman') ? 'active' : '' }}" href="{{ route('santri.pengumuman') }}">
        <i class="bi bi-bell-fill"></i>
        <span>Pengumuman</span>
    </a>
    @if($dataSantri && !empty($dataSantri->tempat_lahir) && $dataSantri->tempat_lahir !== '-')
        <a class="{{ request()->routeIs('santri.cetak-kartu') ? 'active' : '' }}" href="{{ route('santri.cetak-kartu', session('santri_id')) }}">
            <i class="bi bi-qr-code"></i>
            <span>QR Code</span>
        </a>
    @endif
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusSelects = document.querySelectorAll('select[name="status_payaran_umum"]');
    
    statusSelects.forEach(select => {
        select.addEventListener('change', function () {
            const newValue = this.value; 
            const cardProgres = this.closest('tr')?.querySelector('.timeline-container') || document.querySelector('.timeline-container');
            
            if (!cardProgres) return;

            const iconEl = cardProgres.querySelector('.step-4-icon');
            const badgeEl = cardProgres.querySelector('.step-4-badge');
            
            if (iconEl && badgeEl) {
                if (newValue === 'Lunas') {
                    iconEl.className = 'bi bi-check-circle-fill text-success step-4-icon';
                    badgeEl.className = 'badge bg-success-subtle text-success rounded-pill px-2 step-4-badge';
                    badgeEl.textContent = 'Selesai';
                } else if (newValue === 'Belum Lunas') {
                    iconEl.className = 'bi bi-hourglass-split text-warning step-4-icon';
                    badgeEl.className = 'badge bg-warning-subtle text-warning rounded-pill px-2 step-4-badge';
                    badgeEl.textContent = 'Belum Lunas';
                } else {
                    iconEl.className = 'bi bi-circle text-secondary step-4-icon';
                    badgeEl.className = 'badge bg-light text-secondary border rounded-pill px-2 step-4-badge';
                    badgeEl.textContent = 'Belum';
                }
            }
        });
    });
});
</script>
</body>
</html>
