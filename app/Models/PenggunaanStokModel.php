<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaanStokModel extends Model
{
    protected $table      = 'penggunaan_stok';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['id_perbaikan','id_stok','jumlah','keterangan','created_at'];
    protected $useTimestamps = false;
    protected $updatedField  = null;
    protected $createdField  = 'created_at';

    /** Penggunaan stok berdasarkan perbaikan */
    public function getByPerbaikan(int $idPerbaikan): array
    {
        return $this->select('penggunaan_stok.*, stok.nama_barang, stok.satuan')
                    ->join('stok', 'stok.id = penggunaan_stok.id_stok')
                    ->where('id_perbaikan', $idPerbaikan)
                    ->findAll();
    }

    /** Total penggunaan stok per bulan */
    public function getUsagePerMonth(int $tahun): array
    {
        return $this->select("MONTH(penggunaan_stok.created_at) AS bulan, SUM(jumlah) AS total")
                    ->where("YEAR(penggunaan_stok.created_at)", $tahun)
                    ->groupBy("MONTH(penggunaan_stok.created_at)")
                    ->orderBy("bulan", "ASC")
                    ->findAll();
    }
}
