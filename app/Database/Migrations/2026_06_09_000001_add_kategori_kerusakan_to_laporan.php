<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Add TF-IDF NB damage-category prediction columns to laporan table.
 *
 * New columns:
 *   prediksi_kategori   VARCHAR(10)   – predicted class label (C1 / C2 / C3)
 *   confidence_kategori DECIMAL(5,4)  – prediction confidence (0.0000 – 1.0000)
 */
class AddKategoriKerusakanToLaporan extends Migration
{
    public function up(): void
    {
        $fields = [
            'prediksi_kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
                'default'    => null,
                'after'      => 'confidence_score',
            ],
            'confidence_kategori' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,4',
                'null'       => true,
                'default'    => null,
                'after'      => 'prediksi_kategori',
            ],
        ];

        $this->forge->addColumn('laporan', $fields);
    }

    public function down(): void
    {
        $this->forge->dropColumn('laporan', ['prediksi_kategori', 'confidence_kategori']);
    }
}
