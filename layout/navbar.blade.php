<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/zaenul-huda-zen/index.php">PONPES ZAENUL HUDA ZEN</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/zaenul-huda-zen/index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/zaenul-huda-zen/modul/santri/index.php">Data Santri Aktif</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning fw-bold" href="/zaenul-huda-zen/modul/pendaftaran/index.php">Data Pendaftar Baru</a>
                </li>
            </ul>
            
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item text-white me-3">
                    Halo, <strong><?= isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Admin'; ?></strong>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger btn-sm" href="/zaenul-huda-zen/logout.php" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>