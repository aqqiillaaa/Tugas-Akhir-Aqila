<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('admin/lokasi') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div><h4 class="fw-700 mb-0"><?= esc($title) ?></h4></div>
</div>

<div class="row"><div class="col-lg-6">
  <div class="card table-card p-4">
    <form action="<?= $lokasi ? base_url('admin/lokasi/update/'.$lokasi['id']) : base_url('admin/lokasi/simpan') ?>" method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label fw-500">Nama Lokasi <span class="text-danger">*</span></label>
        <input type="text" name="nama_lokasi" class="form-control" placeholder="Contoh: Kampus Bukit Besar"
               value="<?= esc(old('nama_lokasi', $lokasi['nama_lokasi'] ?? '')) ?>" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-500">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3" placeholder="Deskripsi lokasi (opsional)"><?= esc(old('keterangan', $lokasi['keterangan'] ?? '')) ?></textarea>
      </div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
        <a href="<?= base_url('admin/lokasi') ?>" class="btn btn-light">Batal</a>
      </div>
    </form>
  </div>
</div></div>
<?= $this->endSection() ?>
