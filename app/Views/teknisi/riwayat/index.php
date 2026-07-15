<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-4"><h4 class="fw-700 mb-0">Riwayat Perbaikan</h4><small class="text-muted">Semua pekerjaan yang telah diselesaikan</small></div>

<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>No. Tiket</th><th>Aset</th><th>Lokasi / Unit</th><th>Tgl Selesai</th></tr></thead>
        <tbody>
          <?php if (empty($riwayat)): ?>
            <tr><td colspan="6" class="text-center text-muted py-5">Belum ada riwayat perbaikan</td></tr>
          <?php else: ?>
            <?php foreach ($riwayat as $r): ?>
            <tr>
              <td><code style="font-size:.8rem;"><?= esc($r['no_tiket']) ?></code></td>
              <td><div class="fw-500"><?= esc($r['nama_aset']) ?></div></td>
              <td><small class="text-muted"><?= esc($r['nama_lokasi']) ?> / <?= esc($r['nama_unit']) ?></small></td>
              <td>
                <small><?= $r['tgl_selesai'] ? date('d M Y', strtotime($r['tgl_selesai'])) : '-' ?></small>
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
