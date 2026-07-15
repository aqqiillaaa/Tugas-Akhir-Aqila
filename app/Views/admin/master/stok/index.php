<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h4 class="fw-700 mb-0">Data Stok</h4><small class="text-muted">Kelola stok barang perbaikan</small></div>
  <a href="<?= base_url('admin/stok/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Stok</a>
</div>
<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>#</th><th>Nama Barang</th><th>Satuan</th><th>Jumlah</th><th>Min. Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($stoks)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data stok</td></tr>
          <?php else: ?>
            <?php foreach ($stoks as $i => $s): ?>
            <?php $menipis = $s['jumlah'] <= $s['stok_minimum']; ?>
            <tr class="<?= $menipis ? 'table-danger' : '' ?>">
              <td><?= $i+1 ?></td>
              <td class="fw-500"><?= esc($s['nama_barang']) ?></td>
              <td><small class="text-muted"><?= esc($s['satuan']) ?></small></td>
              <td>
                <span class="fw-700 <?= $menipis ? 'text-danger' : 'text-success' ?>"><?= number_format($s['jumlah']) ?></span>
              </td>
              <td><span class="text-muted"><?= number_format($s['stok_minimum']) ?></span></td>
              <td>
                <span class="badge <?= $menipis ? 'stok-menipis' : 'stok-normal' ?>" style="font-size:.75rem;">
                  <?= $menipis ? '⚠ Menipis' : 'Normal' ?>
                </span>
              </td>
              <td>
                <a href="<?= base_url('admin/stok/edit/'.$s['id']) ?>" class="btn btn-sm btn-outline-warning py-1 px-2"><i class="fas fa-edit"></i></a>
                <a href="<?= base_url('admin/stok/hapus/'.$s['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Hapus stok ini?')"><i class="fas fa-trash"></i></a>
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
