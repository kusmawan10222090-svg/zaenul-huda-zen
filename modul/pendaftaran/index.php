<?php 
session_start();
include '../../config/koneksi.php'; 
include '../../layout/header.php';
include '../../layout/navbar.php';

// 1. Logika Hapus Data
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM calon_santri WHERE id_daftar='$id'");
    echo "<script>alert('Data Berhasil Dihapus!'); window.location='index.php';</script>";
}

// 2. Logika Update Status
if(isset($_POST['update_status'])){
    $id = $_POST['id_daftar'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE calon_santri SET status_periksa='$status' WHERE id_daftar='$id'");
    echo "<script>alert('Status Berhasil Diperbarui!'); window.location='index.php';</script>";
}
?>

<div class="container mt-4 mb-5">
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-success mb-0"><i class="bi bi-people-fill me-2"></i> DATA PENDAFTAR SAAT INI</h4>
                <a href="cetak.php" target="_blank" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIK / NISN</th>
                            <th>Asal Sekolah</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $sql = mysqli_query($conn, "SELECT * FROM calon_santri ORDER BY id_daftar DESC");
                        while($d = mysqli_fetch_array($sql)){
                            $st = !empty($d['status_periksa']) ? $d['status_periksa'] : 'Baru';
                            $warna = ($st == 'Baru') ? 'bg-primary' : (($st == 'Proses') ? 'bg-warning text-dark' : 'bg-success');
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="fw-bold"><?= $d['nama_lengkap']; ?></span></td>
                            <td><small><?= $d['nik']; ?> / <?= $d['nisn']; ?></small></td>
                            <td><?= $d['asal_sekolah']; ?></td>
                            <td><span class="badge <?= $warna; ?> rounded-pill"><?= $st; ?></span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#status<?= $d['id_daftar']; ?>">Edit Status</button>
                                <a href="index.php?hapus=<?= $d['id_daftar']; ?>" class="btn btn-sm btn-danger rounded-pill px-3" onclick="return confirm('Hapus data?')">Hapus</a>
                            </td>
                        </tr>

                        <div class="modal fade" id="status<?= $d['id_daftar']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                <div class="modal-content border-0 rounded-4">
                                    <form action="" method="POST">
                                        <div class="modal-body text-center p-4">
                                            <input type="hidden" name="id_daftar" value="<?= $d['id_daftar']; ?>">
                                            <label class="mb-3 fw-bold">Update Status: <?= $d['nama_lengkap']; ?></label>
                                            <select name="status" class="form-select mb-3">
                                                <option value="Baru" <?= $st == 'Baru' ? 'selected' : ''; ?>>Baru</option>
                                                <option value="Proses" <?= $st == 'Proses' ? 'selected' : ''; ?>>Proses</option>
                                                <option value="Diterima" <?= $st == 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-success w-100 rounded-pill">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-success text-white p-4">
            <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i> INPUT PENDAFTARAN SANTRI BARU (MA)</h5>
        </div>
        <div class="card-body p-4 p-md-5">
            <form action="simpan.php" method="POST" enctype="multipart/form-data">
                
                <h6 class="text-success fw-bold border-bottom pb-2 mb-4">I. DATA PRIBADI SANTRI</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">NAMA LENGKAP *</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">JENIS KELAMIN *</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="LAKI-LAKI">LAKI-LAKI</option>
                            <option value="PEREMPUAN">PEREMPUAN</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">TEMPAT LAHIR *</label>
                        <input type="text" name="tempat_lahir" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">TANGGAL LAHIR *</label>
                        <input type="date" name="tgl_lahir" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">AGAMA *</label>
                        <input type="text" name="agama" class="form-control" value="ISLAM" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">NOMOR KK *</label>
                        <input type="number" name="no_kk" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">NOMOR NIK *</label>
                        <input type="number" name="nik" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">NISN *</label>
                        <input type="number" name="nisn" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">ASAL SEKOLAH *</label>
                        <input type="text" name="asal_sekolah" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">TANGGAL DAFTAR *</label>
                        <input type="date" name="tgl_daftar" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <h6 class="text-success fw-bold border-bottom pb-2 mb-4">II. DATA ORANG TUA / WALI</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">NAMA AYAH *</label>
                        <input type="text" name="nama_ayah" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">NAMA IBU *</label>
                        <input type="text" name="nama_ibu" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">NO HP ORANG TUA *</label>
                        <input type="text" name="no_hp_ortu" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">UPLOAD KARTU KELUARGA (KK)</label>
                        <input type="file" name="file_kk" class="form-control">
                    </div>
                </div>

                <div class="mt-5 text-center">
                    <button type="submit" name="proses" class="btn btn-success btn-lg px-5 rounded-pill shadow fw-bold">
                        SIMPAN DATA PENDAFTARAN
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>