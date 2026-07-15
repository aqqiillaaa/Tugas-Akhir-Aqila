<?php

namespace App\Controllers\Pelapor;

use App\Models\NotifikasiModel;
use CodeIgniter\Controller;

class Notifikasi extends Controller
{
    protected NotifikasiModel $model;

    public function __construct()
    {
        $this->model = new NotifikasiModel();
    }

    public function index()
    {
        return view('pelapor/notifikasi/index', [
            'title'  => 'Notifikasi',
            'notifs' => $this->model->getByPengguna(session()->get('id')),
        ]);
    }

    public function baca(int $id)
    {
        $this->model->tandaiBaca($id);
        return redirect()->back();
    }

    /** AJAX polling: kembalikan jumlah notifikasi belum dibaca + 5 terbaru */
    public function poll(): \CodeIgniter\HTTP\ResponseInterface
    {
        $userId  = session()->get('id');
        $count   = $this->model->countUnread($userId);
        $terbaru = $this->model
            ->where('id_pengguna', $userId)
            ->where('is_read', 0)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return $this->response->setJSON([
            'count' => $count,
            'items' => array_map(fn($n) => [
                'id'    => $n['id'],
                'judul' => $n['judul'],
                'pesan' => $n['pesan'],
                'tipe'  => $n['tipe'],
                'waktu' => date('d M Y H:i', strtotime($n['created_at'])),
            ], $terbaru),
        ]);
    }
}
