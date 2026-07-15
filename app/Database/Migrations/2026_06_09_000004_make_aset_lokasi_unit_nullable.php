<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeAsetLokasiUnitNullable extends Migration
{
    public function up(): void
    {
        $this->db->query("ALTER TABLE aset MODIFY COLUMN id_lokasi INT UNSIGNED NULL");
        $this->db->query("ALTER TABLE aset MODIFY COLUMN id_unit INT UNSIGNED NULL");
    }

    public function down(): void
    {
        $this->db->query("ALTER TABLE aset MODIFY COLUMN id_lokasi INT UNSIGNED NOT NULL");
        $this->db->query("ALTER TABLE aset MODIFY COLUMN id_unit INT UNSIGNED NOT NULL");
    }
}
