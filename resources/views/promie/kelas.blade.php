<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <<meta name="viewport" content="width=1200">
    <title>Kelas - Ponpes Zaenul Huda Zen</title>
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
            max-width: 1300px; /* Batas maksimal lebar konten agar proporsional */
            margin: 0 auto;
            padding: 40px 20px;
        }

        .table-container { 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }
    </style>
</head>
<body>

<div class="main-content-full">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-success mb-0">Kelas</h3>
            <p class="text-muted small mb-0">Master data ruangan kelas di lingkungan madrasah/pesantren.</p>
        </div>
        <button class="btn btn-success rounded-3 fw-bold btn-sm px-3" onclick="alert('Fitur Tambah Ruangan Kelas belum dihubungkan ke database (Simulasi)')">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
        </button>
    </div>

    <div class="table-container p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-building text-success me-2"></i>Data Ruangan Kelas</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success text-success">
                    <tr>
                        <th class="py-3 px-3" style="width: 5%">No</th>
                        <th class="py-3">Nama Ruangan / Kelas</th>
                        <th class="py-3">Kapasitas Maksimal</th>
                        <th class="py-3">Tingkat / Jenjang</th>
                        <th class="py-3 text-center" style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-3 fw-bold text-secondary">1</td>
                        <td class="fw-semibold text-dark">Kelas VII - Al-Ghazali</td>
                        <td>32 Santri</td>
                        <td><span class="badge bg-light text-success border border-success px-2 py-1">Madrasah Tsanawiyah (MTs)</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary py-1 px-2 rounded-2" onclick="alert('Edit Kelas')"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger py-1 px-2 rounded-2 ms-1" onclick="alert('Hapus Kelas')"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-3 fw-bold text-secondary">2</td>
                        <td class="fw-semibold text-dark">Kelas VIII - Syafii</td>
                        <td>30 Santri</td>
                        <td><span class="badge bg-light text-success border border-success px-2 py-1">Madrasah Tsanawiyah (MTs)</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary py-1 px-2 rounded-2" onclick="alert('Edit Kelas')"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger py-1 px-2 rounded-2 ms-1" onclick="alert('Hapus Kelas')"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>