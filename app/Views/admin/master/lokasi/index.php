<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h4 class="fw-700 mb-0">Data Lokasi</h4><small class="text-muted">Kelola data lokasi kampus</small></div>
  <a href="<?= base_url('admin/lokasi/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Lokasi</a>
</div>

<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>#</th><th>Nama Lokasi</th><th>Keterangan</th><th>Dibuat</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($lokasis)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data lokasi</td></tr>
          <?php else: ?>
            <?php foreach ($lokasis as $i => $l): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td class="fw-500"><?= esc($l['nama_lokasi']) ?></td>
              <td><small class="text-muted"><?= esc($l['keterangan'] ?? '-') ?></small></td>
              <td><small class="text-muted"><?= date('d/m/Y', strtotime($l['created_at'])) ?></small></td>
              <td>
                <a href="<?= base_url('admin/lokasi/edit/'.$l['id']) ?>" class="btn btn-sm btn-outline-warning py-1 px-2"><i class="fas fa-edit"></i></a>
                <a href="<?= base_url('admin/lokasi/hapus/'.$l['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Hapus lokasi ini?')"><i class="fas fa-trash"></i></a>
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
