<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:../../login.php"); exit(); }
include '../../config/koneksi.php'; 
include '../../layout/header.php';
include '../../layout/navbar.php';

// Proses Simpan Perubahan
if(isset($_POST['simpan'])){
    $nama = $_POST['nama_ponpes'];
    $slogan = $_POST['slogan'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    
    $update = mysqli_query($conn, "UPDATE pengaturan SET nama_ponpes='$nama', slogan='$slogan', alamat='$alamat', no_hp='$no_hp' WHERE id=1");
    if($update){
        echo "<script>alert('Profil Berhasil Diperbarui!'); window.location='index.php';</script>";
    }
}

// Ambil data saat ini
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h4 class="fw-bold text-success mb-0"><i class="bi bi-gear-fill me-2"></i>Pengaturan Profil Pondok</h4>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Pondok Pesantren</label>
                            <input type="text" name="nama_ponpes" class="form-control rounded-3" value="<?= $data['nama_ponpes']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Slogan / Visi</label>
                            <textarea name="slogan" class="form-control rounded-3" rows="2"><?= $data['slogan']; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="3"><?= $data['alamat']; ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nomor WhatsApp / HP</label>
                            <input type="text" name="no_hp" class="form-control rounded-3" value="<?= $data['no_hp']; ?>">
                        </div>
                        <hr>
                        <div class="d-grid">
                            <button type="submit" name="simpan" class="btn btn-success btn-lg rounded-pill fw-bold">
                                <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>