<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('admin/_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center gap-3 mb-4">
  <div>
    <h4 class="fw-700 mb-0">NLP Model Accuracy Report</h4>
    <small class="text-muted">Priority classifier (Naive Bayes) &amp; Damage Category classifier (TF-IDF + Multinomial NB)</small>
  </div>
</div>

<?php
  // Warna per kelas
  $classColor = ['rendah'=>'secondary','sedang'=>'info','tinggi'=>'warning','urgent'=>'danger'];
  $classLabel = ['rendah'=>'Rendah','sedang'=>'Sedang','tinggi'=>'Tinggi','urgent'=>'Urgent'];

  // Map distribusi ke asoc array
  $mapPrediksi = array_column($distribusi_prediksi, 'jumlah', 'label');
  $mapAktual   = array_column($distribusi_aktual,   'jumlah', 'label');
  $mapTraining = array_column($distribusi_training, 'jumlah', 'label');
?>

<!-- ─── Ringkasan Akurasi ─────────────────────────────────── -->
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <div style="font-size:2.5rem;font-weight:700;color:#1e40af;"><?= $accuracy ?>%</div>
      <div class="text-muted" style="font-size:.85rem;">Akurasi Model</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <div style="font-size:2rem;font-weight:700;color:#059669;"><?= $correct ?></div>
      <div class="text-muted" style="font-size:.85rem;">Prediksi Benar</div>
      <div class="text-muted" style="font-size:.75rem;">dari <?= $total_eval ?> laporan dievaluasi</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <div style="font-size:2rem;font-weight:700;color:#d97706;"><?= $total_eval ?></div>
      <div class="text-muted" style="font-size:.85rem;">Total Data Evaluasi</div>
      <div class="text-muted" style="font-size:.75rem;">laporan ber-label final admin</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <div style="font-size:2rem;font-weight:700;color:#7c3aed;"><?= $train_count ?></div>
      <div class="text-muted" style="font-size:.85rem;">Data Training</div>
      <div class="text-muted" style="font-size:.75rem;">digunakan untuk melatih model</div>
    </div>
  </div>
</div>

<?php if ($total_eval === 0): ?>
<div class="alert alert-info">
  <i class="fas fa-info-circle me-2"></i>
  Belum ada data evaluasi. Confusion matrix akan muncul setelah admin menetapkan prioritas final pada laporan yang sudah diprediksi NLP.
</div>
<?php endif; ?>

<div class="row g-3">
  <!-- ─── Confusion Matrix ──────────────────────────────────── -->
  <div class="col-lg-8">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-1">Confusion Matrix</h6>
      <small class="text-muted d-block mb-3">Baris = Aktual (label admin) · Kolom = Prediksi NLP</small>
      <div class="table-responsive">
        <table class="table table-bordered text-center" style="font-size:.85rem;">
          <thead style="background:#f8fafc;">
            <tr>
              <th class="text-start" style="min-width:110px;">Aktual \ Prediksi</th>
              <?php foreach ($classes as $c): ?>
              <th><span class="badge bg-<?= $classColor[$c] ?>"><?= $classLabel[$c] ?></span></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($classes as $actual): ?>
            <tr>
              <td class="text-start fw-500">
                <span class="badge bg-<?= $classColor[$actual] ?>"><?= $classLabel[$actual] ?></span>
              </td>
              <?php foreach ($classes as $predicted): ?>
              <?php
                $val      = $confusion_matrix[$actual][$predicted] ?? 0;
                $isDiag   = $actual === $predicted;
                $cellBg   = $isDiag
                          ? ($val > 0 ? 'background:#dcfce7;font-weight:700;' : 'background:#f0fdf4;')
                          : ($val > 0 ? 'background:#fef2f2;color:#dc2626;'   : '');
              ?>
              <td style="<?= $cellBg ?>"><?= $val ?></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <small class="text-muted">
        <span style="display:inline-block;width:12px;height:12px;background:#dcfce7;border:1px solid #ccc;margin-right:4px;"></span>Prediksi benar (diagonal)
        &nbsp;
        <span style="display:inline-block;width:12px;height:12px;background:#fef2f2;border:1px solid #ccc;margin-right:4px;"></span>Prediksi salah
      </small>
    </div>

    <!-- ─── Metrik per Kelas ─────────────────────────────────── -->
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3">Metrik per Kelas Prioritas</h6>
      <div class="table-responsive">
        <table class="table table-sm" style="font-size:.85rem;">
          <thead style="background:#f8fafc;">
            <tr>
              <th>Kelas</th>
              <th class="text-center">TP</th>
              <th class="text-center">FP</th>
              <th class="text-center">FN</th>
              <th class="text-center">Precision</th>
              <th class="text-center">Recall</th>
              <th class="text-center">F1-Score</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($classes as $c): ?>
            <?php $m = $per_class[$c]; ?>
            <tr>
              <td><span class="badge bg-<?= $classColor[$c] ?>"><?= $classLabel[$c] ?></span></td>
              <td class="text-center"><?= $m['tp'] ?></td>
              <td class="text-center"><?= $m['fp'] ?></td>
              <td class="text-center"><?= $m['fn'] ?></td>
              <td class="text-center">
                <?php
                  $p = $m['precision'];
                  $pColor = $p >= 80 ? '#059669' : ($p >= 60 ? '#d97706' : '#dc2626');
                ?>
                <span style="color:<?= $pColor ?>;font-weight:600;"><?= $p ?>%</span>
              </td>
              <td class="text-center">
                <?php
                  $r = $m['recall'];
                  $rColor = $r >= 80 ? '#059669' : ($r >= 60 ? '#d97706' : '#dc2626');
                ?>
                <span style="color:<?= $rColor ?>;font-weight:600;"><?= $r ?>%</span>
              </td>
              <td class="text-center">
                <?php
                  $f = $m['f1'];
                  $fColor = $f >= 80 ? '#059669' : ($f >= 60 ? '#d97706' : '#dc2626');
                ?>
                <span style="color:<?= $fColor ?>;font-weight:600;"><?= $f ?>%</span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ─── Distribusi & Training Stats ─────────────────────── -->
  <div class="col-lg-4">
    <!-- Distribusi Prediksi -->
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3"><i class="fas fa-robot me-1 text-primary"></i>Distribusi Prediksi NLP</h6>
      <?php if (empty($distribusi_prediksi)): ?>
        <p class="text-muted" style="font-size:.85rem;">Belum ada laporan yang diprediksi.</p>
      <?php else: ?>
        <?php
          $totalPred = array_sum(array_column($distribusi_prediksi, 'jumlah'));
        ?>
        <?php foreach ($classes as $c): ?>
        <?php $jml = $mapPrediksi[$c] ?? 0; $pct = $totalPred > 0 ? round($jml/$totalPred*100) : 0; ?>
        <div class="mb-2">
          <div class="d-flex justify-content-between mb-1">
            <span class="badge bg-<?= $classColor[$c] ?>" style="font-size:.78rem;"><?= $classLabel[$c] ?></span>
            <small class="text-muted"><?= $jml ?> laporan (<?= $pct ?>%)</small>
          </div>
          <div class="progress" style="height:6px;">
            <div class="progress-bar bg-<?= $classColor[$c] ?>" style="width:<?= $pct ?>%;"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <small class="text-muted mt-2 d-block">Total: <?= $totalPred ?> laporan</small>
      <?php endif; ?>
    </div>

    <!-- Distribusi Aktual (Admin) -->
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3"><i class="fas fa-user-shield me-1 text-success"></i>Distribusi Aktual (Admin)</h6>
      <?php if (empty($distribusi_aktual)): ?>
        <p class="text-muted" style="font-size:.85rem;">Belum ada prioritas final ditetapkan.</p>
      <?php else: ?>
        <?php
          $totalAkt = array_sum(array_column($distribusi_aktual, 'jumlah'));
        ?>
        <?php foreach ($classes as $c): ?>
        <?php $jml = $mapAktual[$c] ?? 0; $pct = $totalAkt > 0 ? round($jml/$totalAkt*100) : 0; ?>
        <div class="mb-2">
          <div class="d-flex justify-content-between mb-1">
            <span class="badge bg-<?= $classColor[$c] ?>" style="font-size:.78rem;"><?= $classLabel[$c] ?></span>
            <small class="text-muted"><?= $jml ?> (<?= $pct ?>%)</small>
          </div>
          <div class="progress" style="height:6px;">
            <div class="progress-bar bg-<?= $classColor[$c] ?>" style="width:<?= $pct ?>%;"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <small class="text-muted mt-2 d-block">Total: <?= $totalAkt ?> laporan</small>
      <?php endif; ?>
    </div>

    <!-- Data Training per Kelas -->
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3"><i class="fas fa-database me-1 text-purple"></i>Data Training per Kelas</h6>
      <?php foreach ($classes as $c): ?>
      <?php $jml = $mapTraining[$c] ?? 0; ?>
      <div class="d-flex justify-content-between align-items-center mb-2 py-1"
           style="border-bottom:1px solid #f1f5f9;">
        <span class="badge bg-<?= $classColor[$c] ?>" style="font-size:.78rem;"><?= $classLabel[$c] ?></span>
        <span class="fw-600" style="font-size:.9rem;"><?= $jml ?> sampel</span>
      </div>
      <?php endforeach; ?>
      <small class="text-muted mt-1 d-block">
        Total <?= $train_count ?> sampel. Model semakin akurat seiring bertambahnya data dari laporan nyata.
      </small>
    </div>
  </div>
</div>

<!-- ─── Penjelasan Algoritma ─────────────────────────────────── -->
<div class="card table-card p-4 mt-3">
  <h6 class="fw-600 mb-2"><i class="fas fa-info-circle me-1 text-info"></i>Tentang Model Klasifikasi</h6>
  <div class="row g-3" style="font-size:.85rem;color:#4b5563;">
    <div class="col-md-4">
      <strong>Algoritma</strong><br>
      Naive Bayes dengan pembobotan TF-IDF. Setiap teks laporan diubah ke vektor term frequency-inverse document frequency,
      lalu diklasifikasikan menggunakan probabilitas Bayes dengan Laplace smoothing (α = 1).
    </div>
    <div class="col-md-4">
      <strong>Input &amp; Output</strong><br>
      Input: Judul + deskripsi laporan (teks Bahasa Indonesia). Output: kelas prioritas (rendah/sedang/tinggi/urgent) beserta confidence score (0–100%).
      Stopwords Bahasa Indonesia dihapus sebelum tokenisasi.
    </div>
    <div class="col-md-4">
      <strong>Pembaruan Model</strong><br>
      Model diperbarui secara otomatis: setiap kali admin menetapkan prioritas final pada laporan, teks + label tersebut
      ditambahkan ke dataset training (<code>nlp_training_data</code>). Tidak diperlukan retraining manual.
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     SECTION 2 – TF-IDF + Multinomial NB  ·  Damage Category Classifier
     ═══════════════════════════════════════════════════════════════════════ -->
<?php
  $katColorMap = ['C1' => 'primary', 'C2' => 'success', 'C3' => 'warning'];
  $katLabelMap = ['C1' => 'Kategori 1', 'C2' => 'Kategori 2', 'C3' => 'Kategori 3'];
  $mapKatPred  = array_column($distribusi_prediksi_kategori, 'jumlah', 'label');
  $totalKatPred = array_sum(array_column($distribusi_prediksi_kategori, 'jumlah'));
?>

<hr class="my-4">
<div class="d-flex align-items-center gap-2 mb-3">
  <span class="badge bg-primary px-3 py-2" style="font-size:.9rem;">
    <i class="fas fa-brain me-1"></i>TF-IDF + Multinomial NB — Damage Category
  </span>
  <small class="text-muted">Pre-trained sklearn model (<?= count($kat_classes) ?> classes, 1 096 features)</small>
</div>

<!-- Summary cards -->
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <?php if ($eval_kategori['accuracy'] === null): ?>
        <div style="font-size:1.6rem;font-weight:700;color:#94a3b8;">N/A</div>
        <div class="text-muted" style="font-size:.8rem;">No ground-truth labels yet</div>
      <?php else: ?>
        <div style="font-size:2.5rem;font-weight:700;color:#1e40af;"><?= $eval_kategori['accuracy'] ?>%</div>
        <div class="text-muted" style="font-size:.85rem;">Category Accuracy</div>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <div style="font-size:2rem;font-weight:700;color:#059669;"><?= $totalKatPred ?></div>
      <div class="text-muted" style="font-size:.85rem;">Predictions Made</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <div style="font-size:2rem;font-weight:700;color:#7c3aed;"><?= count($kat_classes) ?></div>
      <div class="text-muted" style="font-size:.85rem;">Damage Categories</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card table-card p-4 text-center">
      <div style="font-size:2rem;font-weight:700;color:#d97706;">1 096</div>
      <div class="text-muted" style="font-size:.85rem;">TF-IDF Features</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Confusion matrix (shown only if ground-truth exists) -->
  <div class="col-lg-8">
    <?php if ($eval_kategori['accuracy'] !== null && $eval_kategori['total'] > 0): ?>
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-1">Confusion Matrix — Damage Category</h6>
      <small class="text-muted d-block mb-3">Row = Actual label · Column = TF-IDF NB prediction</small>
      <div class="table-responsive">
        <table class="table table-bordered text-center" style="font-size:.85rem;">
          <thead style="background:#f8fafc;">
            <tr>
              <th class="text-start">Actual \ Predicted</th>
              <?php foreach ($kat_classes as $c): ?>
              <th><span class="badge bg-<?= $katColorMap[$c] ?? 'secondary' ?>"><?= $katLabelMap[$c] ?? $c ?></span></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kat_classes as $actual): ?>
            <tr>
              <td class="text-start fw-500">
                <span class="badge bg-<?= $katColorMap[$actual] ?? 'secondary' ?>"><?= $katLabelMap[$actual] ?? $actual ?></span>
              </td>
              <?php foreach ($kat_classes as $predicted): ?>
              <?php
                $val    = $eval_kategori['confusion_matrix'][$actual][$predicted] ?? 0;
                $isDiag = $actual === $predicted;
                $cellBg = $isDiag
                        ? ($val > 0 ? 'background:#dcfce7;font-weight:700;' : 'background:#f0fdf4;')
                        : ($val > 0 ? 'background:#fef2f2;color:#dc2626;'   : '');
              ?>
              <td style="<?= $cellBg ?>"><?= $val ?></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Per-class metrics -->
    <div class="card table-card p-4">
      <h6 class="fw-600 mb-3">Per-class Metrics — Damage Category</h6>
      <div class="table-responsive">
        <table class="table table-sm" style="font-size:.85rem;">
          <thead style="background:#f8fafc;">
            <tr>
              <th>Class</th>
              <th class="text-center">TP</th><th class="text-center">FP</th><th class="text-center">FN</th>
              <th class="text-center">Precision</th><th class="text-center">Recall</th><th class="text-center">F1</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kat_classes as $c): ?>
            <?php $m = $per_class_kategori[$c]; ?>
            <tr>
              <td><span class="badge bg-<?= $katColorMap[$c] ?? 'secondary' ?>"><?= $katLabelMap[$c] ?? $c ?></span></td>
              <td class="text-center"><?= $m['tp'] ?></td>
              <td class="text-center"><?= $m['fp'] ?></td>
              <td class="text-center"><?= $m['fn'] ?></td>
              <?php foreach (['precision','recall','f1'] as $metric): ?>
              <?php $v = $m[$metric]; $col = $v >= 80 ? '#059669' : ($v >= 60 ? '#d97706' : '#dc2626'); ?>
              <td class="text-center"><span style="color:<?= $col ?>;font-weight:600;"><?= $v ?>%</span></td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php else: ?>
    <div class="card table-card p-4">
      <div class="text-center py-4 text-muted">
        <i class="fas fa-chart-bar fa-3x mb-3" style="opacity:.25;"></i>
        <p class="mb-1 fw-500">Confusion matrix not available yet</p>
        <small>Add an <code>aktual_kategori</code> column to the <code>laporan</code> table and assign actual labels to enable accuracy evaluation.</small>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Distribution sidebar -->
  <div class="col-lg-4">
    <div class="card table-card p-4 mb-3">
      <h6 class="fw-600 mb-3">
        <i class="fas fa-robot me-1 text-primary"></i>Category Prediction Distribution
      </h6>
      <?php if (empty($distribusi_prediksi_kategori)): ?>
        <p class="text-muted" style="font-size:.85rem;">No predictions yet.</p>
      <?php else: ?>
        <?php foreach ($kat_classes as $c): ?>
        <?php $jml = $mapKatPred[$c] ?? 0; $pct = $totalKatPred > 0 ? round($jml / $totalKatPred * 100) : 0; ?>
        <div class="mb-2">
          <div class="d-flex justify-content-between mb-1">
            <span class="badge bg-<?= $katColorMap[$c] ?? 'secondary' ?>" style="font-size:.78rem;"><?= $katLabelMap[$c] ?? $c ?></span>
            <small class="text-muted"><?= $jml ?> reports (<?= $pct ?>%)</small>
          </div>
          <div class="progress" style="height:6px;">
            <div class="progress-bar bg-<?= $katColorMap[$c] ?? 'secondary' ?>" style="width:<?= $pct ?>%;"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <small class="text-muted mt-1 d-block">Total: <?= $totalKatPred ?> predictions</small>
      <?php endif; ?>
    </div>

    <!-- Model info card -->
    <div class="card table-card p-4" style="background:#f0f9ff;border:1px solid #bae6fd;">
      <h6 class="fw-600 mb-3"><i class="fas fa-microchip me-1 text-primary"></i>Model Info</h6>
      <div style="font-size:.82rem;color:#1e40af;">
        <div class="mb-1"><strong>Type:</strong> MultinomialNB (sklearn 1.6.1)</div>
        <div class="mb-1"><strong>Vectorizer:</strong> TfidfVectorizer (L2, use_idf=true)</div>
        <div class="mb-1"><strong>Features:</strong> 1 096 unigrams</div>
        <div class="mb-1"><strong>Alpha (smoothing):</strong> 1.0</div>
        <div class="mb-1"><strong>Classes:</strong> C1, C2, C3 (equal prior = 33.3%)</div>
        <div class="mb-1"><strong>Loaded from:</strong> <code>nb_model.json</code> + <code>tfidf_vocab.json</code></div>
        <div class="mt-2 pt-2" style="border-top:1px solid #bae6fd;">
          Model weights are static (pre-trained). Predictions are computed entirely in PHP — no Python runtime required.
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Algorithm explanation -->
<div class="card table-card p-4 mt-3">
  <h6 class="fw-600 mb-2"><i class="fas fa-info-circle me-1 text-info"></i>About the Damage Category Model</h6>
  <div class="row g-3" style="font-size:.85rem;color:#4b5563;">
    <div class="col-md-4">
      <strong>TF-IDF Vectorisation</strong><br>
      Each report text is tokenised (≥ 2-char words), then weighted with TF × IDF values from the pre-trained
      <code>tfidf_vocab.json</code>. The resulting sparse vector is L2-normalised before classification.
    </div>
    <div class="col-md-4">
      <strong>Multinomial NB Prediction</strong><br>
      Log-posterior scores are computed per class using the stored <code>feature_log_prob_</code> and
      <code>class_log_prior_</code> matrices from <code>nb_model.json</code>. The highest-scoring class
      wins; confidence is derived via softmax.
    </div>
    <div class="col-md-4">
      <strong>Live PHP Inference</strong><br>
      The <code>TfidfNaiveBayes</code> library replicates sklearn's pipeline entirely in PHP.
      JSON model files are lazy-loaded once per request. A live preview is also available on the
      "Submit Report" page (AJAX) before final submission.
    </div>
  </div>
</div>

<?= $this->endSection() ?>
