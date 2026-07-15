<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('pelapor/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php

?>

<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('pelapor/laporan/riwayat') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div>
    <h4 class="fw-700 mb-0">Tracking Laporan</h4>
    <small class="text-muted"><code><?= esc($laporan['no_tiket']) ?></code></small>
  </div>
</div>

<div class="row g-3">
  <!-- Info & Timeline -->
  <div class="col-lg-7">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Detail Laporan</h6>
      <div class="row g-2 mb-3">
        <div class="col-6"><small class="text-muted">Lokasi</small><div><?= esc($laporan['nama_lokasi']) ?></div></div>
        <div class="col-6"><small class="text-muted">Unit</small><div><?= esc($laporan['nama_unit']) ?></div></div>
        <div class="col-12"><small class="text-muted">Aset</small><div class="fw-600"><?= esc($laporan['nama_aset']) ?></div></div>
        <div class="col-12"><small class="text-muted">Judul</small><div class="fw-500"><?= esc($laporan['judul']) ?></div></div>
        <div class="col-12"><small class="text-muted">Deskripsi</small><p class="mb-0 text-muted" style="font-size:.875rem;"><?= nl2br(esc($laporan['deskripsi'])) ?></p></div>
      </div>
      <?php if (!empty($fotos)): ?>
      <div>
        <small class="text-muted d-block mb-2">Foto Laporan</small>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($fotos as $f): ?>
            <a href="<?= base_url('uploads/laporan/'.$f['nama_file']) ?>" target="_blank">
              <img src="<?= base_url('uploads/laporan/'.$f['nama_file']) ?>" height="70" class="rounded" style="object-fit:cover;width:90px;">
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Timeline -->
    <?php foreach ($riwayat as $i => $r): ?>
<div class="d-flex gap-3 position-relative">

    <div class="d-flex flex-column align-items-center">
        <div style="
            width:12px;
            height:12px;
            border-radius:50%;
            background:#1e40af;
            z-index:2;
        "></div>

        <?php if ($i < count($riwayat)-1): ?>
        <div style="
            width:2px;
            flex-grow:1;
            min-height:40px;
            background:#dbeafe;
        "></div>
        <?php endif; ?>
    </div>

    <div class="pb-3 flex-grow-1">
        <?= view('admin/_badge_status', ['status' => $r['status']]) ?>

        <?php if (!empty($r['keterangan'])): ?>
            <p class="mb-1 mt-2 text-muted">
                <?= esc($r['keterangan']) ?>
            </p>
        <?php endif; ?>

        <small class="text-muted">
            <?= date('d M Y H:i', strtotime($r['created_at'])) ?>
        </small>
    </div>
</div>
<?php endforeach; ?>
  </div>

  <!-- Panel Kanan: status + hasil perbaikan -->
  <div class="col-lg-5">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status Saat Ini</h6>
      <?= view('admin/_badge_status', ['status' => $laporan['status']]) ?>

   
      
      <?php if (!empty($laporan['prediksi_kategori'])): ?>
      <!-- Damage category prediction (TF-IDF NB) -->
      <?php
        $katColorMap = ['C1'=>'primary','C2'=>'success','C3'=>'warning'];
        $katLabelMap = ['C1'=>'Kategori 1','C2'=>'Kategori 2','C3'=>'Kategori 3'];
        $kCode  = $laporan['prediksi_kategori'];
        $kColor = $katColorMap[$kCode] ?? 'secondary';
        $kLabel = $katLabelMap[$kCode] ?? $kCode;
        $kConf  = round(($laporan['confidence_kategori'] ?? 0) * 100, 1);
      ?>
      <div class="mt-2 p-2 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
        <small class="text-muted d-block mb-1"><i class="fas fa-tags me-1"></i>Damage Category (TF-IDF NB)</small>
        <span class="badge bg-<?= $kColor ?> me-1"><?= esc($kLabel) ?></span>
        <small class="text-muted">Confidence: <?= $kConf ?>%</small>
      </div>
      <?php endif; ?>

      <?php if ($laporan['nama_teknisi']): ?>
      <div class="mt-3 p-3 rounded" style="background:#f8fafc;">
        <small class="text-muted d-block">Teknisi yang Ditugaskan</small>
        <div class="d-flex align-items-center gap-2 mt-1">
          <div style="width:32px;height:32px;border-radius:50%;background:#1e40af;display:flex;align-items:center;justify-content:center;">
            <span style="color:#fff;font-size:.7rem;font-weight:600;"><?= strtoupper(substr($laporan['nama_teknisi'],0,1)) ?></span>
          </div>
          <span class="fw-500"><?= esc($laporan['nama_teknisi']) ?></span>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Progress Perbaikan -->
    <?php if ($perbaikan): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Progress Perbaikan</h6>
      <div class="d-flex justify-content-between mb-1">
        <small class="fw-500">Kemajuan</small>
        <small class="text-primary fw-600"><?= $perbaikan['progres'] ?>%</small>
      </div>
      <div class="progress mb-3" style="height:10px;border-radius:10px;">
        <div class="progress-bar bg-primary" style="width:<?= $perbaikan['progres'] ?>%;border-radius:10px;"></div>
      </div>
      <?php if (!empty($perbaikan['keterangan'])): ?>
        <small class="text-muted d-block">keterangan Teknisi</small>
        <p class="small mb-2"><?= nl2br(esc($perbaikan['keterangan'] ?? '-')) ?></p>
      <?php endif; ?>
      <?php if ($perbaikan['foto_sesudah']): ?>
        <small class="text-muted d-block mb-1">Foto Hasil Perbaikan</small>
        <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" target="_blank">
          <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" class="img-fluid rounded" style="max-height:150px;width:100%;object-fit:cover;">
        </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Stok yang digunakan -->
    <?php if (!empty($stok_used)): ?>
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3">Stok Digunakan</h6>
      <?php foreach ($stok_used as $s): ?>
      <div class="d-flex justify-content-between mb-1">
        <small><?= esc($s['nama_barang']) ?></small>
        <small class="text-muted"><?= $s['jumlah'] ?> <?= esc($s['satuan']) ?></small>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
