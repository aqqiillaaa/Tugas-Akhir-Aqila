<?php

namespace App\Controllers\Pelapor;

use App\Models\AsetModel;
use App\Models\FotoLaporanModel;
use App\Models\LaporanModel;
use App\Models\LokasiModel;
use App\Models\NotifikasiModel;
use App\Models\PerbaikanModel;
use App\Models\PenggunaModel;
use App\Models\PenggunaanStokModel;
use App\Models\RiwayatStatusModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;

class Laporan extends Controller
{
    protected LaporanModel $model;

    public function __construct()
    {
        $this->model = new LaporanModel();
    }

    /**
     * Form buat laporan: tampilkan semua aset (dengan info lokasi & unit)
     */
    public function buat()
    {
        $asetModel = new AsetModel();
        // Ambil semua aset beserta nama lokasi & unit untuk ditampilkan di dropdown
        $asets = $asetModel->getWithRelations();

        return view('pelapor/laporan/buat', [
            'title' => 'Buat Laporan',
            'asets' => $asets,
        ]);
    }

    /**
     * Kirim laporan: form sederhana (id_aset + deskripsi)
     * id_lokasi & id_unit di-resolve dari data aset yang dipilih
     */
    public function kirim()
    {
        $rules = [
            'id_aset'   => 'required|integer',
            'deskripsi' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $idAset    = (int) $this->request->getPost('id_aset');
        $idPelapor = session()->get('id');

        // Resolve lokasi & unit dari aset
        $asetModel = new AsetModel();
        $aset      = $asetModel->find($idAset);
        if (!$aset) {
            return redirect()->back()->withInput()->with('errors', ['id_aset' => 'Aset tidak ditemukan.']);
        }

        // id_lokasi & id_unit bisa dari hidden fields atau dari data aset
        $idLokasi = (int) ($this->request->getPost('id_lokasi') ?: $aset['id_lokasi']);
        $idUnit   = (int) ($this->request->getPost('id_unit')   ?: $aset['id_unit']);

        $deskripsi = $this->request->getPost('deskripsi');
        $judul     = $aset['nama_aset'] . ' - Laporan Kerusakan'; // auto-generate judul dari nama aset
        $noTiket   = $this->model->generateNoTiket();
        $inputTeks = $judul . ' ' . $deskripsi;

        // ── Prediksi prioritas (NaiveBayes) ──
        $nlp       = new \App\Libraries\NlpClassifier();
        $nlpResult = $nlp->classify($inputTeks);

       // ── Prediksi kategori kerusakan (Flask NLP API) ──
$flask = new \App\Libraries\FlaskClassifier();
$kategoriResult = $flask->predict($inputTeks);

// Simpan laporan
$this->model->save([
    'no_tiket'            => $noTiket,
    'id_pelapor'          => $idPelapor,
    'id_lokasi'           => $idLokasi,
    'id_unit'             => $idUnit,
    'id_aset'             => $idAset,
    'judul'               => $judul,
    'deskripsi'           => $deskripsi,

    // ── PRIORITAS (PHP NLP lama) ──
    'prediksi_prioritas'  => $nlpResult['label'],
    'confidence_prioritas'=> $nlpResult['confidence'],

    // ── KATEGORI (FLASK NLP) ──
    'prediksi_kategori'   => $kategoriResult['label'],
    'confidence_kategori' => $kategoriResult['confidence'],

    'status'              => 'menunggu_verifikasi',
]);

               $idLaporan = $this->model->getInsertID();

        // Upload foto (multiple, max 5)
        $fotos     = $this->request->getFileMultiple('foto');
        $fotoModel = new FotoLaporanModel();
        if ($fotos) {
            $count = 0;
            foreach ($fotos as $foto) {
                if ($foto && $foto->isValid() && !$foto->hasMoved() && $count < 5) {
                    $namaFoto = $foto->getRandomName();
                    $foto->move(ROOTPATH . 'public/uploads/laporan', $namaFoto);
                    $fotoModel->save(['id_laporan' => $idLaporan, 'nama_file' => $namaFoto]);
                    $count++;
                }
            }
        }

        // Riwayat status awal
        $riwayatModel = new RiwayatStatusModel();
        $riwayatModel->tambahRiwayat($idLaporan, 'menunggu_verifikasi', 'Laporan dibuat oleh pelapor.', $idPelapor);

        // Notifikasi ke semua admin
        $notifModel    = new NotifikasiModel();
        $penggunaModel = new PenggunaModel();
        $admins        = $penggunaModel->where('role', 'admin')->where('status', 'aktif')->findAll();
        foreach ($admins as $admin) {
            $notifModel->buat($admin['id'], 'Laporan Baru',
                "Laporan baru #{$noTiket} telah dikirim.", 'laporan_baru', $idLaporan);
        }

        // Tentukan label kategori untuk flash message
        $katLabelMap = ['C1' => 'Ringan', 'C2' => 'Sedang', 'C3' => 'Berat'];
        $katLabel    = $katLabelMap[$kategoriResult['label']] ?? $kategoriResult['label'];

        return redirect()->to('/pelapor/laporan/riwayat')
            ->with('success', "Laporan berhasil dikirim. No. Tiket: <strong>{$noTiket}</strong>. Kategori Kerusakan: <strong>{$katLabel}</strong>.");
    }

    public function riwayat()
    {
        $idPelapor = session()->get('id');
        $status    = $this->request->getGet('status');

        // Backward compat: map old statuses to new
        $statusMap = ['selesai' => 'laporan_selesai'];
        if ($status && isset($statusMap[$status])) {
            $status = $statusMap[$status];
        }

        $laporan = $this->model->getWithRelasi($idPelapor, $status ?: null);

        return view('pelapor/laporan/riwayat', [
            'title'         => 'Riwayat Laporan',
            'laporan'       => $laporan,
            'filter_status' => $this->request->getGet('status') ?? '',
        ]);
    }

    public function tracking(int $id)
    {
        $idPelapor = session()->get('id');
        $laporan   = $this->model->getDetailById($id);

        if (!$laporan || (int)$laporan['id_pelapor'] != (int)$idPelapor) {
    return redirect()->to('/pelapor/laporan/riwayat')
        ->with('error', 'Laporan tidak ditemukan.');
}

        $riwayatModel   = new RiwayatStatusModel();
        $fotoModel      = new FotoLaporanModel();
        $perbaikanModel = new PerbaikanModel();
        $stokModel      = new PenggunaanStokModel();
        $perbaikan      = $perbaikanModel->getByLaporan($id);

        return view('pelapor/laporan/tracking', [
            'title'     => 'Detail Laporan',
            'laporan'   => $laporan,
            'riwayat'   => $riwayatModel->getByLaporan($id),
            'fotos'     => $fotoModel->getByLaporan($id),
            'perbaikan' => $perbaikan,
            'stok_used' => $perbaikan ? $stokModel->getByPerbaikan($perbaikan['id']) : [],
        ]);
    }

    /**
     * Cetak detail laporan (print-friendly view)
     */
    public function cetak(int $id)
    {
        $idPelapor = session()->get('id');
        $laporan   = $this->model->getDetailById($id);

        if (!$laporan || (int)$laporan['id_pelapor'] !== $idPelapor) {
            return redirect()->to('/pelapor/laporan/riwayat')->with('error', 'Laporan tidak ditemukan.');
        }

        $riwayatModel   = new RiwayatStatusModel();
        $fotoModel      = new FotoLaporanModel();
        $perbaikanModel = new PerbaikanModel();
        $perbaikan      = $perbaikanModel->getByLaporan($id);

        $katLabelMap = ['C1' => 'Ringan', 'C2' => 'Sedang', 'C3' => 'Berat'];
        $laporan['kategori_label'] = $katLabelMap[$laporan['prediksi_kategori'] ?? ''] ?? '-';

        return view('pelapor/laporan/cetak', [
            'title'     => 'Cetak Laporan',
            'laporan'   => $laporan,
            'riwayat'   => $riwayatModel->getByLaporan($id),
            'fotos'     => $fotoModel->getByLaporan($id),
            'perbaikan' => $perbaikan,
        ]);
    }

    // Ajax: real-time damage category prediction
    public function prediksiKategori()
    {
        $teks = trim($this->request->getPost('teks') ?? '');
        if (strlen($teks) < 3) {
            return $this->response->setJSON(['success' => false, 'message' => 'Teks terlalu pendek.']);
        }
        try {
            $tfidfNb = new \App\Libraries\FlaskClassifier();
$result  = $tfidfNb->predict($teks);
            $katLabelMap = ['C1' => 'Ringan', 'C2' => 'Sedang', 'C3' => 'Berat'];
            return $this->response->setJSON([
                'success'    => true,
                'label'      => $result['label'],
                'label_name' => $katLabelMap[$result['label']] ?? $result['label_name'],
                'confidence' => round($result['confidence'] * 100, 1),
                'scores'     => array_map(fn($v) => round($v * 100, 1), $result['scores']),
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Ajax helpers (kept for backward compatibility)
    public function getUnitByLokasi(int $idLokasi)
    {
        return $this->response->setJSON((new UnitModel())->getByLokasi($idLokasi));
    }

    public function getAsetByUnit(int $idUnit)
    {
        return $this->response->setJSON((new AsetModel())->getByUnit($idUnit));
    }
}
