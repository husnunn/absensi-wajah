<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h3 class="fw-bold mb-3 text-dark"><i class="fas fa-cogs me-2 text-primary"></i> Pengaturan Presensi & WhatsApp</h3>
            
            <div class="card shadow-sm border-0 mb-4 mt-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-secondary">Atur Waktu & Status Kamera Gerbang</h5>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('admin/simpan-setting') ?>" method="POST">
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Jam Mulai Scan</label>
                                <input type="time" name="jam_mulai" class="form-control form-control-lg" value="<?= $setting['jam_mulai'] ?>" required>
                                <div class="form-text text-muted">Contoh default: 05:30</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Jam Batas Akhir Scan</label>
                                <input type="time" name="jam_selesai" class="form-control form-control-lg" value="<?= $setting['jam_selesai'] ?>" required>
                                <div class="form-text text-muted">Contoh default: 07:00</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kontrol Manual Kamera</label>
                                <select name="status_manual" class="form-select form-select-lg fw-bold" required>
                                    <option value="otomatis" <?= $setting['status_manual'] == 'otomatis' ? 'selected' : '' ?>>🟢 Otomatis (Ikut Jam Atas)</option>
                                    <option value="buka" <?= $setting['status_manual'] == 'buka' ? 'selected' : '' ?>>🔵 Paksa Buka (Bypass Jam)</option>
                                    <option value="tutup" <?= $setting['status_manual'] == 'tutup' ? 'selected' : '' ?>>🔴 Paksa Tutup Absen</option>
                                </select>
                                <div class="form-text text-muted">Gunakan "Paksa Buka" jika ada kendala/ujian siang hari.</div>
                            </div>
                        </div>

                        <hr class="text-muted">

                        <div class="mb-4">
                            <h5 class="fw-bold text-secondary mb-3"><i class="fab fa-whatsapp text-success me-1"></i> Template Pesan WhatsApp Notifikasi</h5>
                            <label class="form-label text-muted">Tulis format teks yang akan dikirim otomatis ke nomor handphone orang tua siswa:</label>
                            <textarea name="pesan_wa" class="form-control" rows="5" style="font-family: monospace; font-size: 0.95rem;" required><?= $setting['pesan_wa'] ?></textarea>
                            
                            <div class="card bg-light border-0 mt-3">
                                <div class="card-body py-2 px-3">
                                    <small class="text-secondary fw-bold"><i class="fas fa-info-circle me-1 text-primary"></i> Panduan Kode Pengganti Otomatis (Case Sensitive):</small>
                                    <div class="row mt-1 small text-muted">
                                        <div class="col-sm-3"><code>{nama}</code> : Nama Lengkap Siswa</div>
                                        <div class="col-sm-3"><code>{nisn}</code> : Nomor NISN Siswa</div>
                                        <div class="col-sm-3"><code>{jam}</code> : Jam Deteksi Wajah</div>
                                        <div class="col-sm-3"><code>{status}</code> : Status Hadir/Terlambat</div>
                                    </div>
                                    <span class="text-danger style-italic small mt-1 d-block">*Tips WA: Gunakan simbol asteris (bintang) untuk menebalkan kata, contoh: *Tebal*</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold rounded-pill shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Semua Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>