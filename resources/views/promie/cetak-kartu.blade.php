<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <title>Kartu Peserta - {{ $santri->nama_lengkap }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        
        /* Container Area Kartu */
        #area-kartu {
            width: 850px;
            margin: 0 auto;
            background: #f4f6f9;
            padding: 20px;
        }

        /* Desain Utama Kartu Landscape */
        .card-peserta {
            width: 800px;
            height: 460px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin: 0 auto;
            border: 1px solid #ddd;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Header atas hijau-emas */
        .card-header-ponpes {
            background: linear-gradient(135deg, #0b4b2c 0%, #167a47 100%);
            color: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            border-bottom: 5px solid #ffcc00; /* Garis emas */
        }
        .logo-placeholder {
            background: #ffcc00;
            color: #0b4b2c;
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
            margin-right: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        /* Badges judul seleksi */
        .title-seleksi {
            color: #0b4b2c;
            font-weight: 800;
            font-size: 22px;
            letter-spacing: 0.5px;
        }
        .badge-status {
            background: #145ca8;
            color: white;
            padding: 4px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            display: inline-block;
            letter-spacing: 1px;
        }

        /* Foto 3x4 style */
        .foto-santri {
            width: 140px;
            height: 185px;
            background: #c92121; /* Background merah pas foto */
            border: 3px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
        }

        /* Detail Data Table-like layout */
        .label-title {
            font-size: 11px;
            font-weight: 700;
            color: #555;
            text-uppercase: true;
            margin-bottom: -2px;
        }
        .label-value {
            font-size: 18px;
            font-weight: 800;
            color: #111;
        }
        .label-sub-value {
            font-size: 18px;
            font-weight: 800;
            color: #167a47; /* Warna hijau nomor peserta */
        }

        .table-info td {
            padding: 4px 0;
            font-size: 14px;
            font-weight: 700;
            vertical-align: top;
        }

        /* Footer bawah hijau */
        .card-footer-ponpes {
            background: #0b4b2c;
            color: white;
            text-align: center;
            font-size: 12px;
            padding: 8px 10px;
            font-weight: 500;
            border-top: 4px solid #ffcc00;
        }
        
        @media print {
            body { background: white; }
            .card-peserta { box-shadow: none; page-break-inside: avoid; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="text-center mt-4 no-print">
    <button type="button" id="btn-download" onclick="unduhKartu()" class="btn btn-success rounded-pill px-4 shadow-sm">
        <i class="bi bi-download me-2"></i> Unduh Kartu (PNG)
    </button>
    
    <a href="{{ route('santri.dashboard') }}" class="btn btn-secondary rounded-pill px-4 shadow-sm ms-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div id="area-kartu">
    <div class="card-peserta">
        
        <!-- HEADER KARTU -->
        <div class="card-header-ponpes">
            <div class="logo-placeholder">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div>
                <h4 class="fw-bold text-uppercase mb-0" style="font-size: 19px; letter-spacing: 0.5px;">Pondok Pesantren Zaenul Huda Zen</h4>
                <span class="small opacity-90" style="font-size: 13px;"><i class="bi bi-geo-alt-fill me-1"></i> Kudang, Singaparna, Kab.Tasikmalaya, Jawa Barat </span>
            </div>
        </div>

        <!-- BODY KARTU -->
        <div class="card-body px-4 py-3 d-flex align-items-start justify-content-between">
            
            <!-- Sisi Kiri: Foto Pas Santri -->
<div class="me-3 mt-2">
    <div class="foto-santri">
        @php
            // Ambil fallback nama file pas foto persis seperti di menu verifikasi
            $pas_foto = $santri->foto ?? $santri->pas_foto ?? null;
            $foto_ada = !empty($pas_foto) && $pas_foto !== '-';
        @endphp

        @if($foto_ada)
            {{-- Menggunakan asset() yang mengarah ke folder penampung pas foto Anda --}}
            {{-- html2canvas butuh atribut crossOrigin="anonymous" agar gambarnya tidak blank saat diunduh --}}
            <img src="{{ asset('uploads/foto/' . $pas_foto) }}" crossOrigin="anonymous" style="width:100%; height:100%; object-fit:cover;" alt="Pas Foto">
        @else
            {{-- Tampilan cadangan jika santri beneran belum upload foto --}}
            <div class="text-center opacity-75">
                <i class="bi bi-person-fill d-block fs-2 mb-1"></i>
                <span style="font-size: 10px;" class="fw-bold text-uppercase">FOTO 3X4</span>
            </div>
        @endif
    </div>
</div>

<!-- Sisi Tengah: Data Utama Santri -->
<div class="flex-grow-1 px-2">
    <div class="mb-3">
        <div class="title-seleksi text-uppercase mb-1" style="font-size: 24px;">Kartu Peserta</div>
        <div class="badge-status text-uppercase">Calon Santri Baru</div>
    </div>

    <!-- Ukuran font dikunci sama rata 14px untuk semua kolom -->
    <table class="table-info text-dark" style="font-size: 14px; font-weight: 700; border-collapse: collapse;">
        <!-- NAMA LENGKAP -->
        <tr>
            <td style="width: 150px; padding: 3px 0;" class="text-uppercase text-muted">Nama Lengkap</td>
            <td style="width: 20px; padding: 3px 0;">:</td>
            <td style="padding: 3px 0;" class="text-dark text-uppercase fw-bold">{{ $santri->nama }}</td>
        </tr>
        
        <!-- NOMOR PESERTA -->
        <tr>
            <td style="padding: 3px 0;" class="text-uppercase text-muted">Nomor Peserta</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 0;" class="text-dark text-uppercase fw-bold">PSB-2026-{{ str_pad($santri->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        
        <!-- EMAIL -->
        <tr>
            <td style="padding: 3px 0;" class="text-uppercase text-muted">Email</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 0;" class="text-dark fw-bold">{{ $santri->email_santri }}</td>
        </tr>
        
        <!-- TANGGAL DAFTAR -->
        <tr>
            <td style="padding: 3px 0;" class="text-uppercase text-muted">Tanggal Daftar</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 0;" class="text-dark fw-bold">{{ \Carbon\Carbon::parse($santri->created_at ?? now())->translatedFormat('d F Y') }}</td>
        </tr>
        
        <!-- STATUS REGISTRASI -->
        <tr>
            <td style="padding: 3px 0;" class="text-uppercase text-muted">Status Registrasi</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 0;" class="text-success fw-bold text-uppercase">Terverifikasi</td>
        </tr>
    </table>
</div>
            <!-- Sisi Kanan: QR Code & Tahun Ajaran -->
            <div class="text-center d-flex flex-column align-items-center justify-content-center ms-2 mt-2" style="width: 160px;">
                <div class="bg-white p-2 border rounded-3 shadow-sm mb-1">
                    <img src="https://quickchart.io/qr?text=SANTRI-{{ $santri->id }}-{{ urlencode($santri->nama) }}&size=120" class="img-fluid" alt="QR Code" style="width: 120px; height: 120px;">
                </div>
                <div class="fw-bold text-dark mt-1" style="font-size: 11px; line-height: 1.2;">
                    TAHUN AJARAN<br>
                    <span class="text-success fs-6">2026/2027</span>
                </div>
            </div>

        </div>
        
        <!-- FOOTER KARTU -->
        <div class="card-footer-ponpes">
            *Kartu ini wajib dibawa saat pelaksanaan seleksi fisik & tes lisan.
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
    function unduhKartu() {
        const element = document.getElementById('area-kartu');
        const btnDownload = document.getElementById('btn-download');
        
        btnDownload.disabled = true;
        btnDownload.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengunduh...';

        html2canvas(element, {
            scale: 3, // HD Resolution
            useCORS: true, 
            backgroundColor: "#f4f6f9"
        }).then(canvas => {
            const namaFile = "Kartu_PSB_{{ Str::slug($santri->nama) }}.png";
            
            const link = document.createElement('a');
            link.download = namaFile;
            link.href = canvas.toDataURL('image/png');
            link.click();
            
            btnDownload.disabled = false;
            btnDownload.innerHTML = '<i class="bi bi-download me-2"></i> Unduh Kartu (PNG)';
        }).catch(error => {
            console.error('Ada kendala saat mengunduh gambar:', error);
            btnDownload.disabled = false;
            btnDownload.innerHTML = '<i class="bi bi-download me-2"></i> Unduh Kartu (PNG)';
        });
    }
</script>

</body>
</html>