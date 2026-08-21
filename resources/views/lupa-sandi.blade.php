<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemulihan Akun - Ponpes Zaenul Huda Zen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        .btn-back-home {
            font-size: 14px;
            color: #6c757d;
            transition: color 0.2s ease;
        }
        .btn-back-home:hover {
            color: #198754 !important;
            text-decoration: underline !important;
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-body p-4">

                    <!-- PILIHAN MENU / TAB PEMULIHAN -->
                    <div class="btn-group w-100 mb-4" role="group">
                        <button type="button" id="btn-tab-sandi" class="btn btn-outline-success active fw-bold" onclick="pilihMenu('sandi')">Lupa Sandi</button>
                        <button type="button" id="btn-tab-email" class="btn btn-outline-success fw-bold" onclick="pilihMenu('email')">Lupa Email</button>
                    </div>

                    @if(session('sukses'))
                        <div class="alert alert-success alert-dismissible fade show text-center mb-3" role="alert" style="font-size: 14px;">
                            ✨ {{ session('sukses') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('gagal'))
                        <div class="alert alert-danger alert-dismissible fade show text-center mb-3" role="alert" style="font-size: 14px;">
                            ⚠️ {{ session('gagal') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- FORM 1: LUPA SANDI -->
                    <div id="box-lupa-sandi">
                        <h4 class="text-center mb-3 fw-bold text-success">RESET SANDI</h4>
                        <p class="text-center text-muted small mb-4">Masukkan email terdaftar beserta kata sandi baru Anda.</p>

                        <form action="{{ url('/lupa-sandi-proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Email Terdaftar</label>
                                <input type="email" name="email" class="form-control py-2" placeholder="contoh: santri@gmail.com" required value="{{ old('email') }}">
                            </div>

                            <!-- INPUT KATA SANDI BARU -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Kata Sandi Baru</label>
                                <div class="input-group">
                                    <input type="password" name="password_baru" id="password_baru" class="form-control py-2" placeholder="Minimal 8 karakter (Huruf Kapital & Angka)" oninput="cekValidasiSandi()" required>
                                    <button class="btn btn-outline-secondary px-3" type="button" id="togglePassword" onclick="toggleSandi()">
                                        <i class="bi bi-eye" id="iconMata"></i>
                                    </button>
                                </div>
                                <!-- Teks Peringatan Real-Time -->
                                <small id="pesanErrorSandi" class="text-danger fw-semibold" style="font-size: 12px; display: none;"></small>
                            </div>

                            <button type="submit" id="btnSubmitSandi" class="btn btn-success w-100 fw-bold py-2.5 rounded-pill mb-3">
                                SIMPAN KATA SANDI BARU
                            </button>
                        </form>
                    </div>

                    <!-- FORM 2: LUPA EMAIL -->
                    <div id="box-lupa-email" style="display: none;">
                        <h4 class="text-center mb-3 fw-bold text-success">CARI EMAIL</h4>
                        <p class="text-center text-muted small mb-4">Masukkan Nomor NIK yang terdaftar untuk menemukan email Anda.</p>

                        <form action="{{ url('/lupa-email-proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Nomor NIK</label>
                                <input type="text" name="nik" class="form-control py-2" placeholder="Masukkan nomor NIK terdaftar" required>
                            </div>

                            <button type="submit" class="btn btn-success w-100 fw-bold py-2.5 rounded-pill mb-3">
                                CEK EMAIL SAYA
                            </button>
                        </form>
                    </div>

                    <div class="text-center">
                        <hr class="opacity-25 my-3">
                        <a href="{{ url('/login-santri') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 btn-back-home">
                            <i class="bi bi-arrow-left"></i> Kembali ke Login
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function pilihMenu(menu) {
        const btnSandi = document.getElementById('btn-tab-sandi');
        const btnEmail = document.getElementById('btn-tab-email');
        const boxSandi = document.getElementById('box-lupa-sandi');
        const boxEmail = document.getElementById('box-lupa-email');

        if (menu === 'sandi') {
            btnSandi.classList.add('active');
            btnEmail.classList.remove('active');
            boxSandi.style.display = 'block';
            boxEmail.style.display = 'none';
        } else {
            btnEmail.classList.add('active');
            btnSandi.classList.remove('active');
            boxEmail.style.display = 'block';
            boxSandi.style.display = 'none';
        }
    }

    function toggleSandi() {
        const inputPassword = document.getElementById('password_baru');
        const iconMata = document.getElementById('iconMata');

        if (inputPassword.type === 'password') {
            inputPassword.type = 'text';
            iconMata.classList.remove('bi-eye');
            iconMata.classList.add('bi-eye-slash');
        } else {
            inputPassword.type = 'password';
            iconMata.classList.remove('bi-eye-slash');
            iconMata.classList.add('bi-eye');
        }
    }

    // Fungsi Validasi Sandi (Memunculkan "sandi kurang" dan "sandi tidak akurat")
    function cekValidasiSandi() {
        const val = document.getElementById('password_baru').value;
        const pesanError = document.getElementById('pesanErrorSandi');
        const btnSubmit = document.getElementById('btnSubmitSandi');

        let errorPesan = [];

        if (val.length > 0 && val.length < 8) {
            errorPesan.push("Sandi kurang (minimal 8 karakter).");
        }
        if ((!/[A-Z]/.test(val) || !/[0-9]/.test(val)) && val.length > 0) {
            errorPesan.push("Sandi tidak akurat (wajib mengandung huruf kapital dan angka).");
        }

        if (errorPesan.length > 0) {
            pesanError.style.display = 'block';
            pesanError.innerHTML = errorPesan.join("<br>");
            btnSubmit.disabled = true;
            btnSubmit.classList.add('opacity-50');
        } else {
            pesanError.style.display = 'none';
            pesanError.innerHTML = "";
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('opacity-50');
        }
    }
</script>
</body>
</html>