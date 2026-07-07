<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Data Siswa</h1>
    <a href="<?= site_url('admin/siswa') ?>" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm col-md-8">
    <div class="card-body">
        <form action="<?= site_url('admin/update-siswa') ?>" method="post">
            <div class="mb-3">
                <label class="form-label fw-bold text-muted">NISN (Tidak Dapat Diubah)</label>
                <input type="text" name="nisn" class="form-control bg-light" value="<?= $siswa['nisn'] ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= $siswa['nama'] ?>" required placeholder="Masukkan nama lengkap">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="L" <?= $siswa['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki (L)</option>
                    <option value="P" <?= $siswa['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan (P)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Kelas</label>
                <input type="text" name="kelas" class="form-control" value="<?= $siswa['kelas'] ?>" required placeholder="Contoh: 9A">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">No. WA Orang Tua</label>
                <input type="text" name="nomor_wa" class="form-control" value="<?= $siswa['nomor_wa'] ?>" required placeholder="Contoh: 081234567890">
            </div>
            <button type="submit" class="btn btn-primary fw-bold">Simpan Perubahan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>