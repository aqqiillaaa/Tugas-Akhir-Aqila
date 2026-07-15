<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('teknisi/tugas') ?>" class="btn btn-sm btn-light"><i class="fas fa-arrow-left"></i></a>
  <div>
    <h4 class="fw-700 mb-0">Proses Perbaikan</h4>
    <small class="text-muted"><code><?= esc($laporan['no_tiket']) ?></code> — <?= esc($laporan['nama_aset']) ?></small>
  </div>
</div>

<div class="row g-3">
  <!-- Form Update Progress -->
  <div class="col-lg-8">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3 pb-2" style="border-bottom:1px solid #e2e8f0;">Update Progress Perbaikan</h6>
      <form action="<?= base_url('teknisi/perbaikan/update/' . $laporan['id']) ?>" method="post"
        enctype="multipart/form-data">
        <?= csrf_field() ?>

        <!-- Progress Slider -->
        <div class="mb-4">
          <label class="form-label fw-500">Persentase Progress</label>
          <div class="d-flex align-items-center gap-3">
            <input type="range" name="progres" id="rangeProgres" class="form-range flex-1" min="0" max="100" step="5"
              value="<?= $perbaikan['progres'] ?? 0 ?>">
            <span id="displayProgres" class="badge bg-primary"
              style="min-width:50px;text-align:center;font-size:.9rem;">
              <?= $perbaikan['progres'] ?? 0 ?>%
            </span>
          </div>
          <div class="progress mt-2" style="height:8px;border-radius:8px;">
            <div id="progressBar" class="progress-bar bg-primary"
              style="width:<?= $perbaikan['progres'] ?? 0 ?>%;border-radius:8px;transition:width .2s;"></div>
          </div>
        </div>

        <!-- Catatan -->
        <div class="mb-4">
          <label class="form-label fw-500">Catatan Perbaikan</label>
          <textarea name="catatan" class="form-control" rows="4"
            placeholder="Tuliskan perkembangan perbaikan, temuan, dan langkah yang sudah dilakukan..."><?= esc($perbaikan['catatan'] ?? '') ?></textarea>
        </div>

        <!-- Foto Sebelum -->
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label fw-500">Foto Sebelum Perbaikan</label>
            <?php if (!empty($perbaikan['foto_sebelum'])): ?>
              <div class="mb-2">
                <img src="<?= base_url('uploads/perbaikan/' . $perbaikan['foto_sebelum']) ?>" class="img-fluid rounded"
                  style="max-height:120px;width:100%;object-fit:cover;">
                <small class="text-success d-block mt-1"><i class="fas fa-check me-1"></i>Sudah diupload</small>
              </div>
            <?php endif; ?>
            <input type="file" name="foto_sebelum" class="form-control" accept="image/*">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-500">Foto Sesudah Perbaikan</label>
            <?php if (!empty($perbaikan['foto_sesudah'])): ?>
              <div class="mb-2">
                <img src="<?= base_url('uploads/perbaikan/' . $perbaikan['foto_sesudah']) ?>" class="img-fluid rounded"
                  style="max-height:120px;width:100%;object-fit:cover;">
                <small class="text-success d-block mt-1"><i class="fas fa-check me-1"></i>Sudah diupload</small>
              </div>
            <?php endif; ?>
            <input type="file" name="foto_sesudah" class="form-control" accept="image/*">
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-1"></i>Simpan Update &amp; Kirim Notifikasi
          </button>
          <button type="submit" form="formSelesai" class="btn btn-success"
            onclick="return confirm('Tandai perbaikan sebagai SELESAI DIPERBAIKI? Laporan perbaikan akan dikirim ke admin dan pelapor untuk konfirmasi.')"
            <?= (empty($perbaikan['foto_sebelum']) || empty($perbaikan['foto_sesudah'])) ? 'disabled title="Upload foto sebelum & sesudah dulu"' : '' ?>>
            <i class="fas fa-check-circle me-1"></i>Tandai Selesai Diperbaiki
          </button>
        </div>
        <?php if (empty($perbaikan['foto_sebelum']) || empty($perbaikan['foto_sesudah'])): ?>
          <small class="text-danger d-block mt-2"><i class="fas fa-exclamation-circle me-1"></i>Upload foto sebelum &amp;
            sesudah untuk dapat menyelesaikan perbaikan.</small>
        <?php else: ?>
          <small class="text-success d-block mt-2"><i class="fas fa-info-circle me-1"></i>Setiap kali simpan update,
            notifikasi otomatis dikirim ke admin dan pelapor.</small>
        <?php endif; ?>
      </form>
      <!-- Hidden form untuk action selesai_diperbaiki -->
      <form id="formSelesai" action="<?= base_url('teknisi/perbaikan/selesai/' . $laporan['id']) ?>" method="post">
        <?= csrf_field() ?>
      </form>
    </div>

    <!-- Penggunaan Stok -->
    
  </div>

  <!-- Sidebar Kanan -->
  <div class="col-lg-4">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-2">Info Aset</h6>
      <div class="mb-1"><small class="text-muted">Aset</small>
        <div class="fw-600"><?= esc($laporan['nama_aset']) ?></div>
      </div>
      <div class="mb-1"><small class="text-muted">Lokasi</small>
        <div><?= esc($laporan['nama_lokasi']) ?></div>
      </div>
      <div class="mb-1"><small class="text-muted">Unit</small>
        <div><?= esc($laporan['nama_unit']) ?></div>
      </div>
      <hr>
      <div class="mb-1"><small class="text-muted">Pelapor</small>
        <div><?= esc($laporan['nama_pelapor']) ?></div>
      </div>
      <div><small class="text-muted">Tanggal</small>
        <div><?= date('d M Y', strtotime($laporan['created_at'])) ?></div>
      </div>
    </div>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-2">Status</h6>
      <?= view('admin/_badge_status', ['status' => $laporan['status']]) ?>
      <?php if ($perbaikan): ?>
        <div class="mt-3">
          <small class="text-muted">Mulai dikerjakan</small>
          <div><?= $perbaikan['tgl_mulai'] ? date('d M Y', strtotime($perbaikan['tgl_mulai'])) : '-' ?></div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Riwayat Update Perbaikan -->
    <?php if (!empty($riwayat)): ?>
      <div class="card table-card p-4">
        <h6 class="fw-600 mb-3"><i class="fas fa-stream me-2 text-primary"></i>Riwayat Update</h6>
        <div style="max-height:320px;overflow-y:auto;">
          <?php foreach (array_reverse($riwayat) as $r): ?>
            <div class="d-flex gap-2 mb-3">
              <div style="width:8px;height:8px;min-width:8px;border-radius:50%;background:#1e40af;margin-top:6px;"></div>
              <div>
                <?= view('admin/_badge_status', ['status' => $r['status']]) ?>
                <?php if ($r['keterangan']): ?>
                  <p class="mb-0 text-muted" style="font-size:.78rem;"><?= esc($r['keterangan']) ?></p>
                <?php endif; ?>
                <small class="text-muted"><?= date('d M Y H:i', strtotime($r['created_at'])) ?></small>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Tambah Stok -->
