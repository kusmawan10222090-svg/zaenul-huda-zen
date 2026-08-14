<?php
// 1. Koneksi ke Database
include_once("../../config/koneksi.php");

if (isset($_POST['proses'])) {
    
    // --- A. DATA PRIBADI ---
    $nama           = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $jk             = $_POST['jenis_kelamin'];
    $tempat_lahir   = $_POST['tempat_lahir'];
    $tgl_lahir      = $_POST['tgl_lahir'];
    $agama          = $_POST['agama'];
    $cita_cita      = $_POST['cita_cita'];
    $hobi           = $_POST['hobi'];
    $nisn           = $_POST['nisn'];
    $no_kk          = $_POST['no_kk'];
    $nik            = $_POST['nik'];
    $anak_ke        = $_POST['anak_ke'];
    $jml_saudara    = $_POST['jumlah_saudara'];
    $no_hp          = $_POST['no_hp'];
    $email          = $_POST['email'];
    $asal_sekolah   = $_POST['asal_sekolah'];
    $tgl_daftar     = $_POST['tgl_daftar'];

    // --- B. DATA ALAMAT ---
    $provinsi       = $_POST['provinsi'];
    $kabupaten      = $_POST['kabupaten'];
    $kecamatan      = $_POST['kecamatan'];
    $desa           = $_POST['desa'];
    $alamat_detail  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $rt_rw          = $_POST['rt_rw'];

    // --- C. DATA ORANG TUA ---
    $nama_ayah      = $_POST['nama_ayah'];
    $kerja_ayah     = $_POST['pekerjaan_ayah'];
    $nama_ibu       = $_POST['nama_ibu'];
    $kerja_ibu      = $_POST['pekerjaan_ibu'];
    $hp_ortu        = $_POST['no_hp_ortu'];

    // --- D. PROSES UPLOAD KK (OTOMATIS BUAT FOLDER) ---
    $nama_file = $_FILES['file_kk']['name'];
    $tmp_file  = $_FILES['file_kk']['tmp_name'];
    $folder    = "../../assets/uploads/"; 

    // Cek folder, kalau belum ada langsung dibuatkan otomatis
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (!empty($nama_file)) {
        // Tambahkan timestamp biar nama file unik (contoh: 17123456_kk.jpg)
        $nama_baru = time() . "_" . $nama_file; 
        move_uploaded_file($tmp_file, $folder . $nama_baru);
    } else {
        $nama_baru = ""; // Kosong jika tidak upload
    }

    // --- E. QUERY INSERT KE DATABASE ---
    $query = "INSERT INTO calon_santri (
        nama_lengkap, jenis_kelamin, tempat_lahir, tgl_lahir, agama, 
        cita_cita, hobi, nisn, no_kk, nik, anak_ke, jumlah_saudara, 
        no_hp, email, asal_sekolah, tgl_daftar, provinsi, kabupaten, 
        kecamatan, desa, alamat, rt_rw, nama_ayah, pekerjaan_ayah, 
        nama_ibu, pekerjaan_ibu, no_hp_ortu, file_kk
    ) VALUES (
        '$nama', '$jk', '$tempat_lahir', '$tgl_lahir', '$agama',
        '$cita_cita', '$hobi', '$nisn', '$no_kk', '$nik', '$anak_ke', '$jml_saudara',
        '$no_hp', '$email', '$asal_sekolah', '$tgl_daftar', '$provinsi', '$kabupaten',
        '$kecamatan', '$desa', '$alamat_detail', '$rt_rw', '$nama_ayah', '$kerja_ayah',
        '$nama_ibu', '$kerja_ibu', '$hp_ortu', '$nama_baru'
    )";

    $hasil = mysqli_query($conn, $query);

    // --- F. NOTIFIKASI ---
    if ($hasil) {
        echo "<script>
                alert('Alhamdulillah, Data Santri Berhasil Disimpan!');
                window.location='cetak.php';
              </script>";
    } else {
        echo "Gagal Simpan Data: " . mysqli_error($conn);
    }
}
?>