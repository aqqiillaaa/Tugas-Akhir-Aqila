<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-4"><h4 class="fw-700 mb-0">Monitoring Perbaikan</h4><small class="text-muted">Pantau progress pekerjaan teknisi</small></div>

<?php if (empty($laporan)): ?>
<div class="card table-card p-5 text-center text-muted"><i class="fas fa-wrench fa-2x mb-3 d-block opacity-50"></i>Tidak ada perbaikan yang sedang berjalan</div>
<?php else: ?>
<div class="row g-3">
  <?php foreach ($laporan as $l): ?>
  <div class="col-md-6 col-lg-4">
    <div class="card table-card h-100 p-0 overflow-hidden">
      <div class="p-3" style="border-bottom:1px solid #e2e8f0;">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <code style="font-size:.78rem;"><?= esc($l['no_tiket']) ?></code>
            <?php if ($l['prioritas']): ?>
              <span class="badge badge-<?= esc($l['prioritas']) ?> ms-1" style="font-size:.7rem;"><?= ucfirst($l['prioritas']) ?></span>
            <?php endif; ?>
          </div>
          <?= view('admin/_badge_status', ['status' => $l['status']]) ?>
        </div>
        <div class="fw-600 mt-1" style="font-size:.9rem;"><?= esc($l['nama_aset']) ?></div>
        <small class="text-muted"><?= esc($l['nama_lokasi']) ?> / <?= esc($l['nama_unit']) ?></small>
      </div>
      <div class="p-3">
        <div class="d-flex align-items-center gap-2 mb-3">
          <div style="width:28px;height:28px;border-radius:50%;background:#1e40af;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <span style="color:#fff;font-size:.65rem;font-weight:600;"><?= strtoupper(substr($l['nama_teknisi']??'?',0,1)) ?></span>
          </div>
          <div>
            <div style="font-size:.8rem;font-weight:500;"><?= esc($l['nama_teknisi'] ?? 'Belum ditugaskan') ?></div>
            <div style="font-size:.72rem;color:#94a3b8;">Teknisi</div>
          </div>
        </div>
        <small class="text-muted d-block mb-1">Judul</small>
        <p class="small mb-2"><?= esc(substr($l['judul'],0,60)) ?>...</p>
        <a href="<?= base_url('admin/monitoring/detail/'.$l['id']) ?>" class="btn btn-sm btn-outline-primary w-100" style="font-size:.8rem;">
          <i class="fas fa-search me-1"></i>Lihat Detail
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
