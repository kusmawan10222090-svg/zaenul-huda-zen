<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Laporan Hasil Pengumuman - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
        }
        
        /* CONTAINER FULL WIDTH TANPA SIDEBAR */
        .main-content-full {
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .content-container { 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }

        /* Mengoptimalkan tampilan saat tombol cetak/print diklik */
        @media print {
            body { background-color: #ffffff; }
            .main-content-full { padding: 0; max-width: 100%; }
            .content-container { box-shadow: none; border: none; padding: 0 !important; }
            .btn, .alert { display: none !important; } /* Sembunyikan tombol (termasuk kembali & cetak) & alert saat diprint */
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="main-content-full">
    
    <!-- Header dengan Tombol Kembali dan Judul -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-success mb-0">Laporan Hasil Pengumuman</h3>
        <!-- Tombol Kembali ke Dashboard -->
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali 
        </a>
    </div>

    <div class="content-container p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-journal-text text-success me-2"></i>Rekap Laporan Calon Santri Baru</h5>
            <button onclick="window.print()" class="btn btn-dark btn-sm rounded-3 fw-bold px-3">
                <i class="bi bi-printer me-1"></i> Cetak Dokumen 
            </button>
        </div>
        
        <div class="alert alert-success d-flex align-items-center rounded-3 mb-4" role="alert">
            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
            <div>
                Laporan ini menampilkan daftar Calon Santri Baru. Gunakan tombol <strong>Cetak Dokumen</strong> di atas untuk mencetak laporan ini.
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th style="width: 8%;" class="text-center">No</th>
                        <th>Nama Calon Santri</th>
                        <th>Jenis Kelamin</th>
                        <th class="text-center" style="width: 20%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_santri as $key => $santri)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $santri->nama }}</td>
                            <td>{{ $santri->jenis_kelamin ?? 'Laki-laki' }}</td>
                            <td class="text-center">
                                <span class="badge bg-success text-uppercase px-3 py-1">{{ $santri->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="bi bi-folder-x fs-2 text-secondary d-block mb-2"></i>
                                Belum ada data calon santri yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5 d-flex justify-content-end">
            <div class="text-center" style="width: 350px;">
                <p class="mb-5">Kudang, Singaparna, Tasikmalaya, {{ date('d F Y') }}<br>Ketua Panitia PSB,</p>
                <strong class="text-dark border-bottom border-dark pb-1">Panitia Ponpes</strong>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>