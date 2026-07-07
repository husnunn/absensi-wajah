<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rute Utama langsung diarahkan ke halaman Login
$routes->get('/', 'Auth::index');

// Rute Khusus Kamera Scan
$routes->get('scan', 'Home::index'); 

// Manajemen Grup Rute Admin
$routes->get('admin', 'Admin::index');
$routes->get('admin/siswa', 'Admin::siswa');
$routes->get('admin/presensi', 'Admin::presensi');
$routes->get('admin/tambah-siswa', 'Admin::tambah_siswa');
$routes->post('admin/simpan-siswa', 'Admin::simpan_siswa');
$routes->get('admin/setting', 'Admin::setting');
$routes->post('admin/simpan-setting', 'Admin::simpan_setting');

$routes->match(['get', 'post'], 'admin/ajax_list_siswa', 'Admin::ajax_list_siswa');
$routes->match(['get', 'post'], 'admin/ambil_list_kelas', 'Admin::ambil_list_kelas');

// Rute untuk Edit & Hapus Siswa
$routes->get('admin/edit-siswa/(:any)', 'Admin::edit_siswa/$1');
$routes->post('admin/update-siswa', 'Admin::update_siswa');
$routes->get('admin/hapus-siswa/(:any)', 'Admin::hapus_siswa/$1');
$routes->get('admin/hapus_wajah/(:any)', 'Admin::hapus_wajah/$1');

// Rute Input Manual
$routes->get('admin/input-manual', 'Admin::input_manual');
$routes->post('admin/simpan-manual', 'Admin::simpan_manual');

// Rute Registrasi Wajah & Vektor Wajah
$routes->get('admin/registrasi-wajah/(:num)', 'Admin::registrasi_wajah/$1');
$routes->post('admin/simpan-vektor', 'Admin::simpan_vektor');
$routes->get('admin/get-vektor', 'Admin::get_semua_vektor');
$routes->post('admin/catat-kehadiran', 'Admin::catat_kehadiran');

// Rute Update & Hapus Presensi
$routes->post('admin/update_presensi', 'Admin::update_presensi');
$routes->get('admin/hapus_presensi/(:num)', 'Admin::hapus_presensi/$1');

// Rute Fitur Ekspor & Data Realtime
$routes->get('admin/export_excel', 'Admin::export_excel');
$routes->get('admin/getLiveStats', 'Admin::getLiveStats');
$routes->post('admin/cek-nisn', 'Admin::cek_nisn');

// Rute untuk Sistem Otentikasi / Login
$routes->get('auth', 'Auth::index');
$routes->post('auth/process', 'Auth::process');
$routes->get('auth/logout', 'Auth::logout');