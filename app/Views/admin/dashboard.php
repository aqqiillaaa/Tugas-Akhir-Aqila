<?= $this->extend('layouts/main') ?>

<?= $this->section('sidebar') ?>
  <?= $this->include('admin/_sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h4 class="fw-700 mb-0">Dashboard Admin</h4>
    <small class="text-muted">Selamat datang, <?= esc(session()->get('nama')) ?></small>
  </div>
  <span class="text-muted small"><i class="fas fa-calendar me-1"></i><?= date('d M Y') ?></span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
  <?php
    $stats = [
      ['Lokasi',     $total_lokasi,    'fas fa-map-marker-alt', '#dbeafe', '#1e40af'],
      ['Unit',       $total_unit,      'fas fa-building',       '#dcfce7', '#16a34a'],
      ['Aset',       $total_aset,      'fas fa-box-archive',    '#ede9fe', '#7c3aed'],      
      ['Teknisi',    $total_teknisi,   'fas fa-user-cog',       '#f0fdf4', '#15803d'],
      ['Total Laporan', $total_laporan,'fas fa-file-alt',       '#fef9c3', '#854d0e'],
      ['Laporan Aktif', $laporan_aktif,'fas fa-clock',          '#fee2e2', '#991b1b'],
      ['Selesai',    $laporan_selesai, 'fas fa-check-circle',   '#d1fae5', '#065f46'],
    ];
  ?>
  <?php foreach ($stats as [$lbl, $val, $icon, $bg, $color]): ?>
  <div class="col-6 col-md-4 col-lg-3">
    <div class="card stat-card p-3 h-100">
      <div class="d-flex align-items-center gap-3">
        <div class="icon-box" style="background:<?= $bg ?>;">
          <i class="<?= $icon ?>" style="color:<?= $color ?>;"></i>
        </div>
        <div>
          <div class="fw-700 fs-5"><?= number_format($val) ?></div>
          <div class="text-muted" style="font-size:.78rem;"><?= $lbl ?></div>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>


<!-- Top Aset + Teknisi + Status -->
<div class="row g-3 mb-4">

  <!-- Top 5 Aset Rusak -->
  <div class="col-lg-4">
    <div class="card table-card p-3 h-100">
      <h6 class="fw-600 mb-3" style="font-size:.9rem;">
        Top 5 Aset Rusak Terbanyak
      </h6>

      <?php if (empty($top_aset)): ?>
        <p class="text-muted small">Belum ada data</p>
      <?php else: ?>
        <?php foreach ($top_aset as $i => $a): ?>
        <div class="d-flex align-items-center gap-2 mb-3">

          <span class="badge bg-primary" style="font-size:.65rem;">
            <?= $i + 1 ?>
          </span>

          <div class="flex-grow-1">
            <div class="fw-600" style="font-size:.85rem;">
              <?= esc($a['nama_aset']) ?>
            </div>

            <small class="text-muted" style="font-size:.72rem;">
              <?= esc($a['nama_unit']) ?>
            </small>
          </div>

          <span class="badge bg-danger" style="font-size:.65rem;">
            <?= $a['total'] ?> laporan
          </span>

        </div>
        <?php endforeach ?>
      <?php endif ?>
    </div>
  </div>

  <!-- Top 5 Teknisi -->
  <div class="col-lg-4">
    <div class="card table-card p-3 h-100">
      <h6 class="fw-600 mb-3" style="font-size:.9rem;">
        Top 5 Teknisi Teraktif
      </h6>

      <?php if (empty($top_teknisi)): ?>
        <p class="text-muted small">Belum ada data</p>
      <?php else: ?>

        <?php $max = max(array_column($top_teknisi, 'jumlah')) ?: 1; ?>

        <?php foreach ($top_teknisi as $i => $t): ?>
        <div class="mb-3">

          <div class="d-flex justify-content-between align-items-center">

            <div>
              <span class="badge bg-success me-2" style="font-size:.65rem;">
                <?= $i + 1 ?>
              </span>

              <span style="font-size:.85rem;">
                <?= esc($t['nama']) ?>
              </span>
            </div>

            <span class="badge bg-primary" style="font-size:.65rem;">
              <?= $t['jumlah'] ?> selesai
            </span>

          </div>

          <div class="progress mt-2" style="height:6px;">
            <div
              class="progress-bar"
              role="progressbar"
              style="width: <?= ($t['jumlah'] / $max) * 100 ?>%">
            </div>
          </div>

        </div>
        <?php endforeach ?>

      <?php endif ?>
    </div>
  </div>

  <!-- Status Laporan -->
  <div class="col-lg-4">
    <div class="card table-card p-3 h-100">
      <h6 class="fw-600 mb-3" style="font-size:.9rem;">
        Status Laporan
      </h6>

      <canvas id="chartStatus" style="max-height:260px;"></canvas>
    </div>
  </div>

</div>

  

</div>

<!-- Recent Laporan -->
<div class="card table-card">
  <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 px-4">
    <h6 class="fw-600 mb-0">Laporan Terbaru</h6>
    <a href="<?= base_url('admin/laporan') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>No. Tiket</th>
            <th>Pelapor</th>
            <th>Aset</th>            
            <th>Status</th>
            <th>Tanggal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($laporan_terbaru)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada laporan</td></tr>
          <?php else: ?>
            <?php foreach (array_slice($laporan_terbaru, 0, 8) as $l): ?>
            <tr>
              <td><code><?= esc($l['no_tiket']) ?></code></td>
              <td><?= esc($l['nama_pelapor']) ?></td>
              <td><?= esc($l['nama_aset']) ?><br><small class="text-muted"><?= esc($l['nama_unit']) ?></small></td>
                          <td><?= view('admin/_badge_status', ['status' => $l['status']]) ?></td>
              <td><small class="text-muted"><?= date('d/m/Y', strtotime($l['created_at'])) ?></small></td>
              <td>
                <a href="<?= base_url('admin/laporan/detail/'.$l['id']) ?>" class="btn btn-xs btn-outline-primary" style="font-size:.75rem;padding:.2rem .6rem;">
                  Detail
                </a>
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

<?= $this->section('scripts') ?>
<script>
  // Chart Bulanan
  const bulananData = <?= $chart_bulanan ?? '[]' ?>;
  new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
      labels: bulananData.map(d => d.bulan),
      datasets: [{
        label: 'Jumlah Laporan',
        data: bulananData.map(d => d.jumlah),
        backgroundColor: 'rgba(30,64,175,0.8)',
        borderRadius: 6,
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
  });

  // Chart Status
  const statusData = <?= $chart_status ?? '[]' ?>;
  const statusColors = {
    'menunggu_verifikasi': '#fbbf24','dijadwalkan': '#60a5fa','ditolak': '#f87171',
    'dalam_perbaikan': '#fb923c','selesai_diperbaiki': '#34d399','laporan_selesai': '#4ade80'
  };
  const statusLabels = {
    'menunggu_verifikasi': 'Menunggu','dijadwalkan': 'Dijadwalkan','ditolak': 'Ditolak',
    'dalam_perbaikan': 'Perbaikan','selesai_diperbaiki': 'Selesai Diperbaiki','laporan_selesai': 'Laporan Selesai'
  };
  new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
      labels: statusData.map(d => statusLabels[d.status] ?? d.status),
      datasets: [{
        data: statusData.map(d => d.jumlah),
        backgroundColor: statusData.map(d => statusColors[d.status] ?? '#94a3b8'),
        borderWidth: 2,
      }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
  });
</script>
<?= $this->endSection() ?>
