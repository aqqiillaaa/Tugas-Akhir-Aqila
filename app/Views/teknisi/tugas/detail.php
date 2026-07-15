<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('teknisi/tugas') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div>
    <h4 class="fw-700 mb-0">Detail Tugas</h4>
    <small class="text-muted"><code><?= esc($laporan['no_tiket']) ?></code></small>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Informasi Laporan</h6>
      <div class="row g-3">
        <div class="col-md-4"><small class="text-muted">Lokasi</small><div><?= esc($laporan['nama_lokasi']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Unit</small><div><?= esc($laporan['nama_unit']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Aset</small><div class="fw-600"><?= esc($laporan['nama_aset']) ?></div></div>
        <div class="col-md-6"><small class="text-muted">Pelapor</small><div><?= esc($laporan['nama_pelapor']) ?></div></div>
        <div class="col-md-6"><small class="text-muted">Tanggal Laporan</small><div><?= date('d M Y H:i', strtotime($laporan['created_at'])) ?></div></div>
        <div class="col-12"><small class="text-muted">Judul</small><div class="fw-600"><?= esc($laporan['judul']) ?></div></div>
        <div class="col-12"><small class="text-muted">Deskripsi</small><p class="mb-0"><?= nl2br(esc($laporan['deskripsi'])) ?></p></div>
      </div>
    </div>
    <?php if (!empty($fotos)): ?>
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3">Foto Kerusakan</h6>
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
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status Tugas</h6>
      <?= view('admin/_badge_status',['status'=>$laporan['status']]) ?>
      <?php if ($laporan['prioritas']): ?>
        <div class="mt-2"><small class="text-muted">Prioritas</small>
          <span class="badge badge-<?= $laporan['prioritas'] ?> d-block mt-1" style="width:fit-content;font-size:.8rem;"><?= ucfirst($laporan['prioritas']) ?></span>
        </div>
      <?php endif; ?>

      <?php if (!empty($laporan['prediksi_kategori'])): ?>
      <?php
        $katColorMap = ['C1'=>'primary','C2'=>'success','C3'=>'warning'];
        $katLabelMap = ['C1'=>'Kategori 1','C2'=>'Kategori 2','C3'=>'Kategori 3'];
        $kCode  = $laporan['prediksi_kategori'];
        $kColor = $katColorMap[$kCode] ?? 'secondary';
        $kLabel = $katLabelMap[$kCode] ?? $kCode;
        $kConf  = round(($laporan['confidence_kategori'] ?? 0) * 100, 1);
      ?>
      <div class="mt-2 p-2 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
        <small class="text-muted d-block mb-1"><i class="fas fa-tags me-1"></i>Kategori Kerusakan (NLP)</small>
        <span class="badge bg-<?= $kColor ?> me-1"><?= esc($kLabel) ?></span>
        <small class="text-muted"><?= $kConf ?>%</small>
      </div>
      <?php endif; ?>
    </div>

    <?php if (in_array($laporan['status'], ['ditugaskan','dijadwalkan'])): ?>
    <div class="card table-card p-4 mb-3" style="border:2px solid #1e40af;">
      <h6 class="fw-600 mb-2 text-primary">Mulai Perbaikan</h6>
      <p class="text-muted small mb-3">Klik tombol di bawah untuk memulai proses perbaikan tugas ini.</p>
      <a href="<?= base_url('teknisi/tugas/mulai/'.$laporan['id']) ?>" class="btn btn-primary w-100" onclick="return confirm('Mulai perbaikan tugas ini sekarang?')">
        <i class="fas fa-play me-1"></i>Mulai Perbaikan
      </a>
    </div>
    <?php elseif ($laporan['status'] === 'dalam_perbaikan'): ?>
    <div class="card table-card p-4 mb-3" style="border:2px solid #f59e0b;">
      <h6 class="fw-600 mb-2 text-warning">Sedang Dikerjakan</h6>
      <a href="<?= base_url('teknisi/perbaikan/'.$laporan['id']) ?>" class="btn btn-warning w-100">
        <i class="fas fa-tools me-1"></i>Update Progress
      </a>
    </div>
    <?php elseif (in_array($laporan['status'], ['selesai_diperbaiki','laporan_selesai','selesai'])): ?>
    <div class="card table-card p-4 mb-3" style="border:2px solid #16a34a;">
      <h6 class="fw-600 mb-2 text-success"><i class="fas fa-check-circle me-1"></i>Tugas Selesai</h6>
      <a href="<?= base_url('teknisi/tugas/riwayat/'.$laporan['id']) ?>" class="btn btn-success w-100">
        <i class="fas fa-file-alt me-1"></i>Lihat Detail Riwayat
      </a>
    </div>
    <?php endif; ?>

    <!-- Riwayat Update Perbaikan -->
    <?php if (!empty($riwayat)): ?>
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3"><i class="fas fa-stream me-2 text-primary"></i>Riwayat Update</h6>
      <?php foreach ($riwayat as $r): ?>
      <div class="d-flex gap-2 mb-3">
        <div style="width:8px;height:8px;border-radius:50%;background:#1e40af;margin-top:6px;flex-shrink:0;"></div>
        <div>
          <?= view('admin/_badge_status', ['status' => $r['status']]) ?>
          <?php if ($r['keterangan']): ?><p class="mb-0 text-muted" style="font-size:.78rem;"><?= esc($r['keterangan']) ?></p><?php endif; ?>
          <small class="text-muted"><?= date('d M Y H:i', strtotime($r['created_at'])) ?></small>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
