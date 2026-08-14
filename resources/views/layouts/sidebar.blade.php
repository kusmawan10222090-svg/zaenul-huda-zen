<div class="col-md-3 col-lg-2 sidebar p-3 d-flex flex-column">
    <div class="text-center my-3">
        <i class="bi bi-shield-lock fs-2 text-warning"></i>
        <h6 class="fw-bold text-uppercase mt-2 mb-0 text-white" style="font-size: 13px;">Zaenul Huda Zen</h6>
        <span class="text-white-50 small" style="font-size: 11px;">Panel Administrasi</span>
    </div>
    <hr class="text-white-50 my-2">
    
    <ul class="nav flex-column flex-grow-1">
        <li class="nav-item">
            <a class="nav-link text-warning fw-semibold" href="{{ url('/') }}">
                <i class="bi bi-house-door me-2"></i> Masuk ke Beranda
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('admin.calon-santri') || Request::is('calon-santri*') ? 'active' : '' }}" href="{{ route('admin.calon-santri') }}">
                <i class="bi bi-people me-2"></i> Data Calon Santri
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('konfirmasi-pendaftaran*') ? 'active' : '' }}" href="{{ url('/konfirmasi-pendaftaran') }}">
                <i class="bi bi-file-earmark-check me-2"></i> Konfirmasi Pendaftaran
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('informasi-persyaratan*') ? 'active' : '' }}" href="{{ url('/informasi-persyaratan') }}">
                <i class="bi bi-megaphone me-2"></i> Informasi & Persyaratan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('setting-pengumuman*') ? 'active' : '' }}" href="{{ url('/setting-pengumuman') }}">
                <i class="bi bi-gear me-2"></i> Setting Pengumuman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('data-guru*') ? 'active' : '' }}" href="{{ url('/data-guru') }}">
                <i class="bi bi-person-badge me-2"></i> Data Guru
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('kelas*') ? 'active' : '' }}" href="{{ url('/kelas') }}">
                <i class="bi bi-building me-2"></i> Kelas
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('pembagian-kelas*') ? 'active' : '' }}" href="{{ url('/pembagian-kelas') }}">
                <i class="bi bi-diagram-3 me-2"></i> Pembagian Kelas
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('laporan-pengumuman*') ? 'active' : '' }}" href="{{ url('/laporan-pengumuman') }}">
                <i class="bi bi-journal-text me-2"></i> Laporan Pengumuman
            </a>
        </li>
    </ul>
    
    <hr class="text-white-50 my-2">
    <a href="{{ url('/logout-admin') }}" class="btn btn-danger btn-sm w-100 rounded-pill mb-3 fw-bold">
        <i class="bi bi-box-arrow-left me-1"></i> Logout
    </a>
</div>