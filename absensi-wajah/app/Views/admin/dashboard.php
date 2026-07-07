<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<style>
    .card-stat { border: none; border-radius: 12px; transition: transform 0.2s; }
    .card-stat:hover { transform: translateY(-5px); }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
    <div>
        <h1 class="h2 mb-0">Dashboard Admin</h1>
        <p class="text-muted mb-0">Selamat datang di sistem manajemen presensi wajah.</p>
    </div>
    <div class="text-end">
        <div id="realtime-date" class="fw-bold text-secondary"></div>
        <div id="realtime-clock" class="fs-4 fw-bold text-primary"></div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-stat bg-success text-white shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase opacity-75 mb-2 fs-7 fw-bold">Hadir Hari Ini</h6>
                    <h2 id="stat-hadir" class="display-6 fw-bold mb-0"><?= $totalHadir ?? 0 ?></h2>
                </div>
                <div class="opacity-50">
                    <i class="fas fa-user-check fa-3x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat bg-warning text-dark shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase opacity-75 mb-2 fs-7 fw-bold">Izin / Sakit</h6>
                    <h2 id="stat-izinsakit" class="display-6 fw-bold mb-0"><?= $totalIzinSakit ?? 0 ?></h2>
                </div>
                <div class="opacity-50">
                    <i class="fas fa-notes-medical fa-3x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat bg-danger text-white shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase opacity-75 mb-2 fs-7 fw-bold">Alfa</h6>
                    <h2 id="stat-alfa" class="display-6 fw-bold mb-0"><?= $totalAlfa ?? 0 ?></h2>
                </div>
                <div class="opacity-50">
                    <i class="fas fa-user-times fa-3x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat bg-secondary text-white shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase opacity-75 mb-2 fs-7 fw-bold">Belum Presensi</h6>
                    <h2 id="stat-belumabsen" class="display-6 fw-bold mb-0"><?= $totalBelumAbsen ?? 0 ?></h2>
                </div>
                <div class="opacity-50">
                    <i class="fas fa-user-clock fa-3x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history me-2"></i> Log Aktivitas Presensi Hari Ini</h6>
                <a href="<?= site_url('admin/presensi') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabel-log-presensi">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Waktu</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($listPresensi)): ?>
                                <?php foreach($listPresensi as $log): ?>
                                <tr>
                                    <td class="px-4 text-muted"><i class="far fa-clock me-1"></i> <?= $log['waktu'] ?></td>
                                    <td class="fw-bold"><?= $log['nama'] ?></td>
                                    <td><?= $log['kelas'] ?></td>
                                    <td>
                                        <?php if($log['status'] == 'Hadir'): ?>
                                            <span class="badge bg-success">Hadir</span>
                                        <?php elseif($log['status'] == 'Izin' || $log['status'] == 'Sakit'): ?>
                                            <span class="badge bg-warning text-dark"><?= $log['status'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Alfa</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas presensi hari ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-pie me-2"></i> Persentase Kehadiran</h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="height: 250px; width: 100%;">
                    <canvas id="presensiChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let presensiChart;

    function initGrafik(dataHadir, dataIzinSakit, dataAlfa, dataBelumAbsen) {
        let ctx = document.getElementById('presensiChart').getContext('2d');
        let totalData = dataHadir + dataIzinSakit + dataAlfa + dataBelumAbsen;

        presensiChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: totalData === 0 ? ['Belum ada data'] : ['Hadir', 'Izin / Sakit', 'Alfa', 'Belum Presensi'],
                datasets: [{
                    data: totalData === 0 ? [0, 0, 0, 1] : [dataHadir, dataIzinSakit, dataAlfa, dataBelumAbsen],
                    backgroundColor: totalData === 0 ? ['#e9ecef'] : ['#198754', '#ffc107', '#dc3545', '#6c757d'],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 12, weight: 'bold' }, padding: 15 } },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (totalData === 0 && context.label === 'Belum Presensi') return ' Belum ada data';
                                let value = context.raw;
                                return ` ${context.label}: ${value} Siswa`;
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    }

    function refreshDashboardSecaraOtomatis() {
        $.ajax({
            url: window.location.href,
            type: 'GET',
            success: function(htmlData) {
                var doc = new DOMParser().parseFromString(htmlData, 'text/html');
                
                $('#stat-hadir').text($(doc).find('#stat-hadir').text());
                $('#stat-izinsakit').text($(doc).find('#stat-izinsakit').text());
                $('#stat-alfa').text($(doc).find('#stat-alfa').text());
                $('#stat-belumabsen').text($(doc).find('#stat-belumabsen').text());
                $('#tabel-log-presensi tbody').html($(doc).find('#tabel-log-presensi tbody').html());

                let newHadir = parseInt($(doc).find('#stat-hadir').text()) || 0;
                let newIzinSakit = parseInt($(doc).find('#stat-izinsakit').text()) || 0;
                let newAlfa = parseInt($(doc).find('#stat-alfa').text()) || 0;
                let newBelumAbsen = parseInt($(doc).find('#stat-belumabsen').text()) || 0;
                
                let totalData = newHadir + newIzinSakit + newAlfa + newBelumAbsen;

                if (presensiChart) {
                    presensiChart.data.labels = totalData === 0 ? ['Belum ada data'] : ['Hadir', 'Izin / Sakit', 'Alfa', 'Belum Presensi'];
                    presensiChart.data.datasets[0].data = totalData === 0 ? [0, 0, 0, 1] : [newHadir, newIzinSakit, newAlfa, newBelumAbsen];
                    presensiChart.data.datasets[0].backgroundColor = totalData === 0 ? ['#e9ecef'] : ['#198754', '#ffc107', '#dc3545', '#6c757d'];
                    presensiChart.update();
                }
            }
        });
    }

    function updateTime() {
        const now = new Date();
        const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('realtime-date').textContent = now.toLocaleDateString('id-ID', optionsDate);
        document.getElementById('realtime-clock').textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
    }

    $(document).ready(function() {
        let initHadir = parseInt($('#stat-hadir').text()) || 0;
        let initIzinSakit = parseInt($('#stat-izinsakit').text()) || 0;
        let initAlfa = parseInt($('#stat-alfa').text()) || 0;
        let initBelumAbsen = parseInt($('#stat-belumabsen').text()) || 0;
        initGrafik(initHadir, initIzinSakit, initAlfa, initBelumAbsen);

        setInterval(refreshDashboardSecaraOtomatis, 15000);
        updateTime();
        setInterval(updateTime, 1000);
    });
</script>
<?= $this->endSection() ?>