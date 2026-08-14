<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Pembagian Kelas - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
        }

        /* CONTAINER FULL WIDTH UNTUK MENGOLES HALAMAN TANPA SIDEBAR */
        .main-content-full {
            width: 100%;
            max-width: 1300px; /* Batas lebar maksimal biar tabel tidak terlalu molor di monitor ultra-wide */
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
    
    <div class="mb-4">
        <h3 class="fw-bold text-success mb-0">Pembagian Kelas</h3>
        <p class="text-muted small mb-0">Fitur floating atau plot penempatan kelas untuk santri baru.</p>
    </div>

    <div class="table-container p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-diagram-3 text-success me-2"></i>Plotting Kelas Santri</h5>
            <button class="btn btn-success rounded-3 fw-bold btn-sm px-3" onclick="alert('Semua plotting kelas berhasil disimpan! (Simulasi)')">
                <i class="bi bi-check-circle me-1"></i> Simpan Plotting
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success text-success">
                    <tr>
                        <th class="py-3 px-3" style="width: 5%">No</th>
                        <th class="py-3">Nama Santri</th>
                        <th class="py-3">Jenis Kelamin</th>
                        <th class="py-3">Pilih Ruangan Kelas</th>
                        <th class="py-3 text-center" style="width: 15%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-3 fw-bold text-secondary">1</td>
                        <td class="fw-semibold text-dark">Muhammad Rafli</td>
                        <td>Laki-laki</td>
                        <td>
                            <select class="form-select form-select-sm border-success text-dark fw-medium rounded-2" style="max-width: 250px;">
                                <option value="">-- Pilih Kelas --</option>
                                <option value="1" selected>Kelas VII - Al-Ghazali</option>
                                <option value="2">Kelas VIII - Syafii</option>
                            </select>
                        </td>
                        <td class="text-center"><span class="badge bg-success rounded-pill px-2">Sudah Diplot</span></td>
                    </tr>
                    <tr>
                        <td class="px-3 fw-bold text-secondary">2</td>
                        <td class="fw-semibold text-dark">Siti Humairah</td>
                        <td>Perempuan</td>
                        <td>
                            <select class="form-select form-select-sm border-secondary text-dark fw-medium rounded-2" style="max-width: 250px;">
                                <option value="" selected>-- Pilih Kelas --</option>
                                <option value="1">Kelas VII - Al-Ghazali</option>
                                <option value="2">Kelas VIII - Syafii</option>
                            </select>
                        </td>
                        <td class="text-center"><span class="badge bg-warning text-dark rounded-pill px-2">Belum Diplot</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>