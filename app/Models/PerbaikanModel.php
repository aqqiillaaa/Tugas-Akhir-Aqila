<?php

namespace App\Models;

use CodeIgniter\Model;

class PerbaikanModel extends Model
{
    protected $table      = 'perbaikan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_laporan','id_teknisi','progres','catatan',
        'foto_sebelum','foto_sesudah','tgl_mulai','tgl_selesai'
    ];
    protected $useTimestamps = true;

    /** Perbaikan dengan relasi laporan (untuk riwayat teknisi) */
    public function getWithLaporan(int $idTeknisi): array
    {
        return $this->select('perbaikan.*, laporan.no_tiket, laporan.judul, laporan.prioritas, laporan.status,
            aset.nama_aset, lokasi.nama_lokasi, unit.nama_unit, pelapor.nama AS nama_pelapor,
            (SELECT COUNT(*) FROM penggunaan_stok WHERE id_perbaikan = perbaikan.id) AS total_stok_digunakan')
            ->join('laporan',  'laporan.id = perbaikan.id_laporan')
            ->join('aset',     'aset.id = laporan.id_aset')
            ->join('lokasi',   'lokasi.id = laporan.id_lokasi')
            ->join('unit',     'unit.id = laporan.id_unit')
            ->join('pengguna AS pelapor', 'pelapor.id = laporan.id_pelapor')
            ->where('perbaikan.id_teknisi', $idTeknisi)
            ->whereIn('laporan.status', ['selesai','selesai_diperbaiki','laporan_selesai'])
            ->orderBy('perbaikan.tgl_selesai', 'DESC')
            ->findAll();
    }

    /** Detail perbaikan by id laporan */
    public function getByLaporan(int $idLaporan): ?array
    {
        return $this->where('id_laporan', $idLaporan)->first();
    }

    /** Kinerja teknisi: total pekerjaan selesai, semua teknisi */
    public function getKinerjaTeknisi(): array
    {
        return $this->select('pengguna.nama, COUNT(perbaikan.id) AS jumlah')
                    ->join('pengguna', 'pengguna.id = perbaikan.id_teknisi')
                    ->join('laporan',  'laporan.id = perbaikan.id_laporan')
                    ->whereIn('laporan.status', ['selesai','selesai_diperbaiki','laporan_selesai'])
                    ->groupBy('perbaikan.id_teknisi')
                    ->orderBy('jumlah', 'DESC')
                    ->findAll();
    }

    /** Top N teknisi teraktif (Sprint 5: top 5) */
    public function getTopTeknisi(int $limit = 5): array
    {
        return $this->select('pengguna.nama, COUNT(perbaikan.id) AS jumlah')
                    ->join('pengguna', 'pengguna.id = perbaikan.id_teknisi')
                    ->join('laporan',  'laporan.id = perbaikan.id_laporan')
                    ->whereIn('laporan.status', ['selesai','selesai_diperbaiki','laporan_selesai'])
                    ->groupBy('perbaikan.id_teknisi')
                    ->orderBy('jumlah', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
