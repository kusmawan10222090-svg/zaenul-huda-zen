<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Informasi & Persyaratan - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
        }
        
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
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="main-content-full">
    
    <!-- TOMBOL KEMBALI KE DASHBOARD ADMIN -->
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    
    <div class="mb-4">
        <h3 class="fw-bold text-success mb-0">Informasi & Persyaratan</h3>
        <p class="text-muted small mb-0">Halaman pengaturan brosur dan syarat pendaftaran santri baru.</p>
    </div>

    {{-- Pesan Sukses ketika data berhasil disimpan --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form dibungkus agar semua data bisa di-submit/di-update sekaligus --}}
    <form action="{{ route('informasi.update.all') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="content-container p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-gear-fill text-success me-2"></i>Kelola Informasi & Persyaratan PSB</h5>
                
                {{-- Tombol Submit untuk menyimpan perubahan --}}
                <button type="submit" class="btn btn-success btn-sm rounded-3 fw-bold px-4 py-2 shadow-sm">
                    <i class="bi bi-check-circle me-1"></i> Update Konten
                </button>
            </div>

            <div class="row g-4">
                @forelse($informasi as $index => $item)
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            {{-- Input tersembunyi untuk menyimpan ID data --}}
                            <input type="hidden" name="id[]" value="{{ $item->id }}">

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-secondary">Judul Bagian {{ $index + 1 }}</label>
                                <input type="text" name="judul_bagian[]" class="form-control" value="{{ $item->judul_bagian }}" required>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-bold small text-secondary">Isi Konten</label>
                                <textarea name="isi_konten[]" class="form-control" rows="3" required>{{ $item->isi_konten }}</textarea>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-warning mb-0" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Belum ada data di database!</strong> Silakan tambahkan data terlebih dahulu melalui database (phpMyAdmin) agar form pengaturan ini muncul.
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>