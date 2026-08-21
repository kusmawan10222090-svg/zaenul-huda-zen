<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Info Pembayaran - Ponpes Zaenul Huda Zen</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
        }

        .sidebar-pay {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 8px;
        }

        .sidebar-pay .nav-link {
            color: #495057;
            text-align: left !important;
            display: flex;
            align-items: center;
            padding: 5px 8px;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 6px;
            margin-bottom: 2px;
            transition: all 0.2s ease;
        }

        .sidebar-pay .nav-link i {
            font-size: 1rem;
        }

        .sidebar-pay .nav-link:hover {
            background-color: #f8f9fa;
            color: #198754;
        }

        .sidebar-pay .nav-link.active {
            background-color: #198754 !important;
            color: #ffffff !important;
        }

        .card-custom {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .table td, .table th {
            padding: 0.2rem 0.35rem !important;
            vertical-align: middle;
        }

        .table-bordered,
        .table-bordered th, 
        .table-bordered td {
            border: 2px solid #343a40 !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="m-0 p-0"> 

<div class="container py-1" style="max-width: 950px;">
    
    <!-- Tombol Kembali -->
    <div class="mb-1">
        <a href="{{ route('santri.dashboard') }}" class="btn btn-white bg-white text-success fw-bold rounded-2 px-2 py-1 border shadow-sm btn-sm" style="font-size: 0.8rem;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-1">
        
       <!-- Sidebar Menu -->
        <div class="col-12 col-md-4 col-lg-3">
            <div class="sidebar-pay shadow-sm border-0">
                <div class="px-2 py-1 mb-1 border-bottom border-light">
                    <h6 class="fw-bold text-success mb-0 d-flex align-items-center" style="font-size: 0.95rem;">
                        <i class="bi bi-wallet2 me-2"></i> Menu Pembayaran
                    </h6>
                </div>
                
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active" id="v-pills-rincian-tab" data-bs-toggle="pill" data-bs-target="#v-pills-rincian" type="button" role="tab">
                        <i class="bi bi-list-columns-reverse me-2"></i> Rincian Tagihan
                    </button>
                    <button class="nav-link" id="v-pills-upload-tab" data-bs-toggle="pill" data-bs-target="#v-pills-upload" type="button" role="tab">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Metode Pembayaran & Upload Bukti
                    </button>
                </div>
            </div>
        </div>

        @php
            // Fallback data utama santri
            $dataSantri = $santri ?? $pembayaran ?? null;
            
            // Variabel nominal infaq dari database santri
            $infakBangunan = $dataSantri->nominal_infaq ?? 0;

            // Daftar komponen Biaya Pokok
            $biayaPokok = [
                'pendaftaran' => [
                    'label' => '1. Pendaftaran',
                    'biaya' => $setting->biaya_pendaftaran ?? 200000,
                ],
                'syahriah' => [
                    'label' => '2. Syahriah',
                    'biaya' => $setting->biaya_syahriah ?? 450000,
                ],
                'meja' => [
                    'label' => '3. Meja belajar',
                    'biaya' => $setting->biaya_meja ?? 50000,
                ],
                'kitab' => [
                    'label' => '4. Kitab umum',
                    'biaya' => $setting->biaya_kitab ?? 50000,
                ],
                'jas' => [
                    'label' => '5. Jas almamater',
                    'biaya' => $setting->biaya_jas ?? 185000,
                ],
            ];

            // Daftar komponen Biaya Fasilitas
            $biayaFasilitas = [
                'lemari' => [
                    'label' => '1. Lemari pakaian',
                    'sub' => '(Bisa bawa sendiri / Beli di pesantren)',
                    'biaya' => $setting->biaya_lemari ?? 500000,
                ],
                'kasur' => [
                    'label' => '2. Kasur',
                    'sub' => '(Bisa bawa sendiri / Beli di pesantren)',
                    'biaya' => $setting->biaya_kasur ?? 200000,
                ],
            ];

            // 1. Total Keseluruhan untuk ditampilkan di baris "Jumlah Biaya Pokok"
            $totalSemuaPokok = 0;
            foreach($biayaPokok as $field => $item) {
                $totalSemuaPokok += ($dataSantri->{"nominal_{$field}"} ?? $item['biaya']);
            }

            // 2. Total Pokok KHUSUS untuk Sisa Tagihan
            $totalPokokBelumLunas = 0;
            foreach($biayaPokok as $field => $item) {
                $statusPokok = $dataSantri->{"status_{$field}"} ?? 'Belum Bayar';
                $nominalAktifPokok = $dataSantri->{"nominal_{$field}"} ?? $item['biaya'];
                
                if ($statusPokok == 'Belum Bayar' || $statusPokok == 'Belum Lunas') {
                    $totalPokokBelumLunas += $nominalAktifPokok;
                }
            }

            // Kalkulasi Total Fasilitas
            $totalFasilitasDinamis = 0;
            foreach($biayaFasilitas as $field => $item) {
                $statusFasilitas = $dataSantri->{"status_{$field}"} ?? 'Belum Bayar';
                $nominalAktifFasilitas = $dataSantri->{"nominal_{$field}"} ?? $item['biaya'];
                
                if ($statusFasilitas == 'Belum Bayar' || $statusFasilitas == 'Belum Lunas') {
                    $totalFasilitasDinamis += $nominalAktifFasilitas;
                }
            }

            // Total Tagihan Murni & Sisa Tagihan
            $totalTagihanMurni = $totalPokokBelumLunas + $totalFasilitasDinamis;
            $sisaTagihan = $totalTagihanMurni;

            // Pembayaran & Infaq
            $jumlahSudahDibayarDasar = $dataSantri->jumlah_sudah_dibayar ?? ($pembayaran->jumlah ?? 0);
            $jumlahSudahDibayar = $jumlahSudahDibayarDasar + $infakBangunan;
        @endphp

        <!-- Content Area -->
        <div class="col-12 col-md-8 col-lg-9">
            <div class="card border border-dark border-2 shadow-sm p-2 bg-white rounded-2">
                <div class="tab-content" id="v-pills-tabContent">

                    <!-- Tab 1: Rincian Tagihan -->
                    <div class="tab-pane fade show active" id="v-pills-rincian" role="tabpanel">
                        <h6 class="fw-bold text-dark border-bottom pb-1 mb-1" style="font-size: 0.85rem;">Rincian Administrasi Pembayaran Pendaftaran Santri Baru</h6>
                        
                        <div class="d-flex flex-column gap-1">

                            <!-- Tabel 1: Biaya Pokok -->
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 0.72rem; width: 100%;">
                                    <thead class="table-success text-dark">
                                        <tr>
                                            <th scope="col" class="ps-2 py-0" style="width: 40%;">Rincian Biaya Pokok</th>
                                            <th scope="col" class="py-0 text-center" style="width: 20%;">Status</th>
                                            <th scope="col" class="py-0 text-center" style="width: 40%;">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($biayaPokok as $field => $item)
                                            @php 
                                                $status = $dataSantri->{"status_{$field}"} ?? 'Belum Bayar'; 
                                                $nominalAktif = $dataSantri->{"nominal_{$field}"} ?? $item['biaya'];
                                            @endphp
                                            <tr>
                                                <td class="ps-2 py-0 fw-medium">{{ $item['label'] }}</td>
                                                <td class="text-center py-0">
                                                    @if($status == 'Lunas')
                                                        <span class="badge bg-success" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-check-circle me-1"></i> Selesai</span>
                                                    @elseif($status == 'Belum Lunas')
                                                        <span class="badge bg-info text-dark" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-dash-circle me-1"></i> Belum Lunas</span>
                                                    @elseif($status == 'Menunggu')
                                                        <span class="badge bg-warning text-dark" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-clock-history me-1"></i> Menunggu</span>
                                                    @else
                                                        <span class="badge bg-dark text-white" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-folder2-open me-1"></i> Belum Bayar</span>
                                                    @endif
                                                </td>
                                                <td class="text-center py-0 fw-semibold text-secondary">Rp. {{ number_format($nominalAktif, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach

                                        <!-- Infaq Bangunan -->
                                        <tr>
                                            <td class="ps-2 py-0 fw-medium">6. Infaq bangunan</td>
                                            <td class="text-center py-0">
                                                <span class="badge bg-secondary" style="font-size: 0.6rem; padding: 1px 4px;">Opsional</span>
                                            </td>
                                            <td class="text-center py-0">
                                                <form id="formInfaq" action="{{ route('santri.infaq.simpan') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="santri_id" value="{{ $dataSantri->id ?? '' }}">
                                                    
                                                    <div class="input-group input-group-sm my-0 mx-auto" style="max-width: 200px;">
                                                        <span class="input-group-text py-0 px-1" style="font-size: 0.7rem;">Rp</span>
                                                        <input type="text" 
                                                               name="nominal_infaq" 
                                                               id="nominalInfaqInput"
                                                               class="form-control text-end nominal-input py-0 px-1" 
                                                               value="{{ $infakBangunan > 0 ? number_format($infakBangunan, 0, ',', '.') : '' }}" 
                                                               data-raw="{{ $infakBangunan }}" 
                                                               placeholder="0"
                                                               style="font-size: 0.7rem; height: 22px;" 
                                                               required>
                                                        <button class="btn btn-primary btn-sm py-0 px-2 d-flex align-items-center" 
                                                                type="submit" 
                                                                id="btnKirimInfaq"
                                                                style="font-size: 0.65rem; height: 22px;">
                                                            <i class="bi bi-send-fill me-1"></i> Kirim
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>

                                        <tr class="table-warning fw-bold text-dark">
                                            <td colspan="2" class="ps-2 py-0 text-uppercase">Jumlah Biaya Pokok</td>
                                            <td class="text-center py-0">Rp. {{ number_format($totalSemuaPokok, 0, ',', '.') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Tabel 2: Fasilitas Pesantren -->
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 0.72rem; width: 100%;">
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col" class="ps-2 py-0" style="width: 40%;">Fasilitas Disediakan Pesantren</th>
                                            <th scope="col" class="py-0 text-center" style="width: 20%;">Status</th>
                                            <th scope="col" class="py-0 text-center" style="width: 40%;">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($biayaFasilitas as $field => $item)
                                            @php 
                                                $status = $dataSantri->{"status_{$field}"} ?? 'Belum Bayar'; 
                                                $nominalDatabase = $dataSantri->{"nominal_{$field}"} ?? $item['biaya'];
                                                $nominalAktifFasilitas = ($status == 'Bawa Sendiri' || $status == 'Belum Bayar') ? 0 : $nominalDatabase;
                                            @endphp
                                            <tr>
                                                <td class="ps-2 py-0 fw-medium">
                                                    {{ $item['label'] }}
                                                    <span class="text-muted fw-normal" style="font-size: 0.62rem;">{{ $item['sub'] }}</span>
                                                </td>
                                                <td class="text-center py-0">
                                                    @if($status == 'Lunas')
                                                        <span class="badge bg-success" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-check-circle me-1"></i> Selesai</span>
                                                    @elseif($status == 'Belum Lunas')
                                                        <span class="badge bg-info text-dark" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-dash-circle me-1"></i> Belum Lunas</span>
                                                    @elseif($status == 'Menunggu')
                                                        <span class="badge bg-warning text-dark" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-clock-history me-1"></i> Menunggu</span>
                                                    @elseif($status == 'Bawa Sendiri')
                                                        <span class="badge bg-secondary text-white" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-box-seam me-1"></i> Bawa Sendiri</span>
                                                    @else
                                                        <span class="badge bg-dark text-white" style="font-size: 0.6rem; padding: 1px 4px;"><i class="bi bi-folder2-open me-1"></i> Belum Bayar</span>
                                                    @endif
                                                </td>
                                                <td class="text-center py-0 fw-semibold text-secondary">Rp. {{ number_format($nominalAktifFasilitas, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                        <tr class="table-warning fw-bold text-dark">
                                            <td colspan="2" class="ps-2 py-0 text-uppercase">Jumlah Biaya Fasilitas</td>
                                            <td class="text-center py-0">Rp. {{ number_format($totalFasilitasDinamis, 0, ',', '.') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Ringkasan Total Tagihan Keseluruhan -->
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 0.72rem; width: 100%;">
                                    <tbody>
                                        <tr class="table-light fw-bold">
                                            <td class="text-primary py-0 ps-2">Jumlah yang Sudah Dibayar (Termasuk Infaq)</td>
                                            <td class="text-center text-primary py-0">Rp. {{ number_format($jumlahSudahDibayar, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr class="table-danger fw-bold">
                                            <td class="text-danger py-0 ps-2">Sisa Tagihan</td>
                                            <td class="text-center text-danger py-0">Rp. {{ number_format($sisaTagihan, 0, ',', '.') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Catatan Penting -->
                            <div class="card card-custom bg-light p-2 border-0 mt-2">
                                <h6 class="fw-bold text-danger mb-1" style="font-size: 0.8rem;">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i>Catatan Penting :
                                </h6>
                                <div class="text-muted" style="font-size: 0.75rem; line-height: 1.3;">
                                    @if(!empty($setting->catatan_rincian))
                                        <span class="text-secondary">{!! $setting->catatan_rincian !!}</span>
                                    @else
                                        <span class="text-secondary">Biaya yang tercantum di atas sudah termasuk:</span>
                                        <ol class="mb-2 ps-3 text-secondary" style="margin-bottom: 0.2rem;">
                                            <li>Syahriah pondok pesantren</li>
                                            <li>Biaya makan selama 1 bulan (2x sehari)</li>
                                            <li>Listrik dan air</li>
                                        </ol>
                                        <div class="mb-1 text-dark">
                                            <i class="bi bi-check-circle-fill text-success me-1"></i> <strong>Infaq bangunan:</strong> Diisi seikhlasnya oleh wali santri.
                                        </div>
                                        <div class="mb-0 text-dark">
                                            <i class="bi bi-check-circle-fill text-success me-1"></i> <strong>Kitab-kitab:</strong> Disediakan langsung di pesantren sesuai dengan kelas pengajian masing-masing.
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Tab 2: Upload Bukti Transfer -->
                    <div class="tab-pane fade" id="v-pills-upload" role="tabpanel">
                        <h6 class="fw-bold text-dark border-bottom pb-1 mb-2" style="font-size: 0.85rem;">Metode & Upload Pembayaran</h6>
                        
                        <form action="{{ route('santri.pembayaran.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Dropdown Pilih Metode Pembayaran -->
                            <div class="mb-3">
                                <label for="metode_pembayaran" class="form-label font-weight-bold mb-1" style="font-size: 0.85rem;">Pilih Metode Pembayaran</label>
                                <select name="metode_pembayaran" id="metode_pembayaran" class="form-select form-select-sm" required onchange="toggleBukti(this.value)">
                                    <option value="Transfer Bank" selected>Transfer Bank</option>
                                    <option value="Bayar Tunai">Tunai (Bayar Langsung ke Panitia PSB)</option>
                                </select>
                            </div>

                            <!-- Info Tunai -->
                            <div id="info-tunai" class="p-2 bg-warning bg-opacity-10 rounded-2 mb-2 border-start border-3 border-warning" style="font-size: 0.85rem; display: none;">
                                <span class="d-block fw-bold text-dark mb-1">
                                    <i class="bi bi-cash-coin me-1"></i> Pembayaran Tunai:
                                </span>
                                <p class="mb-0 text-muted">Silakan lakukan pembayaran langsung ke Panitia PSB. Unggah foto kuitansi/nota yang diberikan oleh panitia sebagai bukti sah.</p>
                            </div>

                            <div class="mb-3">
                                <label for="bukti_transfer" class="form-label" id="label-file">Upload Bukti Transfer</label>
                                <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control" accept="image/*" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm">Kirim Bukti</button>
                        </form>

                        <!-- Catatan Panitia Dinamis -->
                        <div class="alert alert-info border-0 rounded-2 d-flex align-items-start gap-2 p-2 mt-2 mb-0" role="alert" style="font-size: 0.82rem;">
                            <i class="bi bi-info-circle-fill text-primary fs-6 mt-1"></i>
                            <div>
                                <strong class="d-block mb-1 text-primary">Catatan Penting Panitia:</strong>
                                <span class="text-secondary" style="line-height: 1.3;">
                                    {!! $setting->text_pembayaran ?? 'Yang ingin Transfer langsung konfirmasi ke Panitia PSB.' !!}
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleBukti(val) {
    const infoTunai = document.getElementById('info-tunai');
    const labelFile = document.getElementById('label-file');

    if (val === 'Transfer Bank') {
        infoTunai.style.display = 'none';
        labelFile.innerText = 'Upload Bukti Transfer';
    } else {
        infoTunai.style.display = 'block';
        labelFile.innerText = 'Upload Foto Kuitansi Pembayaran Tunai';
    }
}

// Script Format Rupiah & Pengiriman data Infaq via AJAX
document.addEventListener('DOMContentLoaded', function() {
    const nominalInput = document.getElementById('nominalInfaqInput');
    if (nominalInput) {
        nominalInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^0-9]/g, '');
            if (value !== '') {
                this.value = new Intl.NumberFormat('id-ID').format(value);
            } else {
                this.value = '';
            }
        });
    }

    const formInfaq = document.getElementById('formInfaq');
    if (formInfaq) {
        formInfaq.addEventListener('submit', function(e) {
            e.preventDefault();

            let btn = document.getElementById('btnKirimInfaq');
            let form = this;
            let formData = new FormData(form);

            let rawNominal = document.getElementById('nominalInfaqInput').value.replace(/[^0-9]/g, '');
            formData.set('nominal_infaq', rawNominal);

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Kirim';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim';

                if (data.success) {
                    alert('Nominal infaq berhasil disimpan!');
                    location.reload(); 
                } else {
                    alert('Gagal menyimpan: ' + (data.message || 'Terjadi kesalahan'));
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim';
                alert('Terjadi kesalahan koneksi.');
                console.error('Error:', error);
            });
        });
    }
});
</script>
</body>
</html>