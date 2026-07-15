<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\RiwayatStatusModel;

class LaporanModel extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'no_tiket',
        'id_pelapor',
        'id_lokasi',
        'id_unit',
        'id_aset',
        'judul',
        'deskripsi',
        'prioritas',
        'prediksi_prioritas',
        'confidence_score',
        'prediksi_kategori',
        'confidence_kategori',
        'status',
        'alasan_tolak',
        'id_teknisi',
        'tanggal_jadwal'
    ];
    protected $useTimestamps = true;

    /** Generate nomor tiket otomatis: LPR-YYYYMMDD-XXXX */
    public function generateNoTiket(): string
    {
        $tanggal = date('Ymd');
        $prefix = "LPR-{$tanggal}-";
        $last = $this->like('no_tiket', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $urut = 1;
        if ($last) {
            $parts = explode('-', $last['no_tiket']);
            $urut = (int) end($parts) + 1;
        }
        return $prefix . str_pad($urut, 4, '0', STR_PAD_LEFT);
    }

    /** Laporan lengkap dengan relasi */
    public function getWithRelasi(?int $idPelapor = null, ?string $status = null, ?int $idTeknisi = null): array
    {
        $builder = $this->db->table('laporan');

        $builder->select('
        laporan.*,
        pelapor.nama AS nama_pelapor,
        teknisi.nama AS nama_teknisi,
        lokasi.nama_lokasi,
        unit.nama_unit,
        aset.nama_aset
    ');

        $builder->join('pengguna AS pelapor', 'pelapor.id = laporan.id_pelapor');
        $builder->join('pengguna AS teknisi', 'teknisi.id = laporan.id_teknisi', 'left');
        $builder->join('lokasi', 'lokasi.id = laporan.id_lokasi');
        $builder->join('unit', 'unit.id = laporan.id_unit');
        $builder->join('aset', 'aset.id = laporan.id_aset');

        if ($idPelapor) {
            $builder->where('laporan.id_pelapor', $idPelapor);
        }

        if ($status) {
            $builder->where('laporan.status', $status);
        }

        if ($idTeknisi) {
            $builder->where('laporan.id_teknisi', $idTeknisi);
        }

        $builder->orderBy('laporan.created_at', 'DESC');

        return $builder->get()->getResultArray();
    }

    /** Detail laporan tunggal dengan relasi */
    public function getDetailById(int $id): ?array
    {
        return $this->select('laporan.*, 
            pelapor.nama AS nama_pelapor, pelapor.email AS email_pelapor,
            teknisi.nama AS nama_teknisi,
            lokasi.nama_lokasi,
            unit.nama_unit,
            aset.nama_aset, aset.kode_aset, aset.kondisi AS kondisi_aset')
            ->join('pengguna AS pelapor', 'pelapor.id = laporan.id_pelapor')
            ->join('pengguna AS teknisi', 'teknisi.id = laporan.id_teknisi', 'left')
            ->join('lokasi', 'lokasi.id = laporan.id_lokasi')
            ->join('unit', 'unit.id = laporan.id_unit')
            ->join('aset', 'aset.id = laporan.id_aset')
            ->where('laporan.id', $id)
            ->first();
    }

    /** Statistik per bulan */
    public function getStatistikBulanan(int $tahun): array
    {
        return $this->select("MONTH(created_at) AS bulan, COUNT(*) AS jumlah")
            ->where("YEAR(created_at)", $tahun)
            ->groupBy("MONTH(created_at)")
            ->orderBy("bulan", "ASC")
            ->findAll();
    }

    /** Statistik per status */
    public function getStatistikStatus(): array
    {
        return $this->select("status, COUNT(*) AS jumlah")
            ->groupBy("status")
            ->findAll();
    }

    /**
     * Update tanggal_jadwal dan otomatis ubah status ke 'dijadwalkan'
     * jika status saat ini masih 'menunggu_verifikasi'.
     *
     * @param int    $id            ID laporan
     * @param string $tanggalJadwal Format Y-m-d
     * @param int    $idAdmin       ID pengguna admin yang melakukan perubahan
     * @return array ['status_baru' => string, 'berubah' => bool]
     */
    public function updateJadwalDanStatus(int $id, string $tanggalJadwal, int $idAdmin): array
    {
        $laporan = $this->find($id);
        if (!$laporan) {
            return ['status_baru' => '', 'berubah' => false, 'error' => 'Laporan tidak ditemukan'];
        }

        $updateData = ['tanggal_jadwal' => $tanggalJadwal];
        $statusBaru = $laporan['status'];
        $statusBerubah = false;

        // Otomatis ubah status jika masih menunggu_verifikasi
        if ($laporan['status'] === 'menunggu_verifikasi') {
            $statusBaru = 'dijadwalkan';
            $updateData['status'] = 'dijadwalkan';
            $statusBerubah = true;

            // Catat ke riwayat status
            $riwayatModel = new RiwayatStatusModel();
            $riwayatModel->tambahRiwayat(
                $id,
                'dijadwalkan',
                'Jadwal perbaikan ditetapkan: ' . date('d/m/Y', strtotime($tanggalJadwal)),
                $idAdmin
            );
        } elseif ($laporan['status'] === 'dijadwalkan') {
            // Perbarui jadwal tanpa ubah status
            $riwayatModel = new RiwayatStatusModel();
            $riwayatModel->tambahRiwayat(
                $id,
                'dijadwalkan',
                'Jadwal perbaikan diperbarui: ' . date('d/m/Y', strtotime($tanggalJadwal)),
                $idAdmin
            );
        }

        $this->update($id, $updateData);

        return [
            'status_baru' => $statusBaru,
            'berubah' => $statusBerubah,
        ];
    }

    /**
     * Kembalikan label teks status untuk ditampilkan di UI
     */
    public static function labelStatus(string $status): string
    {
        $labels = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'dijadwalkan' => 'Dijadwalkan',
            'ditugaskan' => 'Ditugaskan',
            'dalam_perbaikan' => 'Dalam Perbaikan',
            'selesai' => 'Selesai',
            'selesai_diperbaiki' => 'Selesai Diperbaiki',
            'laporan_selesai' => 'Laporan Selesai',
            'ditolak' => 'Ditolak',
        ];
        return $labels[$status] ?? ucwords(str_replace('_', ' ', $status));
    }

    /**
     * Kembalikan class Bootstrap badge sesuai status
     */
    public static function classStatus(string $status): string
    {
        $classes = [
            'menunggu_verifikasi' => 'warning',
            'dijadwalkan' => 'info',
            'ditugaskan' => 'primary',
            'dalam_perbaikan' => 'secondary',
            'selesai' => 'success',
            'selesai_diperbaiki' => 'success',
            'laporan_selesai' => 'success',
            'ditolak' => 'danger',
        ];
        return $classes[$status] ?? 'secondary';
    }

}
