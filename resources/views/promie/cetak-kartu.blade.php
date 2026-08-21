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
        #area-kartu { width: 850px; margin: 0 auto; background: #f4f6f9; padding: 20px; }

        .card-peserta {
            width: 800px;
            height: 460px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin: 0 auto;
            border: 1px solid #ddd;
            display: flex;
            flex-direction: column;
        }

        /* HEADER FIX */
        .card-header-ponpes {
            background: linear-gradient(135deg, #0b4b2c 0%, #167a47 100%);
            color: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            border-bottom: 5px solid #ffcc00;
        }

        .title-seleksi { color: #0b4b2c; font-weight: 800; font-size: 22px; }
        .badge-status { background: #145ca8; color: white; padding: 4px 20px; border-radius: 8px; font-weight: 700; font-size: 14px; display: inline-block; }
        .foto-santri { width: 140px; height: 185px; background: #c92121; border: 3px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.15); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; overflow: hidden; }
        
        .table-info td { padding: 4px 0; font-size: 14px; font-weight: 700; }
        .card-footer-ponpes { background: #0b4b2c; color: white; text-align: center; font-size: 12px; padding: 8px 10px; font-weight: 500; border-top: 4px solid #ffcc00; margin-top: auto; }
        
        @media print {
            body { background: white; }
            .card-peserta { box-shadow: none; }
            .no-print { display: none !important; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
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
        
        <!-- HEADER KARTU (SUDAH DIPERBAIKI) -->
        <div class="card-header-ponpes">
            <img src="{{ asset('uploads/images/logo.jpg') }}" alt="Logo" width="50" height="50" class="rounded-circle bg-white p-1 me-3 shadow-sm">
            <div>
                <h4 class="fw-bold mb-0" style="font-size: 18px; color: white;">PONDOK PESANTREN ZAENUL HUDA ZEN</h4>
                <span style="font-size: 12px; color: #e0e0e0;"><i class="bi bi-geo-alt-fill me-1"></i> Kudang, Singaparna, Kab. Tasikmalaya, Jawa Barat</span>
            </div>
        </div>

        <!-- BODY KARTU -->
        <div class="card-body px-4 py-3 d-flex align-items-start justify-content-between">
            <div class="me-3 mt-2">
                <div class="foto-santri">
                    @php
                        $pas_foto = $santri->foto ?? $santri->pas_foto ?? null;
                    @endphp
                    @if(!empty($pas_foto) && $pas_foto !== '-')
                        <img src="{{ asset('uploads/foto/' . $pas_foto) }}" crossOrigin="anonymous" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        <div class="text-center"><i class="bi bi-person-fill fs-2"></i><br><small>FOTO 3X4</small></div>
                    @endif
                </div>
            </div>

            <div class="flex-grow-1 px-2">
                <div class="mb-2">
                    <div class="title-seleksi text-uppercase">Kartu Peserta</div>
                    <div class="badge-status text-uppercase">Calon Santri Baru</div>
                </div>
                <table class="table-info text-dark">
                    <tr><td class="text-muted" style="width: 140px;">Nama Lengkap</td><td>:</td><td class="ps-2 fw-bold text-uppercase">{{ $santri->nama }}</td></tr>
                    <tr><td class="text-muted">Nomor Peserta</td><td>:</td><td class="ps-2 fw-bold">PSB-2026-{{ str_pad($santri->id, 4, '0', STR_PAD_LEFT) }}</td></tr>
                    <tr><td class="text-muted">Email</td><td>:</td><td class="ps-2 fw-bold">{{ $santri->email_santri }}</td></tr>
                    <tr><td class="text-muted">Tanggal Daftar</td><td>:</td><td class="ps-2 fw-bold">{{ \Carbon\Carbon::parse($santri->created_at)->translatedFormat('d F Y') }}</td></tr>
                    <tr><td class="text-muted">Status</td><td>:</td><td class="ps-2 fw-bold text-success text-uppercase">Terverifikasi</td></tr>
                </table>
            </div>

            <div class="text-center" style="width: 130px;">
                <div class="bg-white p-1 border rounded shadow-sm">
                    <img src="https://quickchart.io/qr?text=SANTRI-{{ $santri->id }}&size=120" style="width: 100px; height: 100px;">
                </div>
                <div class="fw-bold text-dark mt-2" style="font-size: 10px;">TAHUN AJARAN<br><span class="text-success fs-6">2026/2027</span></div>
            </div>
        </div>
        
        <div class="card-footer-ponpes">
            *Kartu ini wajib dibawa saat datang ke Pondok Pesantren Zaenul Huda Zen untuk proses daftar ulang.
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    function unduhKartu() {
        const element = document.getElementById('area-kartu');
        const btn = document.getElementById('btn-download');
        btn.disabled = true;
        html2canvas(element, { scale: 3, useCORS: true }).then(canvas => {
            const link = document.createElement('a');
            link.download = "Kartu_Peserta.png";
            link.href = canvas.toDataURL('image/png');
            link.click();
            btn.disabled = false;
        });
    }
</script>
</body>
</html>