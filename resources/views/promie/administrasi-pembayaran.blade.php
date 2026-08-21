<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrasi & Verifikasi Pembayaran - Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="container my-4">
    <div class="p-4 bg-white rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Administrasi Pembayaran</h3>
            <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
        
        <!-- Tabel Data Utama -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Santri</th>
                                <th>Metode Pembayaran</th>
                                <th>Nominal Pembayaran</th>
                                <th>Infak Bangunan</th>
                                <th>Bukti Kwitansi</th>
                                <th>Sisa Tagihan</th>
                                <th>Tanggal Bayar</th>
                                <th>Aksi</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data_santri as $index => $santri)
                            @php
                                $sudahDibayar = $santri->jumlah_sudah_dibayar ?? $santri->nominal ?? 0;
                                $infakBangunan = $santri->nominal_infaq ?? 0;
                                $pembayaran = $santri->pembayaran ?? null; 
                                $metode = strtolower(trim($santri->pembayaran->metode_pembayaran ?? $santri->metode_pembayaran ?? ''));
                                $statusPembayaran = $santri->status_payaran_umum ?? 'Belum';
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $santri->nama ?? '-' }}</td>
                                <td>
                                    @if(in_array($metode, ['tunai', 'bayar tunai', 'cash']))
                                        <span class="badge bg-success"><i class="bi bi-cash-stack me-1"></i> Tunai</span>
                                    @elseif(in_array($metode, ['transfer', 'transfer bank', 'bank transfer', 'tf']))
                                        <span class="badge bg-primary"><i class="bi bi-bank me-1"></i> Transfer Bank</span>
                                    @elseif(!empty($metode))
                                        <span class="badge bg-info text-dark">{{ ucfirst($metode) }}</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Melakukan Pembayaran</span>
                                    @endif
                                </td>
                                <td class="main-nominal-pembayaran">Rp {{ number_format($sudahDibayar, 0, ',', '.') }}</td>
                                <td class="fw-semibold text-success main-infak-bangunan">
                                    {{ is_numeric($infakBangunan) && $infakBangunan > 0 ? 'Rp ' . number_format($infakBangunan, 0, ',', '.') : 'Seikhlasnya' }}
                                </td>
                                <td>
                                    @if(!empty($pembayaran->bukti_transfer))
                                        <a href="{{ route('lihat.bukti', basename($pembayaran->bukti_transfer)) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-image"></i> Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-muted small">Belum ada file</span>
                                    @endif
                                </td>
                                <td class="text-danger fw-bold main-sisa-tagihan">Rp 0</td>
                                <td>
                                    @if(!empty($santri->tanggal_bayar))
                                        {{ \Carbon\Carbon::parse($santri->tanggal_bayar)->format('d-m-Y') }}
                                    @else
                                        <span class="text-muted small">Belum diisi</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary btn-toggle-detail" data-bs-toggle="collapse" data-bs-target="#rincianRow{{ $santri->id ?? $index }}">
                                            <i class="bi bi-file-earmark-text icon-detail"></i> <span class="text-detail">Detail</span>
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <select name="status_payaran_umum" data-id="{{ $santri->id }}" class="form-select form-select-sm main-status-select">
                                        <option value="Belum" {{ optional($santri->pembayaran)->status_pembayaran == 'Belum' ? 'selected' : '' }}>Belum</option>
                                        <option value="Belum Lunas" {{ optional($santri->pembayaran)->status_pembayaran == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                        <option value="Lunas" {{ optional($santri->pembayaran)->status_pembayaran == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                    </select>
                                </td>
                            </tr>
                            
                            <!-- Baris Collapse Detail -->
                            <tr>
                                <td colspan="10" class="p-0 border-0">
                                    <div class="collapse" id="rincianRow{{ $santri->id ?? $index }}">
                                        <div class="card card-body bg-light m-3 shadow-sm border border-2 border-secondary">
                                            <form action="{{ route('pembayaran.update', $santri->id ?? 0) }}" method="POST" class="form-pembayaran">
                                                @csrf
                                                @method('PUT')
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="fw-bold mb-0 text-primary">
                                                        Rincian Administrasi Pembayaran: {{ $santri->nama ?? '-' }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#rincianRow{{ $santri->id ?? $index }}"></button>
                                                </div>

                                                <div class="row g-3 mb-3">
    @php
        $tanggalBayarLama = $santri->tanggal_bayar ? \Carbon\Carbon::parse($santri->tanggal_bayar) : null;
    @endphp
    <div class="col-md-2">
        <label class="form-label small fw-bold text-secondary">Tanggal</label>
        <input type="text" name="tanggal_bayar_hari" class="form-control form-control-sm" inputmode="numeric" maxlength="2" placeholder="dd" value="{{ old('tanggal_bayar_hari', $tanggalBayarLama?->format('d')) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-bold text-secondary">Bulan</label>
        <input type="text" name="tanggal_bayar_bulan" class="form-control form-control-sm" inputmode="numeric" maxlength="2" placeholder="mm" value="{{ old('tanggal_bayar_bulan', $tanggalBayarLama?->format('m')) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-bold text-secondary">Tahun</label>
        <!-- Menggunakan ->year agar bersih dari titik -->
        <input type="text" name="tanggal_bayar_tahun" class="form-control form-control-sm" inputmode="numeric" maxlength="4" placeholder="yyyy" value="{{ old('tanggal_bayar_tahun', $tanggalBayarLama ? str_replace('.', '', $tanggalBayarLama->year) : '') }}">
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-text small">Contoh isi: tanggal <strong>21</strong>, bulan <strong>08</strong>, tahun <strong>2026</strong>.</div>
    </div>
</div>

                                                <div class="table-responsive">
                                                    <table class="table table-bordered border-secondary border-2 mb-3 align-middle bg-white rincian-table">
                                                        <!-- Biaya Pokok -->
                                                        <thead class="table-secondary border-secondary">
                                                            <tr>
                                                                <th colspan="2" class="fw-bold">Rincian Biaya Pokok</th>
                                                                <th class="text-center fw-bold" style="width: 170px;">Status</th>
                                                                <th class="text-end fw-bold" style="width: 200px;">Nominal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="item-row">
                                                                <td colspan="2">1. Pendaftaran</td>
                                                                <td class="text-center">
                                                                    <select name="status_pendaftaran" class="form-select form-select-sm status-select">
                                                                        <option value="Belum Bayar" {{ ($santri->status_pendaftaran ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                                        <option value="Belum Lunas" {{ ($santri->status_pendaftaran ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                                                        <option value="Lunas" {{ ($santri->status_pendaftaran ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="nominal_pendaftaran" class="form-control text-end nominal-input input-pokok" value="{{ number_format($santri->nominal_pendaftaran ?? 200000, 0, ',', '.') }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="item-row">
                                                                <td colspan="2">2. Syahriah</td>
                                                                <td class="text-center">
                                                                    <select name="status_syahriah" class="form-select form-select-sm status-select">
                                                                        <option value="Belum Bayar" {{ ($santri->status_syahriah ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                                        <option value="Belum Lunas" {{ ($santri->status_syahriah ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                                                        <option value="Lunas" {{ ($santri->status_syahriah ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="nominal_syahriah" class="form-control text-end nominal-input input-pokok" value="{{ number_format($santri->nominal_syahriah ?? 450000, 0, ',', '.') }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="item-row">
                                                                <td colspan="2">3. Meja belajar</td>
                                                                <td class="text-center">
                                                                    <select name="status_meja" class="form-select form-select-sm status-select">
                                                                        <option value="Belum Bayar" {{ ($santri->status_meja ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                                        <option value="Belum Lunas" {{ ($santri->status_meja ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                                                        <option value="Lunas" {{ ($santri->status_meja ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="nominal_meja" class="form-control text-end nominal-input input-pokok" value="{{ number_format($santri->nominal_meja ?? 50000, 0, ',', '.') }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="item-row">
                                                                <td colspan="2">4. Kitab umum</td>
                                                                <td class="text-center">
                                                                    <select name="status_kitab" class="form-select form-select-sm status-select">
                                                                        <option value="Belum Bayar" {{ ($santri->status_kitab ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                                        <option value="Belum Lunas" {{ ($santri->status_kitab ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                                                        <option value="Lunas" {{ ($santri->status_kitab ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="nominal_kitab" class="form-control text-end nominal-input input-pokok" value="{{ number_format($santri->nominal_kitab ?? 50000, 0, ',', '.') }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="item-row">
                                                                <td colspan="2">5. Jas almamater</td>
                                                                <td class="text-center">
                                                                    <select name="status_jas" class="form-select form-select-sm status-select">
                                                                        <option value="Belum Bayar" {{ ($santri->status_jas ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                                        <option value="Belum Lunas" {{ ($santri->status_jas ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                                                        <option value="Lunas" {{ ($santri->status_jas ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="nominal_jas" class="form-control text-end nominal-input input-pokok" value="{{ number_format($santri->nominal_jas ?? 185000, 0, ',', '.') }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="item-row">
                                                                <td colspan="2">6. Infaq bangunan</td>
                                                                <td class="text-center">
                                                                    <input type="text" readonly class="form-control form-control-sm text-center bg-white border-0 text-muted shadow-none fw-semibold" value="Opsional">
                                                                    <input type="hidden" name="status_infaq" value="Opsional">
                                                                </td>
                                                                <td class="text-end">
                                                                    <input type="text" readonly class="form-control form-control-sm text-center bg-white border-0 text-muted shadow-none fw-semibold" value="Seikhlasnya">
                                                                </td>
                                                            </tr>
                                                            <tr class="table-warning fw-bold">
                                                                <td colspan="3">JUMLAH BIAYA POKOK</td>
                                                                <td class="text-end total-pokok-text">Rp. 0</td>
                                                            </tr>
                                                        </tbody>

                                                        <!-- Fasilitas -->
                                                        <thead class="table-dark text-white border-secondary">
                                                            <tr>
                                                                <th colspan="2" class="fw-bold">Fasilitas yang Disediakan Pesantren</th>
                                                                <th class="text-center fw-bold">Status</th>
                                                                <th class="text-end fw-bold">Nominal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="item-row row-fasilitas">
                                                                <td colspan="2">
                                                                    1. Lemari pakaian<br>
                                                                    <small class="text-muted">(Bisa bawa sendiri / Beli di pesantren)</small>
                                                                </td>
                                                                <td class="text-center">
                                                                    <select name="status_lemari" class="form-select form-select-sm status-select fasilitas-select">
                                                                        <option value="Belum Bayar" {{ ($santri->status_lemari ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                                        <option value="Belum Lunas" {{ ($santri->status_lemari ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                                                        <option value="Lunas" {{ ($santri->status_lemari ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                                        <option value="Bawa Sendiri" {{ ($santri->status_lemari ?? '') == 'Bawa Sendiri' ? 'selected' : '' }}>Bawa Sendiri</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="nominal_lemari" class="form-control text-end nominal-input nominal-fasilitas" value="{{ number_format($santri->nominal_lemari ?? 500000, 0, ',', '.') }}" data-harga-asli="500000">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="item-row row-fasilitas">
                                                                <td colspan="2">
                                                                    2. Kasur<br>
                                                                    <small class="text-muted">(Bisa bawa sendiri / Beli di pesantren)</small>
                                                                </td>
                                                                <td class="text-center">
                                                                    <select name="status_kasur" class="form-select form-select-sm status-select fasilitas-select">
                                                                        <option value="Belum Bayar" {{ ($santri->status_kasur ?? '') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                                                        <option value="Belum Lunas" {{ ($santri->status_kasur ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                                                        <option value="Lunas" {{ ($santri->status_kasur ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                                        <option value="Bawa Sendiri" {{ ($santri->status_kasur ?? '') == 'Bawa Sendiri' ? 'selected' : '' }}>Bawa Sendiri</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="nominal_kasur" class="form-control text-end nominal-input nominal-fasilitas" value="{{ number_format($santri->nominal_kasur ?? 200000, 0, ',', '.') }}" data-harga-asli="200000">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="table-warning fw-bold">
                                                                <td colspan="3">JUMLAH BIAYA FASILITAS</td>
                                                                <td class="text-end total-fasilitas-text">Rp. 0</td>
                                                            </tr>
                                                        </tbody>

                                                        <!-- Total & Sisa Tagihan -->
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="3" class="text-primary fw-bold">Jumlah yang Sudah Dibayar</td>
                                                                <td class="text-end">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input type="text" name="jumlah_sudah_dibayar" class="form-control text-end text-primary fw-bold input-sudah-dibayar nominal-input" value="{{ number_format($sudahDibayar ?? 0, 0, ',', '.') }}">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="table-danger">
                                                                <td colspan="3" class="text-danger fw-bold">Sisa Tagihan</td>
                                                                <td class="text-end text-danger fw-bold sisa-tagihan-text">Rp. 0</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <div class="d-flex justify-content-end gap-2">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#rincianRow{{ $santri->id ?? $index }}">Tutup</button>
                                                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-save"></i> Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">Tidak ada data santri yang ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>

                        <!-- BARIS JUMLAH TOTAL DI BAWAH -->
                        <tfoot class="table-secondary fw-bold">
                            <tr>
                                <td colspan="3" class="text-end text-uppercase">Total Keseluruhan :</td>
                                <td class="text-primary">
                                    Rp {{ number_format($data_santri->sum(fn($s) => $s->jumlah_sudah_dibayar ?? $s->nominal ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="text-success">
                                    Rp {{ number_format($data_santri->sum('nominal_infaq'), 0, ',', '.') }}
                                </td>
                                <td colspan="5"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const parseCurrency = (str) => parseInt(str.toString().replace(/[^0-9]/g, '')) || 0;
    const formatCurrency = (num) => 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");

    // Fungsi untuk memperbarui style & teks pada Select Status Pembayaran Utama
    function updateMainSelectStyle(selectElement) {
        selectElement.classList.remove('text-success', 'text-warning', 'text-danger', 'bg-success', 'bg-warning', 'bg-danger', 'text-dark', 'bg-success-subtle', 'bg-warning-subtle', 'bg-danger-subtle');
        
        if (selectElement.value === 'Lunas') {
            selectElement.classList.add('bg-success-subtle', 'text-success', 'fw-bold');
        } else if (selectElement.value === 'Belum Lunas') {
            selectElement.classList.add('bg-warning-subtle', 'text-warning', 'fw-bold');
        } else {
            selectElement.classList.add('bg-light', 'text-secondary', 'border', 'fw-bold');
        }
    }

    // Fungsi untuk memperbarui tampilan visual Progres Pendaftaran
    function updateProgressTimeline(container, newValue) {
        if (!container) return;
        const iconEl = container.querySelector('.step-4-icon');
        const badgeEl = container.querySelector('.step-4-badge');
        
        if (iconEl && badgeEl) {
            if (newValue === 'Lunas') {
                iconEl.className = 'bi bi-check-circle-fill text-success step-4-icon';
                iconEl.style.fontSize = '1.1rem';
                badgeEl.className = 'badge bg-success-subtle text-success rounded-pill px-2 step-4-badge';
                badgeEl.textContent = 'Selesai';
            } else if (newValue === 'Belum Lunas') {
                iconEl.className = 'bi bi-hourglass-split text-warning step-4-icon';
                iconEl.style.fontSize = '1.1rem';
                badgeEl.className = 'badge bg-warning-subtle text-warning rounded-pill px-2 step-4-badge';
                badgeEl.textContent = 'Belum Lunas';
            } else {
                iconEl.className = 'bi bi-circle text-secondary step-4-icon';
                iconEl.style.fontSize = '1.1rem';
                badgeEl.className = 'badge bg-light text-secondary border rounded-pill px-2 step-4-badge';
                badgeEl.textContent = 'Belum';
            }
        }
    }

    // 1. Tangani interaksi dropdown status pembayaran utama
    document.querySelectorAll('.main-status-select').forEach(mainSelect => {
        updateMainSelectStyle(mainSelect);

        mainSelect.addEventListener('change', function () {
            const santriId = this.getAttribute('data-id');
            const statusValue = this.value;

            updateMainSelectStyle(this);

            // Sinkronkan ke timeline progres pendaftaran terdekat
            const parentRow = this.closest('tr');
            const detailRow = parentRow ? parentRow.nextElementSibling : null;
            if (detailRow) {
                const timelineContainer = detailRow.querySelector('.timeline-container');
                updateProgressTimeline(timelineContainer, statusValue);

                // Sinkronkan juga select di dalam form rincian jika ada
                const detailSelect = detailRow.querySelector('select[name="status_payaran_umum"]');
                if (detailSelect) detailSelect.value = statusValue;
            }

            // KIRIM PERUBAHAN STATUS KE DATABASE VIA AJAX/FETCH
            fetch(`{{ url('/admin/administrasi-pembayaran/update-status') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ 
                    santri_id: santriId, 
                    status: statusValue 
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    console.log('Status berhasil disimpan ke database!');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });

    // 2. Kalkulasi form rincian pembayaran
    document.querySelectorAll('.form-pembayaran').forEach(form => {
        function calculate() {
            let totalPokok = 0;
            let totalFasilitas = 0;
            let totalSudahDibayar = 0;
            let isFasilitasSection = false;

            form.querySelectorAll('tbody tr').forEach(row => {
                const rowText = row.textContent;

                if (
                    rowText.includes('JUMLAH BIAYA POKOK') ||
                    rowText.includes('JUMLAH BIAYA FASILITAS') ||
                    rowText.includes('Total Tagihan Keseluruhan')
                ) {
                    return; 
                }

                if (rowText.includes('Fasilitas yang Disediakan Pesantren')) {
                    isFasilitasSection = true;
                    return;
                }

                const select = row.querySelector('select');
                const input = row.querySelector('input[type="text"], input[type="number"]');

                if (input && !input.classList.contains('input-sudah-dibayar')) {
                    let val = parseCurrency(input.value);
                    
                    if (select && select.value === 'Bawa Sendiri') {
                        val = 0;
                    }

                    if (!isFasilitasSection) {
                        totalPokok += val;
                    } else {
                        totalFasilitas += val;
                    }

                    if (select && select.value === 'Lunas') {
                        totalSudahDibayar += val;
                    }
                }
            });

            const totalTagihan = totalPokok + totalFasilitas;
            
            const inputSudahDibayar = form.querySelector('.input-sudah-dibayar');
            if (inputSudahDibayar) {
                inputSudahDibayar.value = totalSudahDibayar > 0 ? totalSudahDibayar.toLocaleString('id-ID') : 0;
            }

            const sisa = totalTagihan - totalSudahDibayar;

            // Update teks tampilan di dalam rincian/modal
            const elPokok = form.querySelector('.total-pokok-text');
            const elFasilitas = form.querySelector('.total-fasilitas-text');
            const elTagihan = form.querySelector('.total-tagihan-text');
            const elSisa = form.querySelector('.sisa-tagihan-text');

            if (elPokok) elPokok.textContent = formatCurrency(totalPokok);
            if (elFasilitas) elFasilitas.textContent = formatCurrency(totalFasilitas);
            if (elTagihan) elTagihan.textContent = formatCurrency(totalTagihan);
            if (elSisa) elSisa.textContent = formatCurrency(sisa < 0 ? 0 : sisa);

            // Update ke tabel utama calon santri di luar
            const parentRow = form.closest('tr').previousElementSibling;
            if (parentRow) {
                const sisaCell = parentRow.querySelector('.main-sisa-tagihan');
                if (sisaCell) sisaCell.textContent = formatCurrency(sisa < 0 ? 0 : sisa);

                const totalCell = parentRow.querySelector('.main-total-tagihan'); 
                if (totalCell) totalCell.textContent = formatCurrency(totalTagihan);

                const dibayarCell = parentRow.querySelector('.main-sudah-dibayar');
                if (dibayarCell) dibayarCell.textContent = formatCurrency(totalSudahDibayar);
            }
        }

        form.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function () {
                if (!this.classList.contains('input-sudah-dibayar')) {
                    let val = parseCurrency(this.value);
                    this.value = val ? val.toLocaleString('id-ID') : '';
                }
                calculate();
            });
        });

        form.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', calculate);
        });

        calculate();
    });
});
</script>
</body>
</html>
