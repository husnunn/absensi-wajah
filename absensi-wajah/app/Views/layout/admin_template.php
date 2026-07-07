<?php
$current_url = $_SERVER['REQUEST_URI'];
$is_tambah_siswa   = (strpos($current_url, 'tambah-siswa') !== false || strpos($current_url, 'registrasi-wajah') !== false);
$is_lihat_siswa    = (strpos($current_url, 'admin/siswa') !== false && !$is_tambah_siswa);
$is_siswa_dropdown = ($is_lihat_siswa || $is_tambah_siswa);
$is_input_manual      = (strpos($current_url, 'input-manual') !== false);
$is_rekap_presensi    = (strpos($current_url, 'admin/presensi') !== false && !$is_input_manual);
$is_presensi_dropdown = ($is_rekap_presensi || $is_input_manual);
$is_dashboard = (!$is_siswa_dropdown && !$is_presensi_dropdown);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin - SMP DU 5 Jombang' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
            color: #333;
            overflow-x: hidden;
        }

        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #111416;
            padding-top: 20px;
            z-index: 1040;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-brand {
            padding: 0 24px 20px 24px;
            font-size: 1.15rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #1f2427;
            margin-bottom: 15px;
        }
        .sidebar a {
            padding: 12px 24px;
            text-decoration: none;
            font-size: 0.95rem;
            color: #adb5bd;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .sidebar a i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        .sidebar a:hover, .sidebar a.active {
            color: #fff;
            background-color: #1a1d20;
        }
        .sidebar a.active {
            font-weight: 600;
            border-left: 4px solid #0d6efd;
            background-color: #1a1d20;
        }
        .sidebar a.sub-active {
            color: #fff !important;
            font-weight: 600;
            border-left: 3px solid #ffc107;
        }
        .sidebar .dropdown-btn {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            outline: none;
            padding: 12px 24px;
            font-size: 0.95rem;
            color: #adb5bd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .sidebar .dropdown-btn:hover {
            color: #fff;
            background-color: #1a1d20;
        }
        .sidebar .dropdown-container {
            background-color: #0b0c0d;
        }
        
        .dropdown-arrow-icon {
            transition: transform 0.3s ease;
        }
        .dropdown-btn[aria-expanded="true"] .dropdown-arrow-icon {
            transform: rotate(180deg);
        }

        .sidebar hr {
            margin: 15px 24px;
            border-color: #1f2427;
            opacity: 1;
        }

        .main-content {
            margin-left: 260px;
            padding: 25px 35px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        .top-navbar {
            background-color: #fff;
            padding: 15px 35px;
            margin-left: 260px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        .toggle-btn {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #495057;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
        }

        #sidebarOverlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1020;
        }

        @media (min-width: 769px) {
            body.sidebar-toggled .sidebar { left: -260px; }
            body.sidebar-toggled .main-content, body.sidebar-toggled .top-navbar { margin-left: 0; }
        }

        .aksi-container { white-space: nowrap !important; }
        .aksi-container .btn {
            font-size: 0.85rem !important;
            padding: 5px 10px !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .sidebar { left: -260px; }
            .main-content, .top-navbar { margin-left: 0; padding: 15px; }
            .top-navbar { padding: 15px 20px; }
            body.sidebar-toggled .sidebar { left: 0; }
            body.sidebar-toggled #sidebarOverlay { display: block; }
            .table-responsive table, .table-responsive tbody, .table-responsive tr, .table-responsive td { display: block !important; width: 100% !important; }
            .table-responsive thead { display: none !important; }
            .table-responsive tbody tr { margin-bottom: 20px !important; border: 1px solid #dee2e6 !important; border-radius: 12px !important; box-shadow: 0 4px 8px rgba(0,0,0,0.05) !important; background-color: #fff !important; padding: 12px !important; }
            .table-responsive tbody td { display: flex !important; justify-content: space-between !important; align-items: center !important; text-align: right !important; border: none !important; border-bottom: 1px dashed #efefef !important; padding: 10px 4px !important; background: none !important; }
            .table-responsive tbody td::before { content: attr(data-label); font-weight: 700; color: #6c757d; text-align: left; }
            .table-responsive tbody td:last-child { border-bottom: none !important; display: block !important; text-align: center !important; padding-top: 15px !important; }
            .table-responsive tbody td:last-child::before { display: none !important; }
            .aksi-container { display: flex !important; flex-direction: column !important; gap: 6px !important; width: 100% !important; }
            .aksi-container .btn { width: 100% !important; margin: 0 !important; }
            .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { text-align: center !important; margin-top: 10px !important; }
            .dataTables_wrapper .dataTables_filter input { width: 100% !important; margin-left: 0 !important; margin-top: 5px !important; }
        }
    </style>
</head>
<body>

    <div id="sidebarOverlay"></div>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-school text-primary me-2"></i> SMP Darul Ulum 5
        </div>
        
        <a href="<?= site_url('admin') ?>" class="<?= $is_dashboard ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <a class="dropdown-btn <?= $is_siswa_dropdown ? 'active' : '' ?>" data-bs-toggle="collapse" href="#menuSiswa" role="button" aria-expanded="<?= $is_siswa_dropdown ? 'true' : 'false' ?>">
            <span><i class="fas fa-user-graduate"></i> Data Siswa</span>
            <i class="fas fa-chevron-down dropdown-arrow-icon" style="font-size: 0.8em;"></i>
        </a>
        <div class="collapse <?= $is_siswa_dropdown ? 'show' : '' ?>" id="menuSiswa">
            <div class="dropdown-container">
                <a href="<?= site_url('admin/siswa') ?>" class="ps-5 <?= $is_lihat_siswa ? 'sub-active' : '' ?>" style="font-size: 0.9em;">- Lihat Semua Siswa</a>
                <a href="<?= site_url('admin/tambah-siswa') ?>" class="ps-5 <?= $is_tambah_siswa ? 'sub-active' : '' ?>" style="font-size: 0.9em;">- Tambah Siswa Baru</a>
            </div>
        </div>

        <a class="dropdown-btn <?= $is_presensi_dropdown ? 'active' : '' ?>" data-bs-toggle="collapse" href="#menuPresensi" role="button" aria-expanded="<?= $is_presensi_dropdown ? 'true' : 'false' ?>">
            <span><i class="fas fa-calendar-check"></i> Presensi</span>
            <i class="fas fa-chevron-down dropdown-arrow-icon" style="font-size: 0.8em;"></i>
        </a>
        <div class="collapse <?= $is_presensi_dropdown ? 'show' : '' ?>" id="menuPresensi">
            <div class="dropdown-container">
                <a href="<?= site_url('admin/presensi') ?>" class="ps-5 <?= $is_rekap_presensi ? 'sub-active' : '' ?>" style="font-size: 0.9em;">- Rekap Presensi</a>
                <a href="<?= site_url('admin/input-manual') ?>" class="ps-5 <?= $is_input_manual ? 'sub-active' : '' ?>" style="font-size: 0.9em;">- Input Manual</a>
            </div>
        </div>

        <a href="<?= site_url('admin/setting') ?>" class="<?= isset($is_setting) && $is_setting ? 'active' : '' ?>">
            <i class="fas fa-cogs"></i> Pengaturan Presensi
        </a>

        <a href="<?= site_url('scan') ?>" target="_blank">
            <i class="fas fa-camera"></i> Buka Kamera Scan
        </a>
        <hr>
        <a href="<?= site_url('auth/logout') ?>" class="text-danger fw-bold" onclick="return confirm('Yakin ingin keluar dari panel admin?');">
            <i class="fas fa-sign-out-alt text-danger"></i> Keluar (Logout)
        </a>
    </div>

    <div class="top-navbar">
        <button class="toggle-btn d-none d-md-block" id="desktopToggleBtn">
            <i class="fas fa-bars"></i>
        </button>
        <button class="toggle-btn d-block d-md-none" id="mobileToggleBtn">
            <i class="fas fa-bars"></i>
        </button>

        <div class="d-flex align-items-center">
            <span class="text-muted me-3 d-none d-sm-inline">Halo, <strong><?= session()->get('nama_admin') ?? 'Administrator' ?></strong></span>
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; font-weight: 700;">
                A
            </div>
        </div>
    </div>

    <div class="main-content">
        <div style="height: 15px;"></div>
        <?= $this->renderSection('content') ?>
    </div>

    <?= $this->renderSection('modals') ?>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            function toggleSidebar() { $('body').toggleClass('sidebar-toggled'); }
            $('#mobileToggleBtn, #desktopToggleBtn, #sidebarOverlay').on('click', function() { toggleSidebar(); });
            $(window).resize(function() {
                if($(window).width() > 768) { $('#sidebarOverlay').hide(); } 
                else { if($('body').hasClass('sidebar-toggled')) { $('#sidebarOverlay').show(); } }
            });
        });

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        <?php if (session()->getFlashdata('success')) : ?>
            Toast.fire({
                icon: 'success',
                title: '<?= session()->getFlashdata('success') ?>'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Toast.fire({
                icon: 'error',
                title: '<?= session()->getFlashdata('error') ?>'
            });
        <?php endif; ?>

        function konfirmasiHapus(url) {
            Swal.fire({
                title: 'Yakin mau hapus data ini?',
                text: "Data yang sudah dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545', 
                cancelButtonColor: '#6c757d',  
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            })
        }
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>