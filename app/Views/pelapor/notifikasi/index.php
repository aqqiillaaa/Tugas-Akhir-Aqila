<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('pelapor/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-4"><h4 class="fw-700 mb-0">Notifikasi</h4></div>
<?php if (empty($notifs)): ?>
<div class="card table-card p-5 text-center text-muted"><i class="fas fa-bell-slash fa-2x mb-3 d-block opacity-50"></i>Tidak ada notifikasi</div>
<?php else: ?>
<div class="d-flex flex-column gap-2">
  <?php foreach ($notifs as $n): ?>
  <div class="card table-card p-3 <?= !$n['is_read'] ? '' : 'opacity-75' ?>" style="<?= !$n['is_read'] ? 'border-left:3px solid #1e40af;' : '' ?>">
    <div class="d-flex gap-3 align-items-start">
      <div style="width:38px;height:38px;border-radius:10px;background:<?= !$n['is_read']?'#dbeafe':'#f1f5f9' ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="fas fa-bell" style="color:<?= !$n['is_read']?'#1e40af':'#94a3b8' ?>;font-size:.875rem;"></i>
      </div>
      <div class="flex-1">
        <div class="fw-600" style="font-size:.875rem;"><?= esc($n['judul']) ?></div>
        <p class="mb-1 text-muted" style="font-size:.82rem;"><?= esc($n['pesan']) ?></p>
        <small class="text-muted"><?= date('d M Y H:i', strtotime($n['created_at'])) ?></small>
      </div>
      <?php if (!$n['is_read']): ?>
      <a href="<?= base_url('pelapor/notifikasi/baca/'.$n['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size:.75rem;flex-shrink:0;">Baca</a>
      <?php else: ?><span class="text-muted small flex-shrink:0;"><i class="fas fa-check text-success"></i></span><?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
