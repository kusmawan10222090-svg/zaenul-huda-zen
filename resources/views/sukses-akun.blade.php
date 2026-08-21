<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <title>Pendaftaran Akun Berhasil - Ponpes Zaenul Huda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .success-icon { font-size: 4rem; color: #198754; animation: scaleUp 0.5s ease-in-out; }
        .card-custom { border-radius: 15px; border-top: 6px solid #198754; }
        .btn-custom { background-color: #198754; color: white; transition: all 0.3s ease; }
        .btn-custom:hover { background-color: #146c43; color: white; transform: translateY(-2px); }
        @keyframes scaleUp {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            
            <div class="card card-custom shadow border-0 text-center p-4 p-md-5">
                <div class="mb-4">
                    <span class="success-icon">🎉</span>
                </div>

                <h3 class="fw-bold text-dark mb-2">Alhamdulillah, Akun Berhasil Dibuat!</h3>
                <p class="text-muted small mb-4">Selamat! Akun pendaftaran santri baru Anda di Pondok Pesantren Zaenul Huda Zen Tahun Ajaran 2026-2027 telah aktif.</p>

                <div class="bg-light rounded p-3 mb-4 text-start">
                    <div class="small text-muted mb-2 text-center border-bottom pb-2 fw-bold">INFORMASI LOGIN AKUN ANDA</div>
                    <div class="row g-2 small">
                        <div class="col-4 fw-bold text-secondary">Email/Username:</div>
                        <div class="col-8 text-dark fw-semibold">{{ session('registered_email') ?? 'email_santri@gmail.com' }}</div>
                        
                        <div class="col-4 fw-bold text-secondary">Status Akun:</div>
                        <div class="col-8"><span class="badge bg-success-subtle text-success border border-success-subtle">Aktif / Belum Isi Formulir</span></div>
                    </div>
                </div>

                <div class="alert alert-warning border-0 small text-start mb-4" role="alert">
                    📌 <strong>Langkah Selanjutnya:</strong> Silakan klik tombol di bawah ini untuk langsung mengisi <strong>Formulir Pendaftaran Santri Baru</strong> agar data Anda segera diproses oleh Admin.
                </div>

                <div class="d-grid gap-2">
                    <a href="/santri/formulir" class="btn btn-custom btn-lg fw-bold shadow-sm py-2">
                        📝 LANJUT ISI FORMULIR PENDAFTARAN
                    </a>
                </div>

                <div class="mt-4 pt-3 border-top text-muted small">
                    Butuh bantuan teknis? Hubungi Admin:<br>
                    <span class="fw-bold text-dark">Ust. Fahmi: +62 858-7137-2704</span>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
