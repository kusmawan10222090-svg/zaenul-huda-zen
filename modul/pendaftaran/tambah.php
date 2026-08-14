<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Santri Baru - MA</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
        .box { background: white; max-width: 900px; margin: auto; padding: 30px; border-top: 5px solid #2e7d32; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2e7d32; text-align: center; margin-bottom: 20px; }
        .section-title { background: #e8f5e9; padding: 10px; font-weight: bold; margin-top: 20px; color: #1b5e20; border-left: 4px solid #2e7d32; }
        .row { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 15px; }
        .col { flex: 1; min-width: 200px; display: flex; flex-direction: column; }
        label { font-size: 12px; font-weight: bold; margin-bottom: 5px; color: #444; }
        input, select, textarea { padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        input:focus { border-color: #2e7d32; outline: none; }
        .btn-kirim { background: #2e7d32; color: white; padding: 15px; border: none; width: 100%; margin-top: 30px; cursor: pointer; font-weight: bold; font-size: 16px; border-radius: 5px; }
        .btn-kirim:hover { background: #1b5e20; }
        .required { color: red; }
    </style>
</head>
<body>

<div class="box">
    <h2>PENDAFTARAN SANTRI BARU (MA)</h2>
    <form action="simpan.php" method="POST" enctype="multipart/form-data">
        
        <div class="section-title">I. DATA PRIBADI SANTRI</div>
        <div class="row">
            <div class="col">
                <label>NAMA LENGKAP <span class="required">*</span></label>
                <input type="text" name="nama_lengkap" required>
            </div>
            <div class="col">
                <label>JENIS KELAMIN <span class="required">*</span></label>
                <select name="jenis_kelamin" required>
                    <option value="LAKI-LAKI">LAKI-LAKI</option>
                    <option value="PEREMPUAN">PEREMPUAN</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>TEMPAT LAHIR <span class="required">*</span></label>
                <input type="text" name="tempat_lahir" required>
            </div>
            <div class="col">
                <label>TANGGAL LAHIR <span class="required">*</span></label>
                <input type="date" name="tgl_lahir" required>
            </div>
            <div class="col">
                <label>AGAMA <span class="required">*</span></label>
                <input type="text" name="agama" value="ISLAM" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>CITA-CITA</label>
                <input type="text" name="cita_cita">
            </div>
            <div class="col">
                <label>HOBI</label>
                <input type="text" name="hobi">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>NOMOR KK <span class="required">*</span></label>
                <input type="number" name="no_kk" required>
            </div>
            <div class="col">
                <label>NOMOR NIK <span class="required">*</span></label>
                <input type="number" name="nik" required>
            </div>
            <div class="col">
                <label>NISN <span class="required">*</span></label>
                <input type="number" name="nisn" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>ANAK KE-</label>
                <input type="number" name="anak_ke">
            </div>
            <div class="col">
                <label>JUMLAH SAUDARA</label>
                <input type="number" name="jumlah_saudara">
            </div>
            <div class="col">
                <label>NO HP SANTRI</label>
                <input type="text" name="no_hp">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>EMAIL SANTRI</label>
                <input type="email" name="email">
            </div>
            <div class="col">
                <label>ASAL SEKOLAH <span class="required">*</span></label>
                <input type="text" name="asal_sekolah" required>
            </div>
            <div class="col">
                <label>TANGGAL DAFTAR <span class="required">*</span></label>
                <input type="date" name="tgl_daftar" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>

        <div class="section-title">II. ALAMAT LENGKAP</div>
        <div class="row">
            <div class="col">
                <label>PROVINSI</label>
                <input type="text" name="provinsi">
            </div>
            <div class="col">
                <label>KABUPATEN</label>
                <input type="text" name="kabupaten">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label>KECAMATAN</label>
                <input type="text" name="kecamatan">
            </div>
            <div class="col">
                <label>DESA/KELURAHAN</label>
                <input type="text" name="desa">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label>DUSUN/KAMPUNG & RT/RW</label>
                <textarea name="alamat" rows="2"></textarea>
                <input type="text" name="rt_rw" placeholder="Contoh: RT 01/RW 05" style="margin-top:5px;">
            </div>
        </div>

        <div class="section-title">III. DATA ORANG TUA / WALI</div>
        <div class="row">
            <div class="col">
                <label>NAMA AYAH <span class="required">*</span></label>
                <input type="text" name="nama_ayah" required>
            </div>
            <div class="col">
                <label>PEKERJAAN AYAH</label>
                <input type="text" name="pekerjaan_ayah">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label>NAMA IBU <span class="required">*</span></label>
                <input type="text" name="nama_ibu" required>
            </div>
            <div class="col">
                <label>PEKERJAAN IBU</label>
                <input type="text" name="pekerjaan_ibu">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label>NO HP ORANG TUA <span class="required">*</span></label>
                <input type="text" name="no_hp_ortu" required>
            </div>
            <div class="col">
                <label>UPLOAD KARTU KELUARGA (KK)</label>
                <input type="file" name="file_kk">
            </div>
        </div>

        <button type="submit" name="proses" class="btn-kirim">SIMPAN DATA PENDAFTARAN</button>
    </form>
</div>

</body>
</html>