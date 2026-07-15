<?php

namespace App\Controllers\Admin;

use App\Models\AsetModel;
use App\Models\LaporanModel;
use App\Models\LokasiModel;
use App\Models\NotifikasiModel;
use App\Models\PenggunaModel;
use App\Models\StokModel;
use App\Models\PerbaikanModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $laporanModel  = new LaporanModel();
        $asetModel     = new AsetModel();
        $stokModel     = new StokModel();
        $penggunaModel = new PenggunaModel();
        $lokasiModel   = new LokasiModel();
        $unitModel     = new UnitModel();
        $notifModel    = new NotifikasiModel();
        $perbaikanModel = new PerbaikanModel();

        $data = [
            'title'           => 'Dashboard Admin',
            'total_lokasi'    => $lokasiModel->countAll(),
            'total_unit'      => $unitModel->countAll(),
            'total_aset'      => $asetModel->countAll(),
            'total_stok'      => $stokModel->countAll(),
            'total_laporan'   => $laporanModel->countAll(),
            'total_teknisi'   => $penggunaModel->where('role','teknisi')->countAllResults(),
            'laporan_aktif'   => $laporanModel->whereNotIn('status',['selesai','laporan_selesai','ditolak'])->countAllResults(),
            'laporan_selesai' => $laporanModel->whereIn('status',['selesai','laporan_selesai'])->countAllResults(),
            'stok_menipis'    => $stokModel->getStokMenipis(),
            'laporan_terbaru' => $laporanModel->getWithRelasi(null, null, null),
            'notif_count'     => $notifModel->countUnread(session()->get('id')),
            'top_aset'    => $asetModel->getTopRusak(5),
            'top_teknisi' => $perbaikanModel->getTopTeknisi(5),
        ];

        // Statistik bulanan untuk grafik
        $bulanan = $laporanModel->getStatistikBulanan(date('Y'));
        $data['chart_bulanan'] = json_encode($this->fillBulan($bulanan));

        $statusData = $laporanModel->getStatistikStatus();
        $data['chart_status'] = json_encode($statusData);

        return view('admin/dashboard', $data);
    }

    private function fillBulan(array $raw): array
    {
        $bulanNama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $result = [];
        $rawMap = array_column($raw, 'jumlah', 'bulan');
        for ($i = 1; $i <= 12; $i++) {
            $result[] = ['bulan' => $bulanNama[$i-1], 'jumlah' => $rawMap[$i] ?? 0];
        }
        return $result;
    }
}
