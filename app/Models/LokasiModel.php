<?php

namespace App\Models;

use CodeIgniter\Model;

class LokasiModel extends Model
{
    protected $table      = 'lokasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['nama_lokasi','keterangan'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'nama_lokasi' => 'required|min_length[3]|max_length[100]',
    ];

    /** Cek apakah lokasi masih memiliki unit */
    public function hasUnit(int $id): bool
    {
        return (new UnitModel())->where('id_lokasi', $id)->countAllResults() > 0;
    }
}
