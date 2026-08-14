<?php
// 1. Panggil koneksi
include '../../config/koneksi.php';

// 2. Tangkap data dari form edit
$nis           = $_POST['nis'];
$nama_santri   = $_POST['nama_santri'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$alamat        = $_POST['alamat'];
$nama_wali     = $_POST['nama_wali'];
$kamar_id      = $_POST['kamar_id'];

// 3. Query UPDATE untuk merombak data lama menjadi data baru
$query = "UPDATE santri SET 
            nama_santri = '$nama_santri',
            jenis_kelamin = '$jenis_kelamin',
            tanggal_lahir = '$tanggal_lahir',
            alamat = '$alamat',
            nama_wali = '$nama_wali',
            kamar_id = '$kamar_id'
          WHERE nis = '$nis'";

// 4. Eksekusi dan cek hasilnya
if (mysqli_query($conn, $query)) {
    // Jika sukses, kembali ke tabel santri
    header("Location: index.php");
} else {
    echo "Gagal update data: " . mysqli_error($conn);
}
?>