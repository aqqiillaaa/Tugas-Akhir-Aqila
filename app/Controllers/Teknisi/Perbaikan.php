<?php

namespace App\Controllers\Teknisi;

use App\Models\AsetModel;
use App\Models\FotoLaporanModel;
use App\Models\LaporanModel;
use App\Models\NotifikasiModel;
use App\Models\PerbaikanModel;
use App\Models\PenggunaModel;
use App\Models\PenggunaanStokModel;
use App\Models\RiwayatStatusModel;
use App\Models\StokModel;
use CodeIgniter\Controller;


class Perbaikan extends BaseTeknisiController
{
    protected PerbaikanModel $model;

    public function __construct()
    {
        $this->model = new PerbaikanModel();
    }

    /**
     * Tanpa parameter: tampilkan daftar perbaikan aktif milik teknisi.
     * Dengan parameter: tampilkan detail proses perbaikan laporan tertentu.
     */
    public function index(int $idLaporan = null)
    {
        $idTeknisi = session()->get('id');

        // Halaman daftar perbaikan aktif (dari sidebar)
        if ($idLaporan === null) {
            $laporanModel = new LaporanModel();

            $perbaikanAktif = $laporanModel->getWithRelasi(null, 'dalam_perbaikan', $idTeknisi);
            $perbaikanBaru = $laporanModel->getWithRelasi(null, 'dijadwalkan', $idTeknisi);

            return view('teknisi/perbaikan/list', array_merge($this->sharedData(), [
                'title' => 'Proses Perbaikan',
                'perbaikan_aktif' => $perbaikanAktif,
                'perbaikan_baru' => $perbaikanBaru,
            ]));
        }

        // Halaman detail proses perbaikan spesifik
        $laporanModel = new LaporanModel();
        $laporan = $laporanModel->getDetailById($idLaporan);

       
        if (!$laporan || (int)$laporan['id_teknisi'] !== (int)$idTeknisi){
            return redirect()->to('/teknisi/perbaikan')->with('error', 'Data tidak ditemukan.');
        }

       $perbaikan = $this->model->where('id_laporan', $idLaporan)->first();
        $stokModel = new PenggunaanStokModel();
        $stoks = (new StokModel())
            ->where('jumlah >', 0)
            ->orderBy('nama_barang', 'ASC')
            ->findAll();

        return view('teknisi/perbaikan/index', array_merge($this->sharedData(), [
            'title' => 'Proses Perbaikan',
            'laporan' => $laporan,
            'perbaikan' => $perbaikan,
            'stok_used' => $perbaikan ? $stokModel->getByPerbaikan($perbaikan['id']) : [],
            'stoks' => $stoks,
            'riwayat' => (new RiwayatStatusModel())->getByLaporan($idLaporan),
        ]));
    }

    public function update(int $idLaporan)
    {
        $idTeknisi = session()->get('id');
      $perbaikan = $this->model->where('id_laporan', $idLaporan)->first();

        if (!$perbaikan || (int)$perbaikan['id_teknisi'] !== (int)$idTeknisi){
            return redirect()->to('/teknisi/tugas')->with('error', 'Data tidak ditemukan.');
        }

        $updateData = [
            'progres' => $this->request->getPost('progres'),
            'catatan' => $this->request->getPost('catatan'),
        ];

        $fotoSebelum = $this->request->getFile('foto_sebelum');
        if ($fotoSebelum && $fotoSebelum->isValid() && !$fotoSebelum->hasMoved()) {
            $nama = $fotoSebelum->getRandomName();
            $fotoSebelum->move(ROOTPATH . 'public/uploads/perbaikan', $nama);
            $updateData['foto_sebelum'] = $nama;
        }

        $fotoSesudah = $this->request->getFile('foto_sesudah');
        if ($fotoSesudah && $fotoSesudah->isValid() && !$fotoSesudah->hasMoved()) {
            $nama = $fotoSesudah->getRandomName();
            $fotoSesudah->move(ROOTPATH . 'public/uploads/perbaikan', $nama);
            $updateData['foto_sesudah'] = $nama;
        }

        $this->model->update($perbaikan['id'], $updateData);

        // Kirim notifikasi real-time ke admin dan pelapor setiap kali update disimpan
        $laporanModel = new LaporanModel();
        $laporan = $laporanModel->find($idLaporan);

        if ($laporan) {
            $notifModel = new NotifikasiModel();
            $penggunaModel = new PenggunaModel();
            $progres = $updateData['progres'];
            $namaTeknisi = session()->get('nama') ?? 'Teknisi';

            // Notifikasi ke semua admin: laporan perbaikan (update progress)
            $admins = $penggunaModel->where('role', 'admin')->where('status', 'aktif')->findAll();
            foreach ($admins as $admin) {
                $notifModel->buat(
                    $admin['id'],
                    'Update Laporan Perbaikan',
                    "Teknisi {$namaTeknisi} memperbarui progress perbaikan Laporan #{$laporan['no_tiket']} menjadi {$progres}%.",
                    'update_perbaikan',
                    $idLaporan
                );
            }

            // Notifikasi ke pelapor: perbaikan sedang diupdate
            $notifModel->buat(
                $laporan['id_pelapor'],
                'Perbaikan Sedang Berlangsung',
                "Laporan #{$laporan['no_tiket']} Anda sedang diperbaiki. Progress terkini: {$progres}%.",
                'update_perbaikan',
                $idLaporan
            );

            // Catat ke riwayat status
            $riwayatModel = new RiwayatStatusModel();
            $riwayatModel->tambahRiwayat(
                $idLaporan,
                'dalam_perbaikan',
                "Progress diperbarui: {$progres}%. Catatan: " . ($updateData['catatan'] ?? '-'),
                $idTeknisi
            );
        }

        return redirect()->to("/teknisi/perbaikan/{$idLaporan}")
            ->with('success', 'Progress perbaikan diperbarui dan notifikasi telah dikirim.');
    }

