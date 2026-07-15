<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('admin/laporan') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div>
    <h4 class="fw-700 mb-0">Detail Laporan</h4>
    <small class="text-muted">Tiket: <code><?= esc($laporan['no_tiket']) ?></code></small>
  </div>
</div>

<div class="row g-3">
  <!-- Info Laporan -->
  <div class="col-lg-8">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Informasi Laporan</h6>
      <div class="row g-3">
        <div class="col-md-6"><small class="text-muted d-block">Pelapor</small><span class="fw-500"><?= esc($laporan['nama_pelapor']) ?></span></div>
        <div class="col-md-6"><small class="text-muted d-block">Tanggal Laporan</small><span class="fw-500"><?= date('d M Y H:i', strtotime($laporan['created_at'])) ?></span></div>
        <div class="col-md-4"><small class="text-muted d-block">Lokasi</small><?= esc($laporan['nama_lokasi']) ?></div>
        <div class="col-md-4"><small class="text-muted d-block">Unit</small><?= esc($laporan['nama_unit']) ?></div>
        <div class="col-md-4"><small class="text-muted d-block">Aset</small><span class="fw-500"><?= esc($laporan['nama_aset']) ?></span></div>
        <div class="col-12"><small class="text-muted d-block">Judul</small><span class="fw-600 fs-6"><?= esc($laporan['judul']) ?></span></div>
        <div class="col-12"><small class="text-muted d-block">Deskripsi Kerusakan</small><p class="mb-0" style="line-height:1.6;"><?= nl2br(esc($laporan['deskripsi'])) ?></p></div>
      </div>
    </div>

    <!-- Foto Laporan -->
    <?php if (!empty($fotos)): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Foto Kerusakan</h6>
      <div class="d-flex flex-wrap gap-2">
        <?php foreach ($fotos as $f): ?>
          <a href="<?= base_url('uploads/laporan/'.$f['nama_file']) ?>" target="_blank">
            <img src="<?= base_url('uploads/laporan/'.$f['nama_file']) ?>" height="100" class="rounded" style="object-fit:cover;width:130px;">
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
    
    <!-- Detail Perbaikan (TIMELINE TEKNISI) -->
<?php if (!empty($perbaikan) || !empty($riwayat_perbaikan)): ?>
<div class="card table-card p-4 mb-3">
  <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">
    Detail Perbaikan (Teknisi)
  </h6>

  <!-- Info Perbaikan -->
  <?php if (!empty($perbaikan)): ?>
  <div class="row g-2 mb-3">
    <div class="col-md-6">
      <small class="text-muted">Mulai Perbaikan</small>
      <div>
        <?= !empty($perbaikan['tgl_mulai']) 
          ? date('d M Y H:i', strtotime($perbaikan['tgl_mulai'])) 
          : '-' ?>
      </div>
    </div>

    <div class="col-md-6">
      <small class="text-muted">Selesai Perbaikan</small>
      <div class="fw-600 text-success">
        <?= !empty($perbaikan['tgl_selesai']) 
          ? date('d M Y H:i', strtotime($perbaikan['tgl_selesai'])) 
          : '-' ?>
      </div>
    </div>

    <div class="col-12">
      <small class="text-muted">Catatan Teknisi</small>
      <p class="mb-0"><?= nl2br(esc($perbaikan['catatan'] ?? '-')) ?></p>
    </div>
  </div>

  <!-- Foto Before After -->
  <div class="row g-3">
    <div class="col-md-6">
      <small class="text-muted d-block mb-2">Foto Sebelum</small>
      <?php if (!empty($perbaikan['foto_sebelum'])): ?>
        <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" target="_blank">
          <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sebelum']) ?>" 
               class="img-fluid rounded" 
               style="max-height:200px;width:100%;object-fit:cover;">
        </a>
      <?php else: ?>
        <div class="text-muted small p-3 rounded" style="background:#f8fafc;">
          Tidak ada foto
        </div>
      <?php endif; ?>
    </div>

    <div class="col-md-6">
      <small class="text-muted d-block mb-2">Foto Sesudah</small>
      <?php if (!empty($perbaikan['foto_sesudah'])): ?>
        <a href="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" target="_blank">
          <img src="<?= base_url('uploads/perbaikan/'.$perbaikan['foto_sesudah']) ?>" 
               class="img-fluid rounded" 
               style="max-height:200px;width:100%;object-fit:cover;">
        </a>
      <?php else: ?>
        <div class="text-muted small p-3 rounded" style="background:#f8fafc;">
          Tidak ada foto
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- TIMELINE TEKNISI -->
  <?php if (!empty($riwayat_perbaikan)): ?>
  <hr class="my-4">

  <h6 class="fw-600 mb-3">Timeline Teknisi</h6>

  <div style="position:relative;">
    <?php foreach ($riwayat_perbaikan as $r): ?>
      <div class="d-flex gap-3 mb-3">
        <div style="width:10px;height:10px;border-radius:50%;
                    background:#1e40af;margin-top:5px;flex-shrink:0;"></div>

        <div>
          <div class="fw-500">
            <?= esc($r['status']) ?>
          </div>

          <?php if (!empty($r['keterangan'])): ?>
            <p class="mb-0 text-muted" style="font-size:.85rem;">
              <?= esc($r['keterangan']) ?>
            </p>
          <?php endif; ?>

          <small class="text-muted">
            <?= date('d M Y H:i', strtotime($r['created_at'])) ?>
            <?php if (!empty($r['nama_teknisi'])): ?>
              — <?= esc($r['nama_teknisi']) ?>
            <?php endif; ?>
          </small>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div>
