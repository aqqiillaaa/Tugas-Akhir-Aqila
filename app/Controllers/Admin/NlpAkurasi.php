<?php

namespace App\Controllers\Admin;

use App\Libraries\NlpClassifier;
use App\Libraries\TfidfNaiveBayes;
use CodeIgniter\Controller;

class NlpAkurasi extends Controller
{
    // Priority classes (existing PHP NaiveBayes)
    private const PRIORITY_CLASSES = ['rendah', 'sedang', 'tinggi', 'urgent'];

    public function index()
    {
        $db  = \Config\Database::connect();
        $nlp = new NlpClassifier();

        // ── Priority model stats ─────────────────────────────────────
        $trainCount = $nlp->train();
        $evalPriority = $nlp->evaluate();

        $distribusiTraining = [];
        if ($db->tableExists('nlp_training_data')) {
            $distribusiTraining = $db->table('nlp_training_data')
                ->select('label, COUNT(*) AS jumlah')
                ->groupBy('label')
                ->get()->getResultArray();
        }

        $distribusiPrediksiPrioritas = $db->table('laporan')
            ->select('prediksi_prioritas AS label, COUNT(*) AS jumlah')
            ->whereNotNull('prediksi_prioritas')
            ->groupBy('prediksi_prioritas')
            ->get()->getResultArray();

        $distribusiAktual = $db->table('laporan')
            ->select('prioritas AS label, COUNT(*) AS jumlah')
            ->whereNotNull('prioritas')
            ->groupBy('prioritas')
            ->get()->getResultArray();

        $perClassPriority = $this->calcPerClass($evalPriority['confusion_matrix'], self::PRIORITY_CLASSES);

        // ── TF-IDF NB Damage Category model stats ───────────────────
        $tfidfNb  = new TfidfNaiveBayes();
        $katClasses = $tfidfNb->getClasses();

        $distribusiPrediksiKategori = $db->table('laporan')
            ->select('prediksi_kategori AS label, COUNT(*) AS jumlah')
            ->whereNotNull('prediksi_kategori')
            ->groupBy('prediksi_kategori')
            ->get()->getResultArray();

        // Accuracy against any manually-set actual_kategori (if column exists)
        $evalKategori = $this->evaluateKategori($db, $katClasses);

        return view('admin/nlp/akurasi', [
            'title'                       => 'NLP Accuracy Report',
            // Priority
            'classes'                     => self::PRIORITY_CLASSES,
            'accuracy'                    => $evalPriority['accuracy'],
            'confusion_matrix'            => $evalPriority['confusion_matrix'],
            'total_eval'                  => $evalPriority['total'],
            'correct'                     => $evalPriority['correct'],
            'train_count'                 => $trainCount,
            'distribusi_prediksi'         => $distribusiPrediksiPrioritas,
            'distribusi_aktual'           => $distribusiAktual,
            'distribusi_training'         => $distribusiTraining,
            'per_class'                   => $perClassPriority,
            // Damage Category (TF-IDF NB)
            'kat_classes'                 => $katClasses,
            'distribusi_prediksi_kategori'=> $distribusiPrediksiKategori,
            'eval_kategori'               => $evalKategori,
            'per_class_kategori'          => $this->calcPerClass(
                $evalKategori['confusion_matrix'], $katClasses
            ),
        ]);
    }

    // ── Private helpers ──────────────────────────────────────────────

    private function evaluateKategori(\CodeIgniter\Database\BaseConnection $db, array $classes): array
    {
        $emptyMatrix = [];
        foreach ($classes as $c) {
            $emptyMatrix[$c] = array_fill_keys($classes, 0);
        }

        // Only evaluate rows that have both actual and predicted category
        if (! $db->fieldExists('prediksi_kategori', 'laporan')) {
            return ['accuracy' => 0, 'confusion_matrix' => $emptyMatrix, 'total' => 0, 'correct' => 0];
        }

        // If 'aktual_kategori' column exists, use it for real accuracy
        $hasActual = $db->fieldExists('aktual_kategori', 'laporan');

        if (! $hasActual) {
            // No ground-truth label yet – return distribution only
            return ['accuracy' => null, 'confusion_matrix' => $emptyMatrix, 'total' => 0, 'correct' => 0];
        }

        $rows = $db->table('laporan')
            ->select('aktual_kategori AS label, prediksi_kategori AS prediksi')
            ->whereNotNull('aktual_kategori')
            ->whereNotNull('prediksi_kategori')
            ->get()->getResultArray();

        $matrix  = $emptyMatrix;
        $correct = 0;

        foreach ($rows as $row) {
            $a = $row['label'];
            $p = $row['prediksi'];
            if (isset($matrix[$a][$p])) {
                $matrix[$a][$p]++;
                if ($a === $p) {
                    $correct++;
                }
            }
        }

        $total = count($rows);

        return [
            'accuracy'         => $total ? round($correct / $total * 100, 2) : 0,
            'confusion_matrix' => $matrix,
            'total'            => $total,
            'correct'          => $correct,
        ];
    }

    private function calcPerClass(array $matrix, array $classes): array
    {
        $res = [];

        foreach ($classes as $c) {
            $tp = $matrix[$c][$c] ?? 0;
            $fp = 0;
            $fn = 0;

            foreach ($classes as $r) {
                if ($r !== $c) {
                    $fp += $matrix[$r][$c] ?? 0;
                    $fn += $matrix[$c][$r] ?? 0;
                }
            }

            $precision = ($tp + $fp) ? round($tp / ($tp + $fp) * 100, 1) : 0;
            $recall    = ($tp + $fn) ? round($tp / ($tp + $fn) * 100, 1) : 0;
            $f1        = ($precision + $recall) ? round(2 * $precision * $recall / ($precision + $recall), 1) : 0;

            $res[$c] = compact('tp', 'fp', 'fn', 'precision', 'recall', 'f1');
        }

        return $res;
    }
}