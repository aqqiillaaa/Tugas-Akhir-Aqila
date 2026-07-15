<?php

namespace App\Controllers\Admin;

use App\Models\LaporanModel;
use App\Models\PerbaikanModel;
use App\Models\PenggunaanStokModel;
use App\Models\RiwayatStatusModel;
use App\Models\FotoLaporanModel;
use CodeIgniter\Controller;

class Monitoring extends Controller
{
    public function index()
    {
        $laporanModel = new LaporanModel();
        $dijadwalkan    = $laporanModel->getWithRelasi(null, 'dijadwalkan');
        $ditugaskan     = $laporanModel->getWithRelasi(null, 'ditugaskan');
        $dalamPerbaikan = $laporanModel->getWithRelasi(null, 'dalam_perbaikan');
        $selesaiDiperbaiki = $laporanModel->getWithRelasi(null, 'selesai_diperbaiki');

        return view('admin/monitoring/index', [
            'title'   => 'Monitoring Perbaikan',
            'laporan' => array_merge($dijadwalkan, $ditugaskan, $dalamPerbaikan, $selesaiDiperbaiki),
        ]);
    }

    public function detail(int $id)
    {
        $laporanModel   = new LaporanModel();
        $perbaikanModel = new PerbaikanModel();
        $riwayatModel   = new RiwayatStatusModel();
        $fotoModel      = new FotoLaporanModel();
        $stokModel      = new PenggunaanStokModel();

        $laporan   = $laporanModel->getDetailById($id);
        if (!$laporan) return redirect()->to('/admin/monitoring')->with('error','Data tidak ditemukan.');

        $perbaikan = $perbaikanModel->getByLaporan($id);

        return view('admin/monitoring/detail', [
            'title'     => 'Detail Monitoring',
            'laporan'   => $laporan,
            'perbaikan' => $perbaikan,
            'fotos'     => $fotoModel->getByLaporan($id),
            'riwayat'   => $riwayatModel->getByLaporan($id),
            'stok_used' => $perbaikan ? $stokModel->getByPerbaikan($perbaikan['id']) : [],
        ]);
    }
}
