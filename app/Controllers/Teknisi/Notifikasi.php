<?php

namespace App\Controllers\Teknisi;

use App\Models\NotifikasiModel;
use CodeIgniter\Controller;

class Notifikasi extends BaseTeknisiController
{
    protected NotifikasiModel $model;

    public function __construct()
    {
        $this->model = new NotifikasiModel();
    }

    public function index(): string
    {
        $userId = session()->get('id');
        return view('teknisi/notifikasi/index', array_merge($this->sharedData(), [
            'title'  => 'Notifikasi',
            'notifs' => $this->model->getByPengguna($userId),
        ]));
    }

    public function baca(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $this->model->tandaiBaca($id);
        return redirect()->to('teknisi/notifikasi');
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
            'count'   => $count,
            'items'   => array_map(fn($n) => [
                'id'     => $n['id'],
                'judul'  => $n['judul'],
                'pesan'  => $n['pesan'],
                'tipe'   => $n['tipe'],
                'waktu'  => date('d M Y H:i', strtotime($n['created_at'])),
            ], $terbaru),
        ]);
    }
}
