<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-4"><h4 class="fw-700 mb-0">Stok Barang</h4><small class="text-muted">Daftar barang tersedia untuk perbaikan</small></div>

<div class="row g-3">
  <?php if (empty($stoks)): ?>
    <div class="col-12"><div class="card table-card p-5 text-center text-muted"><i class="fas fa-box-open fa-2x mb-3 d-block opacity-50"></i>Tidak ada stok barang</div></div>
  <?php else: ?>
    <?php foreach ($stoks as $s): ?>
    <?php $menipis = $s['jumlah'] <= $s['stok_minimum']; ?>
    <div class="col-md-4 col-lg-3">
      <div class="card table-card p-3 h-100" style="<?= $menipis?'border:1px solid #fca5a5;':'' ?>">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="icon-box" style="background:<?= $menipis?'#fee2e2':'#dcfce7' ?>;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-cube" style="color:<?= $menipis?'#991b1b':'#16a34a' ?>;"></i>
          </div>
          <span class="badge <?= $menipis?'stok-menipis':'stok-normal' ?>" style="font-size:.72rem;"><?= $menipis?'⚠ Menipis':'Normal' ?></span>
        </div>
        <div class="fw-600 mb-1"><?= esc($s['nama_barang']) ?></div>
        <div class="text-muted small mb-2">Min. <?= $s['stok_minimum'] ?> <?= esc($s['satuan']) ?></div>
        <div class="mt-auto">
          <div class="fw-700 fs-4 <?= $menipis?'text-danger':'text-success' ?>"><?= number_format($s['jumlah']) ?></div>
          <small class="text-muted"><?= esc($s['satuan']) ?> tersedia</small>
        </div>
        <?php if ($s['keterangan']): ?>
          <p class="text-muted small mt-2 mb-0"><?= esc($s['keterangan']) ?></p>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
