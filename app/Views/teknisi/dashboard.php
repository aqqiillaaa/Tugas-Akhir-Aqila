<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h4 class="fw-700 mb-0">Dashboard Teknisi</h4><small class="text-muted">Selamat datang, <?= esc(session()->get('nama')) ?></small></div>
  <a href="<?= base_url('teknisi/tugas') ?>" class="btn btn-primary btn-sm"><i class="fas fa-clipboard-list me-1"></i>Lihat Tugas</a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
  <?php $stats = [
    ['Tugas Aktif',      $tugas_aktif,   'fas fa-clipboard-list','#ede9fe','#7c3aed'],
    ['Sedang Perbaikan', $dalam_perbaikan,'fas fa-tools',        '#fef9c3','#854d0e'],
    ['Tugas Selesai',    $tugas_selesai, 'fas fa-check-circle', '#dcfce7','#16a34a'],
    ['Total Pekerjaan',  $total_pekerjaan,'fas fa-history',      '#dbeafe','#1e40af'],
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

<!-- Tugas Aktif -->
<div class="card table-card">
  <div class="card-header bg-white d-flex justify-content-between py-3 px-4">
    <h6 class="fw-600 mb-0">Tugas Terbaru</h6>
    <a href="<?= base_url('teknisi/tugas') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>No. Tiket</th><th>Aset</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($tugas_terbaru)): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tugas</td></tr>
          <?php else: ?>
            <?php foreach (array_slice($tugas_terbaru, 0, 5) as $t): ?>
            <tr>
              <td><code style="font-size:.8rem;"><?= esc($t['no_tiket']) ?></code></td>
              <td><div class="fw-500" style="font-size:.875rem;"><?= esc($t['nama_aset']) ?></div></td>
              <td><small class="text-muted"><?= esc($t['nama_lokasi']) ?></small></td>
              <td><?= view('admin/_badge_status',['status'=>$t['status']]) ?></td>
              <td>
                <a href="<?= base_url('teknisi/tugas/detail/'.$t['id']) ?>" class="btn btn-sm btn-primary py-1 px-2" style="font-size:.75rem;">Detail</a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
