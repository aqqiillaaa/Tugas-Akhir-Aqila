<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatStatusModel extends Model
{
    protected $table      = 'riwayat_status';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['id_laporan','status','keterangan','id_pengguna','created_at'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
    protected $createdField  = 'created_at';

    /** Tambah riwayat status */
    public function tambahRiwayat(int $idLaporan, string $status, ?string $keterangan = null, ?int $idPengguna = null): void
    {
        $this->insert([
            'id_laporan'  => $idLaporan,
            'status'      => $status,
            'keterangan'  => $keterangan,
            'id_pengguna' => $idPengguna,
        ]);
    }

    /** Riwayat laporan dengan nama pengguna */
    public function getByLaporan(int $idLaporan): array
    {
        return $this->select('riwayat_status.*, pengguna.nama AS nama_pengguna')
                    ->join('pengguna', 'pengguna.id = riwayat_status.id_pengguna', 'left')
                    ->where('riwayat_status.id_laporan', $idLaporan)
                    ->orderBy('riwayat_status.created_at', 'ASC')
                    ->findAll();
    }
}
