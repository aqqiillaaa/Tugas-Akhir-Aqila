<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ─── Landing Page ─────────────────────────────────────────────────────────────
$routes->get('/', 'Home::index');

// ─── Auth ─────────────────────────────────────────────────────────────────────
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// ─── ADMIN ────────────────────────────────────────────────────────────────────
$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], function ($routes) {

    $routes->get('dashboard', 'Dashboard::index');

    // ── Data Master: Lokasi ──
    $routes->get('lokasi', 'Lokasi::index');
    $routes->get('lokasi/tambah', 'Lokasi::tambah');
    $routes->post('lokasi/simpan', 'Lokasi::simpan');
    $routes->get('lokasi/edit/(:num)', 'Lokasi::edit/$1');
    $routes->post('lokasi/update/(:num)', 'Lokasi::update/$1');
    $routes->get('lokasi/hapus/(:num)', 'Lokasi::hapus/$1');

    // ── Data Master: Unit ──
    $routes->get('unit', 'Unit::index');
    $routes->get('unit/tambah', 'Unit::tambah');
    $routes->post('unit/simpan', 'Unit::simpan');
    $routes->get('unit/edit/(:num)', 'Unit::edit/$1');
    $routes->post('unit/update/(:num)', 'Unit::update/$1');
    $routes->get('unit/hapus/(:num)', 'Unit::hapus/$1');

    // ── Data Master: Aset ──
    $routes->get('aset', 'Aset::index');
    $routes->get('aset/tambah', 'Aset::tambah');
    $routes->post('aset/simpan', 'Aset::simpan');
    $routes->get('aset/edit/(:num)', 'Aset::edit/$1');
    $routes->post('aset/update/(:num)', 'Aset::update/$1');
    $routes->get('aset/hapus/(:num)', 'Aset::hapus/$1');
    $routes->get('aset/monitoring', 'Aset::monitoring');

    $routes->get('get-unit-by-lokasi/(:num)', 'Aset::getUnitByLokasi/$1');

    // ── Data Master: Stok ──
    $routes->get('stok', 'Stok::index');
    $routes->get('stok/tambah', 'Stok::tambah');
    $routes->post('stok/simpan', 'Stok::simpan');
    $routes->get('stok/edit/(:num)', 'Stok::edit/$1');
    $routes->post('stok/update/(:num)', 'Stok::update/$1');
    $routes->get('stok/hapus/(:num)', 'Stok::hapus/$1');

    // ── Manajemen Pengguna ──
    $routes->get('pengguna', 'Pengguna::index');
    $routes->get('pengguna/tambah', 'Pengguna::tambah');
    $routes->post('pengguna/simpan', 'Pengguna::simpan');
    $routes->get('pengguna/edit/(:num)', 'Pengguna::edit/$1');
    $routes->post('pengguna/update/(:num)', 'Pengguna::update/$1');
    $routes->get('pengguna/hapus/(:num)', 'Pengguna::hapus/$1');
    $routes->get('pengguna/toggle/(:num)', 'Pengguna::toggleStatus/$1');

    // ── Manajemen Laporan ──
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/detail/(:num)', 'Laporan::detail/$1');
   $routes->get('laporan', 'Laporan::index');
$routes->get('laporan/export-excel', 'Laporan::exportExcel');
$routes->get('laporan/cetak-pdf/(:num)', 'Laporan::cetakPdf/$1');
$routes->get('laporan/detail/(:num)', 'Laporan::detail/$1');
$routes->get('laporan/export-pdf/(:num)', 'Laporan::exportPdf/$1');
    $routes->post('laporan/verifikasi/(:num)', 'Laporan::verifikasi/$1');
    $routes->post('laporan/jadwal-cepat/(:num)', 'Laporan::jadwalCepat/$1');
    $routes->post('laporan/konfirmasi/(:num)', 'Laporan::konfirmasi/$1');
    $routes->post('laporan/tolak/(:num)', 'Laporan::tolak/$1');
    $routes->post('laporan/tugaskan/(:num)', 'Laporan::tugaskan/$1');
    $routes->post('laporan/update-jadwal/(:num)', 'Laporan::updateJadwal/$1');
    $routes->post('admin/laporan/jadwal-cepat/(:num)', 'Admin\Laporan::jadwalCepat/$1');  // AJAX inline jadwal

    // ── Monitoring ──
    $routes->get('monitoring', 'Monitoring::index');
    $routes->get('monitoring/detail/(:num)', 'Monitoring::detail/$1');

    $routes->get('monitoring-dashboard', 'MonitoringDashboard::index');

    $routes->get('nlp/akurasi', 'NlpAkurasi::index');

    $routes->get('notifikasi', 'Notifikasi::index');
    $routes->get('notifikasi/baca/(:num)', 'Notifikasi::baca/$1');
    $routes->get('notifikasi/baca-semua', 'Notifikasi::bacaSemua');
    $routes->get('notifikasi/poll', 'Notifikasi::poll');

    $routes->get('profil', 'Profil::index');
    $routes->post('profil/update', 'Profil::update');
    $routes->post('profil/ganti-password', 'Profil::gantiPassword');
});

