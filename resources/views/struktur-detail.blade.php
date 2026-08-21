<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Struktur Pengurus' }} - Pondok Pesantren</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">

    <!-- Navbar Sederhana -->
    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container py-5">
        
        <!-- Header Judul Halaman -->
        <div class="text-center mb-5">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold text-uppercase mb-2" style="font-size: 11px;">
                Struktur Organisasi
            </span>
            <h1 class="fw-bold text-dark display-5">{{ $title ?? 'Pengurus Pesantren' }}</h1>
            <p class="text-muted mt-2 mx-auto" style="max-width: 600px; font-size: 14px;">
                Struktur organisasi Pondok Pesantren Zaenul Huda Zen yang bekerja sama dalam membina, mendidik, dan melayani para santri.
            </p>
        </div>

        @if(isset($title) && $title == 'Pimpinan Pesantren')
            <!-- ================= KONTEN: PIMPINAN PESANTREN ================= -->
            <div class="row g-4 justify-content-center">
                @forelse($data ?? [] as $orang)
                <div class="col-lg-5 col-md-6">
                    <div class="card shadow-sm border-0 rounded-4 p-4 bg-white h-100 text-center">
                        <div class="mb-4">
    <img src="{{ $orang->foto ? asset($orang->foto) : 'https://via.placeholder.com/300?text=Foto' }}" 
         class="shadow-lg border border-3 p-1 rounded-4 object-fit-cover mx-auto" 
         alt="{{ $orang->nama }}" 
         style="width: 250px; height: 320px; display: block;">
