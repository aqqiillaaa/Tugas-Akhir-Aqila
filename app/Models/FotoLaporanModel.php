<?php

namespace App\Models;

use CodeIgniter\Model;

class FotoLaporanModel extends Model
{
    protected $table      = 'foto_laporan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['id_laporan','nama_file','created_at'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
    protected $createdField  = 'created_at';

    public function getByLaporan(int $idLaporan): array
    {
        return $this->where('id_laporan', $idLaporan)->findAll();
    }
}
