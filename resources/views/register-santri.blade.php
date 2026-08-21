<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Login Santri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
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

                    <h3 class="text-center mb-4 fw-bold text-success">
                        LOGIN SANTRI
                    </h3>

                    @if (session('gagal'))
                        <div class="alert alert-danger p-2 mb-3 text-center" style="font-size: 13px;">
                            ⚠️ {{ session('gagal') }}
                        </div>
                    @endif

                    @if (session('sukses'))
                        <div class="alert alert-success p-2 mb-3 text-center" style="font-size: 13px;">
                            ✨ {{ session('sukses') }}
                        </div>
                    @endif

                    <form action="{{ url('/login-santri-proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-success fw-bold">Email</label>
                            <input type="email" name="email" class="form-control py-2" placeholder="contoh: santri@gmail.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label text-success fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control py-2" placeholder="Masukkan password" oninput="cekValidasiSandiLogin()" required>
                                <button class="btn btn-outline-secondary px-3" type="button" onclick="togglePassword()">
                                    <i class="bi bi-eye" id="iconMata"></i>
                                </button>
                            </div>
                            
                            <div class="form-text text-muted mt-1" style="font-size: 11px;">
                                * Masukkan kombinasi huruf kafital dan angka (minimal 8 karakter).
                            </div>

                            <!-- Peringatan Real-Time Sandi Kurang / Tidak Akurat -->
                            <small id="pesanErrorLogin" class="text-danger fw-semibold" style="font-size: 12px; display: none;"></small>
                        </div>

                        <div class="text-end mb-3">
                            <a href="{{ url('/lupa-sandi') }}" class="text-decoration-none text-success small fw-bold">Lupa Sandi?</a>
                        </div>

                        <button type="submit" id="btnSubmitLogin" class="btn btn-success w-100 fw-bold py-2.5 rounded-pill mb-3">
                            LOGIN
                        </button>
                    </form>

                    <div class="text-center mt-2">
                        <span class="text-muted small">Belum punya akun?</span> 
                        <a href="{{ url('/register-santri') }}" class="text-decoration-none text-success fw-bold">Daftar di sini</a>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ url('/') }}" class="text-decoration-none text-muted small">
                            ← Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword() {
        const inputPassword = document.getElementById("password");
        const iconMata = document.getElementById("iconMata");

        if (inputPassword.type === "password") {
            inputPassword.type = "text";
            iconMata.classList.remove("bi-eye");
            iconMata.classList.add("bi-eye-slash");
        } else {
            inputPassword.type = "password";
            iconMata.classList.remove("bi-eye-slash");
            iconMata.classList.add("bi-eye");
        }
    }

    function cekValidasiSandiLogin() {
        const val = document.getElementById('password').value;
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
</script>

</body>
</html>