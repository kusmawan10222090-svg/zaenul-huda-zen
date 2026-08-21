<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=1200">
    <title>Pengaturan Pengumuman - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .dashboard-header { background: #ffffff; border-bottom: 1px solid #dee2e6; }
        .config-card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
        
        /* Navigasi Kiri Super Rapat */
        .nav-pills .nav-link { 
            color: #146c43; 
            font-weight: 500; 
            transition: all 0.1s ease-in-out; 
            border-radius: 6px;
            padding-top: 4px !important;    
            padding-bottom: 4px !important; 
            margin-bottom: 2px !important;  
        }
        .nav-pills .nav-link:hover { background-color: #e8f5e9; color: #146c43; }
        .nav-pills .nav-link.active { background-color: #198754 !important; color: #ffffff !important; }
        .sidebar-menu { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); height: fit-content; position: sticky; top: 15px; }
        
        /* Custom Input & Form agar Melekat Dekat Banget */
        .form-control:focus { border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25); }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<!-- JUDUL PALING ATAS DARI KIRI SAMPAI KANAN FULL -->
<div class="dashboard-header w-100 py-3 px-4 mb-3 shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center container-fluid">
        <div>
            <h4 class="fw-bold text-success mb-0 text-uppercase tracking-wide" style="font-size: 1.2rem;">
                <i class="bi bi-gear-fill me-2"></i> KONTROL PENGUMUMAN PENDAFTARAN SANTRI BARU
            </h4>
            <p class="text-muted small mb-0" style="font-size: 0.8rem;">Atur status publikasi saklar beserta isi konten informasi pengumuman santri baru.</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="/dashboard" class="btn btn-light btn-sm text-success fw-bold rounded-3 px-3 border py-1">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="container-fluid px-3">
    
    @if(session('berhasil'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 py-2 px-3 mb-3" role="alert" style="font-size: 0.85rem;">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-6"></i>
                <div><strong>Berhasil!</strong> {{ session('berhasil') }}</div>
            </div>
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- LAYOUT UTAMA: SIDEBAR KIRI & KONTEN KANAN SEJAJAR -->
    <div class="row g-3">
        
        <!-- SIDEBAR MENU KIRI (SUPER RAPAT) -->
        <div class="col-12 col-md-4 col-lg-3">
            <div class="sidebar-menu p-2 border">
                <div class="px-2 py-1 mb-1 border-bottom text-center">
                    <span class="fw-bold text-secondary small text-uppercase tracking-wider" style="font-size: 0.72rem;"><i class="bi bi-list-task me-1"></i> Navigasi Menu</span>
                </div>
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active text-start small" id="tab-informasi-nav" data-bs-toggle="pill" data-bs-target="#panel-informasi" type="button" role="tab" aria-controls="panel-informasi" aria-selected="true"><i class="bi bi-info-circle me-2"></i>Informasi Daftar Ulang</button>
                    <!-- MENU BARU: PANDUAN TES KITAB (KHUSUS PINDAHAN) -->
                    <button class="nav-link text-start small" id="tab-kitab-nav" data-bs-toggle="pill" data-bs-target="#panel-kitab" type="button" role="tab" aria-controls="panel-kitab" aria-selected="false"><i class="bi bi-book me-2"></i>Panduan Tes Kitab (Pindahan)</button>
                    <button class="nav-link text-start small" id="tab-jadwal-nav" data-bs-toggle="pill" data-bs-target="#panel-jadwal" type="button" role="tab" aria-controls="panel-jadwal" aria-selected="false"><i class="bi bi-calendar-event me-2"></i>Jadwal Daftar Ulang</button>
                    <button class="nav-link text-start small" id="tab-syarat-nav" data-bs-toggle="pill" data-bs-target="#panel-syarat" type="button" role="tab" aria-controls="panel-syarat" aria-selected="false"><i class="bi bi-file-earmark-check me-2"></i>Persyaratan</button>
                    <button class="nav-link text-start small" id="tab-peralatan-nav" data-bs-toggle="pill" data-bs-target="#panel-peralatan" type="button" role="tab" aria-controls="panel-peralatan" aria-selected="false"><i class="bi bi-box-seam-fill me-2"></i>Daftar Perlengkapan</button>
                    <button class="nav-link text-start small" id="tab-aturan-nav" data-bs-toggle="pill" data-bs-target="#panel-aturan" type="button" role="tab" aria-controls="panel-aturan" aria-selected="false"><i class="bi bi-shield-exclamation me-2"></i>Peraturan Pondok</button>
                    <button class="nav-link text-start small" id="tab-masuk-nav" data-bs-toggle="pill" data-bs-target="#panel-masuk" type="button" role="tab" aria-controls="panel-masuk" aria-selected="false"><i class="bi bi-door-open me-2"></i>Jadwal Masuk</button>
                    <button class="nav-link text-start small" id="tab-kontak-nav" data-bs-toggle="pill" data-bs-target="#panel-kontak" type="button" role="tab" aria-controls="panel-kontak" aria-selected="false"><i class="bi bi-telephone me-2"></i>Kontak Panitia</button>
                </div>
            </div>
        </div>

        <!-- AREA FORM & KONTEN KANAN (SEJAJAR DI KANAN SIDEBAR) -->
        <div class="col-12 col-md-8 col-lg-9">
            <form action="{{ route('admin.update-saklar') }}" method="POST">
                @csrf
                
                <div class="config-card p-3 border">
                    
                    <!-- SAKLAR UTAMA -->
                    <div class="p-2 bg-light rounded-3 border mb-2">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="status_pengumuman" id="switchPengumuman" value="buka" 
                                {{ (isset($status_saklar) && $status_saklar == 'buka') ? 'checked' : '' }} style="cursor: pointer; transform: scale(1.05);">
                                <label class="form-check-label fw-bold text-success ms-2 small" for="switchPengumuman" style="cursor: pointer;">Status Publikasi: Buka Pengumuman Kelulusan</label>
                            </div>
                            <span class="text-muted m-0" style="font-size: 0.75rem;">Calon santri dapat melihat pengumuman & informasi di bawah ini jika diaktifkan.</span>
                        </div>
                    </div>

                    <!-- AREA TEXTAREA EDIT KONTEN -->
                    <div class="p-2 bg-light border rounded-3">
                        <div class="tab-content" id="v-pills-tabContent">
                            
                            <!-- PANEL 1: INFORMASI DAFTAR ULANG -->
                            <div class="tab-pane fade show active" id="panel-informasi" role="tabpanel" aria-labelledby="tab-informasi-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Isi Informasi Daftar Ulang </label>
                                <textarea name="text_informasi" class="form-control border-secondary-subtle small style-scroll" rows="8" style="font-size: 0.85rem;" placeholder="Ketik panduan atau info umum awal prosedur daftar ulang santri disini...">{{ $setting->text_informasi ?? $konten['text_informasi'] ?? '' }}</textarea>
                            </div>

                            <!-- PANEL BARU: PANDUAN TES KITAB (KHUSUS PINDAHAN) -->
                            <div class="tab-pane fade" id="panel-kitab" role="tabpanel" aria-labelledby="tab-kitab-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Panduan Ujian Kitab Kuning (Khusus Santri Pindahan)</label>
                                <textarea name="text_tes_kitab" class="form-control border-secondary-subtle small" rows="8" style="font-size: 0.85rem;" placeholder="Ketik rincian materi, bab, atau nama kitab kuning yang diujikan untuk santri pindahan...">{{ $setting->text_tes_kitab ?? $konten['text_tes_kitab'] ?? '' }}</textarea>
                            </div>

                            <!-- PANEL 2: JADWAL -->
                            <div class="tab-pane fade" id="panel-jadwal" role="tabpanel" aria-labelledby="tab-jadwal-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Jadwal Daftar Ulang</label>
                                <textarea name="text_jadwal" class="form-control border-secondary-subtle small" rows="8" style="font-size: 0.85rem;" placeholder="Ketik rincian tanggal penting daftar ulang...">{{ $setting->text_jadwal ?? $konten['text_jadwal'] ?? '' }}</textarea>
                            </div>

                            <!-- PANEL 3: SYARAT -->
                            <div class="tab-pane fade" id="panel-syarat" role="tabpanel" aria-labelledby="tab-syarat-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Persyaratan Dokumen</label>
                                <textarea name="text_syarat" class="form-control border-secondary-subtle small" rows="8" style="font-size: 0.85rem;" placeholder="Ketik berkas apa saja yang wajib dibawa/dikumpulkan...">{{ $setting->text_syarat ?? $konten['text_syarat'] ?? '' }}</textarea>
                            </div>

                            <!-- PANEL 5: PERALATAN -->
                            <div class="tab-pane fade" id="panel-peralatan" role="tabpanel" aria-labelledby="tab-peralatan-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Daftar Perlengkapan Bawaan</label>
                                <textarea name="text_perlengkapan" class="form-control border-secondary-subtle small" rows="8" style="font-size: 0.85rem;" placeholder="Ketik daftar barang/pakaian yang wajib dibawa oleh santri baru...">{{ $setting->text_perlengkapan ?? $konten['text_perlengkapan'] ?? '' }}</textarea>
                            </div>

                            <!-- PANEL 6: ATURAN -->
                            <div class="tab-pane fade" id="panel-aturan" role="tabpanel" aria-labelledby="tab-aturan-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Peraturan & Tata Tertib</label>
                                <textarea name="text_peraturan" class="form-control border-secondary-subtle small" rows="8" style="font-size: 0.85rem;" placeholder="Ketik tata tertib pondok pesantren...">{{ $setting->text_peraturan ?? $konten['text_peraturan'] ?? '' }}</textarea>
                            </div>

                            <!-- PANEL 7: MASUK -->
                            <div class="tab-pane fade" id="panel-masuk" role="tabpanel" aria-labelledby="tab-masuk-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Jadwal Kedatangan Santri</label>
                                <textarea name="text_masuk_pondok" class="form-control border-secondary-subtle small" rows="8" style="font-size: 0.85rem;" placeholder="Ketik info tanggal masuk asrama pondok pertama kali...">{{ $setting->text_masuk_pondok ?? $konten['text_masuk_pondok'] ?? '' }}</textarea>
                            </div>

                            <!-- PANEL 8: KONTAK -->
                            <div class="tab-pane fade" id="panel-kontak" role="tabpanel" aria-labelledby="tab-kontak-nav">
                                <label class="form-label fw-bold text-success small mb-1"><i class="bi bi-pencil-square me-1"></i> Edit Nomor Hubung Customer Service</label>
                                <textarea name="text_kontak" class="form-control border-secondary-subtle small" rows="8" style="font-size: 0.85rem;" placeholder="Ketik info kontak / nomor WhatsApp panitia PSB...">{{ $setting->text_kontak ?? $konten['text_kontak'] ?? '' }}</textarea>
                            </div>

                        </div>
                    </div>

                    <!-- TOMBOL SIMPAN -->
                    <button type="submit" class="btn btn-success fw-bold w-100 rounded-3 py-2 shadow-sm mt-2 small" style="font-size: 0.9rem;">
                        <i class="bi bi-save me-1"></i> Simpan Saklar & Isi Pengumuman
                    </button>
                </div>
            </form> 
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>