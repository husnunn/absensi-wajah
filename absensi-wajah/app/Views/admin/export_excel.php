<?php

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Presensi_SMPDU5_" . date('Ymd') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Export Laporan Presensi</title>
    <style>
        body { font-family: sans-serif; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .title { font-size: 16px; font-weight: bold; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="title">LAPORAN REKAP PRESENSI SISWA</div>
    <div class="title">SMP DU 5 JOMBANG</div>
    <p>
        <b>Periode:</b> <?= date('d-m-Y', strtotime($tgl_mulai)) ?> s/d <?= date('d-m-Y', strtotime($tgl_selesai)) ?> <br>
        <b>Filter Kelas:</b> <?= $kelas ?>
    </p>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th>Tanggal</th>
                <th>Waktu Scan</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($presensi as $row): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                <td><?= $row['waktu'] ?> WIB</td>
                <td>'<?= $row['nisn'] ?></td>
                <td><b><?= strtoupper($row['nama']) ?></b></td>
                <td><?= $row['kelas'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['keterangan'] ?: '-' ?></td>
            </tr>
            <?php endforeach; ?>

            <?php if(empty($presensi)): ?>
            <tr>
                <td colspan="8" class="text-center" style="padding: 15px; color: #777;">Tidak ada data presensi pada rentang tanggal ini.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>