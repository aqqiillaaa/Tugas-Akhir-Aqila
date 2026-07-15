<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h4 class="fw-700 mb-0">Data Pengguna</h4></div>
  <a href="<?= base_url('admin/pengguna/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Pengguna</a>
</div>
<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($penggunas)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengguna</td></tr>
          <?php else: ?>
            <?php foreach ($penggunas as $i => $p): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div style="width:32px;height:32px;border-radius:50%;background:#1e40af;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span style="color:#fff;font-size:.7rem;font-weight:600;"><?= strtoupper(substr($p['nama'],0,1)) ?></span>
                  </div>
                  <span class="fw-500"><?= esc($p['nama']) ?></span>
                </div>
              </td>
              <td><small><?= esc($p['email']) ?></small></td>
              <td>
                <?php $roleColors = ['admin'=>'#dbeafe:#1e40af','pelapor'=>'#dcfce7:#16a34a','teknisi'=>'#ede9fe:#7c3aed'];
                      [$rbg,$rc] = explode(':', $roleColors[$p['role']] ?? '#f1f5f9:#475569'); ?>
                <span class="badge" style="background:<?= $rbg ?>;color:<?= $rc ?>;font-size:.75rem;"><?= ucfirst($p['role']) ?></span>
              </td>
             
              <td>
                <a href="<?= base_url('admin/pengguna/toggle/'.$p['id']) ?>" class="badge text-decoration-none"
                   style="background:<?= $p['status']==='aktif' ? '#dcfce7' : '#fee2e2' ?>;color:<?= $p['status']==='aktif' ? '#166534' : '#991b1b' ?>;font-size:.75rem;"
                   onclick="return confirm('Ubah status akun ini?')">
                   <?= ucfirst($p['status']) ?>
                </a>
              </td>
              <td>
                <a href="<?= base_url('admin/pengguna/edit/'.$p['id']) ?>" class="btn btn-sm btn-outline-warning py-1 px-2"><i class="fas fa-edit"></i></a>
                <?php if ($p['id'] !== session()->get('id')): ?>
                <a href="<?= base_url('admin/pengguna/hapus/'.$p['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Hapus pengguna ini?')"><i class="fas fa-trash"></i></a>
                <?php endif; ?>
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