<?php endif; ?>
    


    <!-- Timeline Riwayat Status -->
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3">Riwayat Status</h6>
      <div class="timeline">
        <?php foreach ($riwayat as $r): ?>
        <div class="d-flex gap-3 mb-3">
          <div style="width:10px;height:10px;border-radius:50%;background:#1e40af;margin-top:5px;flex-shrink:0;"></div>
          <div>
            <div class="fw-500" style="font-size:.875rem;"><?= view('admin/_badge_status',['status'=>$r['status']]) ?></div>
         <?php if (!empty($r['keterangan'])): ?>
    <p class="mb-0 text-muted">
        <?= esc($r['keterangan']) ?>
    </p>
<?php endif; ?>
            <small class="text-muted"><?= date('d M Y H:i', strtotime($r['created_at'])) ?></small>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Panel Aksi -->
  <div class="col-lg-4">
    <!-- Status & Kategori Kerusakan -->
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status & Klasifikasi</h6>
      <div class="mb-3">
        <small class="text-muted d-block mb-1">Status Laporan</small>
        <?= view('admin/_badge_status', ['status' => $laporan['status']]) ?>
         <!-- tombol cetak PDF -->
  <div class="card table-card p-4 mb-3">
    <h6 class="fw-600 mb-3">Cetak Laporan</h6>

    <a href="<?= base_url('admin/laporan/cetak-pdf/'.$laporan['id']) ?>" 
       class="btn btn-danger btn-sm w-100" target="_blank">
       <i class="fas fa-file-pdf me-1"></i> Cetak PDF
    </a>

  </div>
      </div>

      <?php if (!empty($laporan['prediksi_kategori'])): ?>
      <?php
        // Kategori Kerusakan: C1=Ringan, C2=Sedang, C3=Berat
        $katLabelMap = ['C1' => 'Ringan', 'C2' => 'Sedang', 'C3' => 'Berat'];
        $katColorMap = ['C1' => '#dcfce7:#166534', 'C2' => '#fef9c3:#854d0e', 'C3' => '#fee2e2:#991b1b'];
        $katCode  = $laporan['prediksi_kategori'];
        $katName  = $katLabelMap[$katCode] ?? $katCode;
        [$katBg, $katFg] = explode(':', $katColorMap[$katCode] ?? '#f1f5f9:#64748b');
        $katConf  = round(($laporan['confidence_kategori'] ?? 0) * 100, 1);
      ?>
      <div class="mb-3 p-3 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
        <small class="text-muted d-block mb-1"><i class="fas fa-tags me-1"></i>Kategori Kerusakan (NLP)</small>
        <span class="badge me-1" style="background:<?= $katBg ?>;color:<?= $katFg ?>;font-size:.85rem;">
          <?= esc($katName) ?>
        </span>
        <small class="text-muted">Confidence: <?= $katConf ?>%</small>
        <div class="progress mt-2" style="height:5px;">
          <div class="progress-bar" style="width:<?= $katConf ?>%;background:<?= $katFg ?>;"></div>
        </div>
      </div>
      <?php endif; ?>

          <?php if (!empty($laporan['tanggal_jadwal'])): ?>
      <div class="mb-2">
        <small class="text-muted d-block mb-1"><i class="fas fa-calendar me-1"></i>Tanggal Penjadwalan</small>
        <span class="fw-500 text-info"><?= date('d M Y', strtotime($laporan['tanggal_jadwal'])) ?></span>
      </div>
      <?php endif; ?>

      <?php if ($laporan['nama_teknisi']): ?>
      <div>
        <small class="text-muted d-block mb-1"><i class="fas fa-user-cog me-1"></i>Teknisi</small>
        <span class="fw-500"><?= esc($laporan['nama_teknisi']) ?></span>
      </div>
      <?php endif; ?>
    </div>

    <!-- Aksi: Verifikasi + Jadwalkan + Assign (status: menunggu_verifikasi) -->
    <?php if ($laporan['status'] === 'menunggu_verifikasi'): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Verifikasi & Jadwalkan</h6>
      <form action="<?= base_url('admin/laporan/verifikasi/'.$laporan['id']) ?>" method="post" class="mb-3">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label fw-500" style="font-size:.85rem;">
            Tanggal Penjadwalan <span class="text-danger">*</span>
          </label>
          <input type="date" name="tanggal_jadwal" class="form-control form-control-sm"
                 min="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-500" style="font-size:.85rem;">
            Teknisi <span class="text-danger">*</span>
          </label>
          <select name="id_teknisi" class="form-select form-select-sm" required>
            <option value="">-- Pilih Teknisi --</option>
            <?php foreach ($teknisis as $t): ?>
              <option value="<?= $t['id'] ?>"><?= esc($t['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-success w-100 mb-2"
                onclick="return confirm('Verifikasi dan jadwalkan laporan ini?')">
          <i class="fas fa-calendar-check me-1"></i>Verifikasi & Jadwalkan
        </button>
      </form>
      <!-- Tolak -->
      <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalTolak">
        <i class="fas fa-times me-1"></i>Tolak Laporan
      </button>
    </div>
    <?php endif; ?>

    <!-- Aksi: Konfirmasi Penyelesaian (status: selesai_diperbaiki) -->
    <?php if (in_array($laporan['status'], ['selesai_diperbaiki', 'selesai'])): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Konfirmasi Penyelesaian</h6>
      <div class="alert alert-success py-2 mb-3" style="font-size:.82rem;">
        <i class="fas fa-check-circle me-1"></i>
        Teknisi telah menyelesaikan perbaikan. Silakan konfirmasi.
      </div>
      <form action="<?= base_url('admin/laporan/konfirmasi/'.$laporan['id']) ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-primary w-100"
                onclick="return confirm('Konfirmasi laporan ini sebagai Laporan Selesai?')">
          <i class="fas fa-check-double me-1"></i>Konfirmasi Selesai
        </button>
      </form>
    </div>
    <?php endif; ?>

    <!-- Info status lainnya -->
    <?php if ($laporan['status'] === 'dijadwalkan'): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status Penjadwalan</h6>
      <div class="alert alert-info py-2 mb-0" style="font-size:.82rem;">
        <i class="fas fa-clock me-1"></i>
        Laporan telah dijadwalkan dan menunggu dikerjakan oleh teknisi.
      </div>
    </div>
    <?php endif; ?>

    <?php if ($laporan['status'] === 'dalam_perbaikan'): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status Perbaikan</h6>
      <div class="alert alert-warning py-2 mb-0" style="font-size:.82rem;">
        <i class="fas fa-wrench me-1"></i>
        Teknisi sedang melakukan perbaikan.
      </div>
    </div>
    <?php endif; ?>

    <?php if ($laporan['status'] === 'laporan_selesai'): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">Status</h6>
      <div class="alert alert-success py-2 mb-0" style="font-size:.82rem;">
        <i class="fas fa-check-double me-1"></i>
        Laporan telah selesai dan dikonfirmasi.
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade" id="modalTolak" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3">
      <form action="<?= base_url('admin/laporan/tolak/'.$laporan['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header border-0 pb-0">
          <h6 class="modal-title fw-600">Tolak Laporan</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label fw-500">Alasan Penolakan <span class="text-danger">*</span></label>
          <textarea name="alasan_tolak" class="form-control" rows="3" required
                    placeholder="Jelaskan alasan penolakan laporan..."></textarea>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger btn-sm">Tolak Laporan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
