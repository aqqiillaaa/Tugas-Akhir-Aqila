<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h4 class="fw-700 mb-0">Data Unit</h4><small class="text-muted">Kelola data unit/departemen</small></div>
  <a href="<?= base_url('admin/unit/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Unit</a>
</div>
<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>#</th><th>Nama Unit</th><th>Lokasi</th><th>Keterangan</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($units)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data unit</td></tr>
          <?php else: ?>
            <?php foreach ($units as $i => $u): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td class="fw-500"><?= esc($u['nama_unit']) ?></td>
              <td><span class="badge" style="background:#dbeafe;color:#1e40af;"><?= esc($u['nama_lokasi']) ?></span></td>
              <td><small class="text-muted"><?= esc($u['keterangan'] ?? '-') ?></small></td>
              <td>
                <a href="<?= base_url('admin/unit/edit/'.$u['id']) ?>" class="btn btn-sm btn-outline-warning py-1 px-2"><i class="fas fa-edit"></i></a>
                <a href="<?= base_url('admin/unit/hapus/'.$u['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Hapus unit ini?')"><i class="fas fa-trash"></i></a>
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
