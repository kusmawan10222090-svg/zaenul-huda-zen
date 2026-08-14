<?php 
if(isset($_POST['upload'])){
    $judul    = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $foto     = $_FILES['foto']['name'];
    $tmp      = $_FILES['foto']['tmp_name'];
    
    // Lokasi folder target
    $dir = "../../assets/img/galeri/";

    // CEK & BUAT FOLDER OTOMATIS JIKA BELUM ADA
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . $foto;

    if(move_uploaded_file($tmp, $path)){
        mysqli_query($conn, "INSERT INTO galeri (judul, kategori, foto) VALUES ('$judul', '$kategori', '$foto')");
        echo "<script>alert('Foto Berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal upload! Pastikan folder assets bisa ditulis.');</script>";
    }
}
?>