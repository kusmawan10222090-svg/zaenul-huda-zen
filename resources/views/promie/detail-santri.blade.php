<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Detail & Penilaian Seleksi - {{ $santri->nama_lengkap ?? $santri->nama ?? 'Tidak Ada Nama' }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2d3748;
            font-size: 0.85rem;
        }
        .header-panel {
            background-color: #ffffff;
            border-bottom: 1px solid #edf0f2;
        }
        .card-detail { 
            border-radius: 12px; 
            box-shadow: 0 4px 16px rgba(0,0,0,0.03); 
            border: none; 
            background: white; 
        }
        .table-profile th { 
            width: 32%; 
            color: #6c757d; 
            font-weight: 500; 
            font-size: 0.82rem; 
            padding: 10px 8px; 
            vertical-align: middle;
        }
        .table-profile td { 
            color: #2d3748; 
            font-weight: 600; 
            font-size: 0.82rem; 
            padding: 10px 8px; 
            vertical-align: middle;
        }
        .colon {
            width: 1%;
            white-space: nowrap;
        }
        .section-title { 
            font-size: 0.95rem; 
            font-weight: 700; 
            color: #198754; 
            border-left: 4px solid #198754; 
            padding-left: 10px; 
            margin-bottom: 15px; 
        }
        .doc-check-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
        }
        .status-option-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .status-option-card:hover {
            background-color: #f8fafc;
        }
        .form-check-input:checked ~ .form-check-label {
            font-weight: bold;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

@php
    $isPindahan = (isset($santri->status_santri) && strtolower($santri->status_santri) === 'pindahan') || 
                  (isset($santri->jenis_pendaftaran) && strtolower($santri->jenis_pendaftaran) === 'pindahan') || 
                  (isset($santri->program) && str_contains(strtolower($santri->program), 'pindahan')) ||
                  (!empty($santri->nama_pesantren_asal) || !empty($santri->alasan_pindah));
@endphp

<!-- HEADER UTAMA -->
<div class="header-panel py-3 px-4 mb-4 shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold text-success mb-0"><i class="bi bi-person-badge-fill me-2"></i>LEMBAR VERIFIKASI DAN EVALUASI PSB </h5>
        </div>
        
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ url('/calon-santri') }}" class="btn btn-outline-secondary btn-sm rounded-pill fw-bold px-3 d-flex align-items-center">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="container-fluid px-4">
    
    {{-- Notifikasi Sukses & Error Dinamis --}}
    @if (session('sukses') || session('status') || session('success') || session('info'))
        @php
            $msg = session('sukses') ?? session('status') ?? session('success') ?? session('info');
            // Deteksi isi pesan untuk menentukan style alert
            $isRevisi = str_contains(strtolower($msg), 'revisi') || str_contains(strtolower($msg), 'perbaikan');
        @endphp

        @if($isRevisi)
            <!-- ALERT JIKA BERKAS DIKIRIM UNTUK PERBAIKAN -->
            <div class="alert alert-warning alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert" style="border-left: 5px solid #ffc107 !important;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-warning"></i>
                    <div>
                        <strong class="d-block text-dark fw-bold" style="font-size: 0.9rem;">Status: Berkas Dikirim untuk Perbaikan</strong>
                        <span class="text-secondary small">{{ $msg }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @else
            <!-- ALERT JIKA BERKAS BERHASIL DISETUJUI -->
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert" style="border-left: 5px solid #198754 !important;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                    <div>
                        <strong class="d-block text-success fw-bold" style="font-size: 0.9rem;">Status: Berkas Berhasil Disetujui</strong>
                        <span class="text-secondary small">{{ $msg }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endif

    @if (session('error') || session('gagal'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm" role="alert" style="border-left: 5px solid #dc3545 !important;">
            <div class="d-flex align-items-center">
                <i class="bi bi-x-circle-fill fs-4 me-3 text-danger"></i>
                <div>
                    <strong class="d-block text-danger fw-bold" style="font-size: 0.9rem;">Gagal Memproses Data</strong>
                    <span class="text-secondary small">{{ session('error') ?? session('gagal') }}</span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- FORM UTAMA -->
    <form action="{{ route('admin.santri.update_status', $santri->id) }}" method="POST" id="mainVerificationForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            
            <!-- SISI KIRI: BIODATA & DOKUMEN -->
            <div class="col-12 col-lg-8">
                
                <!-- CARD BIODATA -->
                <div class="card card-detail p-4 mb-4">
                    {{-- Bagian 1: Data Pribadi --}}
                    <h6 class="section-title"><i class="bi bi-person-vcard me-2"></i>Data Pribadi Santri</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-hover table-profile mb-0">
                            <tbody>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td class="colon">:</td>
                                    <td class="text-success fw-bold">{{ $santri->nama_lengkap ?? $santri->nama ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>NIK</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->nomor_nik ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>No. Kartu Keluarga</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->nomor_kk ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td class="colon">:</td>
                                    <td>
                                        @if(isset($santri->jenis_kelamin))
                                            @if(in_array(strtoupper($santri->jenis_kelamin), ['L', 'LAKI-LAKI']))
                                                Laki-laki
                                            @elseif(in_array(strtoupper($santri->jenis_kelamin), ['P', 'PEREMPUAN']))
                                                Perempuan
                                            @else
                                                {{ $santri->jenis_kelamin }}
                                            @endif
                                        @else
                                            (-)
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <td class="colon">:</td>
                                    <td>
                                        @if(!empty($santri->tempat_lahir) || !empty($santri->tanggal_lahir))
                                            {{ $santri->tempat_lahir ?? '' }}{{ !empty($santri->tempat_lahir) && !empty($santri->tanggal_lahir) ? ', ' : '' }}{{ !empty($santri->tanggal_lahir) ? date('d-m-Y', strtotime($santri->tanggal_lahir)) : '' }}
                                        @else
                                            (-)
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Agama</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->agama ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>No. HP Santri</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->no_hp_santri ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Jml Saudara / Anak Ke</th>
                                    <td class="colon">:</td>
                                    <td>
                                        @if(isset($santri->jumlah_saudara) || isset($santri->anak_ke))
                                            {{ $santri->jumlah_saudara ?? '0' }} Bersaudara {{ isset($santri->anak_ke) ? '/ Anak ke-' . $santri->anak_ke : '' }}
                                        @else
                                            (-)
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Hobi & Cita-cita</th>
                                    <td class="colon">:</td>
                                    <td>
                                        @if(!empty($santri->hobi) || !empty($santri->cita_cita))
                                            {{ $santri->hobi ?? '-' }} / {{ $santri->cita_cita ?? '-' }}
                                        @else
                                            (-)
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Alamat Rumah Lengkap</th>
                                    <td class="colon">:</td>
                                    <td>
                                        @php
                                            $nilaiAlamat = fn($nilai) => filled($nilai ?? null) && !in_array(trim((string) $nilai), ['-', '(-)'], true);
                                            $kabupatenKota = $nilaiAlamat($santri->kabupaten_kota ?? null)
                                                ? $santri->kabupaten_kota
                                                : ($nilaiAlamat($santri->kabupaten ?? null)
                                                    ? $santri->kabupaten
                                                    : ($nilaiAlamat($santri->kabupaten_santri ?? null) ? $santri->kabupaten_santri : null));

                                            $alamatRumah = [
                                                $nilaiAlamat($santri->alamat_kampung ?? null)
                                                    ? $santri->alamat_kampung
                                                    : ($nilaiAlamat($santri->alamat ?? null) ? $santri->alamat : null),
                                                $nilaiAlamat($santri->rt_rw ?? null) ? 'RT/RW: ' . $santri->rt_rw : null,
                                                $nilaiAlamat($santri->desa_kelurahan ?? null) ? 'Des/Kel: ' . $santri->desa_kelurahan : null,
                                                $nilaiAlamat($santri->kecamatan ?? null) ? 'Kec: ' . $santri->kecamatan : null,
                                                'Kab/Kota: ' . ($kabupatenKota ?: 'Belum diisi'),
                                                $nilaiAlamat($santri->provinsi ?? null) ? 'Prov: ' . $santri->provinsi : null,
                                                $nilaiAlamat($santri->kode_pos ?? null) ? 'Kode Pos: ' . $santri->kode_pos : null,
                                            ];

                                            $alamatRumahLengkap = collect($alamatRumah)->filter()->implode(', ');
                                        @endphp

                                        {{ $alamatRumahLengkap ?: '(-)' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Bagian 2: Data Orang Tua --}}
                    <h6 class="section-title"><i class="bi bi-people me-2"></i>Data Orang Tua / Wali</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-hover table-profile mb-0">
                            <tbody>
                                <tr>
                                    <th>Nama Ayah Kandung</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->nama_ayah ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Pekerjaan Ayah</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->pekerjaan_ayah ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Penghasilan Ayah (Bulanan)</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->penghasilan_rata_rata_perbulan ?? $santri->penghasilan ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Ibu Kandung</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->nama_ibu ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Pekerjaan Ibu</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->pekerjaan_ibu ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Penghasilan Ibu (Bulanan)</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->penghasilan_perbulan ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>No. HP Orang Tua</th>
                                    <td class="colon">:</td>
                                    <td>
                                        @php 
                                            $no_ortu = $santri->nomor_hp_orang_tua ?? $santri->hp_ortu ?? $santri->no_hp_ortu ?? ''; 
                                        @endphp
                                        @if(!empty($no_ortu) && $no_ortu !== '-')
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $no_ortu) }}" target="_blank" class="btn btn-success btn-sm px-2 py-1 rounded text-white" style="font-size: 0.75rem;">
                                                <i class="bi bi-whatsapp"></i> {{ $no_ortu }}
                                            </a>
                                        @else
                                            (-)
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Bagian 3: Akademik --}}
                    <h6 class="section-title"><i class="bi bi-building me-2"></i>Informasi Akademik & Status Santri</h6>
                    <div class="table-responsive">
                        <table class="table table-hover table-profile mb-0">
                            <tbody>
                                <tr>
                                    <th>Status Santri</th>
                                    <td class="colon">:</td>
                                    <td>
                                        @if(!empty($santri->status_santri))
                                            <span class="badge bg-secondary text-uppercase px-3 py-1.5" style="font-size: 0.7rem;">{{ $santri->status_santri }}</span>
                                        @else
                                            (-)
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Asal Sekolah</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->asal_sekolah ?? '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Daftar</th>
                                    <td class="colon">:</td>
                                    <td>{{ !empty($santri->tanggal_daftar_pesantren) ? date('d-m-Y', strtotime($santri->tanggal_daftar_pesantren)) : '(-)' }}</td>
                                </tr>
                                <tr>
                                    <th>Yang Membiayai</th>
                                    <td class="colon">:</td>
                                    <td>{{ $santri->yang_membiayai ?? '(-)' }}</td>
                                </tr>
                                
                                @php
                                    $namaPesantren = trim($santri->nama_pesantren_asal ?? '');
                                    $alamatPesantren = trim($santri->alamat_pesantren_asal ?? '');
                                    $alasanPindah = trim($santri->alasan_pindah ?? '');

                                    $adaDataPindahan = (!empty($namaPesantren) && $namaPesantren !== '-' && $namaPesantren !== '(-)') || 
                                                       (!empty($alamatPesantren) && $alamatPesantren !== '-' && $alamatPesantren !== '(-)') || 
                                                       (!empty($alasanPindah) && $alasanPindah !== '-' && $alasanPindah !== '(-)');
                                @endphp

                                @if($adaDataPindahan)
                                    <tr class="table-warning">
                                        <td colspan="3" class="p-2 fw-bold text-dark bg-warning bg-opacity-25" style="font-size: 0.82rem;">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Data Tambahan Calon Santri Pindahan
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Nama Pesantren Asal</th>
                                        <td class="colon">:</td>
                                        <td>{{ $santri->nama_pesantren_asal ?: '(-)' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat Pesantren Asal</th>
                                        <td class="colon">:</td>
                                        <td>{{ $santri->alamat_pesantren_asal ?: '(-)' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alasan Pindah</th>
                                        <td class="colon">:</td>
                                        <td>{{ $santri->alasan_pindah ?: '(-)' }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- VERIFIKASI DOKUMEN -->
                <div class="card card-detail p-4 mb-4" style="border: 1px dashed #198754; background-color: #fcfdfe;">
                    <h5 class="fw-bold text-success mb-3"><i class="bi bi-shield-check me-2"></i>Verifikasi Kelayakan Dokumen</h5>

                    {{-- Dokumen KK --}}
                    <h6 class="fw-bold mb-2 text-dark small"><i class="bi bi-card-heading me-1"></i> Dokumen Kartu Keluarga</h6>
                    @php
                        $berkas_kk = $santri->upload_kartu_keluarga ?? $santri->berkas_kk ?? null;
                        $berkas_kk_ada = !empty($berkas_kk) && $berkas_kk !== '-';
                        $is_pdf = $berkas_kk_ada && strtolower(pathinfo($berkas_kk, PATHINFO_EXTENSION)) === 'pdf';
                    @endphp

                    @if($berkas_kk_ada)
                        @php $kk_url = asset('uploads/kk/' . $berkas_kk); @endphp
                        
                        <div class="p-3 border rounded-3 bg-light text-center mb-3 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                            @if($is_pdf)
                                <div class="text-secondary py-2">
                                    <i class="bi bi-file-earmark-pdf text-danger d-block mb-2" style="font-size: 3rem;"></i>
                                    <span class="small fw-semibold text-muted d-block text-truncate mx-auto" style="max-width: 250px;">{{ $berkas_kk }}</span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle small mt-1">Format PDF</span>
                                </div>
                            @else
                                <img src="{{ $kk_url }}" class="img-fluid rounded-2 shadow-sm" alt="File KK" style="max-height: 200px; object-fit: contain;">
                            @endif
                        </div>

                        <div class="row g-2 align-items-center mb-4">
                            <div class="col-sm-4">
                                <a href="{{ $kk_url }}" target="_blank" class="btn btn-sm btn-outline-success w-100 rounded-3 small py-1.5 fw-semibold shadow-sm">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-3 text-muted small border rounded-3 bg-light mb-4">
                            <i class="bi bi-file-earmark-x text-danger"></i> Belum mengunggah berkas Kartu Keluarga.
                            <input type="hidden" name="status_kk" value="tidak_ada">
                        </div>
                    @endif

                    {{-- Dokumen Pas Foto 3x4 --}}
                    <h6 class="fw-bold mb-2 text-dark small"><i class="bi bi-image me-1"></i> Foto 3x4</h6>
                    @php
                        $pas_foto = $santri->foto ?? $santri->pas_foto ?? null;
                        $foto_ada = !empty($pas_foto) && $pas_foto !== '-';
                    @endphp

                    @if($foto_ada)
                        @php $foto_url = asset('uploads/foto/' . $pas_foto); @endphp
                        <div class="p-2 border rounded-3 bg-light text-center mb-3">
                            <img src="{{ $foto_url }}" class="img-fluid rounded-2 border" alt="Pas Foto" style="max-height: 150px; width: 110px; object-fit: cover;">
                        </div>
                        
                        <div class="row g-2 align-items-center mb-3">
                            <div class="col-sm-4">
                                <a href="{{ $foto_url }}" target="_blank" class="btn btn-sm btn-outline-success w-100 rounded-3 small py-1.5 fw-semibold">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-3 text-muted small border rounded-3 bg-light mb-3">
                            <i class="bi bi-image-alt text-danger"></i> Belum mengunggah pas foto formal.
                            <input type="hidden" name="status_foto" value="tidak_ada">
                        </div>
                    @endif
                </div>

                <!-- KONFIRMASI KEPUTUSAN UTAMA -->
                <div class="card card-detail p-4 mt-4">
                    <h5 class="fw-bold text-center mb-4">KONFIRMASI FORMULIR PENDAFTARAN</h5>
                    
                    <!-- Catatan Admin -->
                    <div class="mb-3">
                        <label for="catatan_admin" class="form-label fw-bold small text-muted">Catatan Admin</label>
                        <textarea name="catatan_admin" id="catatan_admin" class="form-control" rows="3" placeholder="Tuliskan catatan internal admin di sini..."></textarea>
                    </div>

                    <!-- Status Verifikasi Pendaftaran -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Status Keputusan Akhir</label>
                        <div class="d-flex flex-column gap-2">
                            <!-- Option: Setujui -->
                            <div class="status-option-card d-flex align-items-center gap-2" onclick="document.getElementById('setujui').checked = true">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="status" id="setujui" value="valid">
                                    <label class="form-check-label text-success fw-bold" for="setujui">
                                        <i class="bi bi-check-circle-fill me-1"></i> Setujui Formulir
                                    </label>
                                </div>
                            </div>
                            <!-- Option: Revisi -->
                            <div class="status-option-card d-flex align-items-center gap-2" onclick="document.getElementById('perbaikan').checked = true">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="status" id="perbaikan" value="revisi">
                                    <label class="form-check-label text-warning fw-bold" for="perbaikan">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Perlu Perbaikan (Revisi Berkas)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Simpan Akhir -->
                    <button type="submit" class="btn btn-success w-100 fw-bold rounded-pill shadow-sm py-2.5">
                        Simpan Keputusan & Pemeriksaan Dokumen
                    </button>
                </div>

            </div>
            
            <!-- SISI KANAN -->
            <div class="col-12 col-lg-4">
                <!-- Bagian ini disiapkan kosong sesuai layout dasar Anda -->
            </div>

        </div>
    </form>
</div>

<!-- Bootstrap 5 JavaScript Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 untuk Notifikasi Pop-up Modern -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formUtama = document.getElementById('mainVerificationForm');
        
        if (formUtama) {
            formUtama.addEventListener('submit', function(e) {
                // Hentikan submit form bawaan terlebih dahulu untuk memunculkan konfirmasi
                e.preventDefault(); 

                const statusSelected = document.querySelector('input[name="status"]:checked');
                const textareaCatatan = document.getElementById('catatan_admin');

                // VALIDASI 1: Jika belum memilih status keputusan
                if (!statusSelected) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pilihan Diperlukan',
                        text: 'Silakan pilih salah satu status keputusan akhir (Setujui atau Perlu Perbaikan) terlebih dahulu!',
                        confirmButtonColor: '#198754'
                    });
                    return;
                }
                
                // VALIDASI 2: Wajib mengisi Catatan Admin untuk status 'Perlu Perbaikan'
                if (statusSelected.value === 'revisi') {
                    const catatan = textareaCatatan ? textareaCatatan.value.trim() : "";
                    if (catatan === "") {
                        Swal.fire({
                            icon: 'error',
                            title: 'Catatan Wajib Diisi',
                            text: 'Kolom "Catatan Admin" wajib diisi dengan detail berkas yang perlu diperbaiki jika memilih status Perlu Perbaikan!',
                            confirmButtonColor: '#dc3545'
                        }).then(() => {
                            if (textareaCatatan) textareaCatatan.focus();
                        });
                        return;
                    }
                }

                // KONFIRMASI JIKA VALIDAASI LOLOS
                let teksKonfirmasi = "Apakah Anda yakin ingin menyetujui formulir pendaftaran ini?";
                let warnaTombol = "#198754";
                let teksTombol = "Ya, Setujui!";

                if (statusSelected.value === 'revisi') {
                    teksKonfirmasi = "Apakah Anda yakin ingin mengirim status perbaikan berkas ke calon santri?";
                    warnaTombol = "#ffc107";
                    teksTombol = "Ya, Kirim Revisi!";
                }

                Swal.fire({
                    title: 'Konfirmasi Keputusan',
                    text: teksKonfirmasi,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: warnaTombol,
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: teksTombol,
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Jika admin klik Ya, form baru benar-benar dikirim ke server/backend
                        formUtama.submit();
                    }
                });
            });
        }
    });
</script>
</body>
</html>
