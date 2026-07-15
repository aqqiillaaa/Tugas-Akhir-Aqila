<?php

namespace App\Libraries;

class FlaskClassifier
{
    public function predict(string $text): array
    {
        try {
            $client = \Config\Services::curlrequest();

            $response = $client->post(
                'http://127.0.0.1:5000/predict',
                [
                    'json' => ['text' => $text]
                ]
            );

            $result = json_decode($response->getBody(), true);

            return [
                'label'      => $result['kategori'] ?? 'C2',
                'label_name' => match ($result['kategori'] ?? 'C2') {
                    'C1' => 'Ringan',
                    'C2' => 'Sedang',
                    'C3' => 'Berat',
                    default => 'Sedang'
                },

                // 🔥 FIX INI
                'confidence' => $result['confidence'] ?? 0,

                'scores'     => $result['scores'] ?? []
            ];

        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return [
                'label'      => 'C2',
                'label_name' => 'Sedang',
                'confidence' => 0,
                'scores'     => []
            ];
        }
    }
}