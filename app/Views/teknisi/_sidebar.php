<?php $uri = service('uri'); $seg2 = $uri->getSegment(2); $seg3 = $uri->getSegment(3); ?>
<div class="sidebar-nav">
  <div class="nav-section-title">Menu</div>
  <div class="nav-item"><a href="<?= base_url('teknisi/dashboard') ?>" class="nav-link <?= $seg2==='dashboard'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>

  <!-- Tugas & Riwayat digabung dalam satu menu dengan sub-tab -->
  <div class="nav-item">
    <a href="<?= base_url('teknisi/tugas') ?>" class="nav-link <?= $seg2==='tugas'?'active':'' ?>">
      <i class="fas fa-clipboard-list"></i> Tugas &amp; Riwayat
      <?php if(isset($tugas_baru_count)&&$tugas_baru_count>0): ?><span class="badge bg-danger ms-auto"><?= $tugas_baru_count ?></span><?php endif; ?>
    </a>
  </div>

  <div class="nav-item"><a href="<?= base_url('teknisi/perbaikan') ?>" class="nav-link <?= $seg2==='perbaikan'?'active':'' ?>"><i class="fas fa-wrench"></i> Proses Perbaikan</a></div>

  <div class="nav-item">
     </div>
  <div class="nav-item"><a href="<?= base_url('teknisi/profil') ?>" class="nav-link <?= $seg2==='profil'?'active':'' ?>"><i class="fas fa-user-cog"></i> Profil</a></div>
  <div class="nav-item"><a href="<?= base_url('logout') ?>" class="nav-link text-danger" onclick="return confirm('Yakin logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
</div>
