<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Sinkronisasi skema database lengkap.
 * Membuat semua tabel yang dibutuhkan aplikasi jika belum ada,
 * dan menambahkan kolom-kolom yang mungkin belum ada di tabel laporan.
 */
class SyncFullSchema extends Migration
{
    public function up(): void
    {
        /* ── 1. lokasi ─────────────────────────────────────────── */
        if (!$this->db->tableExists('lokasi')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT',        'unsigned' => true, 'auto_increment' => true],
                'nama_lokasi' => ['type' => 'VARCHAR',    'constraint' => 100],
                'keterangan'  => ['type' => 'TEXT',       'null' => true],
                'created_at'  => ['type' => 'DATETIME',   'null' => true],
                'updated_at'  => ['type' => 'DATETIME',   'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('lokasi');
        }

        /* ── 2. unit ────────────────────────────────────────────── */
        if (!$this->db->tableExists('unit')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'id_lokasi'  => ['type' => 'INT',       'unsigned' => true],
                'nama_unit'  => ['type' => 'VARCHAR',   'constraint' => 100],
                'keterangan' => ['type' => 'TEXT',      'null' => true],
                'created_at' => ['type' => 'DATETIME',  'null' => true],
                'updated_at' => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('unit');
        }

        /* ── 3. pengguna ────────────────────────────────────────── */
        if (!$this->db->tableExists('pengguna')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'nama'       => ['type' => 'VARCHAR',   'constraint' => 100],
                'email'      => ['type' => 'VARCHAR',   'constraint' => 100],
                'password'   => ['type' => 'VARCHAR',   'constraint' => 255],
                'role'       => ['type' => 'ENUM',      'constraint' => ['admin','pelapor','teknisi'], 'default' => 'pelapor'],
                'no_hp'      => ['type' => 'VARCHAR',   'constraint' => 20,  'null' => true],
                'foto'       => ['type' => 'VARCHAR',   'constraint' => 255, 'null' => true],
                'status'     => ['type' => 'ENUM',      'constraint' => ['aktif','nonaktif'], 'default' => 'aktif'],
                'created_at' => ['type' => 'DATETIME',  'null' => true],
                'updated_at' => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('email');
            $this->forge->createTable('pengguna');
        }

        /* ── 4. aset ────────────────────────────────────────────── */
        if (!$this->db->tableExists('aset')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'id_lokasi'  => ['type' => 'INT',       'unsigned' => true],
                'id_unit'    => ['type' => 'INT',       'unsigned' => true],
                'nama_aset'  => ['type' => 'VARCHAR',   'constraint' => 100],
                'kode_aset'  => ['type' => 'VARCHAR',   'constraint' => 50,  'null' => true],
                'kondisi'    => ['type' => 'ENUM',      'constraint' => ['baik','rusak_ringan','rusak_sedang','rusak_berat','dalam_perbaikan'], 'default' => 'baik'],
                'keterangan' => ['type' => 'TEXT',      'null' => true],
                'foto'       => ['type' => 'VARCHAR',   'constraint' => 255, 'null' => true],
                'created_at' => ['type' => 'DATETIME',  'null' => true],
                'updated_at' => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('aset');
        }

        /* ── 5. laporan ─────────────────────────────────────────── */
        if (!$this->db->tableExists('laporan')) {
            $this->forge->addField([
                'id'                   => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'no_tiket'             => ['type' => 'VARCHAR',   'constraint' => 30],
                'id_pelapor'           => ['type' => 'INT',       'unsigned' => true],
                'id_lokasi'            => ['type' => 'INT',       'unsigned' => true],
                'id_unit'              => ['type' => 'INT',       'unsigned' => true],
                'id_aset'              => ['type' => 'INT',       'unsigned' => true],
                'judul'                => ['type' => 'VARCHAR',   'constraint' => 200],
                'deskripsi'            => ['type' => 'TEXT'],
                'prioritas'            => ['type' => 'ENUM',      'constraint' => ['rendah','sedang','tinggi','urgent'], 'null' => true],
                'prediksi_prioritas'   => ['type' => 'VARCHAR',   'constraint' => 20,   'null' => true],
                'confidence_score'     => ['type' => 'DECIMAL',   'constraint' => '5,4','null' => true],
                'prediksi_kategori'    => ['type' => 'VARCHAR',   'constraint' => 10,   'null' => true],
                'confidence_kategori'  => ['type' => 'DECIMAL',   'constraint' => '5,4','null' => true],
                'status'               => ['type' => 'ENUM',      'constraint' => ['menunggu_verifikasi','dijadwalkan','dalam_perbaikan','selesai_diperbaiki','laporan_selesai','ditolak','ditugaskan','selesai'], 'default' => 'menunggu_verifikasi'],
                'alasan_tolak'         => ['type' => 'TEXT',      'null' => true],
                'id_teknisi'           => ['type' => 'INT',       'unsigned' => true, 'null' => true],
                'tanggal_jadwal'       => ['type' => 'DATE',      'null' => true],
                'created_at'           => ['type' => 'DATETIME',  'null' => true],
                'updated_at'           => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('laporan');
        } else {
            // Tabel laporan sudah ada — tambahkan kolom yang belum ada
            $existingFields = $this->db->getFieldNames('laporan');

            $columnsToAdd = [];

            if (!in_array('prioritas', $existingFields)) {
                $columnsToAdd['prioritas'] = ['type' => 'ENUM', 'constraint' => ['rendah','sedang','tinggi','urgent'], 'null' => true, 'after' => 'deskripsi'];
            }
            if (!in_array('prediksi_prioritas', $existingFields)) {
                $columnsToAdd['prediksi_prioritas'] = ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'prioritas'];
            }
            if (!in_array('confidence_score', $existingFields)) {
                $columnsToAdd['confidence_score'] = ['type' => 'DECIMAL', 'constraint' => '5,4', 'null' => true, 'after' => 'prediksi_prioritas'];
            }
            if (!in_array('prediksi_kategori', $existingFields)) {
                $columnsToAdd['prediksi_kategori'] = ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'confidence_score'];
            }
            if (!in_array('confidence_kategori', $existingFields)) {
                $columnsToAdd['confidence_kategori'] = ['type' => 'DECIMAL', 'constraint' => '5,4', 'null' => true, 'after' => 'prediksi_kategori'];
            }
            if (!in_array('alasan_tolak', $existingFields)) {
                $columnsToAdd['alasan_tolak'] = ['type' => 'TEXT', 'null' => true];
            }
            if (!in_array('id_teknisi', $existingFields)) {
                $columnsToAdd['id_teknisi'] = ['type' => 'INT', 'unsigned' => true, 'null' => true];
            }
            if (!in_array('tanggal_jadwal', $existingFields)) {
                $columnsToAdd['tanggal_jadwal'] = ['type' => 'DATE', 'null' => true];
            }

            if (!empty($columnsToAdd)) {
                $this->forge->addColumn('laporan', $columnsToAdd);
            }

            // Pastikan status ENUM mencakup semua nilai baru
            $this->db->query("
                ALTER TABLE laporan MODIFY COLUMN status
                ENUM('menunggu_verifikasi','dijadwalkan','dalam_perbaikan','selesai_diperbaiki','laporan_selesai','ditolak','ditugaskan','selesai')
                NOT NULL DEFAULT 'menunggu_verifikasi'
            ");
        }

        /* ── 6. foto_laporan ────────────────────────────────────── */
        if (!$this->db->tableExists('foto_laporan')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'id_laporan' => ['type' => 'INT',       'unsigned' => true],
                'nama_file'  => ['type' => 'VARCHAR',   'constraint' => 255],
                'created_at' => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('foto_laporan');
        }

        /* ── 7. stok ────────────────────────────────────────────── */
        if (!$this->db->tableExists('stok')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'nama_barang'   => ['type' => 'VARCHAR',   'constraint' => 100],
                'satuan'        => ['type' => 'VARCHAR',   'constraint' => 30],
                'jumlah'        => ['type' => 'INT',       'default' => 0],
                'stok_minimum'  => ['type' => 'INT',       'default' => 0],
                'keterangan'    => ['type' => 'TEXT',      'null' => true],
                'created_at'    => ['type' => 'DATETIME',  'null' => true],
                'updated_at'    => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('stok');
        }

        /* ── 8. perbaikan ───────────────────────────────────────── */
        if (!$this->db->tableExists('perbaikan')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'id_laporan'   => ['type' => 'INT',       'unsigned' => true],
                'id_teknisi'   => ['type' => 'INT',       'unsigned' => true],
                'progres'      => ['type' => 'TINYINT',   'default' => 0],
                'catatan'      => ['type' => 'TEXT',      'null' => true],
                'foto_sebelum' => ['type' => 'VARCHAR',   'constraint' => 255, 'null' => true],
                'foto_sesudah' => ['type' => 'VARCHAR',   'constraint' => 255, 'null' => true],
                'tgl_mulai'    => ['type' => 'DATETIME',  'null' => true],
                'tgl_selesai'  => ['type' => 'DATETIME',  'null' => true],
                'created_at'   => ['type' => 'DATETIME',  'null' => true],
                'updated_at'   => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('perbaikan');
        }

        /* ── 9. penggunaan_stok ─────────────────────────────────── */
        if (!$this->db->tableExists('penggunaan_stok')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'id_perbaikan' => ['type' => 'INT',       'unsigned' => true],
                'id_stok'      => ['type' => 'INT',       'unsigned' => true],
                'jumlah'       => ['type' => 'INT',       'default' => 0],
                'keterangan'   => ['type' => 'TEXT',      'null' => true],
                'created_at'   => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('penggunaan_stok');
        }

        /* ── 10. riwayat_status ──────────────────────────────────── */
        if (!$this->db->tableExists('riwayat_status')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'id_laporan'  => ['type' => 'INT',       'unsigned' => true],
                'status'      => ['type' => 'VARCHAR',   'constraint' => 50],
                'keterangan'  => ['type' => 'TEXT',      'null' => true],
                'id_pengguna' => ['type' => 'INT',       'unsigned' => true, 'null' => true],
                'created_at'  => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('riwayat_status');
        }

        /* ── 11. notifikasi ──────────────────────────────────────── */
        if (!$this->db->tableExists('notifikasi')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT',       'unsigned' => true, 'auto_increment' => true],
                'id_pengguna'  => ['type' => 'INT',       'unsigned' => true],
                'judul'        => ['type' => 'VARCHAR',   'constraint' => 100],
                'pesan'        => ['type' => 'TEXT'],
                'tipe'         => ['type' => 'VARCHAR',   'constraint' => 50],
                'id_referensi' => ['type' => 'INT',       'unsigned' => true, 'null' => true],
                'is_read'      => ['type' => 'TINYINT',   'default' => 0],
                'created_at'   => ['type' => 'DATETIME',  'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('notifikasi');
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel saat rollback untuk keamanan data
    }
}
