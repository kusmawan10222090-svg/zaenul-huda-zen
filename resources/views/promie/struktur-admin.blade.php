<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Struktur Pesantren</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">
    <div class="container my-5">
        
        <!-- TOMBOL KEMBALI KE DASHBOARD ADMIN -->
        <div class="mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                &larr; Kembali
            </a>
        </div>

        <h2 class="mb-4">Kelola Struktur Pesantren</h2>

        @if(session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM TAMBAH DATA BARU -->
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-success text-white fw-bold">Tambah Pengurus Baru</div>
            <div class="card-body">
                <form action="{{ route('struktur.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Pimpinan Pesantren">Pimpinan Pesantren</option>
                                <option value="Istri Pimpinan">Istri Pimpinan</option>
                                <option value="Dewan Kiai">Dewan Kiai</option>
                                <option value="Istri Dewan Kiai">Istri Dewan Kiai</option>
                                <option value="Pengurus Putra">Pengurus Putra</option>
                                <option value="Pengurus Santriyah">Pengurus Santriyah</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Jabatan / Gelar</label>
                            <input type="text" name="jabatan" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Foto</label>
                            <input type="file" name="foto" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi / Keterangan</label>
                            <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Tambah Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL DATA YANG SUDAH ADA -->
        <form action="{{ route('struktur.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="table-responsive">
                <table class="table table-bordered bg-white shadow-sm align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="20%">Kategori</th>
                            <th width="20%">Nama Lengkap</th>
                            <th width="20%">Jabatan / Gelar</th>
                            <th width="25%">Deskripsi / Keterangan</th>
                            <th width="15%">Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($struktur as $index => $item)
                        <tr>
                            <td>
                                <strong>{{ $item->kategori }}</strong>
                                <input type="hidden" name="id[]" value="{{ $item->id }}">
                            </td>
                            <td>
                                <input type="text" name="nama[]" value="{{ $item->nama }}" class="form-control" required>
                            </td>
                            <td>
                                <input type="text" name="jabatan[]" value="{{ $item->jabatan }}" class="form-control" required>
                            </td>
                            <td>
                                <textarea name="deskripsi[]" class="form-control" rows="2">{{ $item->deskripsi }}</textarea>
                            </td>
                            <td>
                                @if($item->foto)
                                    <div class="mb-2">
                                        <img src="{{ asset($item->foto) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                    </div>
                                @endif
                                <input type="file" name="foto[{{ $index }}]" class="form-control form-control-sm">
                                <small class="text-muted">Format: JPG/PNG</small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data struktur. Silakan gunakan form "Tambah Pengurus Baru" di atas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($struktur->count() > 0)
                <button type="submit" class="btn btn-primary btn-lg mt-3">Simpan Perubahan Struktur</button>
            @endif
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>