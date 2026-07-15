<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table      = 'unit';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['id_lokasi','nama_unit','keterangan'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id_lokasi' => 'required|integer',
        'nama_unit' => 'required|min_length[3]|max_length[100]',
    ];

    /** Unit dengan nama lokasi (join) */
    public function getWithLokasi(): array
    {
        return $this->select('unit.*, lokasi.nama_lokasi')
                    ->join('lokasi', 'lokasi.id = unit.id_lokasi')
                    ->findAll();
    }

    /** Unit berdasarkan lokasi */
    public function getByLokasi(int $idLokasi): array
    {
        return $this->where('id_lokasi', $idLokasi)->findAll();
    }

    /** Cek apakah unit masih memiliki aset */
    public function hasAset(int $id): bool
    {
        return (new AsetModel())->where('id_unit', $id)->countAllResults() > 0;
    }
}