<div class="modal fade" id="modalStok" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3">
      <form action="<?= base_url('teknisi/perbaikan/tambah-stok/' . $laporan['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header border-0 pb-0">
          <h6 class="modal-title fw-600">Tambah Penggunaan Stok</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-500">Pilih Barang <span class="text-danger">*</span></label>
            <select name="id_stok" class="form-select" required>
              <option value="">-- Pilih Barang --</option>
              <?php foreach ($stoks as $s): ?>
                <option value="<?= $s['id'] ?>" data-stok="<?= $s['jumlah'] ?>">
                  <?= esc($s['nama_barang']) ?> (Sisa: <?= $s['jumlah'] ?>   <?= $s['satuan'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-500">Jumlah Digunakan <span class="text-danger">*</span></label>
            <input type="number" name="jumlah" class="form-control" min="1" required>
          </div>
          <div class="mb-0">
            <label class="form-label fw-500">Keterangan</label>
            <input type="text" name="keterangan" class="form-control" placeholder="Opsional">
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
  const range = document.getElementById('rangeProgres');
  const display = document.getElementById('displayProgres');
  const bar = document.getElementById('progressBar');
  range.addEventListener('input', function () {
    display.textContent = this.value + '%';
    bar.style.width = this.value + '%';
  });
</script>
<?= $this->endSection() ?>