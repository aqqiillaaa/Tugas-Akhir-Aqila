<?php

namespace App\Controllers;

use App\Models\LokasiModel;
use App\Models\LaporanModel;
use App\Models\StokModel;
use App\Models\PenggunaModel;
use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        $lokasiModel  = new LokasiModel();
        $laporanModel = new LaporanModel();
        $stokModel    = new StokModel();
        $penggunaModel = new PenggunaModel();

        $data = [
            'title'          => 'Beranda',
            'total_lokasi'   => $lokasiModel->countAll(),
            'total_laporan'  => $laporanModel->countAll(),
            'total_selesai'  => $laporanModel->where('status','selesai')->countAllResults(),
            'total_teknisi'  => $penggunaModel->where('role','teknisi')->countAllResults(),
        ];

        return view('landing/index', $data);
    }
}
