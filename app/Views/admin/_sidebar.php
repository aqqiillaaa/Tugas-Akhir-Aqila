<?php
$uri     = service('uri');
$segment = $uri->getSegment(2); // e.g. dashboard, lokasi, unit ...
?>
<div class="sidebar-nav">
  <!-- Dashboard -->
    <div class="nav-item">
    <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= $segment === 'dashboard' ? 'active' : '' ?>">
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
  </div>

  <!-- Data Master -->
    <div class="nav-item">
    <a href="#dataMaster" class="nav-link <?= in_array($segment, ['lokasi','unit','aset','pengguna']) ? 'active' : '' ?>"
       data-bs-toggle="collapse"
       aria-expanded="<?= in_array($segment, ['lokasi','unit','aset','stok']) ? 'true' : 'false' ?>">
      <i class="fas fa-database"></i> Data Master <i class="fas fa-chevron-right arrow ms-auto"></i>
    </a>
    <div class="collapse nav-submenu <?= in_array($segment, ['lokasi','unit','aset','stok']) ? 'show' : '' ?>" id="dataMaster">
      <a href="<?= base_url('admin/lokasi') ?>" class="nav-link <?= $segment === 'lokasi' ? 'active' : '' ?>">
        <i class="fas fa-map-marker-alt"></i> Lokasi
      </a>
      <a href="<?= base_url('admin/unit') ?>" class="nav-link <?= $segment === 'unit' ? 'active' : '' ?>">
        <i class="fas fa-building"></i> Unit
      </a>
      <a href="<?= base_url('admin/aset') ?>" class="nav-link <?= $segment === 'aset' ? 'active' : '' ?>">
        <i class="fas fa-box-archive"></i> Aset
      </a>
      <a href="<?= base_url('admin/pengguna') ?>" class="nav-link <?= $segment === 'pengguna' ? 'active' : '' ?>">
    <i class="fas fa-users"></i> Pengguna</a>
      </a>
    </div>
  </div>

  <!-- Laporan -->
  <div class="nav-section-title mt-2">Laporan</div>
  <div class="nav-item">
    <a href="<?= base_url('admin/laporan') ?>" class="nav-link <?= $segment === 'laporan' ? 'active' : '' ?>">
      <i class="fas fa-file-alt"></i> Manajemen Laporan
    </a>
  </div>

  <div class="nav-item">
    <a href="<?= base_url('admin/monitoring') ?>" class="nav-link <?= $segment === 'monitoring' ? 'active' : '' ?>">
      <i class="fas fa-wrench"></i> Monitoring Perbaikan
    </a>
  </div>
 

  <!-- Monitoring -->
  <div class="nav-section-title mt-2">Monitoring</div>
  <div class="nav-item">
    <a href="<?= base_url('admin/monitoring-dashboard') ?>" class="nav-link <?= $segment === 'monitoring-dashboard' ? 'active' : '' ?>">
      <i class="fas fa-chart-bar"></i> NLP
  </div>
  
  