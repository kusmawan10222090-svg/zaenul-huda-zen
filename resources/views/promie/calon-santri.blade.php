@extends('layouts.app')

@section('title', 'Data Calon Santri Baru - Management Santri')

@section('content')
<style>
    /* --- CSS TAMBAHAN UNTUK DROPDOWN --- */
    .dropdown-menu {
        display: none !important;
    }
    .dropdown.show .dropdown-menu {
        display: block !important;
    }
    /* ----------------------------------- */

    /* HIDE NAVBAR JIKA DIPERLUKAN UNTUK MODE PENCETAKAN/FULLSCREEN */
    nav, .navbar, header, #app > nav, div[class*="navbar"], nav[class*="navbar"] {
        display: none !important;
    }

    /* KUSTOMISASI TIPOGRAFI */
    .font-inter {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
    
    /* WIDGET & CONTAINER TABEL */
    .table-container-custom {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        overflow-x: auto;
        background-color: rgb(246, 253, 250);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .table-custom {
        border-collapse: collapse !important;
        width: 100% !important;
    }

    /* HEADER TABEL NUANSA ISLAMI (HIJAU TUA) */
    .table-custom-thead {
        background-color: #15803d !important;
        border-bottom: 3px solid #166534 !important;
    }

    .table-custom-thead th {
        color: #ffffff !important;
        font-weight: 700 !important;
        font-size: 0.78rem !important;
        text-align: center !important;
        padding: 8px 6px !important;
        border: 1px solid #166534 !important;
        white-space: nowrap !important;
    }

    /* BODY TABEL - DIJADIKAN LEBIH RAPAT & KECIL */
    .table-custom-body td {
        border: 1px solid #cbd5e1 !important;
        padding: 6px 8px !important; 
        color: #111827 !important;
        font-size: 0.75rem !important;
        vertical-align: middle !important;
        white-space: nowrap !important;
    }

    .table-custom-body tr:hover {
        background-color: #f0fdf4 !important;
    }

    /* IDENTITAS SANTRI */
    .text-nama-santri {
        font-weight: 700 !important;
        color: #111827 !important;
    }

    .text-nik-santri {
        font-weight: 700 !important;
        font-family: 'SF Mono', SFMono-Regular, Consolas, monospace !important;
        letter-spacing: 0.1px;
    }

    .text-email-santri {
        font-weight: 600 !important;
    }

    /* BADGE PROGRES SELEKSI */
    .badge-progres-item {
        font-size: 0.68rem !important;
        padding: 2px 0 !important;
        font-weight: 800 !important;
        border-radius: 4px !important;
        width: 24px !important;
        height: 21px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border: 1.5px solid #cbd5e1 !important;
        flex-shrink: 0 !important;
    }
    
    /* BADGE STATUS UMUM */
    .badge-status-custom {
        font-size: 0.7rem !important;
        padding: 3px 6px !important;
        font-weight: 700 !important;
        border-radius: 4px !important;
        display: inline-block !important;
        text-align: center !important;
    }

    /* TOMBOL AKSI */
    .btn-action-stack .btn {
        font-size: 0.7rem !important;
        padding: 4px 10px !important;
        font-weight: 700 !important;
        border-radius: 5px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 4px;
        white-space: nowrap !important;
        transition: all 0.2s;
    }
    
    .btn-action-stack .btn-success {
        background-color: #16a34a !important;
        border: none !important;
    }

    .btn-action-stack .btn-success:hover {
        background-color: #15803d !important;
    }

    /* TOMBOL KEMBALI */
    .btn-back-admin {
        background-color: #ffffff;
        color: #15803d;
        border: 2px solid #15803d;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        white-space: nowrap;
    }

    .btn-back-admin:hover {
        background-color: #15803d;
        color: #ffffff;
    }
</style>

<div class="card table-card p-3 border-0 shadow-sm rounded-4 bg-white font-inter" style="max-width: 1450px; margin: 1.5rem auto;">
    
    <!-- HEADER UTAMA -->
    <div class="row align-items-center mb-3 pb-2 border-bottom" style="border-color: #cbd5e1 !important;">
        <div class="col-md-3 d-flex justify-content-start mb-2 mb-md-0">
            <a href="{{ url('/dashboard') }}" class="btn-back-admin">
                <i class="bi bi-arrow-left" style="-webkit-text-stroke: 0.5px;"></i> 
                Kembali
            </a>
        </div>
        
        <div class="col-md-6 text-center">
            <h5 class="fw-bold m-0" style="font-size: 1.25rem; color: #15803d;">
                Data & Konfirmasi Formulir Pendaftaran Calon Santri
            </h5>
            <div class="mt-1">
                <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.75rem;">
                    Jumlah data: <span class="text-dark fw-bolder">{{ $statistik['total'] ?? (isset($calon_santri) ? (method_exists($calon_santri, 'total') ? $calon_santri->total() : count($calon_santri)) : 0) }}</span>
                </span>
            </div>
        </div>
        <div class="col-md-3 d-none d-md-block"></div>
    </div>
    
    <div class="table-responsive table-container-custom">
        <table class="table table-custom mb-0">
            <thead>
                <tr class="table-custom-thead">
                    <th scope="col" class="notranslate" translate="no" style="width: 3%">No.</th>
                    <th scope="col" style="text-align: left !important;">Nama Lengkap</th>
                    <th scope="col" class="notranslate" translate="no" style="width: 10%">No. Peserta</th>
                    <th scope="col" style="text-align: left !important; width: 10%">NIK</th>
                    <th scope="col" style="text-align: left !important;">Alamat Email</th>
                    <th scope="col" style="width: 8%">Tipe Santri</th>
                    <th scope="col" style="width: 9%">Tgl Daftar</th>
                    <th scope="col" style="width: 9%">Berkas</th>
                    <th scope="col" style="width: 11%">Verifikasi Kartu</th>
                    <th scope="col" style="width: 11%">Progres Seleksi</th>
                    <th scope="col" style="width: 7%">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-custom-body">
                @forelse($calon_santri as $key => $row)
                    @php
                        $isPindahan = (isset($row->status_santri) && strtolower($row->status_santri) === 'pindahan') || 
                                      (isset($row->jenis_pendaftaran) && strtolower($row->jenis_pendaftaran) === 'pindahan') || 
                                      (isset($row->program) && str_contains(strtolower($row->program), 'pindahan')) ||
                                      (!empty($row->nama_pesantren_asal));
                        
                        $tahunDaftar = isset($row->created_at) ? $row->created_at->format('Y') : date('Y');
                        $noPesertaDefault = 'PSB-' . $tahunDaftar . '-' . str_pad($row->id, 4, '0', STR_PAD_LEFT);
                    @endphp
                    <tr>
                        <td class="text-center fw-bold notranslate" translate="no">
                            {{ method_exists($calon_santri, 'currentPage') ? ($calon_santri->currentPage() - 1) * $calon_santri->perPage() + $loop->iteration : $key + 1 }}
                        </td>
                        <td class="text-nama-santri text-capitalize" style="text-align: left !important;">
                            {{ $row->nama_lengkap ?? $row->nama }}
                        </td>
                        <td class="text-center text-nik-santri notranslate" translate="no">
                            {{ $row->nomor_peserta ?? $row->no_peserta ?? $noPesertaDefault }}
                        </td>
                        <td class="text-nik-santri notranslate" translate="no" style="text-align: left !important;">
                            {{ $row->nik ?? $row->nomor_nik ?? '-' }}
                        </td>
                        <td class="text-email-santri notranslate" translate="no" style="text-align: left !important;">
                            {{ $row->email ?? $row->email_santri ?? '-' }}
                        </td>
                        <td class="text-center">
                            @if(isset($row->status_santri) && strtoupper(trim($row->status_santri)) == 'PINDAHAN')
                                <span class="fw-bold" style="color: #08762e;">PINDAHAN</span>
                            @else
                                <span class="fw-bold" style="color: #f90808;">BARU</span>
                            @endif
                        </td>
                        <td class="text-center text-secondary fw-bold">
                            {{ $row->tanggal_daftar_pesantren ? date('d-m-Y', strtotime($row->tanggal_daftar_pesantren)) : '-' }}
                        </td>
                        <td class="text-center">
                            @php $statusBerkas = strtolower($row->status ?? 'pending'); @endphp
                            @if($statusBerkas == 'disetujui')
                                <span class="badge bg-success-subtle text-success border border-success badge-status-custom notranslate" translate="no">Disetujui</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning badge-status-custom notranslate" translate="no">Belum Disetujui</span>
                            @endif
                        </td>
                        <!-- KODE BARU (SINKRON DENGAN SCANNER) -->
<td class="text-center align-middle">
    @php
        // Mengambil nilai status_kartu atau status_verifikasi atau status
        $statusVal = $row->status_kartu ?? $row->status_verifikasi ?? $row->status ?? 'belum';
        $isVerif   = in_array(strtolower($statusVal), ['sudah', 'sudah_scan', 'terverifikasi']);
    @endphp

    @if($isVerif)
        <span class="badge bg-success px-2 py-1">Sudah</span>
    @else
        <span class="badge bg-secondary px-2 py-1">Belum</span>
    @endif
</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center align-items-center flex-row flex-nowrap">
                                <span class="badge badge-progres-item notranslate {{ strtolower($row->status_administrasi ?? '') == 'lulus' ? 'bg-success text-white border-success' : 'bg-light text-muted border-secondary opacity-50' }}" translate="no" title="Administrasi">AD</span>
                                <span class="badge badge-progres-item notranslate {{ strtolower($row->status_tes_quran ?? '') == 'lulus' ? 'bg-success text-white border-success' : 'bg-light text-muted border-secondary opacity-50' }}" translate="no" title="Ujian Qur'an">QR</span>
                                <span class="badge badge-progres-item notranslate {{ strtolower($row->status_tes_wawancara ?? '') == 'lulus' ? 'bg-success text-white border-success' : 'bg-light text-muted border-secondary opacity-50' }}" translate="no" title="Ujian Wawancara">WW</span>
                                @if($isPindahan)
                                    <span class="badge badge-progres-item notranslate {{ strtolower($row->status_tes_kitab ?? '') == 'lulus' ? 'bg-success text-white border-success' : 'bg-light text-muted border-secondary opacity-50' }}" translate="no" title="Ujian Kitab">KB</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-action-stack">
                                <a href="{{ url('/detail-santri/' . $row->id) }}" class="btn btn-success text-white">
                                    <i class="bi bi-clipboard2-check"></i> Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center py-4 bg-light-subtle fw-bold" style="font-size: 1rem;">
                            <i class="bi bi-folder-x d-block mb-1 text-success" style="font-size: 2.5rem;"></i>
                            <span class="text-muted">Belum ada data calon santri terdaftar.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if(method_exists($calon_santri, 'links'))
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="text-secondary small fw-bold" style="font-size: 0.85rem;">
                Menampilkan {{ $calon_santri->firstItem() ?? 0 }} sampai {{ $calon_santri->lastItem() ?? 0 }} dari {{ $calon_santri->total() }} santri
            </div>
            <div class="shadow-sm rounded border border-light">
                {{ $calon_santri->links() }}
            </div>
        </div>
    @endif
</div>
@endsection