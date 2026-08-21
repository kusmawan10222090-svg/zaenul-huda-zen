<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Login / Register Santri - Ponpes Zaenul Huda Zen</title>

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
        .input-group-text-custom {
            background: transparent;
            cursor: pointer;
            border-left: none;
        }
        .input-pass-custom {
            border-right: none;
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

                    @if(session('sukses'))
                        <div class="alert alert-success alert-dismissible fade show text-center mb-3" role="alert" style="font-size: 14px; font-weight: 500;">
                            ✨ {{ session('sukses') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('gagal'))
                        <div class="alert alert-danger alert-dismissible fade show text-center mb-3" role="alert" style="font-size: 14px; font-weight: 500;">
                            ⚠️ {{ session('gagal') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="font-size: 13px;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- BOX LOGIN -->
                    <div id="box-login">
                        <h3 class="text-center mb-4 fw-bold text-success">LOGIN SANTRI</h3>

                        <form action="{{ url('/login-santri-proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Email</label>
                                <input type="email" name="email" class="form-control py-2" value="{{ old('email') }}" placeholder="contoh: santri@gmail.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="login-password" class="form-control py-2 input-pass-custom" placeholder="Masukkan password" oninput="cekValidasiLogin()" required>
                                    <span class="input-group-text input-group-text-custom" onclick="togglePasswordVisibility('login-password', 'login-icon')">
                                        <i class="bi bi-eye text-success" id="login-icon"></i>
                                    </span>
                                </div>
                                <div class="form-text text-muted mt-1" style="font-size: 11px;">
                                    * Masukkan kombinasi huruf kafital dan angka (minimal 8 karakter).
                                </div>
                                <!-- Pesan Error Real-Time Login -->
                                <small id="pesanErrorLogin" class="text-danger fw-semibold" style="font-size: 12px; display: none;"></small>
                            </div>

                            <div class="d-flex justify-content-end align-items-center mb-4">
                                <div>
                                    <a href="{{ url('/lupa-sandi') }}" class="text-decoration-none small text-success">Lupa Sandi?</a>
                                </div>
                            </div>

                            <button type="submit" id="btnSubmitLogin" class="btn btn-success w-100 fw-bold py-2.5 rounded-pill">
                                LOGIN
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Belum punya akun? </span>
                            <button type="button" onclick="keHalamanRegister()" class="btn btn-link p-0 text-success fw-bold small text-decoration-none border-0 bg-transparent" style="vertical-align: baseline;">
                                Daftar di sini
                            </button>
                        </div>
                    </div>

                    <!-- BOX REGISTER -->
                    <div id="box-register" style="display: none;">
                        <h3 class="text-center mb-4 fw-bold text-success">REGISTER SANTRI</h3>

                        <form action="{{ url('/register-santri-proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control py-2" value="{{ old('nama_lengkap') }}" placeholder="Masukkan Nama Lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Email</label>
                                <input type="email" name="email" class="form-control py-2" value="{{ old('email') }}" placeholder="contoh: santri@gmail.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Password Baru</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="reg-password" class="form-control py-2 input-pass-custom" placeholder="Minimal 8 karakter" oninput="cekValidasiRegister()" required>
                                    <span class="input-group-text input-group-text-custom" onclick="togglePasswordVisibility('reg-password', 'reg-icon')">
                                        <i class="bi bi-eye text-success" id="reg-icon"></i>
                                    </span>
                                </div>
                                <div class="form-text text-muted mt-1" style="font-size: 11px;">
                                    * Masukkan kombinasi huruf kafital dan angka (minimal 8 karakter).
                                </div>
                                <!-- Pesan Error Real-Time Register -->
                                <small id="pesanErrorRegister" class="text-danger fw-semibold" style="font-size: 12px; display: none;"></small>
                            </div>

                            <button type="submit" id="btnSubmitRegister" class="btn btn-success w-100 fw-bold py-2.5 rounded-pill mt-2">
                                DAFTAR SEKARANG
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Sudah punya akun? </span>
                            <button type="button" onclick="keHalamanLogin()" class="btn btn-link p-0 text-success fw-bold small text-decoration-none border-0 bg-transparent" style="vertical-align: baseline;">
                                Login di sini
                            </button>
                        </div>
                    </div>

                    <div class="text-center">
                        <hr class="opacity-25 my-3">
                        <a href="{{ url('/') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 btn-back-home">
                            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fungsi penukar form instant
    function keHalamanLogin() {
        document.getElementById('box-register').style.display = 'none';
        document.getElementById('box-login').style.display = 'block';
    }

    function keHalamanRegister() {
        document.getElementById('box-login').style.display = 'none';
        document.getElementById('box-register').style.display = 'block';
    }

    // Klik icon mata untuk intip password
    function togglePasswordVisibility(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            passwordInput.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }

    // Validasi Real-Time Form Login
    function cekValidasiLogin() {
        const val = document.getElementById('login-password').value;
        const pesanError = document.getElementById('pesanErrorLogin');
        const btnSubmit = document.getElementById('btnSubmitLogin');

        let errorPesan = [];

        if (val.length > 0 && val.length < 8) {
            errorPesan.push("sandi kurang");
        }
        if ((!/[A-Z]/.test(val) || !/[0-9]/.test(val)) && val.length > 0) {
            errorPesan.push("sandi tidak akurat");
        }

        if (errorPesan.length > 0) {
            pesanError.style.display = 'block';
            pesanError.innerHTML = "⚠️ " + errorPesan.join(" & ");
            btnSubmit.disabled = true;
            btnSubmit.classList.add('opacity-50');
        } else {
            pesanError.style.display = 'none';
            pesanError.innerHTML = "";
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('opacity-50');
        }
    }

    // Validasi Real-Time Form Register
    function cekValidasiRegister() {
        const val = document.getElementById('reg-password').value;
        const pesanError = document.getElementById('pesanErrorRegister');
        const btnSubmit = document.getElementById('btnSubmitRegister');

        let errorPesan = [];

        if (val.length > 0 && val.length < 8) {
            errorPesan.push("sandi kurang");
        }
        if ((!/[A-Z]/.test(val) || !/[0-9]/.test(val)) && val.length > 0) {
            errorPesan.push("sandi tidak akurat");
        }

        if (errorPesan.length > 0) {
            pesanError.style.display = 'block';
            pesanError.innerHTML = "⚠️ " + errorPesan.join(" & ");
            btnSubmit.disabled = true;
            btnSubmit.classList.add('opacity-50');
        } else {
            pesanError.style.display = 'none';
            pesanError.innerHTML = "";
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('opacity-50');
        }
    }

    // AUTO-SINKRON: Jika ada error validation dari register, otomatis pertahankan box register agar tidak mental ke login lagi
    @if ($errors->any() && old('nama_lengkap'))
        keHalamanRegister();
    @endif
</script>

</body>
</html>