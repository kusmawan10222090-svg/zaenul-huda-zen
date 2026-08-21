<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kegiatan - Pondok Pesantren</title>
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4 p-4 p-md-5 bg-white">
                    
                    <!-- Header Judul Dinamis -->
                    <div class="mb-4">
                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold text-uppercase">
                            Informasi Kegiatan
                        </span>
                        <h1 class="fw-bold text-dark mt-3 text-capitalize">
                            {{ isset($kegiatan) && $kegiatan ? $kegiatan->judul : 'Kegiatan ' . ($jenis ?? 'Umum') }}
                        </h1>
                        <hr class="w-25 text-success border-2 opacity-100">
                    </div>

                    <!-- Isi Deskripsi (Diambil dari Database atau Fallback) -->
                    <div class="text-muted fs-6 mb-5" style="line-height: 1.8;">
                        @if(isset($kegiatan) && $kegiatan && $kegiatan->deskripsi_atau_detail)
                            {!! nl2br(e($kegiatan->deskripsi_atau_detail)) !!}
                        @else
                            @if(isset($jenis) && $jenis == 'harian')
                                <p>Berikut adalah rangkaian jadwal dan rutinitas kegiatan harian santri di lingkungan Pondok Pesantren:</p>
                                <ul>
                                    <li><strong>04.00 - 05.00:</strong> Sholat Subuh berjamaah & Wirid</li>
                                    <li><strong>05.00 - 06.30:</strong> Pengajian Kitab Kuning / Sorogan</li>
                                    <li><strong>07.00 - 13.00:</strong> Kegiatan Sekolah Formal / Madrasah</li>
                                    <li><strong>15.30 - 17.30:</strong> Sholat Ashar & Pengajian Sore</li>
                                    <li><strong>18.30 - 20.00:</strong> Sholat Maghrib, Mengaji Al-Qur'an, & Isya</li>
                                    <li><strong>20.30 - 22.00:</strong> Jam Belajar Mandiri & Istirahat</li>
                                </ul>
                            @elseif(isset($jenis) && $jenis == 'mingguan')
                                <p>Kegiatan mingguan yang rutin dilaksanakan untuk melatih kebersamaan dan keterampilan santri:</p>
                                <ul>
                                    <li>Jumat Bersih (Jumsih) di lingkungan pondok</li>
                                    <li>Praktik Pidato Bahasa (Muhadhoroh)</li>
                                    <li>Pelatihan Seni Baca Al-Qur'an (Tilawah)</li>
                                    <li>Olahraga bersama santri</li>
                                </ul>
                            @elseif(isset($jenis) && $jenis == 'bulanan')
                                <p>Agenda rutin bulanan yang diselenggarakan oleh pengurus pesantren:</p>
                                <ul>
                                    <li>Evaluasi kebersihan kamar santri & musyawarah</li>
                                    <li>Ziarah makam pendiri pesantren</li>
                                    <li>Pengajian gabungan bulanan</li>
                                </ul>
                            @else
                                <p>Agenda besar tahunan pondok pesantren:</p>
                                <ul>
                                    <li>Penerimaan Santri Baru (PSB)</li>
                                    <li>Ujian Akhir Semester & Haflatul Imtihan</li>
                                    <li>Peringatan Hari Besar Islam (PHBI)</li>
                                </ul>
                            @endif
                        @endif
                    </div>

                    <!-- BAGIAN DOKUMENTASI / GALERI FOTO BANYAK -->
<div class="mb-3">
    <h4 class="fw-bold text-success mb-3">
        <i class="bi bi-images me-2"></i> Dokumentasi Kegiatan
    </h4>
    <hr class="text-muted opacity-25 mb-4">
    
    <div class="row g-4">
   <!-- Ganti bagian foreach yang lama dengan ini untuk debugging -->
@if(isset($kegiatan) && $kegiatan && $kegiatan->dokumentasi && $kegiatan->dokumentasi->count() > 0)
    @foreach($kegiatan->dokumentasi as $dok)
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-light p-3 text-center">
                <img src="{{ asset($dok->foto) }}" class="img-fluid rounded-3 mx-auto w-100" style="max-height: 500px; object-fit: contain;">
                
                <!-- DEBUGGING: Memastikan data ada -->
                <p class="mt-3 mb-0 text-dark fw-medium">
                    @if(!empty($dok->keterangan))
                        {{ $dok->keterangan }}
                    @else
                        <small class="text-danger"><em>(Keterangan belum diisi di admin)</em></small>
                    @endif
                </p>
            </div>
        </div>
    @endforeach
@else
    <div class="col-12">
        <p class="text-muted">Belum ada dokumentasi foto.</p>
    </div>
@endif
   </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>