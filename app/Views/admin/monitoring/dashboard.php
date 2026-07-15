<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?>
<?= $this->include('admin/_sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-700 mb-0">KLASIFIKASI KATEGORI KERUSAKAN</h4>
  </div>

  <div class="d-flex gap-2 align-items-center">
    <label class="text-muted small">Tahun:</label>

    <form method="get">
      <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
        <?php for ($y=date('Y'); $y>=date('Y')-3; $y--): ?>
          <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>>
            <?= $y ?>
          </option>
        <?php endfor; ?>
      </select>
    </form>
  </div>
</div>


<!-- ===================== -->
<!-- KATEGORI -->
<!-- ===================== -->
<div class="row g-3 mb-4">

  <!-- C1 -->
  <div class="col-md-4">
    <a href="<?= base_url('admin/laporan?kategori=C1') ?>" class="text-decoration-none text-dark">
      <div class="card stat-card p-3 text-center h-100 border-0"
           style="background:#dcfce7;border-left:6px solid #16a34a;">

        <div class="icon-box mx-auto mb-2" style="background:#ffffff;">
          <i class="fas fa-tools" style="color:#16a34a;"></i>
        </div>

        <div class="fw-700 fs-3"><?= $kategori_ringan ?? 0 ?></div>
        <div class="text-muted">C1 - Ringan</div>

      </div>
    </a>
  </div>

  <!-- C2 -->
  <div class="col-md-4">
    <a href="<?= base_url('admin/laporan?kategori=C2') ?>" class="text-decoration-none text-dark">
      <div class="card stat-card p-3 text-center h-100 border-0"
           style="background:#dbeafe;border-left:6px solid #2563eb;">

        <div class="icon-box mx-auto mb-2" style="background:#ffffff;">
          <i class="fas fa-exclamation-circle" style="color:#2563eb;"></i>
        </div>

        <div class="fw-700 fs-3"><?= $kategori_sedang ?? 0 ?></div>
        <div class="text-muted">C2 - Sedang</div>

      </div>
    </a>
  </div>

  <!-- C3 -->
  <div class="col-md-4">
    <a href="<?= base_url('admin/laporan?kategori=C3') ?>" class="text-decoration-none text-dark">
      <div class="card stat-card p-3 text-center h-100 border-0"
           style="background:#fee2e2;border-left:6px solid #dc2626;">

        <div class="icon-box mx-auto mb-2" style="background:#ffffff;">
          <i class="fas fa-exclamation-triangle" style="color:#dc2626;"></i>
        </div>

        <div class="fw-700 fs-3"><?= $kategori_berat ?? 0 ?></div>
        <div class="text-muted">C3 - Berat</div>

      </div>
    </a>
  </div>

</div>
<!-- ===================== -->
<!-- SUMMARY -->
<!-- ===================== -->
<div class="row g-3 mb-4">

  <div class="col-md-6">
    <div class="card stat-card p-3 text-center h-100">
      <div class="text-muted small mb-2">Total Laporan</div>
      <div class="fw-700 fs-2">
        <?= $total_laporan ?? 0 ?>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card stat-card p-3 text-center h-100">
      <div class="text-muted small mb-2">Average Confidence</div>
      <div class="fw-700 fs-2">
        <?= round($avg_confidence ?? 0, 2) ?>%
      </div>
    </div>
  </div>

</div>

<!-- ===================== -->
<!-- GRAFIK -->
<!-- ===================== -->
<div class="row g-3 mb-4">

  <div class="col-lg-6">
    <div class="card p-3 h-100">
      <h6 class="fw-600 mb-3">Distribusi Kategori NLP</h6>
      <canvas id="chartKategori" height="250"></canvas>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card p-3 h-100">
      <h6 class="fw-600 mb-3">Distribusi Confidence</h6>
      <canvas id="chartConfidence" height="250"></canvas>
    </div>
  </div>

</div>

<!-- ===================== -->
<!-- TABEL -->
<!-- ===================== -->
<div class="card p-3 mb-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-600 mb-0">Hasil Klasifikasi Terbaru</h6>
  </div>

  <div class="table-responsive">

    <table class="table table-hover align-middle">

      <thead class="table-light">
        <tr>
          <th>No Tiket</th>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Confidence</th>
        </tr>
      </thead>

      <tbody>

      <?php if (!empty($latest_nlp)): ?>

        <?php foreach ($latest_nlp as $d): ?>

        <tr>

          <td><?= esc($d['no_tiket']) ?></td>

          <td><?= esc($d['judul']) ?></td>

          <td>

            <?php
            $badge = 'secondary';
            $label = $d['prediksi_kategori'];

            if ($label == 'C1') {
              $badge = 'success';
              $label = 'Ringan';
            }

            if ($label == 'C2') {
              $badge = 'primary';
              $label = 'Sedang';
            }

            if ($label == 'C3') {
              $badge = 'danger';
              $label = 'Berat';
            }
            ?>

            <span class="badge bg-<?= $badge ?>">
              <?= $label ?>
            </span>

          </td>

          <td>
            <?= round(($d['confidence_kategori'] ?? 0) * 100, 1) ?>%
          </td>

        </tr>

        <?php endforeach; ?>

      <?php else: ?>

        <tr>
          <td colspan="4" class="text-center py-4 text-muted">
            Belum ada data klasifikasi.
          </td>
        </tr>

      <?php endif; ?>

      </tbody>

    </table>

  </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>

new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: ['C1','C2','C3'],
        datasets: [{
            data: [
                <?= $kategori_ringan ?? 0 ?>,
                <?= $kategori_sedang ?? 0 ?>,
                <?= $kategori_berat ?? 0 ?>
            ],
            backgroundColor: [
                '#22c55e',
                '#3b82f6',
                '#ef4444'
            ]
        }]
    }
});

new Chart(document.getElementById('chartConfidence'), {
    type: 'bar',
    data: {
        labels: ['0-50%','51-70%','71-85%','86-100%'],
        datasets: [{
            data: [
                <?= $conf_low ?? 0 ?>,
                <?= $conf_mid ?? 0 ?>,
                <?= $conf_high ?? 0 ?>,
                <?= $conf_very_high ?? 0 ?>
            ],
            backgroundColor: '#6366f1'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

</script>

<?= $this->endSection() ?>