<?php

namespace App\Libraries;

class NlpClassifier
{
    private array $termFreq = [];
    private array $classDocCount = [];
    private array $classTermCount = [];
    private array $vocabulary = [];
    private int $totalDocs = 0;

    private const CLASSES = ['rendah', 'sedang', 'tinggi', 'urgent'];
    private const ALPHA = 1;

    private const STOPWORDS = [
        'yang','di','dan','ke','dari','ini','itu','dengan','untuk','pada',
        'ada','tidak','sudah','juga','akan','bisa','saat','karena','oleh',
        'agar','atau','dalam','setelah','lagi','lebih','bila','jika','maka',
        'saya','kami','kita','mereka','ia','dia','nya','mu','ku','kamu',
        'telah','sedang','masih','sangat','sekali','belum','pernah',
        'hingga','sampai','setiap','semua','beberapa','banyak',
        'harus','perlu','dapat','atas','bawah','depan','belakang',
        'antara','tentang','terhadap','sejak','sebelum','menjadi',
        'sebagai','seperti','namun','tetapi','jadi','kemudian','lalu'
    ];

    public function train(): int
    {
        $db = \Config\Database::connect();

        // 🔥 SAFE CHECK TABLE EXISTS
        if (! $db->tableExists('nlp_training_data')) {
            return 0;
        }

        $rows = $db->table('nlp_training_data')
            ->select('teks, label')
            ->get()
            ->getResultArray();

        if (empty($rows)) {
            return 0;
        }

        $this->reset();
        $vocabSet = [];

        foreach ($rows as $row) {
            $label = $row['label'];
            $tokens = $this->tokenize($row['teks']);

            $this->classDocCount[$label] = ($this->classDocCount[$label] ?? 0) + 1;
            $this->classTermCount[$label] = ($this->classTermCount[$label] ?? 0) + count($tokens);
            $this->totalDocs++;

            foreach ($tokens as $term) {
                $key = $label . '|' . $term;
                $this->termFreq[$key] = ($this->termFreq[$key] ?? 0) + 1;
                $vocabSet[$term] = true;
            }
        }

        $this->vocabulary = array_keys($vocabSet);

        return $this->totalDocs;
    }

    public function classify(string $teks): array
    {
        if ($this->totalDocs === 0) {
            $this->train();
        }

        if ($this->totalDocs === 0) {
            return [
                'label' => 'sedang',
                'confidence' => 0.0,
                'scores' => []
            ];
        }

        $tokens = $this->tokenize($teks);
        $vocabSize = count($this->vocabulary);

        $logProbs = [];

        foreach (self::CLASSES as $class) {
            $docCount  = $this->classDocCount[$class] ?? 0;
            $termCount = $this->classTermCount[$class] ?? 0;

            $logPrior = log(
                ($docCount + self::ALPHA) /
                ($this->totalDocs + self::ALPHA * count(self::CLASSES))
            );

            $logLikelihood = 0;

            foreach ($tokens as $term) {
                $freq = $this->termFreq[$class . '|' . $term] ?? 0;

                $logLikelihood += log(
                    ($freq + self::ALPHA) /
                    ($termCount + self::ALPHA * max(1, $vocabSize))
                );
            }

            $logProbs[$class] = $logPrior + $logLikelihood;
        }

        $max = max($logProbs);
        $sum = 0;
        $probs = [];

        foreach ($logProbs as $c => $v) {
            $probs[$c] = exp($v - $max);
            $sum += $probs[$c];
        }

        foreach ($probs as $c => $v) {
            $probs[$c] = round($v / $sum, 6);
        }

        arsort($probs);

        return [
            'label' => array_key_first($probs),
            'confidence' => reset($probs),
            'scores' => $probs
        ];
    }

    public function evaluate(): array
    {
        $db = \Config\Database::connect();

        // 🔥 SAFE CHECK TABLE EXISTS
        if (! $db->tableExists('laporan')) {
            return [
                'accuracy' => 0,
                'confusion_matrix' => [],
                'total' => 0,
                'correct' => 0
            ];
        }

        $rows = $db->table('laporan')
            ->select('prioritas AS label, prediksi_prioritas AS prediksi')
            ->whereNotNull('prioritas')
            ->whereNotNull('prediksi_prioritas')
            ->get()
            ->getResultArray();

        $matrix = [];
        $correct = 0;

        foreach (self::CLASSES as $c) {
            $matrix[$c] = array_fill_keys(self::CLASSES, 0);
        }

        foreach ($rows as $row) {
            $a = $row['label'];
            $p = $row['prediksi'];

            if (isset($matrix[$a][$p])) {
                $matrix[$a][$p]++;
                if ($a === $p) $correct++;
            }
        }

        $total = count($rows);

        return [
            'accuracy' => $total ? round($correct / $total * 100, 2) : 0,
            'confusion_matrix' => $matrix,
            'total' => $total,
            'correct' => $correct
        ];
    }

    public function addTrainingData(string $teks, string $label): void
    {
        $db = \Config\Database::connect();

        if (! $db->tableExists('nlp_training_data')) {
            return;
        }

        $db->table('nlp_training_data')->insert([
            'teks' => $this->cleanText($teks),
            'label' => $label,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    private function reset(): void
    {
        $this->termFreq = [];
        $this->classDocCount = [];
        $this->classTermCount = [];
        $this->vocabulary = [];
        $this->totalDocs = 0;
    }

    private function tokenize(string $text): array
    {
        $text = $this->cleanText($text);
        $tokens = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_filter($tokens, function ($t) {
            return strlen($t) >= 3 && !in_array($t, self::STOPWORDS);
        }));
    }

    private function cleanText(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^a-z\s]/', ' ', $text);
        return preg_replace('/\s+/', ' ', $text);
    }
}