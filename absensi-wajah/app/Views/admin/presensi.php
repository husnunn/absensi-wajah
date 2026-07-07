<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Rekap Presensi</h1>
    <a href="<?= site_url('admin/input-manual') ?>" class="btn btn-warning text-dark fw-bold">+ Input Manual (Izin/Sakit)</a>
</div>

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form id="form-filter" action="<?= site_url('admin/presensi') ?>" method="get">
            <div class="row align-items-end">
                <div class="col-md-3 mb-2">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="<?= $filter_tgl_mulai ?? date('Y-m-d') ?>">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="<?= $filter_tgl_selesai ?? date('Y-m-d') ?>">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label fw-bold">Kelas</label>
                    <select name="kelas" class="form-select">
                        <option value="">-- Semua Kelas --</option>
                        <?php foreach($daftar_kelas as $k): ?>
                            <option value="<?= $k['kelas'] ?>" <?= (isset($filter_kelas) && $filter_kelas == $k['kelas']) ? 'selected' : '' ?>><?= $k['kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary fw-bold w-100">🔍 Filter Layar</button>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="button" onclick="downloadExcelPintar()" class="btn btn-success fw-bold w-100">📥 Cetak Excel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive" style="max-height: 62vh; overflow: auto; border: none;">
        <table id="tabel-presensi" class="table table-bordered table-striped table-hover align-middle w-100">
            <thead class="table-dark" style="position: sticky; top: 0; z-index: 2;">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="12%">Tanggal</th>
                    <th width="20%">Siswa</th>
                    <th width="10%">Kelas</th>
                    <th width="10%">Status</th>
                    <th>Keterangan</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($presensi as $row): ?>
                <tr>
                    <td class="text-center" data-label="No"><?= $no++ ?></td>
                    <td data-label="Tanggal"><?= date('d-m-Y', strtotime($row['tanggal'])) ?> <br> <small class="text-muted"><?= $row['waktu'] ?> WIB</small></td>
                    <td data-label="Siswa"><strong><?= $row['nama'] ?></strong> <br> <small><?= $row['nisn'] ?></small></td>
                    <td data-label="Kelas"><?= $row['kelas'] ?></td>
                    <td data-label="Status">
                        <?php if($row['status'] == 'Hadir'): ?>
                            <span class="badge bg-success">Hadir</span>
                        <?php elseif($row['status'] == 'Izin'): ?>
                            <span class="badge bg-warning text-dark">Izin</span>
                        <?php elseif($row['status'] == 'Sakit'): ?>
                            <span class="badge bg-warning text-dark">Sakit</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Alfa</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Keterangan"><?= $row['keterangan'] ?: '-' ?></td>
                    <td class="text-center" data-label="Aksi">
                        <div class="d-flex justify-content-center gap-1 flex-wrap aksi-container">
                            <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>">
                                Edit
                            </button>
                            <button type="button" class="btn btn-danger fw-bold btn-hapus" data-url="<?= site_url('admin/hapus_presensi/' . $row['id']) ?>">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<?php foreach($presensi as $row): ?>
<div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $row['id']; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel<?= $row['id']; ?>">Edit Presensi - <?= $row['nama']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('admin/update_presensi'); ?>" method="post">
                <div class="modal-body text-dark">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">Status Kehadiran</label>
                        <select name="status" class="form-select" required>
                            <option value="Hadir" <?= ($row['status'] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
                            <option value="Izin" <?= ($row['status'] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
                            <option value="Sakit" <?= ($row['status'] == 'Sakit') ? 'selected' : ''; ?>>Sakit</option>
                            <option value="Alfa" <?= ($row['status'] == 'Alfa') ? 'selected' : ''; ?>>Alfa</option>
                        </select>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" value="<?= $row['keterangan']; ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    var tabelPresensiRealtime;

    function refreshPresensiOtomatis() {
        $.get(window.location.href, function(htmlData) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(htmlData, 'text/html');
            var newTbody = $(doc).find('#tabel-presensi tbody').html(); 
            
            if (tabelPresensiRealtime) {
                tabelPresensiRealtime.destroy();
            }
            
            $('#tabel-presensi tbody').html(newTbody);
            
            tabelPresensiRealtime = $('#tabel-presensi').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" },
                "pageLength": 10,
                "lengthMenu": [5, 10, 25, 50],
                "order": [], 
                "stateSave": true 
            });
        });
    }

    $(document).ready(function() {
        if ($('#tabel-presensi').length) {
            tabelPresensiRealtime = $('#tabel-presensi').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" },
                "pageLength": 10,
                "lengthMenu": [5, 10, 25, 50],
                "order": [],
                "stateSave": true
            });
            setInterval(refreshPresensiOtomatis, 15000); 
        }

        $(document).on('click', '.btn-hapus', function(e) {
            e.preventDefault();
            let urlHapus = $(this).data('url');
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data presensi ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = urlHapus;
                }
            });
        });

        <?php if (session()->getFlashdata('success')) : ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success') ?>',
                confirmButtonColor: '#198754'
            });
        <?php endif; ?>
    }); 

    function downloadExcelPintar() {
        let form = $('#form-filter');
        let tglMulai = form.find('input[name="tgl_mulai"]').val();
        let tglSelesai = form.find('input[name="tgl_selesai"]').val();
        let kelas = form.find('select[name="kelas"]').val();

        let urlExport = '<?= site_url('admin/export_excel') ?>' + 
                        '?tgl_mulai=' + tglMulai + 
                        '&tgl_selesai=' + tglSelesai + 
                        '&kelas=' + kelas;
        window.location.href = urlExport;
    }
</script>
<?= $this->endSection() ?>