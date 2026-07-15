<?php

namespace App\Controllers\Teknisi;

use App\Models\FotoLaporanModel;
use App\Models\LaporanModel;
use App\Models\PerbaikanModel;
use App\Models\RiwayatStatusModel;
use CodeIgniter\Controller;
use Config\Database;

class Tugas extends BaseTeknisiController
{
    protected LaporanModel $model;

    public function __construct()
    {
        $this->model = new LaporanModel();
    }

    public function index()
    {
        $idTeknisi = session()->get('id');
        $tab = $this->request->getGet('tab') ?? 'baru';

        $statusMap = [
            'baru' => 'dijadwalkan',
            'dikerjakan' => 'dalam_perbaikan',
            'proses' => 'dalam_perbaikan',
        ];

        $riwayat = [];
        $tugas = [];

        if ($tab === 'riwayat') {
            // Tab riwayat: gabungan tugas selesai + detail perbaikan
            $riwayat = (new PerbaikanModel())->getWithLaporan($idTeknisi);
        } elseif ($tab === 'selesai') {
            $tugas = $this->model
                ->select('laporan.*, pelapor.nama AS nama_pelapor, teknisi.nama AS nama_teknisi, lokasi.nama_lokasi, unit.nama_unit, aset.nama_aset')
                ->join('pengguna AS pelapor', 'pelapor.id = laporan.id_pelapor')
                ->join('pengguna AS teknisi', 'teknisi.id = laporan.id_teknisi', 'left')
                ->join('lokasi', 'lokasi.id = laporan.id_lokasi')
                ->join('unit', 'unit.id = laporan.id_unit')
                ->join('aset', 'aset.id = laporan.id_aset')
                ->where('laporan.id_teknisi', $idTeknisi)
                ->whereIn('laporan.status', ['selesai_diperbaiki', 'laporan_selesai', 'selesai'])
                ->orderBy('laporan.created_at', 'DESC')
                ->findAll();
        } else {
            $status = $statusMap[$tab] ?? 'dijadwalkan';
            $tugas = $this->model->getWithRelasi(null, $status, $idTeknisi);
        }

        return view('teknisi/tugas/index', array_merge($this->sharedData(), [
            'title' => 'Tugas & Riwayat Perbaikan',
            'tugas' => $tugas,
            'riwayat' => $riwayat,
            'tab' => $tab,
        ]));
    }

    public function detail(int $id)
    {
        $idTeknisi = session()->get('id');
        $laporan = $this->model->getDetailById($id);

        $fotoModel = new FotoLaporanModel();
        $perbaikanModel = new PerbaikanModel();
        $riwayatModel = new RiwayatStatusModel();

        return view('teknisi/tugas/detail', array_merge($this->sharedData(), [
            'title' => 'Detail Tugas',
            'laporan' => $laporan,
            'fotos' => $fotoModel->getByLaporan($id),
            'perbaikan' => $perbaikanModel->getByLaporan($id),
            'riwayat' => $riwayatModel->getByLaporan($id),
        ]));
    }

    public function mulai(int $id)
    {
        $idTeknisi = session()->get('id');
        $laporan = $this->model->find($id);

        // Validasi tugas milik teknisi
        if (!$laporan || (int) $laporan['id_teknisi'] !== (int) $idTeknisi) {
            return redirect()->to('/teknisi/tugas')
                ->with('error', 'Tugas tidak ditemukan.');
        }

        $perbaikanModel = new PerbaikanModel();

        // Cek apakah sudah ada record perbaikan
        $existing = $perbaikanModel->getByLaporan($id);

        if (!$existing) {
            $perbaikanModel->save([
                'id_laporan' => $id,
                'id_teknisi' => $idTeknisi,
                'progres' => 0,
                'tgl_mulai' => date('Y-m-d H:i:s'),
            ]);
        }

        // Koneksi DB
        $db = \Config\Database::connect();

        // Update status
        $update = $this->model->update($id, [
            'status' => 'dalam_perbaikan'
        ]);

        // Riwayat status
        $riwayatModel = new RiwayatStatusModel();

        $riwayatModel->tambahRiwayat(
            $id,
            'dalam_perbaikan',
            'Teknisi mulai mengerjakan perbaikan.',
            $idTeknisi
        );

        return redirect()->to("/teknisi/perbaikan/{$id}")
            ->with('success', 'Perbaikan dimulai.');
    }

    public function riwayatDetail(int $id)
{
    $idTeknisi = session()->get('id');
    $laporan = $this->model->getDetailById($id);

    if (!$laporan || (int)$laporan['id_teknisi'] !== (int)$idTeknisi) {
        return redirect()
            ->to('/teknisi/tugas?tab=riwayat')
            ->with('error', 'Data tidak ditemukan.');
    }

    $perbaikanModel = new PerbaikanModel();
    $perbaikan = $perbaikanModel->getByLaporan($id) ?? [];

    return view('teknisi/tugas/riwayat_detail', array_merge($this->sharedData(), [
        'title' => 'Detail Riwayat Perbaikan',
        'laporan' => $laporan,
        'perbaikan' => $perbaikan,
        'fotos' => (new FotoLaporanModel())->getByLaporan($id),
        'riwayat' => (new RiwayatStatusModel())->getByLaporan($id),
        'stok_used' => !empty($perbaikan['id'])
            ? (new \App\Models\PenggunaanStokModel())->getByPerbaikan($perbaikan['id'])
            : [],
    ]));
}
}