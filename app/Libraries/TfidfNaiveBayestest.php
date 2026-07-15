<?php

namespace App\Libraries;

/**
 * TF-IDF + Multinomial Naive Bayes Classifier
 *
 * Loads pre-trained model parameters (extracted from sklearn pkl files)
 * stored as JSON and performs prediction identical to sklearn's pipeline.
 *
 * Model file : app/Libraries/nb_model.json
 * Vectorizer : app/Libraries/tfidf_vocab.json
 */
class TfidfNaiveBayes
{
    // ── Model parameters ────────────────────────────────────────────
    private array $classes        = [];   // ['C1','C2','C3']
    private array $classLogPrior  = [];   // log prior per class
    private array $featureLogProb = [];   // [class_idx][feature_idx]

    // ── Vectorizer parameters ────────────────────────────────────────
    private array $vocabulary = [];       // word => feature_index
    private array $idf        = [];       // idf weight per feature

    private bool $loaded = false;

    // ── Category label mapping ───────────────────────────────────────
    private const CATEGORY_LABELS = [
        'C1' => 'Ringan',
        'C2' => 'Sedang',
        'C3' => 'Berat',
    ];

    // ── Singleton-style lazy loader ──────────────────────────────────
    public function load(): void
    {
        if ($this->loaded) {
            return;
        }

        $modelPath = APPPATH . 'Libraries/nb_model.json';
        $vocabPath = APPPATH . 'Libraries/tfidf_vocab.json';

        if (! file_exists($modelPath) || ! file_exists($vocabPath)) {
            throw new \RuntimeException('TF-IDF NB model files not found.');
        }

        $model = json_decode(file_get_contents($modelPath), true);
        $vec   = json_decode(file_get_contents($vocabPath), true);

        $this->classes        = $model['classes'];
        $this->classLogPrior  = $model['class_log_prior'];
        $this->featureLogProb = $model['feature_log_prob'];
        $this->vocabulary     = $vec['vocabulary'];
        $this->idf            = $vec['idf'];

        $this->loaded = true;
    }

    /**
     * Predict damage category for the given text.
     *
     * @return array{label: string, label_name: string, confidence: float, scores: array}
     */
    public function predict(string $text): array
    {
        $this->load();

        $tfidf  = $this->computeTfidf($text);
        $nClass = count($this->classes);
        $scores = [];

        for ($c = 0; $c < $nClass; $c++) {
            $score = $this->classLogPrior[$c];

            foreach ($tfidf as $featIdx => $val) {
                $score += $val * $this->featureLogProb[$c][$featIdx];
            }

            $scores[$c] = $score;
        }

        // Softmax for probability
        $maxScore = max($scores);
        $expScores = array_map(fn($s) => exp($s - $maxScore), $scores);
        $sumExp    = array_sum($expScores);

        $probs  = [];
        $bestC  = 0;
        $bestP  = -1.0;

        for ($c = 0; $c < $nClass; $c++) {
            $p              = $expScores[$c] / $sumExp;
            $label          = $this->classes[$c];
            $probs[$label]  = round($p, 6);

            if ($p > $bestP) {
                $bestP = $p;
                $bestC = $c;
            }
        }

        $bestLabel = $this->classes[$bestC];

        return [
            'label'      => $bestLabel,
            'label_name' => self::CATEGORY_LABELS[$bestLabel] ?? $bestLabel,
            'confidence' => round($bestP, 6),
            'scores'     => $probs,
        ];
    }

    /**
     * Get human-readable category label.
     */
    public static function getCategoryName(string $code): string
    {
        return self::CATEGORY_LABELS[$code] ?? $code;
    }

    /**
     * Return all known classes.
     */
    public function getClasses(): array
    {
        $this->load();
        return $this->classes;
    }

    // ── Private helpers ──────────────────────────────────────────────

    /**
     * Compute L2-normalised TF-IDF vector (sparse, as assoc array).
     *
     * @return array<int, float>  feature_index => tfidf_value
     */
    private function computeTfidf(string $text): array
    {
        $tokens = $this->tokenize($text);

        // Raw term frequencies
        $tf = [];
        foreach ($tokens as $token) {
            if (isset($this->vocabulary[$token])) {
                $idx       = $this->vocabulary[$token];
                $tf[$idx]  = ($tf[$idx] ?? 0) + 1;
            }
        }

        if (empty($tf)) {
            return [];
        }

        // Multiply by IDF
        $tfidf = [];
        foreach ($tf as $idx => $count) {
            $tfidf[$idx] = $count * $this->idf[$idx];
        }

        // L2 normalisation
        $norm = sqrt(array_sum(array_map(fn($v) => $v * $v, $tfidf)));
        if ($norm > 0) {
            foreach ($tfidf as $idx => $val) {
                $tfidf[$idx] = $val / $norm;
            }
        }

        return $tfidf;
    }

    /**
     * Lowercase + extract word tokens (≥2 chars, alphanumeric).
     *
     * @return string[]
     */
    private function tokenize(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');
        preg_match_all('/\b\w{2,}\b/u', $text, $matches);
        return $matches[0];
    }
}
