<?php

namespace App\Controllers\Admin;

use App\Models\PenggunaModel;
use CodeIgniter\Controller;

class Profil extends Controller
{
    protected PenggunaModel $model;

    public function __construct()
    {
        $this->model = new PenggunaModel();
    }

    public function index()
    {
        return view('admin/profil/index', [
            'title'    => 'Profil Saya',
            'pengguna' => $this->model->find(session()->get('id')),
        ]);
    }

    public function update()
    {
        $id    = session()->get('id');
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[pengguna.email,id,{$id}]",
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_hp' => $this->request->getPost('no_hp'),
        ];

        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(ROOTPATH . 'public/uploads/profil', $namaFoto);
            $updateData['foto'] = $namaFoto;
        }

        $this->model->update($id, $updateData);
        session()->set('nama', $updateData['nama']);
        session()->set('email', $updateData['email']);

        return redirect()->to('/admin/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function gantiPassword()
    {
        $id          = session()->get('id');
        $pengguna    = $this->model->find($id);
        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi  = $this->request->getPost('konfirmasi_password');

        if (!password_verify($passwordLama, $pengguna['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }
        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
        }
        if (strlen($passwordBaru) < 6) {
            return redirect()->back()->with('error', 'Password baru minimal 6 karakter.');
        }

        $this->model->update($id, ['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);
        return redirect()->to('/admin/profil')->with('success', 'Password berhasil diubah.');
    }
}
