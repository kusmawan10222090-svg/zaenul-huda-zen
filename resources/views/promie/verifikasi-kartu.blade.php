<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <title>Sistem Verifikasi Kartu Peserta</title>
    <!-- Bootstrap 5, Google Fonts & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
        }
        .scanner-camera-box {
            max-width: 100%;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            border: 3px dashed #6c757d;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            background-color: #f8f9fa;
            transition: all 0.3s ease;
        }
        .scanner-camera-box.active {
            border: 3px solid #0d6efd;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.15);
        }
        .profile-card {
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
        }
        #reader video {
            width: 100% !important;
            height: auto !important;
            border-radius: 8px;
        }
        #reader button {
            background-color: #0d6efd;
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            margin: 10px 0;
            font-weight: 600;
            font-size: 0.9rem;
        }
        #reader button:hover {
            background-color: #0b5ed7;
        }
        #reader select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            margin: 5px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">

<div class="container py-5">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-camera text-primary me-2"></i>Kamera Verifikasi Kartu</h4>
            <p class="text-muted small mb-0">Pesantren Digital - Scan Barcode/QR Code via Kamera</p>
        </div>
        <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-home me-1"></i> Dashboard
        </a>
    </div>

    <!-- Notifikasi Alert Sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Notifikasi Alert Gagal -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="fa-solid fa-circle-xmark me-2"></i> {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Grid Utama -->
    <div class="row g-4">
        
        <!-- KOLOM KIRI: Pemindai Kamera -->
        <div class="{{ isset($peserta) && $peserta ? 'col-lg-5' : 'col-12' }}">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fa-solid fa-qrcode me-2"></i>Pemindai Kamera</span>
                    <span class="badge bg-secondary" id="cameraStatus">Kamera Nonaktif</span>
                </div>
                <div class="card-body text-center p-4 d-flex flex-column justify-content-between">
                    
                    <div id="reader" class="scanner-camera-box mb-4 p-5 text-center">
                        <div id="scannerPlaceholder">
                            <i class="fa-solid fa-video-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted small mb-3">Kamera dinonaktifkan demi menghemat baterai & privasi.</p>
                            <button type="button" class="btn btn-primary shadow-sm" id="btnStartScanner">
                                <i class="fa-solid fa-camera me-2"></i>Aktifkan Kamera Pemindai
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('admin.verifikasi.kartu') }}" method="GET" id="scanForm" class="w-100">
                        <label class="form-label small fw-bold text-muted">Atau masukkan Nomor Pendaftaran secara manual:</label>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control text-center fw-bold text-secondary" 
                                   id="scannerInput" 
                                   name="search" 
                                   placeholder="Contoh: PSB-2026-0001" 
                                   value="{{ $search ?? '' }}"
                                   autocomplete="off">
                            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Detail Profile Hasil Verifikasi -->
        @if(isset($peserta) && $peserta)
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm profile-card border-start border-4 border-primary">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="fw-bold mb-0 text-center text-uppercase tracking-wide">
                        <i class="fa-solid fa-id-card me-2"></i>VERIFIKASI KARTU PESERTA
                    </h5>
                </div>
                <div class="card-body p-4">
    <div class="row align-items-start justify-content-center">
        
        <!-- FOTO SANTRI -->
        <div class="col-md-4 text-center mb-4 mb-md-0 border-end border-2">
            @php
                $pas_foto = $peserta->foto ?? $peserta->pas_foto ?? ($peserta->santri->foto ?? ($peserta->santri->pas_foto ?? null));
                $foto_ada = !empty($pas_foto) && $pas_foto !== '-';

                if ($foto_ada) {
                    if (str_starts_with($pas_foto, 'public/')) {
                        $fotoUrl = asset('storage/' . substr($pas_foto, 7));
                    } elseif (str_starts_with($pas_foto, 'storage/')) {
                        $fotoUrl = asset($pas_foto);
                    } elseif (filter_var($pas_foto, FILTER_VALIDATE_URL)) {
                        $fotoUrl = $pas_foto;
                    } else {
                        $fotoUrl = asset('uploads/foto/' . $pas_foto);
                    }
                } else {
                    $fotoUrl = 'https://via.placeholder.com/120x160?text=Tanpa+Foto';
                }
            @endphp
            
            <img src="{{ $fotoUrl }}" 
                 class="img-fluid rounded-3 shadow-sm border border-2 border-primary mb-3" 
                 style="width: 120px; height: 160px; object-fit: cover;" 
                 alt="Foto Peserta"
                 onerror="this.onerror=null;this.src='https://via.placeholder.com/120x160?text=Foto+Error';">
        </div>

                        <!-- TABEL DETAIL BIODATA -->
                        <div class="col-md-8 ps-md-3">
                            <table class="table table-borderless align-top m-0 fs-6" style="width: 100%; line-height: 1.3;">
                                <tbody>
                                    <tr>
                                        <td style="padding: 4px 0; width: 130px;" class="text-muted small fw-semibold">Nama</td>
                                        <td style="padding: 4px 8px;" class="text-muted">:</td>
                                        <td style="padding: 4px 0;" class="text-secondary fw-semibold">{{ $peserta->nama ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; width: 130px;" class="text-muted small fw-semibold">Nomor Peserta</td>
                                        <td style="padding: 4px 8px;" class="text-muted">:</td>
                                        <td style="padding: 4px 0;" class="text-secondary fw-semibold">{{ $peserta->no_peserta ?? 'PSB-' . date('Y') . '-' . str_pad($peserta->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; width: 130px;" class="text-muted small fw-semibold">NIK</td>
                                        <td style="padding: 4px 8px;" class="text-muted">:</td>
                                        <td style="padding: 4px 0;" class="text-secondary fw-semibold">{{ $peserta->nomor_nik ?? $peserta->santri->nomor_nik ?? $santri->nomor_nik ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; width: 130px;" class="text-muted small fw-semibold">Jenis Kelamin</td>
                                        <td style="padding: 4px 8px;" class="text-muted">:</td>
                                        <td style="padding: 4px 0;" class="text-secondary">{{ $peserta->jenis_kelamin ?? $peserta->santri->jenis_kelamin ?? $santri->jenis_kelamin ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; width: 130px;" class="text-muted small fw-semibold">Alamat</td>
                                        <td style="padding: 4px 8px;" class="text-muted">:</td>
                                        <td style="padding: 4px 0;" class="text-secondary">
                                            @php $dataAlamat = $peserta->santri ?? $santri ?? $peserta; @endphp
                                            @if(!empty($dataAlamat->alamat_kampung) || !empty($dataAlamat->alamat))
                                                <span> {{ $dataAlamat->alamat_kampung ?? $dataAlamat->alamat }}{{ isset($dataAlamat->rt_rw) ? ', RT/RW: ' . $dataAlamat->rt_rw : '' }}{{ isset($dataAlamat->desa_kelurahan) ? ', Desa ' . $dataAlamat->desa_kelurahan : '' }}{{ isset($dataAlamat->kecamatan) ? ', Kec. ' . $dataAlamat->kecamatan : '' }}{{ isset($dataAlamat->kabupaten_kota) ? ', Kab/Kota: ' . $dataAlamat->kabupaten_kota : '' }}{{ isset($dataAlamat->provinsi) ? ', Prov. ' . $dataAlamat->provinsi : '' }}</span>
                                            @else
                                                <span>-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; width: 130px;" class="text-muted small fw-semibold">Status Daftar</td>
                                        <td style="padding: 4px 8px;" class="text-muted">:</td>
                                        <td style="padding: 4px 0;" class="text-secondary fw-semibold">
                                            @php
                                                $statusDaftar = strtolower($peserta->status ?? '');
                                                $labelStatusDaftar = [
                                                    'disetujui' => 'Disetujui',
                                                    'pending' => 'Belum Disetujui',
                                                    'menunggu' => 'Belum Disetujui',
                                                    'proses' => 'Belum Disetujui',
                                                    'ditolak' => 'Ditolak',
                                                ][$statusDaftar] ?? ($peserta->status ? ucfirst($peserta->status) : 'Terdaftar');
                                            @endphp
                                            {{ $labelStatusDaftar }}
                                        </td>
                                    </tr>
                                    @php $statusKartu = $peserta->status_kartu ?? 'belum'; @endphp
                                    <tr>
                                        <td style="padding: 5px 0; width: 130px;" class="text-muted small fw-semibold align-middle">Status Verifikasi</td>
                                        <td style="padding: 5px 8px;" class="text-muted align-middle">:</td>
                                        <td style="padding: 5px 0;" class="align-middle">
                                            @if($statusKartu == 'sudah')
                                                <span class="badge bg-success px-2 py-1 text-white fw-bold" style="font-size: 0.8rem;"><i class="fa-solid fa-circle-check me-1"></i> Sudah Diverifikasi</span>
                                            @else
                                                <span class="badge bg-warning text-dark px-2 py-1 fw-bold" style="font-size: 0.8rem;"><i class="fa-solid fa-clock me-1"></i> Belum Diverifikasi</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; width: 130px;" class="text-muted small fw-semibold">Tanggal Daftar</td>
                                        <td style="padding: 4px 8px;" class="text-muted">:</td>
                                        <td style="padding: 4px 0;" class="text-secondary">
                                            {{ isset($peserta->created_at) ? $peserta->created_at->locale('id')->translatedFormat('d F Y') : '-' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- INFORMASI SINKRONISASI JAM PRESISI SANTRIS -->
                            <div class="mt-3 pt-3 border-top">
                                @if($statusKartu === 'sudah')
                                    @php
                                        // PULL SINKRONISASI PRESISI WAKTU SCAN
                                        $tglScanFix = $peserta->tgl_scan 
                                            ?? ($peserta->updated_at ? $peserta->updated_at->format('Y-m-d') : date('Y-m-d'));
                                            
                                        $jamScanFix = $peserta->jam_scan 
                                            ?? ($peserta->updated_at ? $peserta->updated_at->format('H:i:s') : date('H:i:s'));
                                    @endphp
                                    <div class="p-2 bg-light border rounded text-center mb-2">
                                        <small class="text-muted d-block">Waktu Scan Verifikasi:</small>
                                        <span class="fw-bold text-success">
                                            <i class="fa-solid fa-clock me-1"></i> 
                                            {{ \Carbon\Carbon::parse($tglScanFix)->format('d-m-Y') }} - {{ substr($jamScanFix, 0, 5) }} WIB
                                        </span>
                                    </div>

                                    <form action="{{ route('admin.verifikasi.kartu.proses', $peserta->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan verifikasi kartu ini?')">
                                        @csrf
                                        <input type="hidden" name="status" value="belum">
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                            <i class="fa-solid fa-rotate-left me-1"></i> Batalkan Status Verifikasi
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.verifikasi.kartu.proses', $peserta->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="sudah">
                                        <button type="submit" class="btn btn-success btn-sm w-100 shadow-sm">
                                            <i class="fa-solid fa-circle-check me-1"></i> Verifikasi Manual Kartu Ini
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
        @endif
        
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- HTML5-QRCode Library -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const scannerInput = document.getElementById('scannerInput');
        const cameraStatus = document.getElementById('cameraStatus');
        const btnStartScanner = document.getElementById('btnStartScanner');
        const readerContainer = document.getElementById('reader');
        let html5QrcodeScanner = null;

        function onScanSuccess(decodedText, decodedResult) {
            cameraStatus.innerText = "Berhasil Membaca Kartu!";
            cameraStatus.className = "badge bg-info text-white";
            
            try {
                let audio = new Audio('https://www.soundjay.com/buttons/beep-07a.mp3');
                audio.play();
            } catch(e) {
                console.log('Audio error:', e);
            }

            scannerInput.value = decodedText;
            
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear().then(() => {
                    document.getElementById('scanForm').submit();
                }).catch(error => {
                    console.error("Gagal menonaktifkan kamera: ", error);
                    document.getElementById('scanForm').submit();
                });
            } else {
                document.getElementById('scanForm').submit();
            }
        }

        function onScanFailure(error) {
            // Frame callback kamera
        }

        btnStartScanner.addEventListener('click', function() {
            readerContainer.innerHTML = "";
            readerContainer.classList.add('active');
            readerContainer.style.padding = "0px"; 

            cameraStatus.innerText = "Membuka Kamera...";
            cameraStatus.className = "badge bg-warning text-dark";

            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", 
                { 
                    fps: 10,       
                    qrbox: { width: 220, height: 220 },
                    rememberLastUsedCamera: true 
                }, 
                false
            );
            
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
            
            setTimeout(() => {
                cameraStatus.innerText = "Kamera Aktif";
                cameraStatus.className = "badge bg-success";
            }, 1000);
        });
    });
</script>
</body>
</html>
