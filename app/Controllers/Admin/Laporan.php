<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\AsetModel;
use App\Models\FotoLaporanModel;
use App\Models\LaporanModel;
use App\Models\LokasiModel;
use App\Models\NotifikasiModel;
use App\Models\PenggunaModel;
use App\Models\RiwayatStatusModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;
use App\Models\PerbaikanModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends Controller
{
    protected LaporanModel $model;

    public function __construct()
    {
        $this->model = new LaporanModel();
    }

   public function index()
{
    $status      = $this->request->getGet('status');
    $kategori    = $this->request->getGet('kategori');
    $keyword     = trim($this->request->getGet('keyword') ?? '');
    $tanggalDari = $this->request->getGet('tanggal_dari');
    $tanggalSampai = $this->request->getGet('tanggal_sampai');

    $laporan = $this->model->getWithRelasi(null, $status ?: null);

    // Filter kategori
    if (!empty($kategori)) {
        $laporan = array_filter($laporan, function ($item) use ($kategori) {
            return ($item['prediksi_kategori'] ?? '') === $kategori;
        });
    }

    // Filter keyword
    if (!empty($keyword)) {
        $laporan = array_filter($laporan, function ($item) use ($keyword) {

            $keyword = strtolower($keyword);

            return
                str_contains(strtolower($item['no_tiket'] ?? ''), $keyword) ||
                str_contains(strtolower($item['nama_pelapor'] ?? ''), $keyword) ||
                str_contains(strtolower($item['nama_aset'] ?? ''), $keyword) ||
                str_contains(strtolower($item['nama_teknisi'] ?? ''), $keyword) ||
                str_contains(strtolower($item['status'] ?? ''), $keyword) ||
                str_contains(strtolower($item['prediksi_kategori'] ?? ''), $keyword);
        });
    }

    // Filter tanggal
    if (!empty($tanggalDari)) {
        $laporan = array_filter($laporan, function ($item) use ($tanggalDari) {
            return date('Y-m-d', strtotime($item['created_at'])) >= $tanggalDari;
        });
    }

    if (!empty($tanggalSampai)) {
        $laporan = array_filter($laporan, function ($item) use ($tanggalSampai) {
            return date('Y-m-d', strtotime($item['created_at'])) <= $tanggalSampai;
        });
    }

    return view('admin/laporan/index', [
        'title'            => 'Manajemen Laporan',
        'laporan'          => $laporan,
        'filter_status'    => $status,
        'filter_kategori'  => $kategori,
        'keyword'          => $keyword,
        'tanggal_dari'     => $tanggalDari,
        'tanggal_sampai'   => $tanggalSampai,
        'teknisis'         => (new PenggunaModel())->getTeknisiAktif(),
    ]);

}

    /**
     * Jadwalkan cepat langsung dari tabel index (tanpa wajib teknisi).
     * Hanya mengubah status → dijadwalkan dan menyimpan tanggal_jadwal.
     * Teknisi dapat di-assign kemudian via tugaskan().
     */
    public function jadwalCepat(int $id)
    {
        $laporan = $this->model->find($id);
        if (!$laporan) {
            return redirect()->to('/admin/laporan')->with('error', 'Laporan tidak ditemukan.');
        }

        $tanggalJadwal = $this->request->getPost('tanggal_jadwal');
        $idTeknisi = $this->request->getPost('id_teknisi');

        if (!$tanggalJadwal) {
            return redirect()->back()->with('error', 'Tanggal penjadwalan wajib diisi.');
        }

        $updateData = [
            'status' => 'dijadwalkan',
            'tanggal_jadwal' => $tanggalJadwal,
        ];

        if ($idTeknisi) {
            $updateData['id_teknisi'] = $idTeknisi;
        }

        $this->model->update($id, $updateData);

      

        $riwayatModel = new RiwayatStatusModel();
        $catatan = "Laporan dijadwalkan pada {$tanggalJadwal}";
        if ($idTeknisi) {
            $catatan .= ". Ditugaskan ke teknisi ID #{$idTeknisi}";
        }
        $riwayatModel->tambahRiwayat($id, 'dijadwalkan', $catatan . '.', session()->get('id'));

        // Update kondisi aset
        (new AsetModel())->update($laporan['id_aset'], ['kondisi' => 'dalam_perbaikan']);

        // Notifikasi ke teknisi jika ada
        if ($idTeknisi) {
            $notifModel = new NotifikasiModel();
            $notifModel->buat(
                (int) $idTeknisi,
                'Tugas Baru',
                "Anda mendapatkan tugas baru: Laporan #{$laporan['no_tiket']} dijadwalkan pada {$tanggalJadwal}.",
                'ditugaskan',
                $id
            );
        }

        // Notifikasi ke pelapor
        $notifModel = new NotifikasiModel();
        $notifModel->buat(
            $laporan['id_pelapor'],
            'Laporan Dijadwalkan',
            "Laporan #{$laporan['no_tiket']} telah dijadwalkan pada {$tanggalJadwal}.",
            'status_berubah',
            $id
        );

        return redirect()->to('/admin/laporan')
            ->with('success', "Laporan #{$laporan['no_tiket']} berhasil dijadwalkan pada {$tanggalJadwal}.");


    }

    public function detail(int $id)
{
    $laporan = $this->model->getDetailById($id);

    if (!$laporan)
        return redirect()->to('/admin/laporan')->with('error', 'Laporan tidak ditemukan.');

    $fotoModel = new FotoLaporanModel();
    $riwayatModel = new RiwayatStatusModel();
    $perbaikanModel = new PerbaikanModel();

    $perbaikan = $perbaikanModel
        ->where('id_laporan', $id)
        ->first();

    return view('admin/laporan/detail', [
        'title'     => 'Detail Laporan',
        'laporan'   => $laporan,
        'fotos'     => $fotoModel->getByLaporan($id),
        'riwayat'   => $riwayatModel->getByLaporan($id),
        'perbaikan' => $perbaikan,
        'teknisis'  => (new PenggunaModel())->getTeknisiAktif(),
    ]);

}
    /**
     * Verifikasi laporan: langsung jadwalkan + assign teknisi (status: dijadwalkan)
     * Sesuai alur: Menunggu Verifikasi → Dijadwalkan
     */
    public function verifikasi(int $id)
    {
        $laporan = $this->model->find($id);
        if (!$laporan)
            return redirect()->to('/admin/laporan')->with('error', 'Laporan tidak ditemukan.');

        $tanggalJadwal = $this->request->getPost('tanggal_jadwal');
        $idTeknisi = $this->request->getPost('id_teknisi');

        // Validasi wajib sesuai requirements.md
        if (!$tanggalJadwal) {
            return redirect()->back()->with('error', 'Tanggal penjadwalan wajib diisi.');
        }
        if (!$idTeknisi) {
            return redirect()->back()->with('error', 'Teknisi wajib dipilih.');
        }

        $this->model->update($id, [
            'status' => 'dijadwalkan',
            'tanggal_jadwal' => $tanggalJadwal,
            'id_teknisi' => $idTeknisi,
        ]);

        $riwayatModel = new RiwayatStatusModel();
        $riwayatModel->tambahRiwayat(
            $id,
            'dijadwalkan',
            "Laporan diverifikasi dan dijadwalkan pada {$tanggalJadwal}. Ditugaskan ke teknisi ID #{$idTeknisi}.",
            session()->get('id')
        );

        // Update kondisi aset
        (new AsetModel())->update($laporan['id_aset'], ['kondisi' => 'dalam_perbaikan']);

        // Notifikasi ke teknisi
        $notifModel = new NotifikasiModel();
        $teknisi = (new PenggunaModel())->find($idTeknisi);
        $notifModel->buat(
            (int) $idTeknisi,
            'Tugas Baru',
            "Anda mendapatkan tugas baru: Laporan #{$laporan['no_tiket']} dijadwalkan pada {$tanggalJadwal}.",
            'ditugaskan',
            $id
        );

        // Notifikasi ke pelapor
        $notifModel->buat(
            $laporan['id_pelapor'],
            'Laporan Dijadwalkan',
            "Laporan #{$laporan['no_tiket']} telah dijadwalkan pada {$tanggalJadwal} dan akan dikerjakan oleh {$teknisi['nama']}.",
            'status_berubah',
            $id
        );

        return redirect()->to("/admin/laporan/detail/{$id}")->with('success', 'Laporan berhasil diverifikasi dan dijadwalkan.');
    }

    /**
     * Konfirmasi penyelesaian laporan oleh admin: Selesai Diperbaiki → Laporan Selesai
     * Setelah dikonfirmasi: masuk ke riwayat teknisi, riwayat pelapor, dan riwayat admin.
     */
    public function konfirmasi(int $id)
    {
        $laporan = $this->model->find($id);
        if (!$laporan)
            return redirect()->to('/admin/laporan')->with('error', 'Laporan tidak ditemukan.');

        if (!in_array($laporan['status'], ['selesai_diperbaiki', 'selesai'])) {
            return redirect()->back()->with('error', 'Laporan belum selesai diperbaiki oleh teknisi.');
        }

        $idAdmin = session()->get('id');

        $this->model->update($id, ['status' => 'laporan_selesai']);

        // Update kondisi aset kembali ke baik
        (new AsetModel())->update($laporan['id_aset'], ['kondisi' => 'baik']);

        // Catat ke riwayat status — menjadi dasar riwayat teknisi, pelapor, admin
        $riwayatModel = new RiwayatStatusModel();
        $riwayatModel->tambahRiwayat(
            $id,
            'laporan_selesai',
            'Laporan perbaikan telah divalidasi dan dikonfirmasi oleh admin. Laporan dinyatakan selesai.',
            $idAdmin
        );

        $notifModel = new NotifikasiModel();

        // Notifikasi ke pelapor: laporan selesai (masuk riwayat laporan pelapor)
        $notifModel->buat(
            $laporan['id_pelapor'],
            'Laporan Selesai',
            "Laporan #{$laporan['no_tiket']} telah dikonfirmasi selesai oleh admin. Terima kasih telah melapor.",
            'laporan_selesai',
            $id
        );

        // Notifikasi ke teknisi: hasil perbaikan dikonfirmasi (masuk riwayat perbaikan teknisi)
        if (!empty($laporan['id_teknisi'])) {
            $notifModel->buat(
                (int) $laporan['id_teknisi'],
                'Perbaikan Dikonfirmasi',
                "Laporan perbaikan #{$laporan['no_tiket']} yang Anda kerjakan telah divalidasi dan dinyatakan selesai oleh admin.",
                'laporan_selesai',
                $id
            );
        }

        return redirect()->to("/admin/laporan/detail/{$id}")->with('success', 'Laporan berhasil dikonfirmasi selesai dan semua pihak telah diberitahu.');
    }

    public function tolak(int $id)
    {
        $alasan = $this->request->getPost('alasan_tolak');
        if (!$alasan)
            return redirect()->back()->with('error', 'Alasan penolakan harus diisi.');

        $laporan = $this->model->find($id);
        $this->model->update($id, ['status' => 'ditolak', 'alasan_tolak' => $alasan]);

        $riwayatModel = new RiwayatStatusModel();
        $riwayatModel->tambahRiwayat($id, 'ditolak', "Alasan: {$alasan}", session()->get('id'));

        $notifModel = new NotifikasiModel();
        $notifModel->buat(
            $laporan['id_pelapor'],
            'Laporan Ditolak',
            "Laporan #{$laporan['no_tiket']} ditolak. Alasan: {$alasan}",
            'ditolak',
            $id
        );

        return redirect()->to("/admin/laporan/detail/{$id}")->with('success', 'Laporan berhasil ditolak.');
    }

    /** Tugaskan teknisi (untuk laporan yang sudah dijadwalkan, ganti teknisi) */
    public function tugaskan(int $id)
    {
        $idTeknisi = $this->request->getPost('id_teknisi');
        $prioritas = $this->request->getPost('prioritas');

        if (!$idTeknisi)
            return redirect()->back()->with('error', 'Pilih teknisi terlebih dahulu.');

        $laporan = $this->model->find($id);
        $this->model->update($id, [
            'id_teknisi' => $idTeknisi,
            'prioritas' => $prioritas,
        ]);

        // Simpan data ke training set NLP
        if ($prioritas && $laporan) {
            $nlp = new \App\Libraries\NlpClassifier();
            $nlp->addTrainingData(
                ($laporan['judul'] ?? '') . ' ' . ($laporan['deskripsi'] ?? ''),
                $prioritas
            );
        }

        $riwayatModel = new RiwayatStatusModel();
        $riwayatModel->tambahRiwayat($id, $laporan['status'], "Penugasan diperbarui ke teknisi ID #{$idTeknisi}.", session()->get('id'));

        $notifModel = new NotifikasiModel();
        $teknisi = (new PenggunaModel())->find($idTeknisi);
        $notifModel->buat(
            (int) $idTeknisi,
            'Tugas Diperbarui',
            "Tugas baru: Laporan #{$laporan['no_tiket']} ditugaskan kepada Anda.",
            'ditugaskan',
            $id
        );

        return redirect()->to("/admin/laporan/detail/{$id}")->with('success', 'Teknisi berhasil diperbarui.');
    }

    // Ajax: ambil unit berdasarkan lokasi
    public function getUnitByLokasi(int $idLokasi)
    {
        $units = (new UnitModel())->getByLokasi($idLokasi);
        return $this->response->setJSON($units);
    }

    // Ajax: ambil aset berdasarkan unit
    public function getAsetByUnit(int $idUnit)
    {
        $asets = (new AsetModel())->getByUnit($idUnit);
        return $this->response->setJSON($asets);
    }

    /**
     * AJAX: Simpan tanggal jadwal dan otomatis ubah status ke 'dijadwalkan'
     * Dipanggil dari admin-jadwal-laporan.js via fetch API.
     *
     * Route  : POST admin/laporan/update-jadwal/(:num)
     * Headers: X-Requested-With: XMLHttpRequest
     *
     * POST body:
     *   tanggal_jadwal  string  Format Y-m-d  (wajib)
     */
    public function updateJadwal(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        // Tolak request bukan AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)
                ->setJSON(['success' => false, 'message' => 'Akses tidak diizinkan']);
        }

        $tanggalJadwal = $this->request->getPost('tanggal_jadwal');

        // Validasi: wajib ada dan format valid
        if (empty($tanggalJadwal) || !strtotime($tanggalJadwal)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tanggal jadwal tidak valid',
            ]);
        }

        $idAdmin = (int) session()->get('id');

        $hasil = $this->model->updateJadwalDanStatus($id, $tanggalJadwal, $idAdmin);

        // Laporan tidak ditemukan
        if (isset($hasil['error'])) {
            return $this->response->setStatusCode(404)
                ->setJSON(['success' => false, 'message' => $hasil['error']]);
        }

        $statusBaru = $hasil['status_baru'];

        // Kirim notifikasi ke pelapor jika status berubah ke dijadwalkan
        if ($hasil['berubah']) {
            $laporan = $this->model->find($id);
            if ($laporan) {
                $notifModel = new NotifikasiModel();
                $notifModel->buat(
                    $laporan['id_pelapor'],
                    'Laporan Dijadwalkan',
                    "Laporan #{$laporan['no_tiket']} telah dijadwalkan pada " . date('d/m/Y', strtotime($tanggalJadwal)) . '.',
                    'status_berubah',
                    $id
                );
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $hasil['berubah']
                ? 'Jadwal disimpan & status diubah ke Dijadwalkan'
                : 'Jadwal berhasil diperbarui',
            'status_baru' => $statusBaru,
            'label_status' => \App\Models\LaporanModel::labelStatus($statusBaru),
            'class_status' => \App\Models\LaporanModel::classStatus($statusBaru),
        ]);
        }

