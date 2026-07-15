<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('teknisi/tugas?tab=riwayat') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div>
    <h4 class="fw-700 mb-0">Detail Riwayat Perbaikan</h4>
    <small class="text-muted"><code><?= esc($laporan['no_tiket']) ?></code></small>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <!-- Info Laporan Awal -->
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Informasi Laporan</h6>
      <div class="row g-2">
        <div class="col-md-4"><small class="text-muted">Lokasi</small><div><?= esc($laporan['nama_lokasi']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Unit</small><div><?= esc($laporan['nama_unit']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Aset</small><div class="fw-600"><?= esc($laporan['nama_aset']) ?></div></div>
        <div class="col-md-6"><small class="text-muted">Pelapor</small><div><?= esc($laporan['nama_pelapor']) ?></div></div>
        <div class="col-md-6"><small class="text-muted">Tanggal Laporan</small><div><?= date('d M Y H:i', strtotime($laporan['created_at'])) ?></div></div>
        <div class="col-12"><small class="text-muted">Judul</small><div class="fw-600"><?= esc($laporan['judul']) ?></div></div>
        <div class="col-12"><small class="text-muted">Deskripsi</small><p class="mb-0"><?= nl2br(esc($laporan['deskripsi'])) ?></p></div>
      </div>
    </div>

    <!-- Detail Perbaikan -->
    <?php if ($perbaikan): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Hasil Perbaikan</h6>
      <div class="row g-2 mb-3">
        <div class="col-md-6"><small class="text-muted">Mulai Perbaikan</small><div><?= !empty($perbaikan['tgl_mulai']) ? date('d M Y H:i', strtotime($perbaikan['tgl_mulai'])) : '-' ?></div></div>
        <div class="col-md-6"><small class="text-muted">Selesai Perbaikan</small><div class="fw-600 text-success"><?= !empty($perbaikan['tgl_selesai']) ? date('d M Y H:i', strtotime($perbaikan['tgl_selesai'])) : '-' ?></div></div>
        <div class="col-12"><small class="text-muted">Catatan Teknisi</small><p class="mb-0"><?= nl2br(esc($perbaikan['catatan'] ?? '-')) ?></p></div>
      </div>
      <!-- Foto Sebelum / Sesudah -->
      <div class="row g-3">
        <div class="col-md-6">
          <small class="text-muted d-block mb-2">Foto Sebelum</small>
          <?php if (!empty($perbaikan['foto_sebelum'])): ?>
            <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" target="_blank">
              <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" class="img-fluid rounded" style="max-height:200px;width:100%;object-fit:cover;">
            </a>
          <?php else: ?><div class="text-muted small p-3 rounded" style="background:#f8fafc;">Tidak ada foto</div><?php endif; ?>
        </div>
        <div class="col-md-6">
          <small class="text-muted d-block mb-2">Foto Sesudah</small>
          <?php if (!empty($perbaikan['foto_sesudah'])): ?>
            <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" target="_blank">
              <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" class="img-fluid rounded" style="max-height:200px;width:100%;object-fit:cover;">
            </a>
          <?php else: ?><div class="text-muted small p-3 rounded" style="background:#f8fafc;">Tidak ada foto</div><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Stok Digunakan -->
    <?php if (!empty($stok_used)): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Stok yang Digunakan</h6>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead><tr><th>Barang</th><th>Jumlah</th><th>Satuan</th><th>Keterangan</th></tr></thead>
          <tbody>
            <?php foreach ($stok_used as $s): ?>
            <tr>
              <td class="fw-500"><?= esc($s['nama_barang']) ?></td>
              <td><?= $s['jumlah'] ?></td>
              <td><?= esc($s['satuan']) ?></td>
              <td><small class="text-muted"><?= esc($s['keterangan'] ?? '-') ?></small></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

    <!-- Foto Laporan Awal -->
    <?php if (!empty($fotos)): ?>
    <div class="card table-card p-4">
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

  <div class="col-lg-4">
    <!-- Status Badge -->
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status Laporan</h6>
      <?= view('admin/_badge_status', ['status' => $laporan['status']]) ?>
      <?php if ($laporan['status'] === 'laporan_selesai'): ?>
      <div class="mt-3 p-3 rounded text-center" style="background:#dcfce7;border:1px solid #86efac;">
        <i class="fas fa-check-double text-success fs-4 mb-1 d-block"></i>
        <small class="fw-600 text-success">Dikonfirmasi Admin</small>
      </div>
      <?php elseif ($laporan['status'] === 'selesai_diperbaiki'): ?>
      <div class="mt-3 p-3 rounded text-center" style="background:#fef9c3;border:1px solid #fde047;">
        <i class="fas fa-clock text-warning fs-4 mb-1 d-block"></i>
        <small class="fw-600 text-warning">Menunggu Konfirmasi Admin</small>
      </div>
      <?php endif; ?>
    </div>

    <!-- Timeline Riwayat Update -->
    <?php if (!empty($riwayat)): ?>
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3"><i class="fas fa-stream me-2 text-primary"></i>Riwayat Update Perbaikan</h6>
      <div style="position:relative;">
        <?php foreach ($riwayat as $i => $r): ?>
        <div class="d-flex gap-3 mb-3" style="position:relative;">
          <div style="width:10px;height:10px;border-radius:50%;background:#1e40af;margin-top:5px;flex-shrink:0;position:relative;z-index:1;"></div>
          <div class="flex-1">
            <?= view('admin/_badge_status', ['status' => $r['status']]) ?>
            <?php if ($r['keterangan']): ?>
              <p class="mb-0 mt-1 text-muted" style="font-size:.8rem;"><?= esc($r['keterangan']) ?></p>
            <?php endif; ?>
            <small class="text-muted d-block mt-1">
              <?php if ($r['nama_pengguna']): ?>
                <i class="fas fa-user me-1"></i><?= esc($r['nama_pengguna']) ?> &mdash;
              <?php endif; ?>
              <?= date('d M Y H:i', strtotime($r['created_at'])) ?>
            </small>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
