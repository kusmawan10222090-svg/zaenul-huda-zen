<?php
include '../../config/koneksi.php'; // Sesuaikan jalur koneksi Anda

// Ambil data pengaturan pondok untuk kop surat
$set = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', serif; }
        .kop-surat { border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        @media print {
            .no-print { display: none; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container mt-3">
        <div class="text-center kop-surat">
            <h2 class="fw-bold text-uppercase">Pondok Pesantren Zaenul Huda Zen</h2>
            <p class="mb-0">Alamat: <?= $set['alamat']; ?> | Telp: <?= $set['no_hp']; ?></p>
            <h4 class="mt-3 text-decoration-underline">LAPORAN PENDAFTARAN SANTRI BARU</h4>
        </div>

        <table class="table table-bordered border-dark">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>No. Registrasi</th>
                    <th>Nama Lengkap</th>
                    <th>Gender</th>
                    <th>Program</th>
                    <th>No. WhatsApp</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = mysqli_query($conn, "SELECT * FROM pendaftaran ORDER BY id_daftar DESC");
                while($row = mysqli_fetch_array($sql)){
                ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $row['no_reg']; ?></td>
                    <td><?= $row['nama_santri']; ?></td>
                    <td class="text-center"><?= $row['jk']; ?></td>
                    <td><?= $row['program_pilihan']; ?></td>
                    <td><?= $row['no_hp_wa']; ?></td>
                    <td class="text-center"><?= $row['status_periksa']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Dicetak pada: <?= date('d F Y'); ?></p>
                <p>Mengetahui,</p>
                <br><br><br>
                <p class="fw-bold">( Panitia PSB )</p>
            </div>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">Klik Untuk Cetak</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

</body>
</html>