public function exportExcel()
{
    $status      = $this->request->getGet('status');
    $kategori    = $this->request->getGet('kategori');
    $keyword     = trim($this->request->getGet('keyword') ?? '');
    $tanggalDari = $this->request->getGet('tanggal_dari');
    $tanggalSampai = $this->request->getGet('tanggal_sampai');

    $laporan = $this->model->getWithRelasi(null, $status ?: null);

    // Filter kategori
    if (!empty($kategori)) {
        $laporan = array_filter($laporan, function ($item) use ($kategori) {
            return ($item['prediksi_kategori'] ?? '') === $kategori;
        });
    }



    // Filter keyword
    if (!empty($keyword)) {
        $laporan = array_filter($laporan, function ($item) use ($keyword) {

            $keyword = strtolower($keyword);

            return
                str_contains(strtolower($item['no_tiket'] ?? ''), $keyword) ||
                str_contains(strtolower($item['nama_pelapor'] ?? ''), $keyword) ||
                str_contains(strtolower($item['nama_aset'] ?? ''), $keyword) ||
                str_contains(strtolower($item['nama_teknisi'] ?? ''), $keyword);
        });
    }

    // Filter tanggal
    if (!empty($tanggalDari)) {
        $laporan = array_filter($laporan, function ($item) use ($tanggalDari) {
            return date('Y-m-d', strtotime($item['created_at'])) >= $tanggalDari;
        });
    }

    if (!empty($tanggalSampai)) {
        $laporan = array_filter($laporan, function ($item) use ($tanggalSampai) {
            return date('Y-m-d', strtotime($item['created_at'])) <= $tanggalSampai;
        });
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'No Tiket');
    $sheet->setCellValue('B1', 'Pelapor');
    $sheet->setCellValue('C1', 'Aset');
    $sheet->setCellValue('D1', 'Kategori');
    $sheet->setCellValue('E1', 'Status');
    $sheet->setCellValue('F1', 'Tanggal Laporan');
    $sheet->setCellValue('G1', 'Teknisi');

    $row = 2;

    foreach ($laporan as $l) {

        $sheet->setCellValue('A'.$row, $l['no_tiket']);
        $sheet->setCellValue('B'.$row, $l['nama_pelapor']);
        $sheet->setCellValue('C'.$row, $l['nama_aset']);
        $sheet->setCellValue('D'.$row, $l['prediksi_kategori']);
        $sheet->setCellValue('E'.$row, $l['status']);
        $sheet->setCellValue('F'.$row, date('d-m-Y', strtotime($l['created_at'])));
        $sheet->setCellValue('G'.$row, $l['nama_teknisi'] ?? '-');

        $row++;
    }

    $filename = 'laporan_' . date('Ymd_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'.$filename.'"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}


public function cetakPdf($id)
{
    $laporan = $this->model->getDetailById($id);

    if (!$laporan) {
        return redirect()->to('/admin/laporan')
            ->with('error', 'Laporan tidak ditemukan');
    }

    $fotoModel = new FotoLaporanModel();
    $riwayatModel = new RiwayatStatusModel();

    $html = view('admin/laporan/pdf_resmi', [
        'laporan' => $laporan,
        'fotos'   => $fotoModel->getByLaporan($id),
        'riwayat' => $riwayatModel->getByLaporan($id),
    ]);

    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $dompdf->render();

$output = $dompdf->output();

return $this->response
    ->setHeader('Content-Type', 'application/pdf')
    ->setHeader('Content-Disposition', 'inline; filename="Laporan-'.$laporan['no_tiket'].'.pdf"')
    ->setBody($output);

    exit;
}

}
