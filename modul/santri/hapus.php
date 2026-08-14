<?php
// 1. Panggil koneksi database
include '../../config/koneksi.php';

// 2. Tangkap NIS dari URL (link) yang dikirim saat tombol hapus diklik
$nis = $_GET['nis'];

// 3. Buat query untuk menghapus data santri berdasarkan NIS tersebut
$query = "DELETE FROM santri WHERE nis = '$nis'";

// 4. Jalankan query-nya
$eksekusi = mysqli_query($conn, $query);

// 5. Cek apakah berhasil dihapus
if($eksekusi) {
    // Jika berhasil, langsung kembalikan ke halaman tabel
    header("Location: index.php");
} else {
    // Jika gagal, tampilkan pesan error
    echo "Data gagal dihapus: " . mysqli_error($conn);
}
?>