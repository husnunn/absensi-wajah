<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single { height: 38px !important; padding-top: 4px; border: 1px solid #dee2e6; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { top: 5px !important; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Input Presensi Manual</h1>
    <a href="<?= site_url('admin/presensi') ?>" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm col-md-8">
    <div class="card-body">
        <form id="form-input-manual">
            <div class="mb-3">
                <label class="form-label">Cari & Pilih Siswa</label>
                <select name="nisn" id="pilih-siswa" class="form-control" required>
                    <option value="">-- Ketik Nama atau NISN --</option>
                    <?php foreach ($siswa as $s) : ?>
                        <option value="<?= $s['nisn'] ?>"><?= $s['nisn'] ?> - <?= $s['nama'] ?> (<?= $s['kelas'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status Kehadiran</label>
                    <select name="status" class="form-select" required>
                        <option value="Hadir">Hadir</option>
                        <option value="Terlambat">Terlambat</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alfa">Alfa</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Keterangan (Opsional)</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Datang telat / Surat sakit menyusul / Izin acara keluarga"></textarea>
            </div>
            
            <button type="submit" id="btn-simpan" class="btn btn-warning fw-bold text-dark">
                <i class="fas fa-save me-1"></i> Simpan Presensi
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#pilih-siswa').select2({
            placeholder: "-- Ketik Nama atau NISN --",
            allowClear: true,
            width: '100%'
        });

        $('#form-input-manual').on('submit', function(e) {
            e.preventDefault();
            
            let btn = $('#btn-simpan');
            let form = $(this);

            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');

            $.ajax({
                url: "<?= site_url('admin/simpan-manual') ?>",
                type: "POST",
                data: form.serialize(),
                dataType: "JSON",
                success: function(response) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan Presensi');

                    if (response.status === 'success') {
                        Toast.fire({
                            icon: 'success',
                            title: response.message
                        });

                        form[0].reset();
                        $('#pilih-siswa').val(null).trigger('change');
                        
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Peringatan!',
                            text: response.message,
                            confirmButtonColor: '#f39c12'
                        });
                    }
                },
                error: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan Presensi');
                    Swal.fire('Error!', 'Gagal menghubungi server.', 'error');
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>