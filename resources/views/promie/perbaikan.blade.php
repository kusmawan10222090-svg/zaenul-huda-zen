<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Formulir Perbaikan Berkas Santri - Ponpes Zaenul Huda</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { 
            background: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
            padding: 30px 0;
        }
        .card-portal {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #146c43;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 6px;
            margin-top: 30px;
            margin-bottom: 20px;
        }
        .text-header-pesantren {
            color: #146c43;
        }
        .admin-contact {
            background-color: #f8f9fa;
            border-left: 4px solid #198754;
            padding: 12px;
            border-radius: 0 8px 8px 0;
            font-size: 13px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                @if(session('sukses'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                        <span>✨ <strong>Berhasil!</strong> {{ session('sukses') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Menampilkan Catatan Revisi dari Admin Jika Ada -->
                @if(!empty($santri->catatan_revisi))
                    <div class="alert alert-warning border-start border-4 border-warning rounded-3 shadow-sm mb-4" role="alert">
                        <div class="d-flex">
                            <div class="me-2"><i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i></div>
                            <div>
                                <strong>Catatan Koreksi Panitia:</strong>
                                <p class="mb-0 mt-1 text-secondary italic">"{{ $santri->catatan_revisi }}"</p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card card-portal p-4 p-md-5 bg-white shadow-sm">
                    
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-header-pesantren m-0 text-uppercase">Formulir Perbaikan Data &amp; Berkas</h4>
                        <h5 class="fw-semibold text-secondary mb-3">Pondok Pesantren Zaenul Huda TA 2026-2027</h5>
                        
                        <div class="row g-2 justify-content-center text-start mt-2">
                            <div class="col-md-5">
                                <div class="admin-contact">
                                    <i class="bi bi-person-badge-fill text-success me-1"></i> <strong>Admin/Staf:</strong><br>
                                    Ust. Fahmi Falahudin (+62 858-7137-2704)
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="admin-contact">
                                    <i class="bi bi-person-badge-fill text-success me-1"></i> <strong>Admin/Staf:</strong><br>
                                    Ustdz. Zamzam Nafisatul Fu'adah (+62 821-2006-1346)
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Action mengarah ke URL post perbaikan berkas -->
                    <form action="{{ url('/santri/perbaikan/' . $santri->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-section-title text-uppercase"><i class="bi bi-person-fill me-2"></i> I. Data Pribadi Santri</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Nama Lengkap*</label>
                                <input type="text" name="nama" class="form-control hanya-huruf" value="{{ $santri->nama ?? '' }}" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Jenis Kelamin*</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="" disabled>-- Pilih Jenis Kelamin --</option>
                                    <option value="LAKI-LAKI" {{ ($santri->jenis_kelamin ?? '') == 'LAKI-LAKI' ? 'selected' : '' }}>LAKI-LAKI</option>
                                    <option value="PEREMPUAN" {{ ($santri->jenis_kelamin ?? '') == 'PEREMPUAN' ? 'selected' : '' }}>PEREMPUAN</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Agama*</label>
                                <input type="text" name="agama" class="form-control hanya-huruf" value="{{ $santri->agama ?? 'Islam' }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Tempat Lahir*</label>
                                <input type="text" name="tempat_lahir" class="form-control hanya-huruf" value="{{ $santri->tempat_lahir ?? '' }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Tanggal Lahir*</label>
                                <input type="date" name="tanggal_lahir" class="form-control hanya-angka" value="{{ $santri->tanggal_lahir ?? '' }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Cita-Cita*</label>
                                <input type="text" name="cita_cita" class="form-control hanya-huruf" value="{{ $santri->cita_cita ?? '' }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Hobi*</label>
                                <input type="text" name="hobi" class="form-control hanya-huruf" value="{{ $santri->hobi ?? '' }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Nomor KK*</label>
                                <input type="text" name="nomor_kk" class="form-control hanya-angka" value="{{ $santri->nomor_kk ?? '' }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Nomor NIK*</label>
                                <input type="text" name="nomor_nik" class="form-control hanya-angka" value="{{ $santri->nomor_nik ?? '' }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Jumlah Saudara*</label>
                                <select name="jumlah_saudara" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @for ($i = 1; $i <= 20; $i++)
                                    <option value="{{ $i }}" {{ old('jumlah_saudara', $santri->jumlah_saudara ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                                <option value="Lainnya" {{ old('jumlah_saudara', $santri->jumlah_saudara ?? '') == 'Lainnya' ? 'selected' : '' }}>Yang lain :</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Anak Ke*</label>
                                <select name="anak_ke" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @for ($i = 1; $i <= 10 ; $i++)
                                        <option value="{{ $i }}" {{ old('anak_ke', $santri->anak_ke ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                    <option value="Yang lain" {{ old('anak_ke',     $santri->anak_ke ?? '') == 'Yang lain' ? 'selected' : '' }}>Yang lain</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">No HP Santri*</label>
                                <input type="text" name="no_hp" class="form-control hanya-angka" value="{{ $santri->no_hp ?? '' }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Email Santri*</label>
                                <input type="email" name="email_santri" class="form-control hanya-angka" value="{{ $santri->email_santri ?? '' }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Asal Sekolah*</label>
                                <input type="text" name="asal_sekolah" class="form-control hanya-huruf" value="{{ $santri->asal_sekolah ?? '' }}" required>
                                <div class="form-text text-muted" style="font-size: 11px;">Pendidikan terakhir berdasarkan jenjang pendidikan yang sudah ditempuh atau selesai.</div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold small text-muted">Tanggal Daftar Pesantren*</label>
                                <input type="date" name="tanggal_daftar" class="form-control hanya-angka" value="{{ $santri->tanggal_daftar ?? date('Y-m-d') }}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold small text-muted">Yang Membiayai*</label>
                                <select name="yang_membiayai" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    <option value="Orang tua" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Orang tua' ? 'selected' : '' }}>Orang tua</option>
                                    <option value="Wali/Orang tua asuh" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Wali/Orang tua asuh' ? 'selected' : '' }}>Wali/Orang tua asuh</option>
                                    <option value="Tanggung Sendiri" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Tanggung Sendiri' ? 'selected' : '' }}>Tanggung Sendiri</option>
                                    <option value="Lainnya" {{ old('yang_membiayai', $santri->yang_membiayai ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-section-title text-uppercase"><i class="bi bi-geo-alt-fill me-2"></i> II. Alamat Domisili / Asal Santri</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Provinsi*</label>
                                <input type="text" name="provinsi_santri" class="form-control hanya-huruf" value="{{ old('provinsi_santri', $santri->provinsi ?? '') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Kabupaten/Kota*</label>
                                <input type="text" name="kabupaten_kota_santri" class="form-control hanya-huruf" value="{{ old('kabupaten_kota_santri', $santri->kabupaten_kota ?? '') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Kecamatan*</label>
                                <input type="text" name="kecamatan_santri" class="form-control hanya-huruf" value="{{ old('kecamatan_santri', $santri->kecamatan ?? '') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Desa/Kelurahan*</label>
                                <input type="text" name="desa_santri" class="form-control hanya-huruf" value="{{ old('desa_santri', $santri->desa_kelurahan ?? '') }}" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small text-muted">Alamat Kampung/Dusun DLL*</label>
                                <input type="text" name="alamat_santri" class="form-control hanya-huruf" value="{{ old('alamat_santri', $santri->alamat_kampung ?? '') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold small text-muted">RT/RW*</label>
                                <input type="text" name="rtrw_santri" class="form-control hanya-angka" value="{{ old('rtrw_santri', $santri->rt_rw ?? '') }}" placeholder="Contoh: 002/005" required>
                            </div>
                        </div>

                        <div class="form-section-title text-uppercase"><i class="bi bi-gender-male me-2"></i> III. Data Ayah Kandung</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Nama Ayah*</label>
                                <input type="text" name="nama_ayah" class="form-control hanya-huruf" value="{{ $santri->nama_ayah ?? '' }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Pekerjaan*</label>
                                <input type="text" name="pekerjaan_ayah" class="form-control hanya-huruf" value="{{ $santri->pekerjaan_ayah ?? '' }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Penghasilan Rata-Rata Perbulan*</label>
                                <select name="penghasilan_ayah" class="form-select" required>
                                    <option value="" disabled>-- Pilih Penghasilan --</option>
                                    <option value="Rp. 500.000" {{ ($santri->penghasilan_ayah ?? '') == 'Rp. 500.000' ? 'selected' : '' }}>Rp. 500.000</option>
                                    <option value="Rp. 1.000.000" {{ ($santri->penghasilan_ayah ?? '') == 'Rp. 1.000.000' ? 'selected' : '' }}>Rp. 1.000.000</option>
                                    <option value="Rp. 2.000.000" {{ ($santri->penghasilan_ayah ?? '') == 'Rp. 2.000.000' ? 'selected' : '' }}>Rp. 2.000.000</option>
                                    <option value="Rp. 3.000.000" {{ ($santri->penghasilan_ayah ?? '') == 'Rp. 3.000.000' ? 'selected' : '' }}>Rp. 3.000.000</option>
                                    <option value="Rp. 4.000.000 Keatas" {{ ($santri->penghasilan_ayah ?? '') == 'Rp. 4.000.000 Keatas' ? 'selected' : '' }}>Rp. 4.000.000 Keatas</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-section-title text-uppercase"><i class="bi bi-gender-female me-2"></i> IV. Data Ibu Kandung</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Nama Ibu*</label>
                                <input type="text" name="nama_ibu" class="form-control hanya-huruf" value="{{ $santri->nama_ibu ?? '' }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Pekerjaan</label>
                                <input type="text" name="pekerjaan_ibu" class="form-control hanya-huruf" value="{{ $santri->pekerjaan_ibu ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Penghasilan Perbulan*</label>
                                <select name="penghasilan_ibu" class="form-select" required>
                                    <option value="" disabled>-- Pilih Penghasilan Ibu --</option>
                                    <option value="Kurang dari Rp. 500.000" {{ ($santri->penghasilan_ibu ?? '') == 'Kurang dari Rp. 500.000' ? 'selected' : '' }}>Kurang dari Rp. 500.000</option>
                                    <option value="Rp. 1.000.000" {{ ($santri->penghasilan_ibu ?? '') == 'Rp. 1.000.000' ? 'selected' : '' }}>Rp. 1.000.000</option>
                                    <option value="Rp. 2.000.000" {{ ($santri->penghasilan_ibu ?? '') == 'Rp. 2.000.000' ? 'selected' : '' }}>Rp. 2.000.000</option>
                                    <option value="Rp. 3.000.000" {{ ($santri->penghasilan_ibu ?? '') == 'Rp. 3.000.000' ? 'selected' : '' }}>Rp. 3.000.000</option>
                                    <option value="Lebih dari Rp. 4.000.000" {{ ($santri->penghasilan_ibu ?? '') == 'Lebih dari Rp. 4.000.000' ? 'selected' : '' }}>Lebih dari Rp. 4.000.000</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Nomor HP Orang Tua</label>
                                <input type="text" name="no_hp_ortu" class="form-control hanya-angka" value="{{ $santri->no_hp_ortu ?? '' }}">
                            </div>
                        </div>

                        {{-- ================= BOX SECTION V. STATUS PENDAFTARAN ================= --}}
<div class="form-section-title text-uppercase"><i class="bi bi-card-checklist me-2"></i> V. Status Pendaftaran</div>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold small text-muted">Status Santri (Pilih Jenis Pendaftaran)*</label>
        <select name="status_pendaftaran" id="status_pendaftaran" class="form-select" required>
            <option value="" disabled {{ !isset($santri->status_pendaftaran) ? 'selected' : '' }}>-- Pilih Status Pendaftaran --</option>
            <option value="BARU" {{ old('status_pendaftaran', $santri->status_pendaftaran ?? '') == 'BARU' ? 'selected' : '' }}>BARU (Pertama Kali Mondok)</option>
            <option value="PINDAHAN" {{ old('status_pendaftaran', $santri->status_pendaftaran ?? '') == 'PINDAHAN' ? 'selected' : '' }}>PINDAHAN (Dari Pesantren Lain)</option>
        </select>
    </div>
</div>

<!-- Pastikan di dalam <form> -->
<div class="mb-3">
    <label for="nama_pesantren_asal" class="form-label">Nama Pesantren Asal</label>
    <input type="text" name="nama_pesantren_asal" id="nama_pesantren_asal" 
           class="form-control hanya-huruf" 
           value="{{ old('nama_pesantren_asal', $santri->nama_pesantren_asal) }}">
</div>

<div class="mb-3">
    <label for="alamat_pesantren_asal" class="form-label">Alamat Pesantren Asal</label>
    <input type="text" name="alamat_pesantren_asal" id="alamat_pesantren_asal" 
           class="form-control hanya-huruf" 
           value="{{ old('alamat_pesantren_asal', $santri->alamat_pesantren_asal) }}">
</div>

<div class="mb-3">
    <label for="alasan_pindah" class="form-label">Alasan Pindah</label>
    <textarea name="alasan_pindah" id="alasan_pindah" class="form-control hanya-huruf">{{ old('alasan_pindah', $santri->alasan_pindah) }}</textarea>
</div>
                        <div class="form-section-title text-uppercase mt-4"><i class="bi bi-file-earmark-arrow-up-fill me-2"></i> VI. Verifikasi Berkas &amp; Kode Pos</div>
                        <div class="row g-3">
                            <!-- KODE POS -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Kode Pos Domisili*</label>
                                <input type="text" name="kode_pos" class="form-control hanya-angka" value="{{ $santri->kode_pos ?? '' }}" maxlength="5" required>
                                <div class="form-text text-muted" style="font-size: 11px;">Masukkan 5 digit nomor kode pos tempat tinggal saat ini.</div>
                            </div>
            
                            <!-- UPLOAD KARTU KELUARGA -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Upload Kartu Keluarga Baru </label>
                                <input type="file" name="upload_kartu_keluarga" class="form-control @error('upload_kartu_keluarga') is-invalid @enderror" accept="image/*">
                                <div class="form-text text-muted" style="font-size: 12px;">Upload 1 file berupa Gambar (JPG/PNG) atau PDF. Maks 10 MB.</div>
                                
                                @error('upload_kartu_keluarga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if(!empty($santri->upload_kartu_keluarga))
                                    <div class="mt-2 p-2 bg-light rounded border d-flex align-items-center gap-2" style="font-size: 11px;">
                                        <i class="bi bi-file-earmark-image text-success fs-5"></i>
                                        <div>
                                            <span class="text-muted d-block">Berkas KK saat ini:</span>
                                            <a href="{{ asset('uploads/kk/' . $santri->upload_kartu_keluarga) }}" target="_blank" class="fw-bold text-decoration-none text-success">
                                                <i class="bi bi-eye-fill"></i> Lihat KK Saat Ini
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- UPLOAD PAS FOTO -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">UPLOAD PAS FOTO FORMAL (3X4)*</label>
                                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept=".jpg,.jpeg,.png" 
                                    {{ (empty($santri->foto) || $santri->foto == '-') ? 'required' : '' }}>
                                    
                                <div class="form-text text-muted" style="font-size: 11px;">Foto otomatis terpasang di Kartu Peserta. Gunakan rasio formal.</div>
                                
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if(!empty($santri->foto) && $santri->foto !== '-')
                                    <div class="mt-2 p-2 bg-light rounded border d-flex align-items-center gap-2" style="font-size: 11px;">
                                        <i class="bi bi-person-bounding-box text-primary fs-5"></i>
                                        <div>
                                            <span class="text-muted d-block">Pas foto saat ini:</span>
                                            <a href="{{ asset('uploads/foto/' . $santri->foto) }}" target="_blank" class="fw-bold text-decoration-none text-primary">
                                                <i class="bi bi-eye-fill"></i> Lihat Foto Saat Ini
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="mt-2 p-2 rounded border border-danger d-flex align-items-center gap-2 text-danger" style="font-size: 11px; background-color: #fff5f5;">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        <div>
                                            <span class="fw-bold d-block">Foto Belum Tersedia</span>
                                            Silakan pilih berkas foto formal untuk melanjutkan pendaftaran.
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- TOMBOL AKSI -->
                        <div class="row mt-5">
                            <div class="col-12 text-end d-flex justify-content-end gap-2">
                                <a href="{{ url('/dashboard-calon-santri') }}" class="btn btn-secondary rounded-pill px-4 shadow-sm py-2">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold shadow-sm py-2">
                                    <i class="bi bi-check-circle-fill me-2"></i> Perbarui &amp; Kirim Berkas
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SCRIPT SINKRONISASI OTOMATIS -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectStatus = document.getElementById('status_pendaftaran');
        const containerPindahan = document.getElementById('section-khusus-pindahan');
        const fieldsPindahan = document.querySelectorAll('.field-pindahan');

        function sinkronkanStatusPendaftaran() {
            if (selectStatus.value === 'PINDAHAN') {
                // Tampilkan kontainer tambahan
                containerPindahan.style.display = 'block';
                
                // Tambahkan rule 'required' secara dinamis ke input pindahan
                fieldsPindahan.forEach(field => {
                    field.setAttribute('required', 'required');
                });
            } else {
                // Sembunyikan kontainer tambahan
                containerPindahan.style.display = 'none';
                
                // Hapus rule 'required' agar form bisa disubmit jika memilih BARU
                fieldsPindahan.forEach(field => {
                    field.removeAttribute('required');
                    // Opsional: Kosongkan nilai input jika berpindah ke status BARU
                    if(selectStatus.value === 'BARU') {
                        field.value = '';
                    }
                });
            }
        }

        // Jalankan fungsi saat halaman pertama kali dimuat (menyesuaikan data dari DB/Old Value)
        sinkronkanStatusPendaftaran();

        // Jalankan fungsi setiap kali dropdown status pendaftaran diubah oleh calon santri
        selectStatus.addEventListener('change', sinkronkanStatusPendaftaran);
    });
</script>
