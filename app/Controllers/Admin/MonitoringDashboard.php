<?php

namespace App\Controllers\Admin;

use App\Models\AsetModel;
use App\Models\LaporanModel;
use App\Models\PerbaikanModel;
use App\Models\PenggunaModel;
use App\Models\PenggunaanStokModel;
use App\Models\StokModel;
use CodeIgniter\Controller;

class MonitoringDashboard extends Controller
{
    public function index()
    {
        $laporanModel   = new LaporanModel();
        $asetModel      = new AsetModel();
        $stokModel      = new StokModel();
        $penggunaModel  = new PenggunaModel();
        $perbaikanModel = new PerbaikanModel();
        $stokUsageModel = new PenggunaanStokModel();

        $tahun = (int)($this->request->getGet('tahun') ?? date('Y'));

        // =====================
        // KATEGORI NLP
        // =====================
        $kategoriRingan = (new LaporanModel())
            ->where('prediksi_kategori', 'C1')
            ->countAllResults();

        $kategoriSedang = (new LaporanModel())
            ->where('prediksi_kategori', 'C2')
            ->countAllResults();

        $kategoriBerat = (new LaporanModel())
            ->where('prediksi_kategori', 'C3')
            ->countAllResults();

        // =====================
        // AVG CONFIDENCE
        // =====================
        $avgConfidenceData = $laporanModel
            ->selectAvg('confidence_kategori')
            ->get()
            ->getRow();

        $avg_confidence = $avgConfidenceData->confidence_kategori ?? 0;

        $akurasi_prediksi = 0;

        // =====================
        // CONFIDENCE DISTRIBUTION (FIX UTAMA)
        // =====================
        $all = $laporanModel
            ->select('confidence_kategori')
            ->where('confidence_kategori IS NOT NULL')
            ->findAll();

        $conf_low = 0;
        $conf_mid = 0;
        $conf_high = 0;
        $conf_very_high = 0;

        foreach ($all as $a) {
            $c = (float) $a['confidence_kategori'] * 100;

            if ($c <= 50) {
                $conf_low++;
            } elseif ($c <= 70) {
                $conf_mid++;
            } elseif ($c <= 85) {
                $conf_high++;
            } else {
                $conf_very_high++;
            }
        }

        // =====================
        // CHART DATA
        // =====================
        $bulanan = $laporanModel->getStatistikBulanan($tahun);
        $chartBulanan = $this->fillBulan($bulanan);

        $chartStatus = $laporanModel->getStatistikStatus();

        $chartStok = $this->fillBulan(
            $stokUsageModel->getUsagePerMonth($tahun),
            'total'
        );

        // =====================
        // TABLE NLP
        // =====================
        $latest_nlp = $laporanModel
            ->select('no_tiket, judul, prediksi_kategori, confidence_kategori')
            ->where('prediksi_kategori IS NOT NULL')
            ->orderBy('id', 'DESC')
            ->limit(10)
            ->findAll();

        // =====================
        // DATA VIEW
        // =====================
        $data = [
            'title'           => 'Dashboard Monitoring',
            'tahun'           => $tahun,

            'total_laporan'   => $laporanModel->countAll(),
            'total_aset'      => $asetModel->countAll(),
            'total_stok'      => $stokModel->countAll(),
            'total_teknisi'   => $penggunaModel->where('role','teknisi')->countAllResults(),

            'laporan_aktif'   => $laporanModel
                ->whereNotIn('status',['selesai','laporan_selesai','ditolak'])
                ->countAllResults(),

            'laporan_selesai' => $laporanModel
                ->whereIn('status',['selesai','laporan_selesai'])
                ->countAllResults(),

            'chart_bulanan'   => json_encode($chartBulanan),
            'chart_status'    => json_encode($chartStatus),
            'chart_stok'      => json_encode($chartStok),

            'kinerja_teknisi' => $perbaikanModel->getKinerjaTeknisi(),
            'top_teknisi'     => $perbaikanModel->getTopTeknisi(5),
            'top_aset'        => $asetModel->getTopRusak(5),

            'stok_menipis'    => $stokModel->getStokMenipis(),

            // NLP
            'kategori_ringan' => $kategoriRingan,
            'kategori_sedang' => $kategoriSedang,
            'kategori_berat'  => $kategoriBerat,

            'avg_confidence'  => $avg_confidence,
            'akurasi_prediksi'=> $akurasi_prediksi,
            'latest_nlp'      => $latest_nlp,

            // CONF DISTRIBUTION FIX
            'conf_low'        => $conf_low,
            'conf_mid'        => $conf_mid,
            'conf_high'       => $conf_high,
            'conf_very_high'  => $conf_very_high,
        ];

        return view('admin/monitoring/dashboard', $data);
    }

    private function fillBulan(array $raw, string $valueField = 'jumlah'): array
    {
        $bulanNama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        $result = [];
        $rawMap = array_column($raw, $valueField, 'bulan');

        for ($i = 1; $i <= 12; $i++) {
            $result[] = [
                'bulan' => $bulanNama[$i-1],
                'jumlah' => $rawMap[$i] ?? 0
            ];
        }

        return $result;
    }
}