<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes & Penempatan Kelas Santri</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold"><i class="bi bi-journal-check"></i> Tes & Penempatan Kelas Santri</h4>
            <a href="{{ url('/dashboard') }}" class="btn btn-light btn-sm text-success fw-bold">← Kembali ke Dashboard</a>
        </div>
        
        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <p class="text-muted">Gunakan halaman ini untuk menginput hasil tes baca Al-Qur'an dan Kitab Kuning, serta menentukan penempatan ke-4 kelas santri.</p>
            <hr>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 20%;">Nama Calon Santri</th>
                            <th style="width: 25%;">Input Hasil Tes (Al-Qur'an & Kitab)</th>
                            <th style="width: 30%;">Penempatan Kelas</th>
                            <th style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td class="text-center fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $s->nama }}</strong><br>
                                    <small class="text-muted">ID: PSB-{{ $s->id }}</small>
                                    <!-- TAMBAHAN LABEL KATEGORI -->
                                    <div class="mt-1">
                                        @if(isset($s->kategori_santri) && $s->kategori_santri == 'Pindahan')
                                            <span class="badge bg-warning text-dark" style="font-size: 11px;">Santri Pindahan</span>
                                        @else
                                            <span class="badge bg-success" style="font-size: 11px;">Santri Baru</span>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Form Update Tes & Kelas -->
                                <form action="{{ route('admin.santri.updateTes', $s->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <td>
                                        <div class="mb-2">
                                            <label class="form-label small fw-bold mb-0">Al-Qur'an:</label>
                                            <select name="nilai_alquran" class="form-select form-select-sm" required>
                                                <option value="">-- Pilih Nilai --</option>
                                                <option value="Lancar" {{ $s->nilai_alquran == 'Lancar' ? 'selected' : '' }}>Lancar & Bertajwid</option>
                                                <option value="Sedang" {{ $s->nilai_alquran == 'Sedang' ? 'selected' : '' }}>Cukup / Sedang</option>
                                                <option value="Kurang" {{ $s->nilai_alquran == 'Kurang' ? 'selected' : '' }}>Kurang / Pemula</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-bold mb-0">Kitab Kuning:</label>
                                            <select name="nilai_kitab" class="form-select form-select-sm" required>
                                                <option value="">-- Pilih Nilai --</option>
                                                <option value="Mahir" {{ $s->nilai_kitab == 'Mahir' ? 'selected' : '' }}>Mahir (Baca & Makna)</option>
                                                <option value="Sedang" {{ $s->nilai_kitab == 'Sedang' ? 'selected' : '' }}>Sedang (Bisa Merangkap)</option>
                                                <option value="Kurang" {{ $s->nilai_kitab == 'Kurang' ? 'selected' : '' }}>Belum Bisa / Dasar</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="mb-2">
                                            <label class="form-label small fw-bold mb-0">Pilih 4 Kelas:</label>
                                            <select name="kelas" class="form-select form-select-sm" required>
                                                <option value="">-- Pilih Kelas --</option>
                                                <option value="Kelas A" {{ $s->kelas == 'Kelas A' ? 'selected' : '' }}>Kelas A</option>
                                                <option value="Kelas B" {{ $s->kelas == 'Kelas B' ? 'selected' : '' }}>Kelas B</option>
                                                <option value="Kelas C" {{ $s->kelas == 'Kelas C' ? 'selected' : '' }}>Kelas C</option>
                                                <option value="Kelas D" {{ $s->kelas == 'Kelas D' ? 'selected' : '' }}>Kelas D</option>
                                            </select>
                                        </div>
                                        <div class="mt-1">
                                            <span class="badge bg-info text-dark">Kelas Saat Ini: {{ $s->kelas ?? 'Belum Ditentukan' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="submit" class="btn btn-primary btn-sm w-100 py-2">
                                            <i class="bi bi-save"></i> Simpan Hasil
                                        </button>
                                    </td>
                                </form>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data calon santri yang terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>