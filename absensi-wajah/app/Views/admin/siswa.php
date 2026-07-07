<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Data Siswa</h1>
    <a href="<?= site_url('admin/tambah-siswa') ?>" class="btn btn-primary fw-bold shadow-sm">
        <i class="fas fa-plus me-1"></i> Tambah Data Siswa
    </a>
</div> 

<div class="card mb-4 shadow-sm border-0" style="position: sticky; top: 75px; z-index: 1020; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(5px);">
    <div class="card-body rounded">
        <div class="row align-items-end g-3">
            
            <div class="col-md-5">
                <label class="form-label fw-bold text-secondary"><i class="fas fa-filter text-primary me-1"></i> Saring Kelas:</label>
                <div class="d-flex gap-2">
                    <select id="filter-kelas-dropdown" class="form-select fw-bold border-primary text-primary shadow-sm">
                        <option value="">-- Tampilkan Semua Kelas --</option>
                    </select>
                    <button id="btn-reset-filter" type="button" class="btn btn-danger fw-bold shadow-sm" title="Kembalikan ke Semua Data">
                        <i class="fas fa-sync-alt"></i> Reset
                    </button>
                </div>
            </div>

            <div class="col-md-7">
                <label class="form-label fw-bold text-secondary"><i class="fas fa-search text-success me-1"></i> Cari Data Siswa:</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-success text-white border-success"><i class="fas fa-search"></i></span>
                    <input type="text" id="pencarian-custom" class="form-control fw-bold border-success" placeholder="Ketik Nama atau NISN siswa di sini...">
                </div>
            </div>

        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table id="tabel-siswa-server" class="table table-striped table-hover table-bordered w-100 align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Nomor WA Ortu</th>
                        <th width="15%">Status Wajah</th>
                        <th width="20%">Aksi Data</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $.ajax({
            url: "<?= site_url('admin/ambil_list_kelas') ?>",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                let opsi = '<option value="">-- Tampilkan Semua Kelas --</option>';
                data.forEach(function(kls) {
                    opsi += `<option value="${kls}">${kls}</option>`;
                });
                $('#filter-kelas-dropdown').html(opsi);
            }
        });

        let tabelSiswa = $('#tabel-siswa-server').DataTable({
            "processing": true,
            "serverSide": true,
            "dom": "lrtip",
            "ajax": {
                "url": "<?= site_url('admin/ajax_list_siswa') ?>", 
                "type": "POST",
                "data": function(d) {
                    d.kelas = $('#filter-kelas-dropdown').val();
                }
            },
            "columnDefs": [
                { "targets": [0, 5, 6], "orderable": false },
                { "targets": [0, 1, 3, 4, 5], "className": "text-center" }
            ],
            "createdRow": function(row, data, dataIndex) {
                $(row).find('td').eq(0).attr('data-label', 'No');
                $(row).find('td').eq(1).attr('data-label', 'NISN');
                $(row).find('td').eq(2).attr('data-label', 'Nama Siswa');
                $(row).find('td').eq(3).attr('data-label', 'Kelas');
                $(row).find('td').eq(4).attr('data-label', 'Nomor WA Ortu');
                $(row).find('td').eq(5).attr('data-label', 'Status Wajah');
                $(row).find('td').eq(6).attr('data-label', 'Aksi Data').addClass('aksi-container');
            },
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data",
                "zeroRecords": "Maaf, data siswa tidak ditemukan",
                "info": "Halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data",
                "infoFiltered": "(dari _MAX_ total data)",
                "paginate": { "first": "Pertama", "last": "Terakhir", "next": "Maju", "previous": "Mundur" }
            }
        });

        $('#pencarian-custom').on('keyup', function() {
            tabelSiswa.search(this.value).draw();
        });

        function refreshSiswaOtomatis() {
            tabelSiswa.ajax.reload(null, false);
        }

        $('#filter-kelas-dropdown').change(function() {
            refreshSiswaOtomatis();
        });

        $('#btn-reset-filter').click(function() {
            $('#filter-kelas-dropdown').val('');
            $('#pencarian-custom').val(''); 
            tabelSiswa.search('').draw();
            refreshSiswaOtomatis();
        });

        $(document).on('click', '.btn-reg-wajah', function() {
            let urlReg = $(this).data('url');
            window.location.href = urlReg;
        });

        $(document).on('click', '.btn-hapus-wajah', function() {
            let urlHapusWajah = $(this).data('url');
            Swal.fire({
                title: 'Hapus data wajah?',
                text: "Data vektor wajah akan dikosongkan. Siswa harus melakukan scan registrasi ulang nanti.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e0a800', 
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-portrait"></i> Ya, Hapus Wajah!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: urlHapusWajah,
                        type: 'GET',
                        dataType: 'JSON',
                        success: function(response) {
                            if (response.status === 'success') {
                                Toast.fire({ icon: 'success', title: response.message });
                                refreshSiswaOtomatis(); 
                            } else {
                                Swal.fire('Gagal!', 'Terjadi kesalahan sistem.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Gagal menghubungi server.', 'error');
                        }
                    });
                }
            });
        });

        $(document).on('click', '.btn-hapus-siswa', function() {
            let urlHapusSiswa = $(this).data('url');
            Swal.fire({
                title: 'Yakin hapus data siswa?',
                text: "Semua riwayat presensi siswa ini juga akan ikut terhapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: urlHapusSiswa,
                        type: 'GET',
                        dataType: 'JSON',
                        success: function(response) {
                            if (response.status === 'success') {
                                Toast.fire({ icon: 'success', title: response.message });
                                refreshSiswaOtomatis(); 
                            } else {
                                Swal.fire('Gagal!', 'Terjadi kesalahan sistem.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Gagal menghubungi server.', 'error');
                        }
                    });
                }
            });
        });

    });
</script>
<?= $this->endSection() ?>