<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('admin/unit') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <h4 class="fw-700 mb-0"><?= esc($title) ?></h4>
</div>
<div class="row"><div class="col-lg-6">
  <div class="card table-card p-4">
    <form action="<?= $unit ? base_url('admin/unit/update/'.$unit['id']) : base_url('admin/unit/simpan') ?>" method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label fw-500">Lokasi <span class="text-danger">*</span></label>
        <select name="id_lokasi" class="form-select" required>
          <option value="">-- Pilih Lokasi --</option>
          <?php foreach ($lokasis as $lok): ?>
            <option value="<?= $lok['id'] ?>" <?= old('id_lokasi', $unit['id_lokasi'] ?? '') == $lok['id'] ? 'selected' : '' ?>><?= esc($lok['nama_lokasi']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label fw-500">Nama Unit <span class="text-danger">*</span></label>
        <input type="text" name="nama_unit" class="form-control" placeholder="Contoh: Lab Komputer"
               value="<?= esc(old('nama_unit', $unit['nama_unit'] ?? '')) ?>" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-500">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3"><?= esc(old('keterangan', $unit['keterangan'] ?? '')) ?></textarea>
      </div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
        <a href="<?= base_url('admin/unit') ?>" class="btn btn-light">Batal</a>
      </div>
    </form>
  </div>
</div></div>
<?= $this->endSection() ?>
