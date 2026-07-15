<?php

namespace App\Controllers\Teknisi;

use App\Models\PenggunaModel;
use CodeIgniter\Controller;

class Profil extends BaseTeknisiController
{
    public function __construct()
    {
        helper('upapp');
    }

    public function index(): string
    {
        $userId = session()->get('id');
        $model  = new PenggunaModel();
        $user   = $model->find($userId);

        return view('teknisi/profil/index', array_merge($this->sharedData(), [
            'title'    => 'Profil Saya',
            'pengguna' => $user,
        ]));
    }

    public function update(): \CodeIgniter\HTTP\RedirectResponse
    {
        $userId = session()->get('id');
        $model  = new PenggunaModel();

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        // Upload foto profil (opsional)
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && ! $foto->hasMoved()) {
            $nama = $foto->getRandomName();
            $foto->move(ROOTPATH . 'public/uploads/profil', $nama);
            $data['foto'] = $nama;
        }

        $model->update($userId, $data);

        // Perbarui session nama & foto
        session()->set('nama', $data['nama']);
        if (isset($data['foto'])) {
            session()->set('foto', $data['foto']);
        }

        return redirect()->to('teknisi/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function gantiPassword(): \CodeIgniter\HTTP\RedirectResponse
    {
        $userId = session()->get('id');
        $model  = new PenggunaModel();
        $user   = $model->find($userId);

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi   = $this->request->getPost('konfirmasi_password');

        if (! password_verify($passwordLama, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()->with('error', 'Konfirmasi password baru tidak cocok.');
        }

        if (strlen($passwordBaru) < 6) {
            return redirect()->back()->with('error', 'Password baru minimal 6 karakter.');
        }

        $model->update($userId, [
            'password' => password_hash($passwordBaru, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('teknisi/profil')->with('success', 'Password berhasil diubah.');
    }
}