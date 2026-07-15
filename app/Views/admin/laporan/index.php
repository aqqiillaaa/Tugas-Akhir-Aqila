<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-700 mb-0">Manajemen Laporan</h4>
    <small class="text-muted">Verifikasi, jadwalkan, dan kelola laporan kerusakan</small>
  </div>
</div>

<!-- Filter Status sesuai alur requirements.md -->
<div class="d-flex flex-wrap gap-2 mb-4">
  <?php
    $statuses = [
      ''                    => ['Semua',              'btn-outline-secondary'],
      'menunggu_verifikasi' => ['Menunggu Verifikasi', 'btn-outline-warning'],
      'dijadwalkan'         => ['Dijadwalkan',         'btn-outline-info'],
      'dalam_perbaikan'     => ['Dalam Perbaikan',     'btn-outline-danger'],
      'selesai_diperbaiki'  => ['Selesai Diperbaiki',  'btn-outline-primary'],
      'laporan_selesai'     => ['Laporan Selesai',     'btn-outline-success'],
      'ditolak'             => ['Ditolak',             'btn-outline-dark'],
    ];
    $current = $filter_status ?? '';
  ?>
  <?php foreach ($statuses as $val => [$lbl, $cls]): ?>
    <a href="<?= base_url('admin/laporan') . ($val ? '?status='.$val : '') ?>"
       class="btn btn-sm <?= $current === $val ? 'btn-primary' : $cls ?>">
      <?= $lbl ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- FILTER PENCARIAN -->
<div class="card table-card mb-4">
  <div class="card-body">
    <form method="get">

      <div class="row g-2">

        <div class="col-md-3">
          <input type="text"
                 name="keyword"
                 class="form-control"
                 placeholder="Cari ID, Pelapor, Aset, Teknisi..."
                 value="<?= esc($_GET['keyword'] ?? '') ?>">
        </div>

        <div class="col-md-2">
          <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
            <option value="dijadwalkan">Dijadwalkan</option>
            <option value="dalam_perbaikan">Dalam Perbaikan</option>
            <option value="selesai_diperbaiki">Selesai Diperbaiki</option>
            <option value="laporan_selesai">Laporan Selesai</option>
            <option value="ditolak">Ditolak</option>
          </select>
        </div>

        <div class="col-md-2">
          <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            <option value="C1">Ringan</option>
            <option value="C2">Sedang</option>
            <option value="C3">Berat</option>
          </select>
        </div>

        <div class="col-md-2">
          <input type="date"
                 name="tanggal_awal"
                 class="form-control">
        </div>

        <div class="col-md-2">
          <input type="date"
                 name="tanggal_akhir"
                 class="form-control">
        </div>
<div class="col-md-1 d-grid">
  <button type="submit" class="btn btn-primary">
    <i class="fas fa-search"></i>
  </button>
</div>

</div>

<!-- Tombol Export -->
<div class="row mt-3">
  <div class="col-12 text-end">

   <a href="<?= base_url('admin/laporan/export-excel?' . http_build_query($_GET)) ?>"
   target="_blank"
   class="btn btn-success">
    <i class="fas fa-file-excel"></i> Export Excel
</a>

  </div>
</div>

</form>
  </div>
</div>

<div class="card table-card">

</div>

