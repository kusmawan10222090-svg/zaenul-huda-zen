<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <meta name="google" content="notranslate">
    <title>Login / Register Santri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        .text-custom-green {
            color: #146c43 !important;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
        .password-container {
            position: relative;
        }
        .password-container .form-control {
            padding-right: 50px;
        }
        .eye-toggle-btn {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            padding: 0 15px;
            background: none;
            border: none;
            border-left: 1px solid #dee2e6;
            color: #198754;
        }
        .btn-custom-submit {
            background-color: #198754 !important;
            border-color: #198754 !important;
            border-radius: 50px !important;
            padding: 12px;
        }
        .btn-custom-submit:hover {
            background-color: #146c43 !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div id="box-login">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-custom-green mb-1" style="font-weight: 800;">LOGIN SANTRI</h2>
                    <p class="text-muted small">Masuk untuk melanjutkan pengisian formulir</p>
                </div>

                <form action="/login-santri-proses" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label text-custom-green fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="contoh: santri@gmail.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-custom-green fw-bold">Password</label>
                        <div class="password-container">
                            <input type="password" name="password" id="password-login" class="form-control" placeholder="Minimal 8 karakter" required>
                            <button type="button" onclick="togglePassword('password-login', 'eye-icon-login')" class="eye-toggle-btn">
                                <i id="eye-icon-login" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 12px;">* Masukkan kombinasi kafital huruf dan angka.</small>
                    </div>

                    <button type="submit" class="btn btn-custom-submit text-white w-100 fw-bold text-uppercase mt-4 shadow-sm">
                        MASUK SEKARANG
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted small">Belum punya akun? </span>
                    <button type="button" onclick="keHalamanRegister()" class="btn btn-link p-0 text-custom-green fw-bold small text-decoration-none border-0 bg-transparent" style="vertical-align: baseline;">
                        Daftar di sini
                    </button>
                </div>
            </div>


            <div id="box-register" style="display: none;">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-custom-green mb-1" style="font-weight: 800;">REGISTER SANTRI</h2>
                    <p class="text-muted small">Buat akun pendaftaran santri baru</p>
                </div>

                <form action="/register-santri-proses" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label text-custom-green fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-custom-green fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="contoh: santri@gmail.com" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-custom-green fw-bold">Password Baru</label>
                        <div class="password-container">
                            <input type="password" name="password" id="password-register" class="form-control" placeholder="Minimal 8 karakter" required>
                            <button type="button" onclick="togglePassword('password-register', 'eye-icon-register')" class="eye-toggle-btn">
                                <i id="eye-icon-register" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 12px;">* Masukkan kombinasi huruf dan angka.</small>
                    </div>

                    <button type="submit" class="btn btn-custom-submit text-white w-100 fw-bold text-uppercase mt-4 shadow-sm">
                        DAFTAR SEKARANG
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted small">Sudah punya akun? </span>
                    <button type="button" onclick="keHalamanLogin()" class="btn btn-link p-0 text-custom-green fw-bold small text-decoration-none border-0 bg-transparent" style="vertical-align: baseline;">
                        Login di sini
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Fungsi pengendali ganti form instan di tempat tanpa pindah halaman
    function keHalamanLogin() {
        document.getElementById('box-register').style.display = 'none';
        document.getElementById('box-login').style.display = 'block';
    }

    function keHalamanRegister() {
        document.getElementById('box-login').style.display = 'none';
        document.getElementById('box-register').style.display = 'block';
    }

    // Fungsi intip password dinamis (Bisa dipakai login & register sekaligus)
    function togglePassword(inputId, iconId) {
        var inputPassword = document.getElementById(inputId);
        var eyeIcon = document.getElementById(iconId);
        
        if (inputPassword.type === "password") {
            inputPassword.type = "text";
            eyeIcon.classList.remove("fa-regular", "fa-eye");
            eyeIcon.classList.add("fa-solid", "fa-eye-slash");
        } else {
            inputPassword.type = "password";
            eyeIcon.classList.remove("fa-solid", "fa-eye-slash");
            eyeIcon.classList.add("fa-regular", "fa-eye");
        }
    }
</script>

</body>
</html>