</div>
                        <span class="text-success small fw-bold text-uppercase d-block mb-1" style="font-size: 11px;">{{ $orang->jabatan }}</span>
                        <h4 class="fw-bold text-dark mb-2">{{ $orang->nama }}</h4>
                        <p class="text-muted small mb-0" style="font-size: 13px; line-height: 1.6;">
                            {{ $orang->deskripsi }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center text-muted">
                    <p>Belum ada data Pimpinan Pesantren.</p>
                </div>
                @endforelse
            </div>

        @elseif(isset($title) && $title == 'Dewan Kiai')
            <!-- ================= KONTEN: DEWAN KIAI ================= -->
            <div class="row g-4 justify-content-center">
                @forelse($data ?? [] as $kiai)
                <div class="col-lg-4 col-md-6">
                    <div class="card shadow-sm border rounded-4 p-4 bg-white h-100 text-center">
                       <div class="mb-4">
    <img src="{{ $kiai->foto ? asset($kiai->foto) : 'https://via.placeholder.com/300?text=Foto' }}" 
         class="shadow-lg border border-3 p-1 rounded-4 object-fit-cover mx-auto" 
         alt="{{ $kiai->nama }}" 
         style="width: 220px; height: 280px; display: block;">
</div>
                        <span class="text-success small fw-bold text-uppercase d-block mb-1" style="font-size: 11px;">{{ $kiai->jabatan }}</span>
                        <h5 class="fw-bold text-dark mb-2">{{ $kiai->nama }}</h5>
                        <p class="text-muted small mb-0" style="font-size: 13px; line-height: 1.6;">
                            {{ $kiai->deskripsi }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center text-muted">
                    <p>Belum ada data Dewan Kiai.</p>
                </div>
                @endforelse
            </div>

        @else
            <!-- ================= KONTEN: PENGURUS PESANTREN & SANTRIYAH ================= -->
            
            <!-- Tombol Tab Navigasi Switch -->
            <div class="d-flex justify-content-center mb-5">
                <div class="btn-group p-1 bg-white shadow-sm rounded-pill border" role="group">
                    <a href="#pengurus-putra" class="btn btn-success rounded-pill px-4 py-2 fw-semibold active text-white" id="btn-putra">
                        <i class="bi bi-person-fill me-1"></i> Pengurus Santri
                    </a>
                    <a href="#pengurus-putri" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" id="btn-putri">
                        <i class="bi bi-people-fill me-1"></i> Pengurus Santriyah
                    </a>
                </div>
            </div>

            <!-- BAGIAN 1: PENGURUS PESANTREN (PUTRA) -->
<div id="pengurus-putra" class="mb-5">
    <div class="row g-4 justify-content-center">
        @forelse($dataPutra ?? [] as $orang)
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 rounded-4 p-4 bg-white h-100 text-center">
                <div class="mb-3">
                    <img src="{{ $orang->foto ? asset($orang->foto) : 'https://via.placeholder.com/300?text=Foto' }}" 
                         class="shadow border p-1 rounded-3 object-fit-cover" 
                         alt="{{ $orang->nama }}" 
                         style="width: 200px; height: 250px;">
                </div>
                <div>
                    <span class="text-success small fw-bold text-uppercase d-block" style="font-size: 12px;">{{ $orang->jabatan }}</span>
                    <h5 class="fw-bold text-dark mt-1">{{ $orang->nama }}</h5>
                    <p class="text-muted small mt-2" style="line-height: 1.6; font-size: 14px;">
                        {{ $orang->deskripsi }}
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">
            <p>Belum ada data Pengurus Putra.</p>
        </div>
        @endforelse
    </div>
</div>
            <!-- BAGIAN 2: PENGURUS SANTRIYAH (PUTRI) -->
            <div id="pengurus-putri" class="p-4 p-md-5 rounded-4 bg-white border shadow-sm">
                <div class="text-center mb-4">
                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold text-uppercase mb-2" style="font-size: 11px;">
                        <i class="bi bi-heart-fill me-1"></i> Khusus Putri
                    </span>
                    <h3 class="fw-bold text-dark">Pengurus Santriyah</h3>
                    <p class="text-muted small mx-auto" style="max-width: 500px;">
                        Pengurus santriyah bertugas membantu pengelolaan kegiatan santri putri, menjaga disiplin, serta mendukung program pendidikan dan pembinaan akhlak santriyah.
                    </p>
                    <hr class="w-25 mx-auto text-danger border-2 opacity-100">
                </div>

                <!-- BAGIAN 2: PENGURUS SANTRIYAH (PUTRI) -->
<div id="pengurus-putri" class="p-4 p-md-5 rounded-4 bg-white border shadow-sm">
    <!-- ... header bagian atas tetap sama ... -->
    <div class="row g-4 justify-content-center">
        @forelse($dataPutri ?? [] as $putri)
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border rounded-4 p-4 bg-light h-100 text-center">
                <div class="mb-3">
                    <img src="{{ $putri->foto ? asset($putri->foto) : 'https://via.placeholder.com/300?text=Foto' }}" 
                         class="shadow border p-1 rounded-3 object-fit-cover" 
                         alt="{{ $putri->nama }}" 
                         style="width: 180px; height: 220px;">
                </div>
                <div>
                    <span class="text-danger small fw-bold text-uppercase d-block" style="font-size: 12px;">{{ $putri->jabatan }}</span>
                    <h5 class="fw-bold text-dark mt-1">{{ $putri->nama }}</h5>
                    <p class="text-muted small mt-2" style="font-size: 14px; line-height: 1.6;">
                        {{ $putri->deskripsi }}
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">
            <p>Belum ada data Pengurus Santriyah.</p>
        </div>
        @endforelse
    </div>
</div>

            <!-- Script JS Tab Switch -->
            <script>
                const btnPutra = document.getElementById('btn-putra');
                const btnPutri = document.getElementById('btn-putri');

                if(btnPutri && btnPutra) {
                    btnPutri.addEventListener('click', function(e) {
                        btnPutri.classList.add('btn-success', 'text-white');
                        btnPutri.classList.remove('btn-light', 'text-secondary');
                        btnPutra.classList.remove('btn-success', 'text-white');
                        btnPutra.classList.add('btn-light', 'text-secondary');
                    });

                    btnPutra.addEventListener('click', function(e) {
                        btnPutra.classList.add('btn-success', 'text-white');
                        btnPutra.classList.remove('btn-light', 'text-secondary');
                        btnPutri.classList.remove('btn-success', 'text-white');
                        btnPutri.classList.add('btn-light', 'text-secondary');
                    });
                }
            </script>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>