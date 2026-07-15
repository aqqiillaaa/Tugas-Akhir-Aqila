<?php

namespace App\Controllers\Teknisi;

use App\Models\LaporanModel;
use App\Models\NotifikasiModel;
use CodeIgniter\Controller;

/**
 * Base controller untuk semua halaman teknisi.
 * Menyediakan data bersama: notif_count & tugas_baru_count
 * agar topbar dan sidebar selalu menampilkan badge dengan benar.
 */
abstract class BaseTeknisiController extends Controller
{
    /**
     * Kembalikan array data bersama yang dibutuhkan sidebar & topbar teknisi.
     */
    protected function sharedData(): array
    {
        $idTeknisi  = session()->get('id');
        $notifModel = new NotifikasiModel();
        $lapModel   = new LaporanModel();

        return [
            'notif_count'     => $notifModel->countUnread((int) $idTeknisi),
            'tugas_baru_count' => $lapModel
                ->where('id_teknisi', $idTeknisi)
                ->where('status', 'dijadwalkan')
                ->countAllResults(),
        ];
    }
}
