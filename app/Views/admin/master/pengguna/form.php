<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('admin/pengguna') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <h4 class="fw-700 mb-0"><?= esc($title) ?></h4>
</div>
<div class="row"><div class="col-lg-6">
  <div class="card table-card p-4">
    <form action="<?= $pengguna ? base_url('admin/pengguna/update/'.$pengguna['id']) : base_url('admin/pengguna/simpan') ?>" method="post">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-500">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" class="form-control"
                 value="<?= esc(old('nama', $pengguna['nama'] ?? '')) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-500">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control"
                 value="<?= esc(old('email', $pengguna['email'] ?? '')) ?>" required>
        </div>
               <div class="col-md-6">
          <label class="form-label fw-500">Role <span class="text-danger">*</span></label>
          <select name="role" class="form-select" required>
            <?php foreach (['admin'=>'Admin','pelapor'=>'Pelapor','teknisi'=>'Teknisi'] as $val => $lbl): ?>
              <option value="<?= $val ?>" <?= old('role', $pengguna['role'] ?? '') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-500">Password <?= $pengguna ? '(kosongkan jika tidak diubah)' : '<span class="text-danger">*</span>' ?></label>
          <input type="password" name="password" class="form-control" <?= !$pengguna ? 'required' : '' ?> placeholder="Min. 6 karakter">
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
        <a href="<?= base_url('admin/pengguna') ?>" class="btn btn-light">Batal</a>
      </div>
    </form>
  </div>
</div></div>
<?= $this->endSection() ?>
