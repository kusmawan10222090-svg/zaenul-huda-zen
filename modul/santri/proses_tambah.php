<?php
// 1. Panggil file koneksi database
include '../../config/koneksi.php';

// 2. Menangkap data yang dikirim dari form tambah.php
$nis           = $_POST['nis'];
$nama_santri   = $_POST['nama_santri'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$alamat        = $_POST['alamat'];
$nama_wali     = $_POST['nama_wali'];
$kamar_id      = $_POST['kamar_id'];

// 3. Query untuk memasukkan (INSERT) data ke tabel santri
$query = "INSERT INTO santri (nis, nama_santri, jenis_kelamin, tanggal_lahir, alamat, nama_wali, kamar_id) 
          VALUES ('$nis', '$nama_santri', '$jenis_kelamin', '$tanggal_lahir', '$alamat', '$nama_wali', '$kamar_id')";

// 4. Eksekusi query dan cek apakah berhasil
if (mysqli_query($conn, $query)) {
    // Jika berhasil, kembalikan ke halaman tabel santri dengan pesan sukses (opsional)
    header("Location: index.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan error
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>