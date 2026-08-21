<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kegiatan Pondok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">
    <div class="container my-5">
        
        <!-- TOMBOL KEMBALI KE DASHBOARD ADMIN -->
        <div class="mb-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                &larr; Kembali 
            </a>
        </div>

        <h2 class="mb-4">Kelola Galeri & Dokumentasi Kegiatan</h2>

        @if(session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- FORM UTAMA UNTUK SIMPAN SEMUA (JUDUL, DESKRIPSI, KETERANGAN & FOTO BARU) -->
        <form action="{{ route('kegiatan.update.all') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="table-responsive">
                <table class="table table-bordered bg-white shadow-sm align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Judul Kegiatan</th>
                            <th width="30%">Deskripsi / Detail</th>
                            <th width="40%">Dokumentasi Foto & Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kegiatan as $index => $item)
                        <tr>
                            <td>
                                {{ $index + 1 }}
                                <input type="hidden" name="id[]" value="{{ $item->id }}">
                            </td>
                            <td>
                                <input type="text" name="judul[]" value="{{ $item->judul }}" class="form-control mb-1" required>
                                <small class="text-muted">Slug: {{ $item->slug }}</small>
                            </td>
                            <td>
                                <textarea name="deskripsi_atau_detail[]" class="form-control" rows="3">{{ $item->deskripsi_atau_detail }}</textarea>
                            </td>
                            <td>
                                <!-- Daftar Foto yang Sudah Ada & Input Keterangannya -->
                                <div class="d-flex flex-column gap-2 mb-3">
                                    @forelse($item->dokumentasi as $foto)
                                        <div class="d-flex align-items-center border p-2 rounded bg-light gap-2">
                                            <img src="{{ asset($foto->foto) }}" alt="Foto" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <div class="flex-grow-1">
                                                <!-- Input Keterangan Foto -->
                                                <input type="text" 
                                                       name="keterangan[{{ $foto->id }}]" 
                                                       value="{{ $foto->keterangan }}" 
                                                       class="form-control form-control-sm" 
                                                       placeholder="Tulis keterangan foto...">
                                            </div>
                                        </div>
                                    @empty
                                        <small class="text-muted fst-italic">Belum ada foto.</small>
                                    @endforelse
                                </div>

                                <!-- Input Upload Banyak Foto Sekaligus -->
                                <div class="mt-2 border-top pt-2">
                                    <label class="form-label small fw-bold text-primary">Tambah Foto Baru (Bisa > 1):</label>
                                    <input type="file" name="foto[{{ $index }}][]" class="form-control form-control-sm" multiple>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-primary btn-lg mt-3">Simpan Semua Perubahan</button>
        </form>

        <!-- BAGIAN KHUSUS UNTUK MENGELOLA / MENGHAPUS FOTO (TERPISAH DARI FORM UTAMA) -->
        <hr class="my-5">
        <h4 class="mb-3">Hapus Foto Dokumentasi Tertentu</h4>
        <div class="row g-3">
            @foreach($kegiatan as $item)
                @foreach($item->dokumentasi as $foto)
                    <div class="col-md-3">
                        <div class="card p-2 shadow-sm text-center">
                            <img src="{{ asset($foto->foto) }}" class="rounded mb-2 mx-auto" style="width: 100px; height: 100px; object-fit: cover;">
                            <p class="small text-truncate mb-1">{{ $foto->keterangan ?: 'Tanpa keterangan' }}</p>
                            
                            <!-- Form hapus mandiri yang aman -->
                            <form action="{{ route('admin.hapusFoto', $foto->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                    Hapus Foto Ini
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>