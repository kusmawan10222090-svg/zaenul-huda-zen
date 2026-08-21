<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <title>Formulir Tersimpan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            @if (session('sukses'))
                <div class="alert alert-success alert-dismissible fade show position-relative d-flex align-items-center mb-3" role="alert">
                    <div>
                        ✨ <strong>Berhasil!</strong> {{ session('sukses') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); margin: 0;"></button>
                </div>
            @endif

            <div class="card shadow border-0 text-center">
                <div class="card-body p-5">
                    
                    <div class="mb-4">
                        <span style="font-size: 60px;">📩</span>
                    </div>

                    <h4 class="fw-bold text-success mb-3">DATA BERHASIL DIKIRIM!</h4>
                    
                    <p class="text-muted mb-4">
                        Terima kasih <strong>{{ session('santri_nama') }}</strong>, data formulir pendaftaran Anda telah berhasil disimpan ke dalam sistem.
                    </p>

                    <div class="card bg-warning bg-opacity-10 border-warning border-opacity-25 text-start p-3 mb-4" style="font-size: 14px;">
                        <span class="fw-bold text-warning-emphasis">⏳ Status Pendaftaran: MENUNGGU VERIFIKASI</span>
                        <p class="text-muted mb-0 mt-1">
                            Saat ini berkas dan data Anda sedang dalam proses pemeriksaan oleh Tim Admin Ponpes Zaenul Huda. Silakan cek akun Anda secara berkala untuk melihat status verifikasi terbaru.
                        </p>
                    </div>

                    <a href="{{ route('dashboard.santri') }}" class="btn btn-outline-success w-100 fw-bold py-2">
                        ← KEMBALI KE DASHBOARD
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
