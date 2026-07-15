<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('admin/monitoring') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div>
    <h4 class="fw-700 mb-0">Detail Monitoring</h4>
    <small class="text-muted"><code><?= esc($laporan['no_tiket']) ?></code></small>
  </div>
</div>

<div class="row g-3">
  <!-- Kiri: info + foto -->
  <div class="col-lg-8">
    <!-- Info Laporan -->
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Informasi Laporan</h6>
      <div class="row g-2">
        <div class="col-md-6"><small class="text-muted">Pelapor</small><div class="fw-500"><?= esc($laporan['nama_pelapor']) ?></div></div>
        <div class="col-md-6"><small class="text-muted">Teknisi</small><div class="fw-500"><?= esc($laporan['nama_teknisi'] ?? '-') ?></div></div>
        <div class="col-md-4"><small class="text-muted">Lokasi</small><div><?= esc($laporan['nama_lokasi']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Unit</small><div><?= esc($laporan['nama_unit']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Aset</small><div class="fw-500"><?= esc($laporan['nama_aset']) ?></div></div>
        <div class="col-12"><small class="text-muted">Judul</small><div class="fw-600"><?= esc($laporan['judul']) ?></div></div>
        <div class="col-12"><small class="text-muted">Deskripsi</small><p class="mb-0"><?= nl2br(esc($laporan['deskripsi'])) ?></p></div>
      </div>
    </div>

    <!-- Progress Perbaikan -->
    <?php if ($perbaikan): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Progress Perbaikan</h6>
      <div class="mb-3">
        <div class="d-flex justify-content-between mb-1">
          <small class="fw-500">Progress</small>
          <small class="text-primary fw-600"><?= $perbaikan['progres'] ?>%</small>
        </div>
        <div class="progress" style="height:10px;border-radius:10px;">
          <div class="progress-bar bg-primary" style="width:<?= $perbaikan['progres'] ?>%;border-radius:10px;"></div>
        </div>
      </div>
      <?php if ($perbaikan['catatan']): ?>
      <div class="mb-3">
        <small class="text-muted d-block">Catatan Teknisi</small>
        <p class="mb-0"><?= nl2br(esc($perbaikan['catatan'])) ?></p>
      </div>
      <?php endif; ?>
      <div class="row g-2">
        <?php if ($perbaikan['foto_sebelum']): ?>
        <div class="col-6">
          <small class="text-muted d-block mb-1">Foto Sebelum</small>
          <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" target="_blank">
            <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" class="img-fluid rounded" style="max-height:180px;width:100%;object-fit:cover;">
          </a>
        </div>
        <?php endif; ?>
        <?php if ($perbaikan['foto_sesudah']): ?>
        <div class="col-6">
          <small class="text-muted d-block mb-1">Foto Sesudah</small>
          <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" target="_blank">
            <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" class="img-fluid rounded" style="max-height:180px;width:100%;object-fit:cover;">
          </a>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Stok Digunakan -->
    <?php if (!empty($stok_used)): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Stok Digunakan</h6>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead><tr><th>Barang</th><th>Jumlah</th><th>Satuan</th><th>Keterangan</th><th>Waktu</th></tr></thead>
          <tbody>
            <?php foreach ($stok_used as $s): ?>
            <tr>
              <td class="fw-500"><?= esc($s['nama_barang']) ?></td>
              <td><?= $s['jumlah'] ?></td>
              <td><?= esc($s['satuan']) ?></td>
              <td><small class="text-muted"><?= esc($s['keterangan'] ?? '-') ?></small></td>
              <td><small class="text-muted"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></small></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Foto Laporan -->
    <?php if (!empty($fotos)): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Foto Kerusakan Awal</h6>
      <div class="d-flex flex-wrap gap-2">
        <?php foreach ($fotos as $f): ?>
          <a href="<?= base_url('uploads/laporan/'.$f['nama_file']) ?>" target="_blank">
            <img src="<?= base_url('uploads/laporan/'.$f['nama_file']) ?>" height="90" class="rounded" style="object-fit:cover;width:120px;">
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Kanan: status + riwayat -->
  <div class="col-lg-4">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status</h6>
      <?= view('admin/_badge_status', ['status' => $laporan['status']]) ?>
      <?php if ($laporan['prioritas']): ?>
        <div class="mt-2">
          <small class="text-muted">Prioritas</small>
          <span class="badge badge-<?= $laporan['prioritas'] ?> d-block mt-1" style="font-size:.8rem;width:fit-content;"><?= ucfirst($laporan['prioritas']) ?></span>
        </div>
      <?php endif; ?>
      <?php if ($perbaikan): ?>
      <hr>
      <div class="d-flex justify-content-between"><small class="text-muted">Mulai</small><small><?= $perbaikan['tgl_mulai'] ? date('d/m/Y', strtotime($perbaikan['tgl_mulai'])) : '-' ?></small></div>
      <div class="d-flex justify-content-between mt-1"><small class="text-muted">Selesai</small><small><?= $perbaikan['tgl_selesai'] ? date('d/m/Y', strtotime($perbaikan['tgl_selesai'])) : 'Belum' ?></small></div>
      <?php endif; ?>
    </div>

    <!-- Riwayat Status -->
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3">Riwayat Status</h6>
      <?php foreach ($riwayat as $r): ?>
      <div class="d-flex gap-2 mb-3">
        <div style="width:8px;height:8px;border-radius:50%;background:#1e40af;margin-top:6px;flex-shrink:0;"></div>
        <div>
          <?= view('admin/_badge_status',['status'=>$r['status']]) ?>
          <?php if (!empty($r['keterangan'])): ?>
    <p><?= esc($r['keterangan']) ?></p>
<?php endif; ?>
          <small class="text-muted"><?= date('d M Y H:i', strtotime($r['created_at'])) ?></small>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
