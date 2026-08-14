<?php
// 1. Kunci Halaman & Panggil Koneksi
session_start();
if($_SESSION['status'] != "login"){
    header("location:../../login.php");
    exit();
}
include '../../config/koneksi.php';

// 2. Tangkap ID pendaftar yang diklik dari tombol "Terima"
$id_daftar = $_GET['id'];

// 3. Ambil data anak tersebut dari tabel calon_santri
$query_calon = mysqli_query($conn, "SELECT * FROM calon_santri WHERE id_daftar = '$id_daftar'");
$data_calon = mysqli_fetch_array($query_calon);

if($data_calon) {
    // 4. Buat NIS (Nomor Induk Santri) Otomatis
    // Rumus: Tahun Sekarang (4 digit) + ID Daftar (dibuat jadi 4 digit angka)
    // Contoh: Tahun 2026, ID daftar 1 -> NIS: 20260001
    $tahun = date('Y');
    $nis_baru = $tahun . str_pad($data_calon['id_daftar'], 4, '0', STR_PAD_LEFT);
    
    // Siapkan data yang akan dipindah
    $nama_lengkap = $data_calon['nama_lengkap'];
    $jenis_kelamin = $data_calon['jenis_kelamin'];
    
    // Alamat kita isi '-' dulu jika di form pendaftaran tidak ada, kamar set default
    $alamat = isset($data_calon['alamat']) ? $data_calon['alamat'] : '-';
    $kamar = "Belum Ditentukan"; 
    
    // 5. Masukkan data tersebut ke tabel Santri Aktif
    $insert_santri = mysqli_query($conn, "INSERT INTO santri (nis, nama_lengkap, jenis_kelamin, alamat, kamar) 
                                          VALUES ('$nis_baru', '$nama_lengkap', '$jenis_kelamin', '$alamat', '$kamar')");
                                          
    if($insert_santri) {
        // 6. Jika berhasil masuk ke Santri Aktif, HAPUS data anak ini dari antrean Pendaftar
        mysqli_query($conn, "DELETE FROM calon_santri WHERE id_daftar = '$id_daftar'");
        
        echo "<script>
                alert('Alhamdulillah! Santri atas nama $nama_lengkap berhasil diterima. NIS: $nis_baru');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Maaf, terjadi kesalahan saat menyimpan ke Data Santri.');
                window.location='index.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Data pendaftar tidak ditemukan!');
            window.location='index.php';
          </script>";
}
?>