<?= $this->extend('layouts/main') ?>

<?= $this->section('sidebar') ?>
<?= $this->include('admin/_sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= base_url('admin/aset') ?>" class="btn btn-sm btn-light">
        <i class="fas fa-arrow-left"></i>
    </a>

    <h4 class="fw-700 mb-0"><?= esc($title) ?></h4>
</div>

<div class="row">
    <div class="col-lg-7">

        <div class="card table-card p-4">

            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach(session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= $aset
                ? base_url('admin/aset/update/'.$aset['id'])
                : base_url('admin/aset/simpan') ?>"
                method="post">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-500">
                            Nama Aset <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama_aset"
                            class="form-control"
                            placeholder="Contoh: Komputer PC 01"
                            value="<?= esc(old('nama_aset', $aset['nama_aset'] ?? '')) ?>"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-500">
                            Kode Aset
                        </label>

                        <input
                            type="text"
                            name="kode_aset"
                            class="form-control"
                            placeholder="ASSET-001"
                            value="<?= esc(old('kode_aset', $aset['kode_aset'] ?? '')) ?>">
                    </div>

                    <!-- LOKASI -->
                    <div class="col-md-6">
                        <label class="form-label fw-500">
                            Lokasi <span class="text-danger">*</span>
                        </label>

                        <select
                            name="id_lokasi"
                            id="id_lokasi"
                            class="form-select"
                            required>

                            <option value="">-- Pilih Lokasi --</option>

                            <?php foreach($lokasis as $lokasi): ?>

                                <option
                                    value="<?= $lokasi['id'] ?>"
                                    <?= old('id_lokasi', $aset['id_lokasi'] ?? '') == $lokasi['id'] ? 'selected' : '' ?>>

                                    <?= esc($lokasi['nama_lokasi']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- UNIT -->
                    <div class="col-md-6">
                        <label class="form-label fw-500">
                            Unit
                        </label>

                        <select
                            name="id_unit"
                            id="id_unit"
                            class="form-select">

                            <option value="">-- Pilih Unit --</option>

                            <?php foreach($units as $unit): ?>

                                <option
                                    value="<?= $unit['id'] ?>"
                                    <?= old('id_unit', $aset['id_unit'] ?? '') == $unit['id'] ? 'selected' : '' ?>>

                                    <?= esc($unit['nama_unit']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan
                    </button>

                    <a href="<?= base_url('admin/aset') ?>" class="btn btn-light">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const lokasiSelect = document.getElementById('id_lokasi');
    const unitSelect   = document.getElementById('id_unit');

    lokasiSelect.addEventListener('change', function () {

        const lokasiId = this.value;

        unitSelect.innerHTML =
            '<option value="">Loading...</option>';

        if (!lokasiId) {

            unitSelect.innerHTML =
                '<option value="">-- Pilih Unit --</option>';

            return;
        }

        fetch("<?= base_url('admin/get-unit-by-lokasi') ?>/" + lokasiId)

            .then(response => response.json())

            .then(data => {

                let options =
                    '<option value="">-- Pilih Unit --</option>';

                data.forEach(unit => {

                    options += `
                        <option value="${unit.id}">
                            ${unit.nama_unit}
                        </option>
                    `;
                });

                unitSelect.innerHTML = options;
            })

            .catch(error => {

                console.error(error);

                unitSelect.innerHTML =
                    '<option value="">Gagal memuat unit</option>';
            });

    });

});
</script>

<?= $this->endSection() ?>0