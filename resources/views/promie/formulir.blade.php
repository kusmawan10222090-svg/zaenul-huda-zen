<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <title>Formulir Pendaftaran Santri Baru - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-header-custom { background-color: #198754; color: white; border-bottom: 5px solid #146c43; }
        .section-title { background-color: #e8f5e9; color: #198754; padding: 10px 15px; font-weight: bold; border-left: 5px solid #198754; margin-top: 25px; margin-bottom: 20px; border-radius: 0 4px 4px 0; }
        .required-star { color: #dc3545; margin-left: 3px; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header card-header-custom text-center py-4">
                    <h4 class="fw-bold mb-2">FORMULIR PENDAFTARAN SANTRI BARU</h4>
                    <h5 class="fw-normal mb-3">PONDOK PESANTREN ZAENUL HUDA TAHUN AJARAN 2026-2027</h5>
                    <div class="row justify-content-center text-start text-md-center g-2" style="font-size: 14px; opacity: 0.95;">
                        <div class="col-md-5">
                            <strong>Admin/Staf:</strong><br>
                            Ust. Fahmi Falahudin (<a href="https://wa.me/6285871372704" class="text-white text-decoration-none">+62 858-7137-2704</a>)
                        </div>
                        <div class="col-md-5">
                            <strong>Admin/Staf:</strong><br>
                            Ustdz. Zamzam Nafisatul Fu'adah (<a href="https://wa.me/6282120061346" class="text-white text-decoration-none">+62 821-2006-1346</a>)
                        </div>
                    </div>
                </div>
            </div>

            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    ✨ <strong>Berhasil!</strong> {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger shadow-sm border border-danger-subtle mb-4">
                    <strong class="d-block mb-2">⚠️ Pengiriman Gagal! Mohon koreksi data berikut:</strong>
                    <ul class="mb-0 ps-3" style="font-size: 14px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- KONDISI 1: JIKA STATUSNYA SUDAH TERVERIFIKASI --}}
            @if(isset($santri) && strtoupper($santri->status_registrasi ?? '') == 'TERVERIFIKASI')
                <div class="card shadow-sm border-0 mb-4 bg-white rounded">
                    <div class="card-body p-4 text-center">
                        <span class="badge bg-success mb-2 px-3 py-2 fs-6">✓ PENDAFTARAN DIGITAL TERVERIFIKASI</span>
                        <h5 class="fw-bold text-dark mt-2 mb-3">BUKTI KARTU PENDAFTARAN SANTRI</h5>
                        
                        <!-- Tempat Foto dan QR Code Berdampingan Rapi -->
                        <div class="d-flex flex-wrap justify-content-center align-items-center gap-4 my-4">
                            
                            <!-- 1. TEMPAT PAS FOTO SANTRI PADA KARTU -->
                            <div class="border rounded p-1 bg-light shadow-sm" style="width: 130px; height: 160px; overflow: hidden;">
                                @if(!empty($santri->foto) && $santri->foto !== '-')
                                    <img src="{{ asset('uploads/foto/' . $santri->foto) }}" alt="Pas Foto Santri" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100 text-muted small bg-secondary-subtle">Tidak Ada Foto</div>
                                @endif
                            </div>

                            <!-- 2. QR CODE PENDAFTARAN -->
                            <div class="p-2 border rounded shadow-sm bg-white">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode($santri->nomor_peserta ?? $santri->nama_lengkap ?? 'Santri') }}&bg=ffffff" alt="QR Code Pendaftaran">
                            </div>
                            
                        </div>

                        <div class="text-start mx-auto border-top pt-3" style="max-width: 400px; font-size: 14px;">
                            <div class="row mb-1">
                                <div class="col-5 text-muted">Nama Santri</div>
                                <div class="col-7 fw-bold text-dark">: {{ $santri->nama_lengkap ?? '-' }}</div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-5 text-muted">NIK</div>
                                <div class="col-7">: {{ $santri->nomor_nik ?? '-' }}</div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-5 text-muted">Tanggal Daftar</div>
                                <div class="col-7">: {{ !empty($santri->tanggal_daftar_pesantren) ? \Carbon\Carbon::parse($santri->tanggal_daftar_pesantren)->translatedFormat('d F Y') : '-' }}</div>
                            </div>
                        </div>
                        
                        <p class="text-muted mt-4 mb-0" style="font-size: 12px;">*Simpan halaman ini atau screenshot Kartu & QR Code di atas sebagai bukti pendaftaran digital.</p>
                    </div>
                </div>
            @else
                {{-- Tampilkan pesan jika formulir baru mau diisi --}}
                <div class="alert alert-info text-center mb-4 shadow-sm border-info-subtle">
                    ✨ Silakan isi dan kirim formulir di bawah ini untuk mendapatkan Kartu Pendaftaran Digital.
                </div>
            @endif

            {{-- FORM SUBMIT DATA --}}
           <form action="{{ route('santri.simpan-formulir') }}" method="POST" enctype="multipart/form-data">
    @csrf

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="section-title">I. DATA PRIBADI SANTRI</div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">NAMA LENGKAP<span class="required-star">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control hanya-huruf" value="{{ old('nama_lengkap', $santri->nama_lengkap ?? '') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">JENIS KELAMIN<span class="required-star">*</span></label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="LAKI-LAKI" {{ old('jenis_kelamin', $santri->jenis_kelamin ?? '') == 'LAKI-LAKI' ? 'selected' : '' }}>LAKI-LAKI</option>
                                    <option value="PEREMPUAN" {{ old('jenis_kelamin', $santri->jenis_kelamin ?? '') == 'PEREMPUAN' ? 'selected' : '' }}>PEREMPUAN</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">AGAMA<span class="required-star">*</span></label>
                                <input type="text" name="agama" class="form-control hanya-huruf" placeholder="Contoh: Islam" value="{{ old('agama', $santri->agama ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">TEMPAT LAHIR<span class="required-star">*</span></label>
                                <input type="text" name="tempat_lahir" class="form-control hanya-huruf" value="{{ old('tempat_lahir', $santri->tempat_lahir ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">TANGGAL LAHIR<span class="required-star">*</span></label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $santri->tanggal_lahir ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">CITA CITA<span class="required-star">*</span></label>
                                <input type="text" name="cita_cita" class="form-control hanya-huruf" value="{{ old('cita_cita', $santri->cita_cita ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">HOBI<span class="required-star">*</span></label>
                                <input type="text" name="hobi" class="form-control hanya-huruf" value="{{ old('hobi', $santri->hobi ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">NOMOR KK<span class="required-star">*</span></label>
                               <input type="text" name="nomor_kk" class="form-control hanya-angka" inputmode="numeric" minlength="16" maxlength="16" value="{{ old('nomor_kk', $santri->nomor_kk ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">NOMOR NIK<span class="required-star">*</span></label>
                                <input type="text" name="nomor_nik" class="form-control hanya-angka" inputmode="numeric" minlength="16" maxlength="16" value="{{ old('nomor_nik', $santri->nomor_nik ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">JUMLAH SAUDARA<span class="required-star">*</span></label>
                                <select name="jumlah_saudara" class="form-select" required>
                                    <option value="">-- Pilih Jumlah Saudara --</option>
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('jumlah_saudara', $santri->jumlah_saudara ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                    <option value="Lainnya" {{ old('jumlah_saudara', $santri->jumlah_saudara ?? '') == 'Lainnya' ? 'selected' : '' }}>Yang lain :</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ANAK KE<span class="required-star">*</span></label>
                                <select name="anak_ke" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('anak_ke', $santri->anak_ke ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                    <option value="Lainnya" {{ old('anak_ke', $santri->anak_ke ?? '') == 'Lainnya' ? 'selected' : '' }}>Yang lain :</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">NO HP SANTRI<span class="required-star">*</span></label>
                                <input type="text" name="no_hp_santri" class="form-control hanya-angka" inputmode="numeric" placeholder="Contoh: 0858xxxxxxxx" value="{{ old('no_hp_santri', $santri->no_hp_santri ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">EMAIL SANTRI<span class="required-star">*</span></label>
                                <input type="email" name="email_santri" class="form-control" value="{{ old('email_santri', $santri->email_santri ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ASAL SEKOLAH<span class="required-star">*</span></label>
                                <input type="text" name="asal_sekolah" class="form-control" value="{{ old('asal_sekolah', $santri->asal_sekolah ?? '') }}" required>
                                <div class="form-text text-muted" style="font-size: 12px;">Pendidikan terakhir berdasarkan jenjang pendidikan yang sudah ditempuh atau selesai.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">TANGGAL DAFTAR PESANTREN<span class="required-star">*</span></label>
                                <input type="date" name="tanggal_daftar_pesantren" class="form-control" value="{{ old('tanggal_daftar_pesantren', $santri->tanggal_daftar_pesantren ?? date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">YANG MEMBIAYAI<span class="required-star">*</span></label>
                            <select name="yang_membiayai" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="Orang tua" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Orang tua' ? 'selected' : '' }}>Orang tua</option>
                                <option value="Wali/Orang tua asuh" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Wali/Orang tua asuh' ? 'selected' : '' }}>Wali/Orang tua asuh</option>
                                <option value="Tanggung Sendiri" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Tanggung Sendiri' ? 'selected' : '' }}>Tanggung Sendiri</option>
                                <option value="Lainnya" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya :</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="section-title">II. ALAMAT DOMISILI / ASAL SANTRI</div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PROVINSI<span class="required-star">*</span></label>
                                <input type="text" name="provinsi" class="form-control hanya-huruf" value="{{ old('provinsi', $santri->provinsi ?? '') }}" required>
                         </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">KABUPATEN/KOTA<span class="required-star">*</span></label>
                                <input type="text" name="kabupaten_kota" class="form-control" value="{{ old('kabupaten_kota', $santri->kabupaten_kota ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">KECAMATAN<span class="required-star">*</span></label>
                                <input type="text" name="kecamatan" class="form-control hanya-huruf" value="{{ old('kecamatan', $santri->kecamatan ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">DESA/KELURAHAN<span class="required-star">*</span></label>
                                <input type="text" name="desa_kelurahan" class="form-control hanya-huruf-angka" value="{{ old('desa_kelurahan', $santri->desa_kelurahan ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-bold">ALAMAT KAMPUNG/DUSUN<span class="required-star">*</span></label>
                                <input type="text" name="alamat_kampung" class="form-control" placeholder="Kampung/Dusun" value="{{ old('alamat_kampung', $santri->alamat_kampung ?? '') }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">RT/RW<span class="required-star">*</span></label>
                                <input type="text" name="rt_rw" class="form-control format-rtrw" placeholder="Contoh: 03/02" value="{{ old('rt_rw', $santri->rt_rw ?? '') }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="section-title">III. DATA AYAH KANDUNG</div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">NAMA AYAH<span class="required-star">*</span></label>
                            <input type="text" name="nama_ayah" class="form-control hanya-huruf" value="{{ old('nama_ayah', $santri->nama_ayah ?? '') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PEKERJAAN<span class="required-star">*</span></label>
                                <input type="text" name="pekerjaan_ayah" class="form-control hanya-huruf" value="{{ old('pekerjaan_ayah', $santri->pekerjaan_ayah ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PENGHASILAN RATA RATA PERBULAN<span class="required-star">*</span></label>
                                <select name="penghasilan_rata_rata_perbulan" class="form-select" required>
                                    <option value="">-- Pilih Penghasilan --</option>
                                    <option value="500000" {{ old('penghasilan_rata_rata_perbulan', $santri->penghasilan_rata_rata_perbulan ?? '') == '500000' ? 'selected' : '' }}>Rp. 500.000</option>
                                    <option value="1000000" {{ old('penghasilan_rata_rata_perbulan', $santri->penghasilan_rata_rata_perbulan ?? '') == '1000000' ? 'selected' : '' }}>Rp. 1.000.000</option>
                                    <option value="2000000" {{ old('penghasilan_rata_rata_perbulan', $santri->penghasilan_rata_rata_perbulan ?? '') == '2000000' ? 'selected' : '' }}>Rp. 2.000.000</option>
                                    <option value="3000000" {{ old('penghasilan_rata_rata_perbulan', $santri->penghasilan_rata_rata_perbulan ?? '') == '3000000' ? 'selected' : '' }}>Rp. 3.000.000</option>
                                    <option value="4000000" {{ old('penghasilan_rata_rata_perbulan', $santri->penghasilan_rata_rata_perbulan ?? '') == '4000000' ? 'selected' : '' }}>Rp. 4.000.000 Keatas</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="section-title">IV. DATA IBU KANDUNG</div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">NAMA IBU<span class="required-star">*</span></label>
                            <input type="text" name="nama_ibu" class="form-control hanya-huruf" value="{{ old('nama_ibu', $santri->nama_ibu ?? '') }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PEKERJAAN</label>
                                <input type="text" name="pekerjaan_ibu" class="form-control hanya-huruf" value="{{ old('pekerjaan_ibu', $santri->pekerjaan_ibu ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PENGHASILAN PERBULAN<span class="required-star">*</span></label>
                                <select name="penghasilan_perbulan" class="form-select" required>
                                    <option value="">-- Pilih Penghasilan Ibu --</option>
                                    <option value="499999" {{ old('penghasilan_perbulan', $santri->penghasilan_perbulan ?? '') == '499999' ? 'selected' : '' }}>Kurang dari Rp. 500.000</option>
                                    <option value="1000000" {{ old('penghasilan_perbulan', $santri->penghasilan_perbulan ?? '') == '1000000' ? 'selected' : '' }}>Rp. 1.000.000</option>
                                    <option value="2000000" {{ old('penghasilan_perbulan', $santri->penghasilan_perbulan ?? '') == '2000000' ? 'selected' : '' }}>Rp. 2.000.000</option>
                                    <option value="3000000" {{ old('penghasilan_perbulan', $santri->penghasilan_perbulan ?? '') == '3000000' ? 'selected' : '' }}>Rp. 3.000.000</option>
                                    <option value="4000001" {{ old('penghasilan_perbulan', $santri->penghasilan_perbulan ?? '') == '4000001' ? 'selected' : '' }}>Lebih dari Rp. 4.000.000</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">NOMOR HP ORANG TUA</label>
                            <input type="text" name="nomor_hp_orang_tua" class="form-control hanya-angka" inputmode="numeric" placeholder="Contoh: 081234xxxxxx" value="{{ old('nomor_hp_orang_tua', $santri->nomor_hp_orang_tua ?? '') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-4 bg-white p-4 rounded shadow-sm border border-success-subtle">
                    <label class="form-label fw-bold fs-5 text-success">STATUS SANTRI (PILIH JENIS PENDAFTARAN)<span class="required-star">*</span></label>
                    <select name="status_santri" id="status_santri" class="form-select form-select-lg border-success fw-semibold" required onchange="checkStatusPindahan()">
                        <option value="">-- Pilih Status Pendaftaran --</option>
                        <option value="BARU" {{ old('status_santri', $santri->status_santri ?? '') == 'BARU' ? 'selected' : '' }}>BARU (Pertama Kali Mondok)</option>
                        <option value="PINDAHAN" {{ old('status_santri', $santri->status_santri ?? '') == 'PINDAHAN' ? 'selected' : '' }}>PINDAHAN (Dari Pesantren Lain)</option>
                    </select>
                </div>

                <div id="section-pindahan" class="card shadow-sm border-0 mb-4" style="display: none;">
                    <div class="card-body p-4">
                        <div class="section-title">V. DATA KHUSUS / PINDAHAN</div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">NAMA PESANTREN ASAL<span class="required-star">*</span></label>
                            <input type="text" name="nama_pesantren_asal" id="input_pesantren_asal" class="form-control hanya-huruf" placeholder="Contoh: Pondok Pesantren Al-Hidayah" value="{{ old('nama_pesantren_asal', $santri->nama_pesantren_asal ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">ALAMAT PESANTREN ASAL<span class="required-star">*</span></label>
                            <textarea name="alamat_pesantren_asal" id="input_alamat_pesantren" class="form-control" rows="3" placeholder="Tuliskan alamat lengkap pesantren asal (Kota/Kabupaten, Provinsi)">{{ old('alamat_pesantren_asal', $santri->alamat_pesantren_asal ?? '') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">ALASAN PINDAH<span class="required-star">*</span></label>
                                <input type="text" name="alasan_pindah" id="input_alasan_pindah" class="form-control hanya-huruf" placeholder="Contoh: Mengikuti domisili orang tua / Ingin fokus tahfidz" value="{{ old('alasan_pindah', $santri->alasan_pindah ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="section-title">VI. VERIFIKASI BERKAS & KODE POS</div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">KODE POS DOMISILI<span class="required-star">*</span></label>
                            <input type="text" name="kode_pos" class="form-control hanya-angka" inputmode="numeric" minlength="5" maxlength="5" placeholder="Contoh: 40123" value="{{ old('kode_pos', $santri->kode_pos ?? '') }}" required>
                            <div class="form-text text-muted" style="font-size: 12px;">Masukkan 5 digit nomor kode pos tempat tinggal saat ini.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">UPLOAD KARTU KELUARGA<span class="required-star">*</span></label>
                            <input type="file" name="upload_kartu_keluarga" class="form-control" accept=".jpg,.jpeg,.png,.pdf" {{ !empty($santri->upload_kartu_keluarga) && $santri->upload_kartu_keluarga !== '-' ? '' : 'required' }}>
                            <div class="form-text text-muted" style="font-size: 12px;">Upload 1 file berupa Gambar (JPG/PNG) atau PDF. Maks 10 MB.</div>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label fw-bold">UPLOAD PAS FOTO 3x4<span class="required-star">*</span></label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" {{ !empty($santri->foto) && $santri->foto !== '-' ? '' : 'required' }}>
                            <div class="form-text text-muted" style="font-size: 12px;">Foto ini akan otomatis terpasang di Kartu Peserta. Gunakan file Gambar (JPG/JPEG/PNG) dengan rasio pas foto formal.</div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-5">
                    <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm">KIRIM FORMULIR PENDAFTARAN</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        
        // 1. Validasi Hanya Huruf dan Spasi
        document.querySelectorAll('.hanya-huruf').forEach(function (input) {
            input.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^a-zA-Z\s']/g, '');
            });
        });

        // 2. Validasi Hanya Angka
        document.querySelectorAll('.hanya-angka').forEach(function (input) {
            input.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });

        // 3. Validasi Huruf dan Angka (Untuk Desa/Kelurahan)
        document.querySelectorAll('.hanya-huruf-angka').forEach(function (input) {
            input.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^a-zA-Z0-9\s']/g, '');
            });
        });

        // 4. Validasi Format RT/RW
        document.querySelectorAll('.format-rtrw').forEach(function (input) {
            input.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9\/\-]/g, '');
            });
        });
        checkStatusPindahan();
    });

    // Fungsi bawaan untuk menyembunyikan/menampilkan section pindahan
    function checkStatusPindahan() {
        var statusField = document.getElementById("status_santri");
        if(statusField) {
            var status = statusField.value;
            var section = document.getElementById("section-pindahan");
            if (section) {
                if (status === "PINDAHAN") {
                    section.style.display = "block";
                } else {
                    section.style.display = "none";
                }
            }
        }
    }
</script>
</body>
</html>