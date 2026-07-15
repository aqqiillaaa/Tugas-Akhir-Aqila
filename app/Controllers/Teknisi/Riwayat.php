<?php

namespace App\Controllers\Teknisi;

use App\Models\FotoLaporanModel;
use App\Models\LaporanModel;
use App\Models\PerbaikanModel;
use App\Models\PenggunaanStokModel;
use App\Models\RiwayatStatusModel;
use CodeIgniter\Controller;

class Riwayat extends BaseTeknisiController
{
    public function index()
    {
        $idTeknisi = session()->get('id');

        // PerbaikanModel::getWithLaporan sudah memfilter status=selesai
        // dan menyertakan tgl_selesai + total_stok_digunakan
        $riwayat = (new PerbaikanModel())->getWithLaporan($idTeknisi);

        return view('teknisi/riwayat/index', array_merge($this->sharedData(), [
            'title' => 'Riwayat Perbaikan',
            'riwayat' => $riwayat,
        ]));
    }

    public function detail(int $id)
    {
        $idTeknisi = session()->get('id');
        $laporanModel = new LaporanModel();
        $laporan = $laporanModel->getDetailById($id);

        if (!$laporan || (int) $laporan['id_teknisi'] !== $idTeknisi) {
            return redirect()->to('/teknisi/riwayat')->with('error', 'Data tidak ditemukan.');
        }

        $perbaikanModel = new PerbaikanModel();
        $perbaikan = $perbaikanModel->getByLaporan($id);
        $stokModel = new PenggunaanStokModel();

        return view('teknisi/riwayat/detail', array_merge($this->sharedData(), [
            'title' => 'Detail Riwayat',
            'laporan' => $laporan,
            'perbaikan' => $perbaikan,
            'fotos' => (new FotoLaporanModel())->getByLaporan($id),
            'riwayat' => (new RiwayatStatusModel())->getByLaporan($id),
            'stok_used' => $perbaikan ? $stokModel->getByPerbaikan($perbaikan['id']) : [],
        ]));
    }
}
