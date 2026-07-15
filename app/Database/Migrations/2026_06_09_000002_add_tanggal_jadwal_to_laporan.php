<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tambah kolom tanggal_jadwal pada tabel laporan.
 * Digunakan untuk menyimpan tanggal penjadwalan perbaikan
 * sesuai alur status baru: dijadwalkan → dalam_perbaikan → selesai_diperbaiki → laporan_selesai
 */
class AddTanggalJadwalToLaporan extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('laporan', [
            'tanggal_jadwal' => [
                'type'    => 'DATE',
                'null'    => true,
                'default' => null,
                'after'   => 'id_teknisi',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('laporan', 'tanggal_jadwal');
    }
}
