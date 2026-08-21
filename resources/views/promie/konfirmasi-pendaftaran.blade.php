<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Konfirmasi Pendaftaran - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .main-content-full { width: 100%; max-width: 1300px; margin: 0 auto; padding: 40px 20px; }
        .table-container { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table tbody tr { transition: background-color 0.2s ease; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="main-content-full">
    <!-- Header Halaman dengan Tombol Kembali -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-success mb-0"><i class="bi bi-person-check-fill me-2"></i>Konfirmasi Akun Calon Santri</h3>
        </div>
        <div>
            <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    @if(session('sukses'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div>{{ session('sukses') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-container p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-warning text-dark">
                    <tr>
                        <th class="py-3 px-3">No</th>
                        <th class="py-3">Nama Lengkap</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">No. HP</th>
                        <th class="py-3">Tgl Registrasi</th>
                        <th class="py-3">Status Akun</th>
                        <th class="py-3 text-center" style="width: 200px;">Konfirmasi</th>
                    </tr>
                </thead>
                <tbody>
    @forelse($calon_santri as $key => $santri)
        <tr>
            <td class="px-3 fw-bold text-secondary">{{ $calon_santri->firstItem() + $key }}</td>
            <td class="fw-semibold text-dark">{{ $santri->nama }}</td>
            <td class="text-muted font-monospace small">{{ $santri->email_santri }}</td>
            
            <!-- Kolom No. HP -->
            <td class="text-dark">{{ $santri->no_hp_santri ?? '-' }}</td>
            
            <!-- Kolom Tgl Registrasi -->
            <td class="text-dark">
                {{ $santri->created_at ? $santri->created_at->format('d/m/Y') : '-' }}
            </td>
            
            <!-- Kolom Status Akun (Aktif / Belum Aktif) -->
            <td>
                @if(in_array(strtolower($santri->status), ['setuju', 'disetujui', 'aktif']))
                    <span class="badge bg-success text-white rounded-pill px-3 py-1 fw-bold">
                        <i class="bi bi-check-circle me-1"></i>Aktif
                    </span>
                @else
                    {{-- Status terdaftar, pending, atau proses akan masuk ke Belum Aktif --}}
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">
                        <i class="bi bi-hourglass-split me-1"></i>Belum Aktif
                    </span>
                @endif
            </td>
            
            <!-- Kolom Konfirmasi -->
            <td class="text-center">
                <div class="d-flex justify-content-center">
                    @if(in_array(strtolower($santri->status), ['setuju', 'disetujui', 'aktif']))
                        <span class="text-muted small italic"><i class="bi bi-dash-circle me-1"></i> Selesai</span>
                    @else
                        {{-- Tombol untuk mengubah dari Belum Aktif menjadi Aktif --}}
                        <a href="{{ route('admin.verifikasi.akun', $santri->id) }}" 
                           class="btn btn-sm btn-success rounded-pill px-3 fw-bold" 
                           onclick="return confirm('Yakin ingin memverifikasi akun {{ $santri->nama }}?')">
                            <i class="bi bi-shield-check me-1"></i> Verifikasi Akun
                        </a>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center py-5 text-muted">
                <i class="bi bi-folder-x fs-1 text-secondary d-block mb-3"></i>
                <span class="fw-semibold">Tidak ada pendaftaran baru.</span>
            </td>
        </tr>
    @endforelse
</tbody>
            </table>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <div class="text-muted small">
                Menampilkan <strong>{{ $calon_santri->firstItem() ?? 0 }}</strong> sampai <strong>{{ $calon_santri->lastItem() ?? 0 }}</strong> dari <strong>{{ $calon_santri->total() }}</strong> antrean
            </div>
            <div>
                {{ $calon_santri->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>