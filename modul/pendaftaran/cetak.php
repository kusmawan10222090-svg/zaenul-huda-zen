<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Jalur koneksi langsung ke root folder
$koneksi_path = $_SERVER['DOCUMENT_ROOT'] . "/zaenul-huda-zen/config/koneksi.php";

if (file_exists($koneksi_path)) {
    include_once($koneksi_path);
} else {
    die("File koneksi tidak ditemukan di: " . $koneksi_path);
}

if (!$conn) { die("Koneksi Database Gagal!"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendaftaran</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 30px; }
        .kop { text-align: center; border-bottom: 4px double #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 10pt; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .no-print { margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding: 10px; background: green; color: white; cursor: pointer;">CETAK PDF / KERTAS</button>
        <button onclick="window.history.back()" style="padding: 10px; margin-left: 10px;">KEMBALI</button>
    </div>

    <div class="kop">
        <h2>PONDOK PESANTREN ZAENUL HUDA ZEN</h2>
        <p>DATA LENGKAP PENDAFTARAN SANTRI BARU</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>L/P</th>
                <th>Asal Sekolah</th>
                <th>No HP Ortu</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql = mysqli_query($conn, "SELECT * FROM calon_santri ORDER BY id_daftar DESC");
            while($d = mysqli_fetch_array($sql)){
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".($d['nama_lengkap'] ?? '-')."</td>
                        <td>".($d['nik'] ?? '-')."</td>
                        <td>".($d['jenis_kelamin'] ?? '-')."</td>
                        <td>".($d['asal_sekolah'] ?? '-')."</td>
                        <td>".($d['no_hp_ortu'] ?? '-')."</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>