// ─── PELAPOR ──────────────────────────────────────────────────────────────────
$routes->group('pelapor', ['filter' => ['auth', 'role:pelapor'], 'namespace' => 'App\Controllers\Pelapor'], function ($routes) {

    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('laporan/buat', 'Laporan::buat');
    $routes->post('laporan/kirim', 'Laporan::kirim');
    $routes->get('laporan/riwayat', 'Laporan::riwayat');
    $routes->get('laporan/detail/(:num)', 'Laporan::tracking/$1');
    $routes->get('laporan/tracking/(:num)', 'Laporan::tracking/$1');
    $routes->get('laporan/cetak/(:num)', 'Laporan::cetak/$1');

    $routes->get('get-unit/(:num)', 'Laporan::getUnitByLokasi/$1');
    $routes->get('get-aset/(:num)', 'Laporan::getAsetByUnit/$1');
    $routes->post('laporan/prediksi-kategori', 'Laporan::prediksiKategori');

    $routes->get('notifikasi', 'Notifikasi::index');
    $routes->get('notifikasi/baca/(:num)', 'Notifikasi::baca/$1');
    $routes->get('notifikasi/poll', 'Notifikasi::poll');

    $routes->get('profil', 'Profil::index');
    $routes->post('profil/update', 'Profil::update');
    $routes->post('profil/ganti-password', 'Profil::gantiPassword');
});

// ─── TEKNISI ──────────────────────────────────────────────────────────────────
$routes->group('teknisi', ['filter' => ['auth', 'role:teknisi'], 'namespace' => 'App\Controllers\Teknisi'], function ($routes) {

    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('tugas', 'Tugas::index');
    $routes->get('tugas/detail/(:num)', 'Tugas::detail/$1');
    $routes->get('tugas/mulai/(:num)', 'Tugas::mulai/$1');
    $routes->get('tugas/riwayat/(:num)', 'Tugas::riwayatDetail/$1');

    $routes->get('perbaikan', 'Perbaikan::index');
    $routes->get('perbaikan/(:num)', 'Perbaikan::index/$1');
    $routes->post('perbaikan/update/(:num)', 'Perbaikan::update/$1');
    $routes->post('perbaikan/selesai/(:num)', 'Perbaikan::selesai/$1');
    $routes->post('perbaikan/tambah-stok/(:num)', 'Perbaikan::tambahStok/$1');

    $routes->get('stok', 'Stok::index');
    $routes->post('stok/gunakan', 'Stok::gunakan');

    $routes->get('riwayat', 'Riwayat::index');
    $routes->get('riwayat/detail/(:num)', 'Riwayat::detail/$1');

    $routes->get('notifikasi', 'Notifikasi::index');
    $routes->get('notifikasi/baca/(:num)', 'Notifikasi::baca/$1');
    $routes->get('notifikasi/poll', 'Notifikasi::poll');

    $routes->get('profil', 'Profil::index');
    $routes->post('profil/update', 'Profil::update');
    $routes->post('profil/ganti-password', 'Profil::gantiPassword');
});

