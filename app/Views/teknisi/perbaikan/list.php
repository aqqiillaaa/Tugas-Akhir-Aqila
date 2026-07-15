<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('teknisi/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-700 mb-0">Proses Perbaikan</h4>
    <small class="text-muted">Daftar perbaikan aktif yang ditugaskan kepada Anda</small>
  </div>
</div>

<!-- Dalam Perbaikan -->
<div class="card table-card mb-4">
  <div class="card-header bg-white d-flex align-items-center gap-2 py-3 px-4">
    <span class="badge bg-warning text-dark me-1"><i class="fas fa-tools"></i></span>
    <h6 class="fw-600 mb-0">Sedang Dalam Perbaikan</h6>
    <span class="badge bg-secondary ms-auto"><?= count($perbaikan_aktif) ?></span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>No. Tiket</th>
            <th>Aset</th>
            <th>Lokasi</th>
            <th>Prioritas</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($perbaikan_aktif)): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                <i class="fas fa-check-circle text-success me-2"></i>Tidak ada perbaikan aktif
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($perbaikan_aktif as $t): ?>
              <tr>
                <td><code style="font-size:.8rem;"><?= esc($t['no_tiket']) ?></code></td>
                <td>
                  <div class="fw-500" style="font-size:.875rem;"><?= esc($t['nama_aset']) ?></div>
                  <small class="text-muted"><?= esc($t['nama_unit']) ?></small>
                </td>
                <td><small class="text-muted"><?= esc($t['nama_lokasi']) ?></small></td>
                <td>
                  <?php if ($t['prioritas']): ?>
                    <span class="badge badge-<?= $t['prioritas'] ?>"
                      style="font-size:.72rem;"><?= ucfirst($t['prioritas']) ?></span>
                  <?php else: ?><span class="text-muted small">-</span><?php endif; ?>
                </td>
                <td>
                  <a href="<?= base_url('teknisi/perbaikan/' . $t['id']) ?>" class="btn btn-sm btn-warning py-1 px-2"
                    style="font-size:.75rem;">
                    <i class="fas fa-tools me-1"></i>Lanjutkan
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Dijadwalkan / Siap Dikerjakan -->
<div class="card table-card">
  <div class="card-header bg-white d-flex align-items-center gap-2 py-3 px-4">
    <span class="badge bg-primary me-1"><i class="fas fa-calendar-check"></i></span>
    <h6 class="fw-600 mb-0">Dijadwalkan (Siap Dikerjakan)</h6>
    <span class="badge bg-secondary ms-auto"><?= count($perbaikan_baru) ?></span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>No. Tiket</th>
            <th>Aset</th>
            <th>Lokasi</th>
            <th>Prioritas</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($perbaikan_baru)): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                <i class="fas fa-inbox me-2"></i>Tidak ada tugas yang dijadwalkan
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($perbaikan_baru as $t): ?>
              <tr>
                <td><code style="font-size:.8rem;"><?= esc($t['no_tiket']) ?></code></td>
                <td>
                  <div class="fw-500" style="font-size:.875rem;"><?= esc($t['nama_aset']) ?></div>
                  <small class="text-muted"><?= esc($t['nama_unit']) ?></small>
                </td>
                <td><small class="text-muted"><?= esc($t['nama_lokasi']) ?></small></td>
                <td>
                  <?php if ($t['prioritas']): ?>
                    <span class="badge badge-<?= $t['prioritas'] ?>"
                      style="font-size:.72rem;"><?= ucfirst($t['prioritas']) ?></span>
                  <?php else: ?><span class="text-muted small">-</span><?php endif; ?>
                </td>
                <td>
                  <a href="<?= base_url('teknisi/tugas/detail/' . $t['id']) ?>" class="btn btn-sm btn-primary py-1 px-2"
                    style="font-size:.75rem;">
                    <i class="fas fa-play me-1"></i>Mulai
                  </a>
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