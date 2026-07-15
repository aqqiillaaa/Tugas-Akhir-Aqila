<?php

namespace App\Controllers\Teknisi;

use App\Models\LaporanModel;
use App\Models\PerbaikanModel;
use App\Models\StokModel;
use App\Models\PenggunaanStokModel;
use CodeIgniter\Controller;

class Stok extends BaseTeknisiController
{
    public function index()
    {
        $stoks = (new StokModel())->orderBy('nama_barang','ASC')->findAll();
        return view('teknisi/stok/index', array_merge($this->sharedData(), [
            'title' => 'Penggunaan Stok',
            'stoks' => $stoks,
        ]));
    }

    public function gunakan()
    {
        $idLaporan  = $this->request->getPost('id_laporan');
        $idStok     = $this->request->getPost('id_stok');
        $jumlah     = (int)$this->request->getPost('jumlah');

        if (!$idLaporan || !$idStok || $jumlah <= 0) {
            return redirect()->back()->with('error', 'Data tidak lengkap atau jumlah tidak valid.');
        }

        $stokModel = new StokModel();
        $stok      = $stokModel->find($idStok);

        if (!$stok) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan.');
        }

        if ($stok['jumlah'] < $jumlah) {
            return redirect()->back()->with('error',
                "Stok {$stok['nama_barang']} tidak mencukupi. Tersedia: {$stok['jumlah']} {$stok['satuan']}.");
        }

        $perbaikanModel = new PerbaikanModel();
        $perbaikan      = $perbaikanModel->getByLaporan((int)$idLaporan);

        if (!$perbaikan) {
            return redirect()->back()->with('error', 'Data perbaikan tidak ditemukan.');
        }

        // Catat penggunaan
        $penggunaanModel = new PenggunaanStokModel();
        $penggunaanModel->insert([
            'id_perbaikan' => $perbaikan['id'],
            'id_stok'      => $idStok,
            'jumlah'       => $jumlah,
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        // Kurangi stok
        $stokModel->kurangiStok((int)$idStok, $jumlah);

        return redirect()->to("/teknisi/perbaikan/{$idLaporan}")
            ->with('success', "Penggunaan {$jumlah} {$stok['satuan']} {$stok['nama_barang']} berhasil dicatat.");
    }
}
