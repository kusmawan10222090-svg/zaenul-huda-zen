<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Dashboard Admin - Ponpes Zaenul Huda Zen</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Inter', -apple-system, sans-serif; 
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }

        .wrapper {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        /* SIDEBAR UTAMA */
        .sidebar {
            width: 250px;
            min-width: 250px;
            background: #064d26 !important; 
            min-height: 100vh;
            color: white;
            padding: 20px 12px !important;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between; 
        }
        
        .sidebar-brand {
            text-align: center;
        }
        .sidebar-brand i.logo-shield {
            color: #ffbf00; 
            font-size: 2.6rem;
            display: block;
            margin-bottom: 6px;
        }
        .sidebar-brand h5 {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            margin-bottom: 2px;
            color: #ffffff;
        }
        .sidebar-brand p {
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.75rem;
            margin-bottom: 0;
        }

        .sidebar hr {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 10px 0 !important;
            opacity: 1;
        }

        .sidebar-menu-wrapper {
            flex-grow: 1;
        }

        .sidebar .nav {
            display: flex;
            flex-direction: column;
            gap: 0px !important;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.85rem; 
            font-weight: 400;
            line-height: 1.1;
            padding: 5px 8px !important;
            border-radius: 6px; 
            display: flex;
            align-items: center;
            text-decoration: none;
            margin-bottom: 2px;
            transition: background-color 0.1s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.05rem;
            margin-right: 8px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
        }

        /* Menu Beranda Kuning */
        .sidebar .nav-link.link-beranda {
            color: #ffbf00 !important;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .sidebar .nav-link.link-beranda:hover {
            background: rgba(255, 191, 0, 0.08);
        }

        .sidebar .nav-link.active {
            background-color: #115732 !important; 
            color: #ffffff !important;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover:not(.active):not(.link-beranda) {
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }

        .logout-wrapper {
            margin-top: auto;
        }
        .btn-logout {
            background-color: #cf3c4a !important; 
            color: #ffffff !important;
            border: none;
            width: 100%;
            padding: 7px 0;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 30px; 
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-logout:hover {
            background-color: #b8323e !important;
        }

        /* AREA KONTEN KANAN */
        .main-content {
            flex-grow: 1;
            padding: 25px 30px;
            background-color: #f4f6f9;
            overflow-x: hidden;
        }
        .card-stat {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
            height: 100%;
        }
    </style>
</head>
<body>

<div class="wrapper">
    @php
        $currentPath = request()->path();
        $menuActive = function ($needle) use ($currentPath) {
            return str_contains($currentPath, $needle);
        };
    @endphp

    <div class="sidebar">
        <div class="sidebar-menu-wrapper">
            <div class="sidebar-brand">
                <i class="bi bi-shield-lock-fill logo-shield"></i>
                <h5>ZAENUL HUDA ZEN</h5>
                <p>Panel Administrasi</p>
            </div>
            <hr>
            <div class="nav">
                <a href="{{ url('/') }}" class="nav-link link-beranda">
                    <i class="bi bi-house-door-fill"></i> Masuk ke Beranda
                </a>
                <a href="{{ url('/dashboard') }}" class="nav-link {{ $menuActive('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ url('/konfirmasi-akun-calon-santri') }}" class="nav-link {{ $menuActive('konfirmasi-akun-calon-santri') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-check-fill"></i> Konfirmasi Akun Calon Santri
                </a>
                <a href="{{ url('/calon-santri') }}" class="nav-link {{ $menuActive('calon-santri') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Data & Konfirmasi PSB
                </a>
                <a href="{{ url('/admin/administrasi-pembayaran') }}" class="nav-link {{ $menuActive('administrasi-pembayaran') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i> Administrasi Pembayaran
                </a>
                <a href="{{ url('/informasi-persyaratan') }}" class="nav-link {{ $menuActive('informasi-persyaratan') ? 'active' : '' }}">
                    <i class="bi bi-megaphone-fill"></i> Informasi & Persyaratan
                </a>
                <a href="{{ url('/setting-pengumuman') }}" class="nav-link {{ $menuActive('setting-pengumuman') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i> Setting Pengumuman
                </a>
                <a href="{{ url('/administrasi-PSB') }}" class="nav-link {{ $menuActive('administrasi-PSB') ? 'active' : '' }}">
                    <i class="bi bi-person-vcard-fill"></i> Administrasi PSB
                </a>
                <!-- Kelola Galeri Kegiatan -->
                <a href="{{ route('admin.kegiatan') }}" class="nav-link {{ $menuActive('admin/kegiatan') ? 'active' : '' }}">
                    <i class="bi bi-images"></i> Kelola Galeri Kegiatan
                </a>
                <!-- MENU BARU: Struktur Pesantren -->
                <a href="{{ route('struktur.admin') }}" class="nav-link {{ $menuActive('promie/struktur-admin') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill"></i> Struktur Pesantren
                </a>
                <a href="{{ url('/admin/kelas') }}" class="nav-link {{ $menuActive('kelas') && ! $menuActive('pembagian-kelas') ? 'active' : '' }}">
                    <i class="bi bi-building-fill"></i> Kelas
                </a>
                <a href="{{ url('/admin/verifikasi-kartu') }}" class="nav-link {{ $menuActive('verifikasi-kartu') ? 'active' : '' }}">
                    <i class="bi bi-card-heading"></i> Verifikasi Kartu Peserta
                </a>
                <a href="{{ url('/admin/pembagian-kelas') }}" class="nav-link {{ $menuActive('pembagian-kelas') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill"></i> Pembagian Kelas
                </a>
                <a href="{{ url('/admin/laporan-pengumuman') }}" class="nav-link {{ $menuActive('laporan-pengumuman') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Laporan Pengumuman
                </a>
            </div>
        </div>

        <div class="logout-wrapper">
            <hr>
            <a href="{{ url('/logout-admin') }}" class="btn-logout" onclick="return confirm('Apakah anda yakin ingin keluar?')">
                <i class="bi bi-box-arrow-left"></i> Logout Admin
            </a>
        </div>
    </div>

    <div class="main-content">
    <!-- Judul Header -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">Ringkasan Pendaftaran Santri Baru</h1>
            <p class="text-muted small mb-0">Selamat datang di dashboard admin. Gunakan menu di sebelah kiri untuk mengelola data pendaftaran santri baru.</p>
        </div>
    </div> 
    
    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            ✨ <strong>Berhasil!</strong> {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Baris Statistik -->
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-3 mb-5">
        
        <!-- Total Pendaftar -->
        <div class="col">
            <a href="{{ route('pendaftar.index') }}" class="text-decoration-none">
                <div class="card card-stat p-3 bg-white border-start border-primary border-4 shadow-sm h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1" style="font-size: 0.75rem;">TOTAL SANTRI BARU </span>
                            <h4 class="fw-bold text-dark mb-0">{{ $statistik['total'] ?? 0 }}</h4>
                        </div>
                        <div class="text-primary fs-3"><i class="bi bi-people-fill"></i></div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Belum Diperiksa / Pending -->
        <div class="col">
            <a href="{{ route('pendaftar.index', ['status' => 'menunggu']) }}" class="text-decoration-none">
                <div class="card card-stat p-3 bg-white border-start border-warning border-4 shadow-sm h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1" style="font-size: 0.75rem;">PENDING</span>
                            <h4 class="fw-bold text-dark mb-0">{{ $statistik['pending'] ?? 0 }}</h4>
                        </div>
                        <div class="text-warning fs-3"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Disetujui -->
        <div class="col">
            <a href="{{ route('pendaftar.index', ['status' => 'disetujui']) }}" class="text-decoration-none">
                <div class="card card-stat p-3 bg-white border-start border-success border-4 shadow-sm h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1" style="font-size: 0.75rem;">DISETUJUI</span>
                            <h4 class="fw-bold text-dark mb-0">{{ $statistik['disetujui'] ?? 0 }}</h4>
                        </div>
                        <div class="text-success fs-3"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Perbaikan -->
        <div class="col">
            <a href="{{ route('pendaftar.index', ['status' => 'ditolak']) }}" class="text-decoration-none">
                <div class="card card-stat p-3 bg-white border-start border-danger border-4 shadow-sm h-100 transition-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1" style="font-size: 0.75rem;">PERBAIKAN</span>
                            <h4 class="fw-bold text-dark mb-0">
                                {{ \App\Models\CalonSantri::where('status_berkas', 'revisi')->orWhere('status_administrasi', 'perbaikan')->count() }}
                            </h4>
                        </div>
                        <div class="text-danger fs-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    </div>
                </div>
            </a>
        </div>

       <div class="col">
            <div class="card card-stat p-3 bg-white border-start border-info border-4 shadow-sm h-100 position-relative transition-hover">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1" style="font-size: 0.75rem;">SUDAH SCAN QR</span>
                        <h4 class="fw-bold text-dark mb-0">
                            {{ $statistik['sudah_scan'] ?? 0 }}
                        </h4>
                    </div>
                    <div class="text-info fs-3"><i class="bi bi-qr-code-scan"></i></div>
                </div>
                <a href="{{ route('pendaftar.index', ['status' => 'sudah_scan']) }}" class="stretched-link"></a>
            </div>
        </div>

    </div> 
</div>

<style>
    .transition-hover { transition: transform 0.2s, box-shadow 0.2s; }
    .transition-hover:hover { transform: translateY(-5px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important; cursor: pointer; }
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>