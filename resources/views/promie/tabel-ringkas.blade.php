<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <title>Data Pendaftar - Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="bg-light">
<div class="container my-4">
    
    <div class="card shadow-sm p-4">
        <!-- TOMBOL KEMBALI KE DASHBOARD UTAMA -->
        <div class="mb-3">
            <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">← Kembali </a>
        </div>

        @php $status = request('status'); @endphp

        <!-- ========================================== -->
        <!-- 1. JIKA STATUS = PENDING / MENUNGGU        -->
        <!-- ========================================== -->
        @if($status == 'menunggu')
            <h5><strong>Formulir Belum Diperiksa</strong></h5>
            <hr>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Calon Santri</th>
                            <th>Tanggal Kirim</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td class="text-center fw-bold">{{ $santris->firstItem() + $index }}</td>
                                <td><strong>PSB-2026-{{ str_pad($s->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td class="text-capitalize">{{ $s->nama }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($s->tanggal_daftar_pesantren)->year > 1970 
                                        ? \Carbon\Carbon::parse($s->tanggal_daftar_pesantren)->format('d-m-Y') 
                                        : \Carbon\Carbon::parse($s->created_at)->format('d-m-Y') }}
                                </td>
                                <td><span class="badge bg-warning text-dark">Menunggu Pemeriksaan</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada data formulir yang belum diperiksa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- ========================================== -->
        <!-- 2. JIKA STATUS = DISETUJUI                 -->
        <!-- ========================================== -->
        @elseif($status == 'disetujui')
            <h5><strong>Formulir Disetujui</strong></h5>
            <hr>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Calon Santri</th>
                            <th>Tgl Disetujui</th>
                            <th>Diverifikasi Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td class="text-center fw-bold">{{ $santris->firstItem() + $index }}</td>
                                <td><strong>PSB-2026-{{ str_pad($s->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td class="text-capitalize">{{ $s->nama }}</td>
                                <td>{{ optional($s->updated_at)->format('d-m-Y') }}</td>
                                <td>Admin PSB</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada data pendaftar yang disetujui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- ========================================== -->
        <!-- 3. JIKA STATUS = DITOLAK / PERBAIKAN       -->
        <!-- ========================================== -->
        @elseif($status == 'ditolak' || $status == 'perbaikan')
            <h5><strong>Formulir Butuh Perbaikan</strong></h5>
            <hr>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Calon Santri</th>
                            <th>Kekurangan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td class="text-center fw-bold">{{ $santris->firstItem() + $index }}</td>
                                <td><strong>PSB-2026-{{ str_pad($s->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td class="text-capitalize">{{ $s->nama }}</td>
                                <td class="text-danger">
                                    @if($s->status_berkas == 'revisi' || $s->status_berkas == 'perbaikan')
                                        Berkas Perlu Diperbaiki
                                    @elseif($s->status_administrasi == 'perbaikan')
                                        Administrasi Perlu Diperbaiki
                                    @else
                                        Perlu Perbaikan
                                    @endif
                                </td>
                                <td>{{ optional($s->updated_at)->format('d-m-Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada data pendaftar yang butuh perbaikan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- ========================================== -->
        <!-- 4. JIKA STATUS = SUDAH SCAN QR             -->
        <!-- ========================================== -->
        @elseif($status == 'sudah_scan')
            <h5><strong>Riwayat Scan QR</strong></h5>
            <hr>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Calon Santri</th>
                            <th>Tgl Scan</th>
                            <th>Jam</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td class="text-center fw-bold">{{ $santris->firstItem() + $index }}</td>
                                <td><strong>PSB-2026-{{ str_pad($s->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td class="text-capitalize">{{ $s->nama }}</td>
                                <td>{{ $s->tgl_scan ? \Carbon\Carbon::parse($s->tgl_scan)->translatedFormat('d-m-Y') : '-' }}</td>
                                <td>{{ $s->jam_scan ? \Carbon\Carbon::parse($s->jam_scan)->format('H:i') . ' WIB' : '-' }}</td>
                                <td>Admin PSB</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada data scan yang terdeteksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- ========================================== -->
        <!-- 5. JIKA KOSONG / KARTU TOTAL DIKLIK (SEMUA)-->
        <!-- ========================================== -->
        @else
            <h5><strong>Semua Data Pendaftar </strong></h5>
            <hr>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Calon Santri</th>
                            <th>Tanggal Daftar</th>
                            <th>Status Pendaftaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td class="text-center fw-bold">{{ $santris->firstItem() + $index }}</td>
                                <td><strong>PSB-2026-{{ str_pad($s->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td class="text-capitalize">{{ $s->nama }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($s->tanggal_daftar_pesantren)->year > 1970 
                                        ? \Carbon\Carbon::parse($s->tanggal_daftar_pesantren)->format('d-m-Y') 
                                        : \Carbon\Carbon::parse($s->created_at)->format('d-m-Y') }}
                                </td>
                                <td>
                                    @php 
                                        $st = strtolower(trim($s->status ?? '')); 
                                    @endphp

                                    @if($st == 'disetujui' || $st == 'approved' || $st == '1' || $st == 'aktif')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($st == 'pending' || $st == 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($st == 'ditolak' || $st == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Belum Diatur 
                                            <small>(DB: "{{ $s->status ?? 'NULL' }}")</small>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftar sama sekali di database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        <!-- NAVIGASI HALAMAN (PAGINATION) -->
        <div class="mt-3">
            @if(method_exists($santris, 'links'))
                {{ $santris->links() }}
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>