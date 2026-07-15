<?php

namespace App\Controllers\Teknisi;

use App\Models\LaporanModel;
use CodeIgniter\Controller;

class Dashboard extends BaseTeknisiController
{
    public function index()
    {
        $idTeknisi    = session()->get('id');
        $laporanModel = new LaporanModel();

        $data = array_merge($this->sharedData(), [
            'title'           => 'Dashboard Teknisi',
            'tugas_aktif'     => $laporanModel->where('id_teknisi', $idTeknisi)
                                    ->whereIn('status', ['dijadwalkan','ditugaskan','dalam_perbaikan'])
                                    ->countAllResults(),
            'tugas_selesai'   => $laporanModel->where('id_teknisi', $idTeknisi)
                                    ->whereIn('status', ['selesai','selesai_diperbaiki','laporan_selesai'])
                                    ->countAllResults(),
            'total_pekerjaan' => $laporanModel->where('id_teknisi', $idTeknisi)->countAllResults(),
            'tugas_terbaru'   => $laporanModel->getWithRelasi(null, null, $idTeknisi),
            'dalam_perbaikan' => $laporanModel->where('id_teknisi', $idTeknisi)
                                    ->where('status', 'dalam_perbaikan')
                                    ->countAllResults(),
        ]);

        return view('teknisi/dashboard', $data);
    }
}