    public function selesai(int $idLaporan)
    {
        $idTeknisi = session()->get('id');
      $perbaikan = $this->model->where('id_laporan', $idLaporan)->first();

        if (!$perbaikan || (int)$perbaikan['id_teknisi'] !== (int)$idTeknisi) {
            return redirect()->to('/teknisi/tugas')->with('error', 'Data tidak ditemukan.');
        }

        if (empty($perbaikan['foto_sebelum']) || empty($perbaikan['foto_sesudah'])) {
            return redirect()->back()
                ->with('error', 'Harap upload foto sebelum dan sesudah perbaikan terlebih dahulu.');
        }

        $this->model->update($perbaikan['id'], [
            'progres' => 100,
            'tgl_selesai' => date('Y-m-d H:i:s'),
        ]);

        $laporanModel = new LaporanModel();
        $laporan = $laporanModel->find($idLaporan);
        $laporanModel->update($idLaporan, ['status' => 'selesai_diperbaiki']);

        $riwayatModel = new RiwayatStatusModel();
        $riwayatModel->tambahRiwayat(
            $idLaporan,
            'selesai_diperbaiki',
            'Perbaikan selesai oleh teknisi. Menunggu konfirmasi admin.',
            $idTeknisi
        );

        $penggunaModel = new PenggunaModel();
        $notifModel = new NotifikasiModel();

        $admins = $penggunaModel
            ->where('role', 'admin')
            ->where('status', 'aktif')
            ->findAll();

        foreach ($admins as $admin) {
            $notifModel->buat(
                $admin['id'],
                'Pekerjaan Selesai',
                "Laporan #{$laporan['no_tiket']} telah diselesaikan.",
                'pekerjaan_selesai',
                $idLaporan
            );
        }

        $notifModel->buat(
            $laporan['id_pelapor'],
            'Perbaikan Selesai',
            "Laporan #{$laporan['no_tiket']} telah selesai diperbaiki. Menunggu konfirmasi admin.",
            'pekerjaan_selesai',
            $idLaporan
        );

        $stokMenipis = (new StokModel())->getStokMenipis();

        foreach ($stokMenipis as $stok) {
            foreach ($admins as $admin) {
                $notifModel->buat(
                    $admin['id'],
                    'Stok Menipis',
                    "Stok {$stok['nama_barang']} tersisa {$stok['jumlah']} {$stok['satuan']} (min: {$stok['stok_minimum']}).",
                    'stok_minimum',
                    $stok['id']
                );
            }
        }

        return redirect()->to('/teknisi/riwayat')
            ->with('success', 'Perbaikan berhasil diselesaikan.');
    }

    public function tambahStok(int $idLaporan): \CodeIgniter\HTTP\RedirectResponse
    {
  $idStok = (int) $this->request->getPost('id_stok');
$jumlah = (int) $this->request->getPost('jumlah');

$stokModel = new StokModel();
$stok = $stokModel->find($idStok);

    $idTeknisi = session()->get('id');
       $perbaikan = $this->model->where('id_laporan', $idLaporan)->first();
       

        if (!$perbaikan || (int) $perbaikan['id_teknisi'] !== $idTeknisi) {
            return redirect()->to('/teknisi/tugas')->with('error', 'Data perbaikan tidak ditemukan.');
        }

        $idStok = (int) $this->request->getPost('id_stok');
        $jumlah = (int) $this->request->getPost('jumlah');

        if (!$idStok || $jumlah <= 0) {
            return redirect()->back()->with('error', 'Pilih barang dan masukkan jumlah yang valid.');
        }

        $stokModel = new StokModel();
        $stok = $stokModel->find($idStok);

        if (!$stok) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan.');
        }

        if ($stok['jumlah'] < $jumlah) {
            return redirect()->back()->with(
                'error',
                "Stok {$stok['nama_barang']} tidak mencukupi. Tersedia: {$stok['jumlah']} {$stok['satuan']}."
            );
        }

        $penggunaanModel = new PenggunaanStokModel();
        $penggunaanModel->insert([
            'id_perbaikan' => $perbaikan['id'],
            'id_stok' => $idStok,
            'jumlah' => $jumlah,
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        $stokModel->kurangiStok($idStok, $jumlah);

        return redirect()->to("/teknisi/perbaikan/{$idLaporan}")
            ->with('success', "Penggunaan {$jumlah} {$stok['satuan']} {$stok['nama_barang']} berhasil dicatat.");
    }
}