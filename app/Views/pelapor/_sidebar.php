<?php $uri = service('uri'); $seg = $uri->getSegment(2); ?>
<div class="sidebar-nav">
  <div class="nav-section-title">Menu</div>
  <div class="nav-item"><a href="<?= base_url('pelapor/dashboard') ?>" class="nav-link <?= $seg==='dashboard'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
  <div class="nav-item"><a href="<?= base_url('pelapor/laporan/buat') ?>" class="nav-link <?= $seg==='laporan'&&service('uri')->getSegment(3)==='buat'?'active':'' ?>"><i class="fas fa-plus-circle"></i> Buat Laporan</a></div>
  <div class="nav-item"><a href="<?= base_url('pelapor/laporan/riwayat') ?>" class="nav-link <?= $seg==='laporan'&&service('uri')->getSegment(3)!=='buat'?'active':'' ?>"><i class="fas fa-history"></i> Riwayat Laporan</a></div>
    <div class="nav-item"><a href="<?= base_url('pelapor/profil') ?>" class="nav-link <?= $seg==='profil'?'active':'' ?>"><i class="fas fa-user-circle"></i> Profil</a></div>
  <div class="nav-item"><a href="<?= base_url('logout') ?>" class="nav-link text-danger" onclick="return confirm('Yakin logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
</div>
