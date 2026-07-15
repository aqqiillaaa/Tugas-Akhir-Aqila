<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-4">
  <h4 class="fw-700 mb-0">Tugas &amp; Riwayat Perbaikan</h4>
  <small class="text-muted">Lihat tugas aktif dan riwayat perbaikan yang telah diselesaikan</small>
</div>

<!-- Tab Filter -->
<ul class="nav nav-tabs mb-4" style="border-bottom:2px solid #e2e8f0;">
  <?php
    $tabCurrent = $tab ?? 'baru';
    $tabs = [
      'baru'      => ['label' => 'Tugas Baru',          'icon' => 'fas fa-inbox'],
      'dikerjakan'=> ['label' => 'Sedang Dikerjakan',   'icon' => 'fas fa-tools'],
      'selesai'   => ['label' => 'Selesai Diperbaiki',  'icon' => 'fas fa-check-circle'],
      'riwayat'   => ['label' => 'Riwayat Perbaikan',   'icon' => 'fas fa-history'],
    ];
  ?>
  <?php foreach ($tabs as $key => $info): ?>
  <li class="nav-item">
    <a class="nav-link <?= $tabCurrent===$key?'active':'' ?>"
       href="<?= base_url('teknisi/tugas?tab='.$key) ?>"
       style="font-size:.875rem;<?= $tabCurrent===$key?'color:#1e40af;border-bottom:2px solid #1e40af;font-weight:600;background:transparent;':'' ?>">
      <i class="<?= $info['icon'] ?> me-1"></i><?= $info['label'] ?>
      <?php if ($key === 'baru' && !empty($tugas_baru_count)): ?>
        <span class="badge bg-danger ms-1" style="font-size:.7rem;"><?= $tugas_baru_count ?></span>
      <?php endif; ?>
    </a>
  </li>
  <?php endforeach; ?>
</ul>

<?php if ($tabCurrent === 'riwayat'): ?>
  <!-- ═══════════════════ TAB RIWAYAT PERBAIKAN ═══════════════════ -->
  <?php if (empty($riwayat)): ?>
    <div class="card table-card p-5 text-center text-muted">
      <i class="fas fa-history fa-2x mb-3 d-block opacity-50"></i>
      Belum ada riwayat perbaikan yang selesai
    </div>
  <?php else: ?>
    <div class="card table-card">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th>No. Tiket</th>
                <th>Aset</th>
                <th>Lokasi / Unit</th>
                <th>Status Akhir</th>
                <th>Tgl Selesai</th>                
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($riwayat as $r): ?>
              <tr>
                <td><code style="font-size:.8rem;"><?= esc($r['no_tiket']) ?></code></td>
                <td>
                  <div class="fw-500"><?= esc($r['nama_aset']) ?></div>
                  <small class="text-muted"><?= esc($r['nama_pelapor']) ?></small>
                </td>
                <td><small class="text-muted"><?= esc($r['nama_lokasi']) ?> / <?= esc($r['nama_unit']) ?></small></td>
                <td><?= view('admin/_badge_status', ['status' => $r['status']]) ?></td>
                <td>
                  <small><?= $r['tgl_selesai'] ? date('d M Y', strtotime($r['tgl_selesai'])) : '-' ?></small>
                </td>               
                <td>
                  <a href="<?= base_url('teknisi/tugas/riwayat/'.$r['id_laporan']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size:.75rem;">
                    <i class="fas fa-eye me-1"></i>Detail
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>

<?php else: ?>
  <!-- ═══════════════════ TAB TUGAS (baru / dikerjakan / selesai) ═══════════════════ -->
  <?php if (empty($tugas)): ?>
    <div class="card table-card p-5 text-center text-muted">
      <i class="fas fa-clipboard-check fa-2x mb-3 d-block opacity-50"></i>
      <?php
        echo match($tabCurrent) {
          'baru'       => 'Tidak ada tugas baru',
          'dikerjakan' => 'Tidak ada tugas yang sedang dikerjakan',
          'selesai'    => 'Belum ada tugas selesai diperbaiki',
          default      => 'Tidak ada data',
        };
      ?>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($tugas as $t): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card table-card p-0 h-100 overflow-hidden">
          <!-- Header kartu -->
          <div class="p-3 d-flex justify-content-between align-items-start" style="border-bottom:1px solid #f1f5f9;">
            <div>
              <code style="font-size:.78rem;"><?= esc($t['no_tiket']) ?></code>
              <?php if ($t['prioritas']): ?>
                <span class="badge badge-<?= $t['prioritas'] ?> ms-1" style="font-size:.7rem;"><?= ucfirst($t['prioritas']) ?></span>
              <?php endif; ?>
            </div>
            <?= view('admin/_badge_status', ['status' => $t['status']]) ?>
          </div>
          <!-- Body kartu -->
          <div class="p-3 flex-1">
            <div class="fw-600 mb-1" style="font-size:.9rem;"><?= esc($t['nama_aset']) ?></div>
            <div class="text-muted small mb-1"><i class="fas fa-map-marker-alt me-1"></i><?= esc($t['nama_lokasi']) ?> — <?= esc($t['nama_unit']) ?></div>
            <p class="text-muted small mb-2"><?= esc(substr($t['judul'], 0, 70)) ?>...</p>
            <small class="text-muted"><i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($t['created_at'])) ?></small>
          </div>
          <!-- Footer kartu: aksi -->
          <div class="p-3 d-flex gap-2" style="border-top:1px solid #f1f5f9;">
            <a href="<?= base_url('teknisi/tugas/detail/'.$t['id']) ?>" class="btn btn-sm btn-outline-primary flex-1" style="font-size:.8rem;">
              <i class="fas fa-eye me-1"></i>Detail
            </a>
            <?php if (in_array($t['status'], ['ditugaskan', 'dijadwalkan'])): ?>
            <a href="<?= base_url('teknisi/tugas/mulai/'.$t['id']) ?>" class="btn btn-sm btn-primary flex-1" style="font-size:.8rem;"
               onclick="return confirm('Mulai perbaikan tugas ini?')">
              <i class="fas fa-play me-1"></i>Mulai
            </a>
            <?php elseif ($t['status'] === 'dalam_perbaikan'): ?>
            <a href="<?= base_url('teknisi/perbaikan/'.$t['id']) ?>" class="btn btn-sm btn-warning flex-1" style="font-size:.8rem;">
              <i class="fas fa-tools me-1"></i>Update
            </a>
            <?php elseif (in_array($t['status'], ['selesai_diperbaiki', 'laporan_selesai'])): ?>
            <a href="<?= base_url('teknisi/tugas/riwayat/'.$t['id']) ?>" class="btn btn-sm btn-success flex-1" style="font-size:.8rem;">
              <i class="fas fa-file-alt me-1"></i>Lihat Hasil
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>