<div class="card table-card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>ID Laporan</th>
            <th>Pelapor</th>
            <th>Aset</th>
            <th>Kategori Kerusakan</th>
            <th>Status</th>
            <th>Tanggal Laporan</th>
            <th>Tanggal Jadwal</th>
            <th>Teknisi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($laporan)): ?>
            <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada laporan</td></tr>
          <?php else: ?>
            <?php
              $katLabel = ['C1' => 'Ringan', 'C2' => 'Sedang', 'C3' => 'Berat'];
              $katColor = ['C1' => '#dcfce7', 'C2' => '#fef9c3', 'C3' => '#fee2e2'];
              $katText  = ['C1' => '#166534', 'C2' => '#854d0e', 'C3' => '#991b1b'];
            ?>
            <?php foreach ($laporan as $l): ?>
            <?php
              $kat  = $l['prediksi_kategori'] ?? null;
              $klbl = $katLabel[$kat] ?? '-';
              $kbg  = $katColor[$kat] ?? '#f1f5f9';
              $ktxt = $katText[$kat]  ?? '#64748b';
            ?>
            <tr>
              <td><code style="font-size:.8rem;"><?= esc($l['no_tiket']) ?></code></td>
              <td><?= esc($l['nama_pelapor']) ?></td>
              <td>
                <div class="fw-500" style="font-size:.875rem;"><?= esc($l['nama_aset']) ?></div>
                <small class="text-muted"><?= esc($l['nama_lokasi']) ?> / <?= esc($l['nama_unit']) ?></small>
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
              <td><?= view('admin/_badge_status', ['status' => $l['status'], 'id' => $l['id']]) ?></td>
              <td><small class="text-muted"><?= date('d/m/Y', strtotime($l['created_at'])) ?></small></td>

              <!-- ─── Kolom Tanggal Jadwal: input kalender untuk menunggu_verifikasi ─── -->
              <td>
                <?php if ($l['status'] === 'menunggu_verifikasi'): ?>
                  <input type="date"
                         class="form-control form-control-sm input-tanggal-jadwal input-jadwal"
                         style="min-width:140px;font-size:.8rem;border:1px dashed #f59e0b;background:#fffbeb;"
                         min="<?= date('Y-m-d') ?>"
                         value=""
                         data-id="<?= $l['id'] ?>"
                         data-tiket="<?= esc($l['no_tiket']) ?>"
                         title="Klik untuk menjadwalkan laporan ini">
                <?php elseif ($l['status'] === 'dijadwalkan'): ?>
                  <input type="date"
                         class="form-control form-control-sm input-jadwal"
                         style="min-width:140px;font-size:.8rem;border:1px dashed #38bdf8;background:#f0f9ff;"
                         value="<?= !empty($l['tanggal_jadwal']) ? date('Y-m-d', strtotime($l['tanggal_jadwal'])) : '' ?>"
                         data-id="<?= $l['id'] ?>"
                         data-tiket="<?= esc($l['no_tiket']) ?>"
                         title="Klik untuk memperbarui jadwal">
                <?php elseif (!empty($l['tanggal_jadwal'])): ?>
                  <small class="text-info fw-500"><?= date('d/m/Y', strtotime($l['tanggal_jadwal'])) ?></small>
                <?php else: ?>
                  <small class="text-muted">-</small>
                <?php endif; ?>
              </td>

              <td>
                <?php if (!empty($l['nama_teknisi'])): ?>
                  <small class="fw-500"><?= esc($l['nama_teknisi']) ?></small>
                <?php else: ?>
                  <small class="text-muted">-</small>
                <?php endif; ?>
              </td>
             <td>
  <a href="<?= base_url('admin/laporan/detail/'.$l['id']) ?>"
     class="btn btn-sm btn-primary py-1 px-2">
    <i class="fas fa-eye me-1"></i>Detail
  </a>

  <?php if ($l['status'] === 'selesai_diperbaiki'): ?>
    <form action="<?= base_url('admin/laporan/konfirmasi/'.$l['id']) ?>"
          method="post"
          style="display:inline;">
      <?= csrf_field() ?>
      <button type="submit"
              class="btn btn-sm btn-success py-1 px-2"
              onclick="return confirm('Konfirmasi laporan selesai?')">
        <i class="fas fa-check"></i>
      </button>
    </form>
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

<!-- ─── Modal Jadwal Cepat ─────────────────────────────────────────────────── -->
<div class="modal fade" id="modalJadwalCepat" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3">
      <form id="formJadwalCepat" method="post">
        <?= csrf_field() ?>
        <div class="modal-header border-0 pb-0">
          <div>
            <h6 class="modal-title fw-700 mb-0">
              <i class="fas fa-calendar-check me-2 text-primary"></i>Jadwalkan Laporan
            </h6>
            <small class="text-muted" id="modalTiketLabel"></small>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" id="btnTutupModal"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-info py-2 mb-3" style="font-size:.82rem;">
            <i class="fas fa-info-circle me-1"></i>
            Setelah tanggal dijadwalkan, status laporan akan otomatis berubah menjadi
            <strong>Dijadwalkan</strong>.
          </div>
          <div class="mb-3">
            <label class="form-label fw-500">Tanggal Penjadwalan <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_jadwal" id="modalInputTanggal"
                   class="form-control" required min="<?= date('Y-m-d') ?>">
          </div>
          <div class="mb-0">
            <label class="form-label fw-500">
              Assign Teknisi
              <small class="text-muted fw-400">(opsional, bisa diisi nanti)</small>
            </label>
            <select name="id_teknisi" class="form-select">
              <option value="">-- Pilih Teknisi (Opsional) --</option>
              <?php foreach ($teknisis as $t): ?>
                <option value="<?= $t['id'] ?>"><?= esc($t['nama']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" id="btnBatalModal">Batal</button>
          <button type="submit" class="btn btn-success btn-sm">
            <i class="fas fa-calendar-check me-1"></i>Jadwalkan Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(function () {
  // ─── Handler input tanggal: untuk status menunggu_verifikasi buka modal konfirmasi ───
  document.querySelectorAll('.input-tanggal-jadwal').forEach(function (input) {
    input.addEventListener('change', function () {
      const id     = this.dataset.id;
      const tiket  = this.dataset.tiket;
      const tgl    = this.value;

      if (!tgl) return;

      // Isi modal
      document.getElementById('modalTiketLabel').textContent = 'Tiket: ' + tiket;
      document.getElementById('modalInputTanggal').value     = tgl;

      // Set action form ke jadwal-cepat endpoint
      document.getElementById('formJadwalCepat').action =
        '<?= base_url('admin/laporan/jadwal-cepat/') ?>' + id;

      // Buka modal
      var modal = new bootstrap.Modal(document.getElementById('modalJadwalCepat'));
      modal.show();

      // Jika modal ditutup tanpa submit, reset input
      document.getElementById('btnBatalModal').addEventListener('click', function () {
        input.value = '';
      }, { once: true });
      document.getElementById('btnTutupModal').addEventListener('click', function () {
        input.value = '';
      }, { once: true });
    });
  });
})();
</script>
<!--<script src="<?= base_url('js/admin-jadwal-laporan.js') ?>"></script>-->
<?= $this->endSection() ?>
