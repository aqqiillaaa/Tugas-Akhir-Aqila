<?php

namespace App\Models;

use CodeIgniter\Model;

class StokModel extends Model
{
    protected $table      = 'stok';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['nama_barang','satuan','jumlah','stok_minimum','keterangan'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'nama_barang'  => 'required|min_length[2]|max_length[100]',
        'jumlah'       => 'required|integer|greater_than_equal_to[0]',
        'stok_minimum' => 'required|integer|greater_than_equal_to[0]',
    ];

    /** Stok yang di bawah minimum */
    public function getStokMenipis(): array
    {
        return $this->where('jumlah <=', $this->db->escapeIdentifiers('stok_minimum'), false)
                    ->findAll();
    }

    /** Kurangi stok */
    public function kurangiStok(int $id, int $jumlah): bool
    {
        $stok = $this->find($id);
        if (!$stok || $stok['jumlah'] < $jumlah) {
            return false;
        }
        return $this->update($id, ['jumlah' => $stok['jumlah'] - $jumlah]);
    }
}
