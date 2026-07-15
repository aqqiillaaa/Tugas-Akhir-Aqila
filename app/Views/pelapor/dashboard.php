<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('pelapor/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h4 class="fw-700 mb-0">Dashboard Pelapor</h4><small class="text-muted">Selamat datang, <?= esc(session()->get('nama')) ?></small></div>
  <a href="<?= base_url('pelapor/laporan/buat') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Buat Laporan</a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
  <?php $stats = [
    ['Total Laporan',     $total_laporan,     'fas fa-file-alt',     '#dbeafe','#1e40af'],
    ['Sedang Diproses',   $laporan_diproses,  'fas fa-hourglass-half','#fef9c3','#854d0e'],
    ['Dalam Perbaikan',   $laporan_perbaikan, 'fas fa-wrench',       '#ede9fe','#7c3aed'],
    ['Selesai',           $laporan_selesai,   'fas fa-check-circle', '#dcfce7','#16a34a'],
  ]; ?>
  <?php foreach ($stats as [$lbl,$val,$icon,$bg,$color]): ?>
  <div class="col-6 col-md-3">
    <div class="card stat-card p-3 text-center">
      <div class="icon-box mx-auto mb-2" style="background:<?= $bg ?>;">
        <i class="<?= $icon ?>" style="color:<?= $color ?>;"></i>
      </div>
      <div class="fw-700 fs-5"><?= $val ?></div>
      <div class="text-muted" style="font-size:.78rem;"><?= $lbl ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Laporan Terbaru -->
<div class="card table-card">
  <div class="card-header bg-white d-flex justify-content-between py-3 px-4">
    <h6 class="fw-600 mb-0">Laporan Saya Terbaru</h6>
    <a href="<?= base_url('pelapor/laporan/riwayat') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>No. Tiket</th><th>Aset</th><th>Judul</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
        <tbody>
          <?php if (empty($laporan_terbaru)): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan</td></tr>
          <?php else: ?>
            <?php foreach (array_slice($laporan_terbaru, 0, 5) as $l): ?>
            <tr>
              <td><code style="font-size:.8rem;"><?= esc($l['no_tiket']) ?></code></td>
              <td><?= esc($l['nama_aset']) ?></td>
              <td><small><?= esc(substr($l['judul'],0,50)) ?>...</small></td>
              <td><?= view('admin/_badge_status',['status'=>$l['status']]) ?></td>
              <td><small class="text-muted"><?= date('d/m/Y', strtotime($l['created_at'])) ?></small></td>
              <td><a href="<?= base_url('pelapor/laporan/tracking/'.$l['id']) ?>" class="btn btn-xs btn-outline-primary" style="font-size:.75rem;padding:.2rem .6rem;">Tracking</a></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
