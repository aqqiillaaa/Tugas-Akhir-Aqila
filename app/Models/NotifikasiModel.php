<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table      = 'notifikasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['id_pengguna','judul','pesan','tipe','id_referensi','is_read','created_at'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
    protected $createdField  = 'created_at';

    /** Buat notifikasi */
    public function buat(int $idPengguna, string $judul, string $pesan, string $tipe, ?int $idReferensi = null): void
    {
        $this->insert([
            'id_pengguna'  => $idPengguna,
            'judul'        => $judul,
            'pesan'        => $pesan,
            'tipe'         => $tipe,
            'id_referensi' => $idReferensi,
            'is_read'      => 0,
        ]);
    }

    /** Notifikasi pengguna */
    public function getByPengguna(int $idPengguna): array
    {
        return $this->where('id_pengguna', $idPengguna)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /** Jumlah belum dibaca */
    public function countUnread(int $idPengguna): int
    {
        return $this->where('id_pengguna', $idPengguna)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    /** Tandai dibaca */
    public function tandaiBaca(int $id): void
    {
        $this->update($id, ['is_read' => 1]);
    }

    /** Tandai semua dibaca */
    public function tandaiBacaSemua(int $idPengguna): void
    {
        $this->where('id_pengguna', $idPengguna)->set(['is_read' => 1])->update();
    }
}
