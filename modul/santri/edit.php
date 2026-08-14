<?php 
// 1. Panggil koneksi database
include '../../config/koneksi.php';

// 2. Tangkap NIS dari URL
$nis = $_GET['nis'];

// 3. Cari data santri berdasarkan NIS tersebut
$query = mysqli_query($conn, "SELECT * FROM santri WHERE nis = '$nis'");
$data = mysqli_fetch_array($query);

// Panggil Header dan Navbar
include '../../layout/header.php';
include '../../layout/navbar.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0 fw-bold">Form Edit Data Santri</h5>
                </div>
                <div class="card-body">
                    <form action="proses_edit.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">NIS (Nomor Induk Santri)</label>
                            <input type="text" name="nis" class="form-control" value="<?= $data['nis']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_santri" class="form-control" value="<?= $data['nama_santri']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L" <?= ($data['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki (L)</option>
                                <option value="P" <?= ($data['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan (P)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat']; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nama Wali</label>
                                <input type="text" name="nama_wali" class="form-control" value="<?= $data['nama_wali']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kamar Asrama</label>
                                <input type="text" name="kamar_id" class="form-control" value="<?= $data['kamar_id']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning fw-bold">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Panggil Footer
include '../../layout/footer.php'; 
?>