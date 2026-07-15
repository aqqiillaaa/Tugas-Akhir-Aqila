<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('pelapor/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-700 mb-0">Riwayat Laporan</h4>
    <small class="text-muted">Daftar laporan kerusakan yang pernah Anda buat</small>
  </div>
  <a href="<?= base_url('pelapor/laporan/buat') ?>" class="btn btn-primary btn-sm">
    <i class="fas fa-plus me-1"></i>Buat Laporan
  </a>
</div>

<!-- Filter Status -->
<div class="d-flex flex-wrap gap-2 mb-4">
  <?php
    $statuses = [
      ''                    => 'Semua',
      'menunggu_verifikasi' => 'Menunggu Verifikasi',
      'dijadwalkan'         => 'Dijadwalkan',
      'dalam_perbaikan'     => 'Dalam Perbaikan',
      'selesai_diperbaiki'  => 'Selesai Diperbaiki',
      'laporan_selesai'     => 'Laporan Selesai',
      'ditolak'             => 'Ditolak',
    ];
  ?>
  <?php foreach ($statuses as $val => $lbl): ?>
    <a href="<?= base_url('pelapor/laporan/riwayat') . ($val ? '?status='.$val : '') ?>"
       class="btn btn-sm <?= ($filter_status ?? '') === $val ? 'btn-primary' : 'btn-outline-secondary' ?>">
      <?= $lbl ?>
    </a>
  <?php endforeach; ?>
</div>

<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>ID Laporan</th>
            <th>Aset</th>
            <th>Deskripsi</th>
            <th>Kategori Kerusakan</th>
            <th>Status</th>
            <th>Tanggal Laporan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($laporan)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada laporan</td></tr>
          <?php else: ?>
            <?php
              $katLabelMap = ['C1' => 'Ringan', 'C2' => 'Sedang', 'C3' => 'Berat'];
              $katColorMap = [
                'C1' => ['#dcfce7','#166534'],
                'C2' => ['#fef9c3','#854d0e'],
                'C3' => ['#fee2e2','#991b1b'],
              ];
            ?>
            <?php foreach ($laporan as $l): ?>
            <?php
              $kat   = $l['prediksi_kategori'] ?? null;
              $klbl  = $katLabelMap[$kat] ?? '-';
              [$kbg, $ktxt] = $katColorMap[$kat] ?? ['#f1f5f9','#64748b'];
            ?>
            <tr>
              <td><code style="font-size:.8rem;"><?= esc($l['no_tiket']) ?></code></td>
              <td>
                <div class="fw-500" style="font-size:.875rem;"><?= esc($l['nama_aset']) ?></div>
                <small class="text-muted"><?= esc($l['nama_unit']) ?></small>
              </td>
              <td style="max-width:200px;">
                <small class="text-muted"><?= esc(substr($l['deskripsi'] ?? $l['judul'] ?? '', 0, 60)) ?>...</small>
              </td>
              <td>
                <?php if ($kat): ?>
                  <span class="badge" style="background:<?= $kbg ?>;color:<?= $ktxt ?>;font-size:.75rem;">
                    <?= $klbl ?>
                  </span>
                <?php else: ?>
                  <span class="text-muted small">-</span>
                <?php endif; ?>
              </td>
              <td><?= view('admin/_badge_status', ['status' => $l['status']]) ?></td>
              <td><small class="text-muted"><?= date('d/m/Y', strtotime($l['created_at'])) ?></small></td>
              <td>
                <div class="d-flex gap-1">
                  <a href="<?= base_url('pelapor/laporan/tracking/'.$l['id']) ?>"
                     class="btn btn-sm btn-primary py-1 px-2" style="font-size:.75rem;">
                    <i class="fas fa-eye me-1"></i>Detail
                  </a>
                                  </div>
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
