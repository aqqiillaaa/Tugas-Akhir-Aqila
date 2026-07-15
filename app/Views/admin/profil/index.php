<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-4"><h4 class="fw-700 mb-0">Profil Saya</h4></div>
<div class="row g-3">
  <!-- Edit Profil -->
  <div class="col-lg-7">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Edit Profil</h6>
      <form action="<?= base_url('admin/profil/update') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3 text-center">
          <?php if (!empty($pengguna['foto'])): ?>
            <img src="<?= base_url('uploads/profil/'.$pengguna['foto']) ?>" class="rounded-circle mb-2" width="80" height="80" style="object-fit:cover;">
          <?php else: ?>
            <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-2" style="width:80px;height:80px;">
              <span class="text-white fw-700 fs-3"><?= strtoupper(substr($pengguna['nama'],0,1)) ?></span>
            </div>
          <?php endif; ?>
          <div><input type="file" name="foto" class="form-control form-control-sm" accept="image/*" style="max-width:250px;margin:0 auto;"></div>
        </div>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-500">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= esc($pengguna['nama']) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-500">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($pengguna['email']) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-500">No. HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= esc($pengguna['no_hp'] ?? '') ?>">
          </div>
          <div class="col-12">
            <div class="p-2 rounded" style="background:#f8fafc;font-size:.85rem;">
              <i class="fas fa-shield-alt me-1 text-primary"></i>Role: <span class="badge" style="background:#dbeafe;color:#1e40af;">Admin</span>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save me-1"></i>Simpan Perubahan</button>
      </form>
    </div>
  </div>

  <!-- Ganti Password -->
  <div class="col-lg-5">
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Ubah Password</h6>
      <form action="<?= base_url('admin/profil/ganti-password') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label fw-500">Password Lama</label>
          <input type="password" name="password_lama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-500">Password Baru</label>
          <input type="password" name="password_baru" class="form-control" required>
        </div>
        <div class="mb-4">
          <label class="form-label fw-500">Konfirmasi Password</label>
          <input type="password" name="konfirmasi_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-warning w-100"><i class="fas fa-key me-1"></i>Ubah Password</button>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
