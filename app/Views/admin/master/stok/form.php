<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('admin/stok') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <h4 class="fw-700 mb-0"><?= esc($title) ?></h4>
</div>
<div class="row"><div class="col-lg-6">
  <div class="card table-card p-4">
    <form action="<?= $stok ? base_url('admin/stok/update/'.$stok['id']) : base_url('admin/stok/simpan') ?>" method="post">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-8">
          <label class="form-label fw-500">Nama Barang <span class="text-danger">*</span></label>
          <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Kabel UTP"
                 value="<?= esc(old('nama_barang', $stok['nama_barang'] ?? '')) ?>" required>
        </div>
        <div class="col-4">
          <label class="form-label fw-500">Satuan</label>
          <input type="text" name="satuan" class="form-control" placeholder="pcs"
                 value="<?= esc(old('satuan', $stok['satuan'] ?? 'pcs')) ?>">
        </div>
        <div class="col-6">
          <label class="form-label fw-500">Jumlah <span class="text-danger">*</span></label>
          <input type="number" name="jumlah" class="form-control" min="0"
                 value="<?= esc(old('jumlah', $stok['jumlah'] ?? 0)) ?>" required>
        </div>
        <div class="col-6">
          <label class="form-label fw-500">Stok Minimum <span class="text-danger">*</span></label>
          <input type="number" name="stok_minimum" class="form-control" min="0"
                 value="<?= esc(old('stok_minimum', $stok['stok_minimum'] ?? 5)) ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label fw-500">Keterangan</label>
          <textarea name="keterangan" class="form-control" rows="2"><?= esc(old('keterangan', $stok['keterangan'] ?? '')) ?></textarea>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
        <a href="<?= base_url('admin/stok') ?>" class="btn btn-light">Batal</a>
      </div>
    </form>
  </div>
</div></div>
<?= $this->endSection() ?>
