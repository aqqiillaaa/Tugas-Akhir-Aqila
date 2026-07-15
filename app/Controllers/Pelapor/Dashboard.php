<?php

namespace App\Controllers\Pelapor;

use App\Models\LaporanModel;
use App\Models\NotifikasiModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $idPelapor    = session()->get('id');
        $laporanModel = new LaporanModel();
        $notifModel   = new NotifikasiModel();

        $data = [
            'title'              => 'Dashboard Pelapor',
            'total_laporan'      => $laporanModel->where('id_pelapor', $idPelapor)->countAllResults(),
            'laporan_diproses'   => $laporanModel->where('id_pelapor', $idPelapor)
                                        ->whereIn('status', ['dijadwalkan','diverifikasi','ditugaskan'])
                                        ->countAllResults(),
            'laporan_perbaikan'  => $laporanModel->where('id_pelapor', $idPelapor)
                                        ->where('status', 'dalam_perbaikan')
                                        ->countAllResults(),
            'laporan_selesai'    => $laporanModel->where('id_pelapor', $idPelapor)
                                        ->whereIn('status', ['selesai','laporan_selesai'])
                                        ->countAllResults(),
            'laporan_terbaru'    => $laporanModel->getWithRelasi($idPelapor),
            'notif_count'        => $notifModel->countUnread($idPelapor),
        ];

        return view('pelapor/dashboard', $data);
    }
}
