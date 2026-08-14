<?php 
// 1. Panggil koneksi database (naik 2 folder ke config)
include '../../config/koneksi.php'; 

// 2. Panggil Header dan Navbar
include '../../layout/header.php';
include '../../layout/navbar.php';
?>

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Data Induk Santri</h4>
        </div>
        <div class="card-body">
            <a href="tambah.php" class="btn btn-primary mb-3 shadow-sm">+ Tambah Santri Baru</a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Santri</th>
                            <th>L/P</th>
                            <th>Kamar Asrama</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query mengambil data dari database
                        $query = mysqli_query($conn, "SELECT * FROM santri ORDER BY nis DESC");
                        $no = 1; // Untuk nomor urut
                        
                        // Looping untuk menampilkan baris data
                        while($row = mysqli_fetch_array($query)) {
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= $row['nis']; ?></td>
                                <td><?= $row['nama_santri']; ?></td>
                                <td class="text-center"><?= $row['jenis_kelamin']; ?></td>
                                <td><?= $row['kamar_id']; ?></td>
                                <td class="text-center">
                                    <a href="edit.php?nis=<?= $row['nis']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="hapus.php?nis=<?= $row['nis']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                        } 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
// 3. Panggil Footer
include '../../layout/footer.php'; 
?>