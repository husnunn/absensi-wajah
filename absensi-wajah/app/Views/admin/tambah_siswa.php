<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Data Siswa</h1>
    <a href="<?= site_url('admin/siswa') ?>" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm col-md-8">
    <div class="card-body">
        <form id="form-tambah-siswa" action="<?= site_url('admin/simpan-siswa') ?>" method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">NISN</label>
                <input type="text" name="nisn" id="input-nisn" class="form-control" required placeholder="Contoh: 0012345678" autocomplete="off">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L">Laki-laki (L)</option>
                    <option value="P">Perempuan (P)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Kelas</label>
                <input type="text" name="kelas" class="form-control" required placeholder="Contoh: 9A">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">No. WA Orang Tua</label>
                <input type="text" name="nomor_wa" class="form-control" required placeholder="Contoh: 081234567890">
            </div>
            <button type="submit" id="btn-simpan" class="btn btn-primary fw-bold">Simpan Data</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {

    $('#input-nisn').on('input', function() {
        let nisn = $(this).val();
        let inputField = $(this);
        
        if (nisn.length >= 4) {
            $.ajax({
                url: '<?= site_url('admin/cek-nisn') ?>',
                type: 'POST',
                data: { nisn: nisn },
                dataType: 'json',
                success: function(response) {
                    $('#nisn-feedback').remove();
                    
                    if (response.status === 'exist') {
                        inputField.addClass('is-invalid').removeClass('is-valid');
                        inputField.after('<div id="nisn-feedback" class="invalid-feedback d-block fw-bold">' + response.message + '</div>');
                        $('#btn-simpan').attr('disabled', true);
                    } else {
                        inputField.addClass('is-valid').removeClass('is-invalid');
                        $('#btn-simpan').attr('disabled', false);
                    }
                }
            });
        } else {
            $('#nisn-feedback').remove();
            inputField.removeClass('is-invalid is-valid');
            $('#btn-simpan').attr('disabled', false);
        }
    });

    $('#form-tambah-siswa').on('submit', function(e) {
        e.preventDefault(); 
        
        let formAction = $(this).attr('action');
        let formData = $(this).serialize();

        $.ajax({
            url: formAction,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });

                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });

                    $('#form-tambah-siswa')[0].reset(); 
                    $('#input-nisn').removeClass('is-valid is-invalid');
                    $('#input-nisn').focus(); 
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: response.message });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan sistem saat menyimpan data.' });
            }
        });
    });
});
</script>
<?= $this->endSection() ?>