<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('teknisi/riwayat') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div>
    <h4 class="fw-700 mb-0">Detail Riwayat Perbaikan</h4>
    <small class="text-muted"><code><?= esc($laporan['no_tiket']) ?></code></small>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Informasi Perbaikan</h6>
      <div class="row g-2">
        <div class="col-md-4"><small class="text-muted">Lokasi</small><div><?= esc($laporan['nama_lokasi']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Unit</small><div><?= esc($laporan['nama_unit']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Aset</small><div class="fw-600"><?= esc($laporan['nama_aset']) ?></div></div>
        <div class="col-md-6"><small class="text-muted">Mulai Perbaikan</small><div><?= $perbaikan['tgl_mulai'] ? date('d M Y', strtotime($perbaikan['tgl_mulai'])) : '-' ?></div></div>
        <div class="col-md-6"><small class="text-muted">Selesai</small><div class="fw-600 text-success"><?= $perbaikan['tgl_selesai'] ? date('d M Y H:i', strtotime($perbaikan['tgl_selesai'])) : '-' ?></div></div>
        <div class="col-12"><small class="text-muted">Catatan</small><p class="mb-0"><?= nl2br(esc($perbaikan['catatan'] ?? '-')) ?></p></div>
      </div>
    </div>

    <!-- Foto -->
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Dokumentasi Perbaikan</h6>
      <div class="row g-3">
        <div class="col-md-6">
          <small class="text-muted d-block mb-2">Foto Sebelum</small>
          <?php if ($perbaikan['foto_sebelum']): ?>
            <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" target="_blank">
              <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" class="img-fluid rounded" style="max-height:200px;width:100%;object-fit:cover;">
            </a>
          <?php else: ?><div class="text-muted small p-3 rounded" style="background:#f8fafc;">Tidak ada foto</div><?php endif; ?>
        </div>
        <div class="col-md-6">
          <small class="text-muted d-block mb-2">Foto Sesudah</small>
          <?php if ($perbaikan['foto_sesudah']): ?>
            <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" target="_blank">
              <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" class="img-fluid rounded" style="max-height:200px;width:100%;object-fit:cover;">
            </a>
          <?php else: ?><div class="text-muted small p-3 rounded" style="background:#f8fafc;">Tidak ada foto</div><?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Stok Digunakan -->
    <?php if (!empty($stok_used)): ?>
    <div class="card table-card p-4">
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
  </div>

  <div class="col-lg-4">
    <div class="card table-card p-4 mb-3" style="border:2px solid #dcfce7;">
      <div class="text-center">
        <div class="icon-box mx-auto mb-2" style="background:#dcfce7;width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;">
          <i class="fas fa-check-circle text-success fs-4"></i>
        </div>
        <h6 class="fw-700 text-success">Perbaikan Selesai</h6>
        <p class="text-muted small mb-0"><?= $perbaikan['tgl_selesai'] ? date('d M Y H:i', strtotime($perbaikan['tgl_selesai'])) : '-' ?></p>
      </div>
    </div>
    <div class="card table-card p-3">
      <h6 class="fw-600 mb-2" style="font-size:.9rem;">Laporan Asli</h6>
      <div class="mb-1"><small class="text-muted">Judul</small><div class="fw-500 small"><?= esc($laporan['judul']) ?></div></div>
      <div class="mb-1"><small class="text-muted">Pelapor</small><div class="small"><?= esc($laporan['nama_pelapor']) ?></div></div>
      <div class="mb-1"><small class="text-muted">Tanggal</small><div class="small"><?= date('d M Y', strtotime($laporan['created_at'])) ?></div></div>
      <?php if (!empty($laporan['prediksi_kategori'])): ?>
      <?php
        $katColorMap = ['C1'=>'primary','C2'=>'success','C3'=>'warning'];
        $katLabelMap = ['C1'=>'Kategori 1','C2'=>'Kategori 2','C3'=>'Kategori 3'];
        $kCode  = $laporan['prediksi_kategori'];
        $kColor = $katColorMap[$kCode] ?? 'secondary';
        $kLabel = $katLabelMap[$kCode] ?? $kCode;
      ?>
      <div class="mt-1 pt-1" style="border-top:1px solid #f1f5f9;">
        <small class="text-muted">Kategori Kerusakan</small>
        <div><span class="badge bg-<?= $kColor ?>" style="font-size:.75rem;"><?= esc($kLabel) ?></span></div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
