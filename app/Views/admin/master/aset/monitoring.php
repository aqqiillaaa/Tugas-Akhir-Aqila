<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('admin/aset') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div><h4 class="fw-700 mb-0">Monitoring Kondisi Aset</h4></div>
</div>
<?php
  $grouped = [];
  foreach ($asets as $a) { $grouped[$a['kondisi']][] = $a; }
  $kondisiMap = [
    'baik'            => ['Baik',            'badge-baik',           'fas fa-check-circle', '#16a34a'],
    'rusak_ringan'    => ['Rusak Ringan',    'badge-rusak-ringan',   'fas fa-exclamation',  '#854d0e'],
    'rusak_sedang'    => ['Rusak Sedang',    'badge-rusak-sedang',   'fas fa-exclamation-triangle','#c2410c'],
    'rusak_berat'     => ['Rusak Berat',     'badge-rusak-berat',    'fas fa-times-circle', '#991b1b'],
    'dalam_perbaikan' => ['Dalam Perbaikan', 'badge-dalam-perbaikan','fas fa-tools',        '#7c3aed'],
  ];
?>
<!-- Ringkasan -->
<div class="row g-3 mb-4">
  <?php foreach ($kondisiMap as $key => [$lbl, $cls, $icon, $color]): ?>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card stat-card p-3 text-center">
      <i class="<?= $icon ?> mb-2" style="color:<?= $color ?>;font-size:1.4rem;"></i>
      <div class="fw-700 fs-5"><?= count($grouped[$key] ?? []) ?></div>
      <div class="text-muted" style="font-size:.75rem;"><?= $lbl ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Tabel per kondisi -->
<?php foreach ($kondisiMap as $key => [$lbl, $cls, $icon, $color]): ?>
  <?php if (!empty($grouped[$key])): ?>
  <div class="card table-card mb-3">
    <div class="card-header bg-white py-2 px-4">
      <span class="badge <?= $cls ?>"><?= $lbl ?></span>
      <span class="text-muted small ms-2"><?= count($grouped[$key]) ?> aset</span>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Kode</th><th>Nama Aset</th><th>Lokasi</th><th>Unit</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($grouped[$key] as $a): ?>
            <tr>
              <td><code style="font-size:.8rem;"><?= esc($a['kode_aset'] ?? '-') ?></code></td>
              <td class="fw-500"><?= esc($a['nama_aset']) ?></td>
              <td><?= esc($a['nama_lokasi'] ?? '-') ?></td>
              <td><?= esc($a['nama_unit'] ?? '-') ?></td>
              <td><a href="<?= base_url('admin/aset/edit/'.$a['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size:.75rem;">Edit Kondisi</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php endif; ?>
<?php endforeach; ?>
<?= $this->endSection() ?>
