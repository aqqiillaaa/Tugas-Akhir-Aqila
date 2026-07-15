<?php

namespace App\Models;

use CodeIgniter\Model;

class AsetModel extends Model
{
    protected $table      = 'aset';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['id_lokasi','id_unit','nama_aset','kode_aset','kondisi','keterangan','foto'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'nama_aset' => 'required|min_length[2]|max_length[100]',
    ];

    /** Aset dengan lokasi & unit */
    public function getWithRelations(): array
    {
        return $this->select('aset.*, lokasi.nama_lokasi, unit.nama_unit')
                    ->join('lokasi', 'lokasi.id = aset.id_lokasi', 'left')
                    ->join('unit',   'unit.id = aset.id_unit', 'left')
                    ->findAll();
    }

    /** Aset berdasarkan unit */
    public function getByUnit(int $idUnit): array
    {
        return $this->where('id_unit', $idUnit)->findAll();
    }

    /** Cek laporan aktif */
    public function hasActiveLaporan(int $id): bool
    {
        return (new LaporanModel())
            ->where('id_aset', $id)
            ->whereNotIn('status', ['selesai','laporan_selesai','ditolak'])
            ->countAllResults() > 0;
    }

    /** Top N aset paling sering rusak */
    public function getTopRusak(int $limit = 5): array
    {
        return $this->select('aset.nama_aset, unit.nama_unit, COUNT(laporan.id) AS total')
                    ->join('unit',    'unit.id = aset.id_unit')
                    ->join('laporan', 'laporan.id_aset = aset.id', 'left')
                    ->groupBy('aset.id')
                    ->orderBy('total', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
