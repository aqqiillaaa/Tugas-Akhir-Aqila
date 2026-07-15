<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h4 class="fw-700 mb-0">Data Aset</h4><small class="text-muted">Kelola inventaris aset kampus</small></div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('admin/aset/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Aset</a>
  </div>
</div>
<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr><th>#</th><th>Kode</th><th>Nama Aset</th><th>Lokasi</th><th>Unit</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php if (empty($asets)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data aset</td></tr>
          <?php else: ?>
            <?php
              $kondisiMap = [
                'baik'            => ['Baik',            'badge-baik'],
                'rusak_ringan'    => ['Rusak Ringan',    'badge-rusak-ringan'],
                'rusak_sedang'    => ['Rusak Sedang',    'badge-rusak-sedang'],
                'rusak_berat'     => ['Rusak Berat',     'badge-rusak-berat'],
                'dalam_perbaikan' => ['Dalam Perbaikan', 'badge-dalam-perbaikan'],
              ];
            ?>
            <?php foreach ($asets as $i => $a): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><code style="font-size:.8rem;"><?= esc($a['kode_aset'] ?? '-') ?></code></td>
              <td class="fw-500"><?= esc($a['nama_aset']) ?></td>
              <td><small><?= esc($a['nama_lokasi'] ?? '-') ?></small></td>
              <td><small><?= esc($a['nama_unit'] ?? '-') ?></small></td>
                           <td>
                <a href="<?= base_url('admin/aset/edit/'.$a['id']) ?>" class="btn btn-sm btn-outline-warning py-1 px-2"><i class="fas fa-edit"></i></a>
                <a href="<?= base_url('admin/aset/hapus/'.$a['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Hapus aset ini?')"><i class="fas fa-trash"></i></a>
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
