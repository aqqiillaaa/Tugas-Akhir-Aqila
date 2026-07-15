<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table      = 'pengguna';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['nama','email','password','role','no_hp','foto','status'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nama'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[100]',
        'role'  => 'required|in_list[admin,pelapor,teknisi]',
    ];

    /** Ambil semua teknisi aktif */
    public function getTeknisiAktif(): array
    {
        return $this->where('role', 'teknisi')
                    ->where('status', 'aktif')
                    ->findAll();
    }

    /** Login: cari pengguna aktif berdasarkan email */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)
                    ->where('status', 'aktif')
                    ->first();
    }
}
