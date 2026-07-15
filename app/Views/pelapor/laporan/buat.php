<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?>
<?= $this->include('pelapor/_sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center gap-3 mb-4">
  <a href="<?= base_url('pelapor/dashboard') ?>" class="btn btn-sm btn-light">
    <i class="fas fa-arrow-left"></i>
  </a>
  <div>
    <h4 class="fw-700 mb-0">Buat Laporan Kerusakan</h4>
    <small class="text-muted">Laporkan kerusakan aset yang Anda temukan</small>
  </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger rounded-3 mb-4">
    <ul class="mb-0">
      <?php foreach (session()->getFlashdata('errors') as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="row">
  <div class="col-lg-8">
    <div class="card table-card p-4">

      <form action="<?= base_url('pelapor/laporan/kirim') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <!-- STEP 1 -->
        <div class="mb-4 pb-3" style="border-bottom:1px solid #f1f5f9;">
          <h6 class="fw-600 mb-3">
            <span class="badge bg-primary me-2">1</span>Pilih Aset
          </h6>

          <label class="form-label fw-500">Aset <span class="text-danger">*</span></label>

          <select name="id_aset" id="selectAset" class="form-select" required>
            <option value="">-- Cari / Pilih Aset --</option>

            <?php foreach ($asets as $a): ?>
              <option
                value="<?= $a['id'] ?>"
                data-lokasi="<?= $a['id_lokasi'] ?>"
                data-unit="<?= $a['id_unit'] ?>"
                <?= old('id_aset') == $a['id'] ? 'selected' : '' ?>
              >
                <?= esc($a['nama_aset']) ?>
                <?php if (!empty($a['nama_lokasi'])): ?>
                  — <?= esc($a['nama_lokasi']) ?> / <?= esc($a['nama_unit']) ?>
                <?php endif; ?>
              </option>
            <?php endforeach; ?>
          </select>

          <input type="hidden" name="id_lokasi" id="hiddenLokasi" value="<?= old('id_lokasi') ?>">
          <input type="hidden" name="id_unit" id="hiddenUnit" value="<?= old('id_unit') ?>">
        </div>

        <!-- STEP 2 -->
        <div class="mb-4 pb-3" style="border-bottom:1px solid #f1f5f9;">
          <h6 class="fw-600 mb-3">
            <span class="badge bg-primary me-2">2</span>Deskripsi Kerusakan
          </h6>

          <textarea name="deskripsi" id="inputDeskripsi" class="form-control" rows="5"
            minlength="10" required
            placeholder="Jelaskan kerusakan secara detail..."></textarea>

          <div id="nlpPreviewBox" class="mt-3 p-3 rounded d-none"
               style="background:#f0fdf4;border:1px solid #bbf7d0;">

            <div class="d-flex align-items-center gap-2 mb-2">
              <i class="fas fa-brain text-success"></i>
              <span class="fw-600">Prediksi Kategori NLP</span>
              <span id="nlpSpinner" class="spinner-border spinner-border-sm text-success ms-auto d-none"></span>
            </div>

            <div id="nlpResult">Mulai mengetik...</div>
          </div>
        </div>

        <!-- STEP 3 -->
        <div class="mb-4">
          <h6 class="fw-600 mb-3">
            <span class="badge bg-secondary me-2">3</span>Foto (Opsional)
          </h6>

          <input type="file" name="foto[]" id="inputFoto" class="form-control" multiple accept="image/*">

          <div id="previewFoto" class="d-flex flex-wrap gap-2 mt-2"></div>
        </div>

        <button type="submit" class="btn btn-primary px-4">
          Kirim Laporan
        </button>

      </form>

    </div>
  </div>

  <!-- INFO -->
  <div class="col-lg-4">

    <div class="card table-card p-4">

      <h6 class="fw-600 mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Panduan Pelaporan</h6>

      <div class="mb-3">

        <div class="fw-500 mb-1" style="font-size:.875rem;">1. Pilih Aset</div>

        <p class="text-muted small mb-0">Pilih aset yang mengalami kerusakan dari daftar yang tersedia.</p>

      </div>

      <div class="mb-3">

        <div class="fw-500 mb-1" style="font-size:.875rem;">2. Deskripsikan Kerusakan</div>

        <p class="text-muted small mb-0">Jelaskan kerusakan secara detail. Sistem akan mengklasifikasikan tingkat kerusakan (Ringan/Sedang/Berat) secara otomatis.</p>

      </div>

      <div>

        <div class="fw-500 mb-1" style="font-size:.875rem;">3. Foto (Opsional)</div>

        <p class="text-muted small mb-0">Lampirkan foto kerusakan untuk membantu proses verifikasi admin.</p>

      </div>

    </div>

  </div>
</div>

<!-- ================= SCRIPT ================= -->

<script>
// auto fill lokasi & unit
document.getElementById('selectAset').addEventListener('change', function () {
  const opt = this.options[this.selectedIndex];
  document.getElementById('hiddenLokasi').value = opt.dataset.lokasi || '';
  document.getElementById('hiddenUnit').value = opt.dataset.unit || '';
});

// preview foto
document.getElementById('inputFoto').addEventListener('change', function () {
  const preview = document.getElementById('previewFoto');
  preview.innerHTML = '';

  [...this.files].slice(0, 5).forEach(file => {
    const reader = new FileReader();
    reader.onload = e => {
      const img = document.createElement('img');
      img.src = e.target.result;
      img.style = "width:90px;height:80px;object-fit:cover;border-radius:6px";
      preview.appendChild(img);
    };
    reader.readAsDataURL(file);
  });
});

// NLP prediction
let timer;
document.getElementById('inputDeskripsi').addEventListener('input', function () {

  const teks = this.value.trim();
  const box = document.getElementById('nlpPreviewBox');
  const res = document.getElementById('nlpResult');
  const spin = document.getElementById('nlpSpinner');

  if (teks.length < 5) {
    box.classList.add('d-none');
    return;
  }

  clearTimeout(timer);

  timer = setTimeout(() => {

    spin.classList.remove('d-none');

    fetch("<?= base_url('pelapor/laporan/prediksi-kategori') ?>", {
      method: "POST",
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: new URLSearchParams({
        teks: teks,
        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
      })
    })
    .then(r => r.json())
    .then(data => {
      spin.classList.add('d-none');
      box.classList.remove('d-none');

      res.innerHTML = data.success
        ? `<b>${data.label_name}</b> (${data.confidence}%)`
        : `Tidak ada prediksi`;
    });

  }, 600);
});
</script>

<!-- SELECT2 (WAJIB 1X SAJA) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {

  $('#selectAset').select2({
    placeholder: "Cari aset / lokasi / unit...",
    width: '100%',
    allowClear: true
  });

  $('#selectAset').on('change', function () {
    const opt = this.options[this.selectedIndex];
    $('#hiddenLokasi').val(opt.dataset.lokasi || '');
    $('#hiddenUnit').val(opt.dataset.unit || '');
  });

});
</script>

<?= $this->endSection() ?>