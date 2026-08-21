<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Administrasi PSB - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-success mb-0"><i class="bi bi-pencil-square me-2"></i>Kelola Administrasi PSB</h3>
            <div>
                <button type="button" class="btn btn-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Data
                </button>
                <!-- Tombol Kembali ke Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('administrasi.update.all') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-success">
                            <tr>
                                <th style="width: 25%;">Kategori</th>
                                <th style="width: 35%;">Jenis Pembayaran</th>
                                <th style="width: 25%;">Biaya (Angka / Teks)</th>
                                <th style="width: 15%; text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($administrasi as $index => $item)
                                <tr>
                                    <td>
                                        <input type="hidden" name="id[]" value="{{ $item->id }}">
                                        <select name="kategori[]" class="form-select form-select-sm" required>
                                            <option value="pokok" {{ $item->kategori == 'pokok' ? 'selected' : '' }}>Pokok</option>
                                            <option value="fasilitas" {{ $item->kategori == 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="jenis_pembayaran[]" class="form-control form-control-sm" value="{{ $item->jenis_pembayaran }}" required>
                                    </td>
                                    <td>
                                        <input type="text" name="biaya[]" class="form-control form-control-sm" value="{{ $item->biaya }}" required>
                                    </td>
                                    <td class="text-center">
                                        <!-- Form Hapus -->
                                        <form action="{{ route('administrasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Semua Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Modal Tambah Data Baru -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('administrasi.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="modalTambahLabel"><i class="bi bi-plus-circle me-1"></i> Tambah Biaya Administrasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="pokok">Pokok</option>
                                <option value="fasilitas">Fasilitas</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Pembayaran</label>
                            <input type="text" name="jenis_pembayaran" class="form-control" placeholder="Contoh: Seragam Olahraga" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Biaya (Angka / Teks)</label>
                            <input type="text" name="biaya" class="form-control" placeholder="Contoh: 150000 atau Seikhlasnya" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success btn-sm">Simpan Data Baru</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>