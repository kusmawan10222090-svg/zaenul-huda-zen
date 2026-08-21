<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $set->nama_ponpes }} - Beranda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

<style>
        html {
            scroll-behavior: smooth;
        }

        body {
            padding-top: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .navbar-nav .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .navbar-nav .nav-link:hover {
            opacity: 0.8;
        }

        .hero-section {
            position: relative;
            width: 100%;
            max-width: 1920px; /* Batas maksimal lebar Full HD */
            aspect-ratio: 16 / 9; /* Memaksa proporsi layar persis 1920x1080 */
            margin: 0 auto; /* Membuat posisi video tepat di tengah */
            margin-top: 70px !important; /* Jarak aman agar tidak tertutup navbar */
            background-color: #000000;
            overflow: hidden;
        }

        .hero-section video {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Memastikan video memenuhi seluruh ruang 16:9 */
            pointer-events: none; /* Mencegah video tidak sengaja ter-klik/pause */

        }
        .section-title {
            font-weight: 700;
            color: #198754;
            margin-bottom: 40px;
            position: relative;
            text-align: center;
        }

        .section-title::after {
            content: '';
            width: 60px;
            height: 4px;
            background: #ffc107;
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 5px;
        }

        .card-custom {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        /* Style agar card interaktif bisa diklik */
        .clickable-card {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .clickable-card .card-custom:hover {
            background-color: #f1f8f5 !important;
            border: 1px solid #198754;
        }

        .visi-misi-box {
            background: #fff;
            border-left: 5px solid #198754;
            padding: 30px;
            border-radius: 0 15px 15px 0;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .table-biaya {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
    </style>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top shadow">
    <div class="container">
       <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white" href="/">
            <img src="{{ asset('uploads/images/logo.jpg') }}" alt="Logo" width="38" height="38" class="rounded-circle object-fit-cover shadow-sm bg-white p-0.5">
            <span>{{ strtoupper($set->nama_ponpes) }}</span>
       </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="#">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#profil">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#visimisi">Visi & Misi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#struktur">Struktur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kegiatan">Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#informasi">Informasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#pembayaran">Biaya</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="/login-santri" class="btn btn-light btn-sm rounded-pill px-4 fw-bold">
                        Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section text-center">
    <video autoplay loop muted playsinline>
        <source src="{{ asset('uploads/images/video.mp4') }}" type="video/mp4">
        Browser Anda tidak mendukung tag video.
    </video>
</section>

<!-- SECTION PROFIL -->
<section id="profil" class="py-5 bg-white">
    <div class="container py-5">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title">Tentang Pesantren Kami</h2>
            </div>
        </div>

       <div class="row justify-content-center mb-5">
            <div class="col-md-4 text-center">
                <div class="p-4 bg-white rounded-4 shadow-sm d-inline-block border">
                    <img src="{{ asset('uploads/images/logo.jpg') }}" 
                         class="img-fluid rounded-3" 
                         alt="Logo Zaenul Huda" 
                         style="max-height: 250px; object-fit: contain;">
                </div>
            </div>
        </div>

        <div class="row text-muted fs-6 mb-5" style="line-height: 1.8; text-align: justify;">
            <div class="col-md-6 pe-md-4">
                <p>
                    <strong>{{ $set->nama_ponpes }}</strong> merupakan lembaga pendidikan Islam yang berlokasi di Kudang, Singaparna, Tasikmalaya. Pesantren ini didirikan pada tahun 1999 oleh <strong>H. Mochamad Zen</strong>. Sejak pertama kali berdiri, pengelolaan dan pembinaan pesantren dijalankan langsung oleh <strong>KH. Arifin Ahmad Fauzi</strong>, yang hingga kini terus memimpin dan mengembangkan pesantren dengan penuh dedikasi.
                </p>
                <p>
                    Awalnya, pesantren ini bernama <strong>Maslakul Huda 4</strong>, yang merupakan bentuk penghormatan KH. Arifin Ahmad Fauzi kepada almamater beliau, yaitu Pondok Pesantren Maslakul Huda Pusat yang terletak di Sampalanlega, Cintaraja, Singaparna, Tasikmalaya.
                </p>
            </div>

            <div class="col-md-6 ps-md-4">
                <p>
                    Namun seiring berjalannya waktu, tepatnya pada tahun 2006 KH. Arifin Ahmad Fauzi mengganti nama pesantren menjadi <strong>Zaenul Huda Zen</strong> sebagai bentuk penghormatan kepada H. Moch. Zen. Nama ini diambil sebagai simbol penghargaan atas jasa dan peran besarnya dalam pendirian pesantren ini.
                </p>
                <p>
                    Di bawah kepemimpinan KH. Arifin Ahmad Fauzi, pesantren ini tumbuh menjadi lembaga yang memadukan nilai-nilai keislaman, akhlak, dan ilmu pengetahuan dalam suasana yang sederhana namun penuh makna. Pesantren ini menjadi tempat yang menanamkan ilmu dengan ketulusan dan membentuk karakter santri agar siap menghadapi kehidupan dengan iman, ilmu, dan akhlak yang kokoh.
                </p>
            </div>
        </div>

        <div id="visimisi" class="row mb-4 pt-4">
            <div class="col-12">
                <h2 class="section-title">Visi & Misi</h2>
            </div>
        </div>

        <div class="row g-4 text-start pt-2 justify-content-center align-items-stretch">
            <div class="col-lg-5 col-md-6">
                <div class="visi-misi-box">
                    <h4 class="fw-bold text-success mb-3">
                        <i class="bi bi-eye-fill me-2"></i> VISI
                    </h4>
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        "Menjadi lembaga pendidikan pemberi manfaat untuk umat beragama dan bangsa yang berkualitas di atas mardlotillah."
                    </p>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="visi-misi-box">
                    <h4 class="fw-bold text-success mb-3">
                        <i class="bi bi-list-check me-2"></i> MISI
                    </h4>
                    <p class="text-muted mb-2">Membina umat agar menjadi insan yang :</p>
                    <ol class="text-muted mb-0 ps-3" style="line-height: 1.6;">
                        <li class="mb-1">beriman, bertaqwa dan berakhlak mulia</li>
                        <li class="mb-1">menjunjung tinggi agama dan bangsa</li>
                        <li>memiliki amaliyah yang disertai ikhlas</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION STRUKTUR ORGANISASI -->
<section id="struktur" class="py-5 bg-light">
    <div class="container py-5">
        <h2 class="section-title">Struktur Organisasi</h2>
        
        <div class="row g-4 justify-content-center mt-2">
            <div class="col-md-4">
                <a href="{{ route('struktur.pimpinan') }}" class="clickable-card">
                    <div class="card card-custom h-100 text-center p-4 bg-white shadow-sm">
                        <div class="mb-3">
                            <i class="bi bi-person-badge text-success display-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Pimpinan Pesantren</h5>
                        <p class="text-success fw-semibold mb-2">KH. Arifin Ahmad Fauzi</p>
                        <p class="text-muted small mb-0">Pengasuh & Pimpinan Pondok Pesantren</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('struktur.dewan-kiai') }}" class="clickable-card">
                    <div class="card card-custom h-100 text-center p-4 bg-white shadow-sm">
                        <div class="mb-3">
                            <i class="bi bi-book-half text-success display-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Dewan Kiai</h5>
                        <p class="text-success fw-semibold mb-2">Majelis Pengasuh & Asatidz</p>
                        <p class="text-muted small mb-0">Dewan Pembina Keagamaan & Pesantren</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('struktur.pengurus') }}" class="clickable-card">
                    <div class="card card-custom h-100 text-center p-4 bg-white shadow-sm">
                        <div class="mb-3">
                            <i class="bi bi-people text-success display-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Pengurus Pesantren</h5>
                        <p class="text-success fw-semibold mb-2">Tim Asatidz & Pengurus</p>
                        <p class="text-muted small mb-0">Bidang Pendidikan & Administrasi Santri</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION KEGIATAN -->
<section id="kegiatan" class="py-5 bg-white">
    <div class="container py-5">
        <h2 class="section-title">Galeri Kegiatan</h2>
        
        <div class="row g-4 justify-content-center mt-2">
            <div class="col-md-4">
                <a href="{{ route('kegiatan.detail', 'harian') }}" class="clickable-card">
                    <div class="card card-custom h-100 text-center p-4 bg-light">
                        <i class="bi bi-clock-history text-success fs-1"></i>
                        <h5 class="fw-bold mt-3">Kegiatan Harian</h5>
                        <p class="text-muted small">Klik untuk melihat detail</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('kegiatan.detail', 'mingguan') }}" class="clickable-card">
                    <div class="card card-custom h-100 text-center p-4 bg-light">
                        <i class="bi bi-calendar-week text-success fs-1"></i>
                        <h5 class="fw-bold mt-3">Kegiatan Mingguan</h5>
                        <p class="text-muted small">Klik untuk melihat detail</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('kegiatan.detail', 'bulanan') }}" class="clickable-card">
                    <div class="card card-custom h-100 text-center p-4 bg-light">
                        <i class="bi bi-calendar-month text-success fs-1"></i>
                        <h5 class="fw-bold mt-3">Kegiatan Bulanan</h5>
                        <p class="text-muted small">Klik untuk melihat detail</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('kegiatan.detail', 'tahunan') }}" class="clickable-card">
                    <div class="card card-custom h-100 text-center p-4 bg-light">
                        <i class="bi bi-calendar2-check text-success fs-1"></i>
                        <h5 class="fw-bold mt-3">Kegiatan Tahunan</h5>
                        <p class="text-muted small">Klik untuk melihat detail</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<section id="informasi" class="py-5 bg-light">
    <div class="container py-5">
        <h2 class="section-title">Informasi & Persyaratan PSB</h2>

        <div class="row g-4 mt-2">
            @foreach($informasi as $item)
                <div class="col-md-4">
                    <div class="card card-custom h-100 p-4 text-center bg-white">
                        
                        {{-- Logika untuk menentukan ikon berdasarkan judul bagian --}}
                        @php
                            $icon = 'bi-info-circle'; // Default icon
                            if(stripos($item->judul_bagian, 'Persyaratan') !== false) {
                                $icon = 'bi-file-earmark-check';
                            } elseif(stripos($item->judul_bagian, 'Alur') !== false) {
                                $icon = 'bi-diagram-3';
                            } elseif(stripos($item->judul_bagian, 'Jadwal') !== false) {
                                $icon = 'bi-calendar-event';
                            } elseif(stripos($item->judul_bagian, 'Pengumuman') !== false) {
                                $icon = 'bi-megaphone';
                            } elseif(stripos($item->judul_bagian, 'Bantuan') !== false) {
                                $icon = 'bi-whatsapp';
                            }
                        @endphp

                        <i class="bi {{ $icon }} text-success fs-1"></i>
                        <h5 class="fw-bold mt-3">{{ $item->judul_bagian }}</h5>
                        
                        <p class="text-muted small">
                            {!! nl2br(e($item->isi_konten)) !!}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<section id="pembayaran" class="py-5 bg-white">
    <div class="container py-5">
        <h2 class="section-title">Administrasi Pendaftaran Santri Baru</h2>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- TABEL 1: BIAYA POKOK / UMUM --}}
                <div class="table-responsive table-biaya mb-5">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-success text-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" style="width: 65%;">Rincian Biaya Pokok</th>
                                <th scope="col" class="pe-4 py-3 text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalPokok = 0; @endphp
                            @foreach($administrasi->where('kategori', 'pokok') as $index => $item)
                                @php 
                                    // Hanya tambahkan ke total jika biaya berupa angka murni dan lebih besar dari 0
                                    if(is_numeric($item->biaya) && $item->biaya > 0) {
                                        $totalPokok += $item->biaya; 
                                    }
                                @endphp
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}. {{ $item->jenis_pembayaran }}</td>
                                    <td class="pe-4 text-end fw-semibold text-secondary">
                                        @if(is_numeric($item->biaya) && $item->biaya > 0)
                                            Rp. {{ number_format($item->biaya, 0, ',', '.') }}
                                        @else
                                            <span class="text-muted"><em>{{ $item->keterangan ?: 'Seikhlasnya' }}</em></span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            
                            <tr class="table-warning fw-bold text-dark">
                                <td class="ps-4 text-uppercase">Jumlah Biaya Pokok</td>
                                <td class="pe-4 text-end">Rp. {{ number_format($totalPokok, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- TABEL 2: FASILITAS PESANTREN --}}
                <div class="table-responsive table-biaya mb-5">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" style="width: 65%;">Fasilitas yang Disediakan Pesantren</th>
                                <th scope="col" class="pe-4 py-3 text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalFasilitas = 0; @endphp
                            @foreach($administrasi->where('kategori', 'fasilitas') as $index => $item)
                                @php 
                                    if(is_numeric($item->biaya) && $item->biaya > 0) {
                                        $totalFasilitas += $item->biaya; 
                                    }
                                @endphp
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}. {{ $item->jenis_pembayaran }}</td>
                                    <td class="pe-4 text-end fw-semibold text-secondary">
                                        @if(is_numeric($item->biaya) && $item->biaya > 0)
                                            Rp. {{ number_format($item->biaya, 0, ',', '.') }}
                                        @else
                                            <span class="text-muted"><em>{{ $item->keterangan ?: 'Seikhlasnya' }}</em></span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            <tr class="table-warning fw-bold text-dark">
                                <td class="ps-4 text-uppercase">Jumlah Biaya Fasilitas</td>
                                <td class="pe-4 text-end">Rp. {{ number_format($totalFasilitas, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- CATATAN PENTING --}}
                <div class="card card-custom bg-light p-4 shadow-sm border-0">
                    <h5 class="fw-bold text-danger mb-3">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>Catatan Penting :
                    </h5>
                    <span class="text-secondary">Biaya yang tercantum di atas sudah termasuk:</span>
                    <ol class="mb-2 ps-3 text-secondary" style="margin-bottom: 0.2rem;">
                        <li>Syahriah pondok pesantren</li>
                        <li>Biaya makan selama 1 bulan (2x sehari)</li>
                        <li>Listrik dan air</li>
                    </ol>
                    <div class="text-muted small" style="line-height: 1.8;">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <strong>Infaq bangunan:</strong> Diisi seikhlasnya oleh wali santri.
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <strong>Kitab-kitab:</strong> Disediakan langsung di pesantren sesuai dengan kelas pengajian masing-masing.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<footer style="background-color: #212529; color: #ffc107; padding: 20px; text-align: center;">
    <h3 style="margin-bottom: 10px;">YAYASAN PENDIDIKAN PONDOK PESANTREN ZAENUL HUDA ZEN</h3>
    <p style="margin: 5px 0;">TKA - TPA - DTA - Salafi</p>
    <p style="margin: 5px 0;">Akta Notaris: No. 45/EN/NOT/V/2012 (Ny. Emma Nurohima, S.H)</p>
    <p style="margin: 5px 0;">Sekretariat: Jl. Raya Timur Gg. Idi Rt. 001/005 Kudang, Cipakat, Singaparna, Tasikmalaya 46417</p>
    <hr style="border-top: 1px solid #444; margin: 15px 0;">
    <p style="font-size: 0.8em; color: #ccc;">&copy; 2026 Pesantren Zaenul Huda Zen</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
