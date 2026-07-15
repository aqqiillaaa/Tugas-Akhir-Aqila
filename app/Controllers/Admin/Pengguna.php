<?php

namespace App\Controllers\Admin;

use App\Models\PenggunaModel;
use CodeIgniter\Controller;

class Pengguna extends Controller
{
    protected PenggunaModel $model;

    public function __construct()
    {
        $this->model = new PenggunaModel();
    }

    public function index()
    {
        return view('admin/master/pengguna/index', [
            'title'     => 'Data Pengguna',
            'penggunas' => $this->model->orderBy('role','ASC')->orderBy('nama','ASC')->findAll(),
        ]);
    }

    public function tambah()
    {
        return view('admin/master/pengguna/form', ['title' => 'Tambah Pengguna', 'pengguna' => null]);
    }

    public function simpan()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[pengguna.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,pelapor,teknisi]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->save([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'status'   => 'aktif',
        ]);
        return redirect()->to('/admin/pengguna')->with('success','Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $pengguna = $this->model->find($id);
        if (!$pengguna) return redirect()->to('/admin/pengguna')->with('error','Data tidak ditemukan.');
        return view('admin/master/pengguna/form', ['title' => 'Edit Pengguna', 'pengguna' => $pengguna]);
    }

    public function update(int $id)
    {
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[pengguna.email,id,{$id}]",
            'role'  => 'required|in_list[admin,pelapor,teknisi]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $updateData = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role'  => $this->request->getPost('role'),
            'no_hp' => $this->request->getPost('no_hp'),
        ];
        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }
        $this->model->update($id, $updateData);
        return redirect()->to('/admin/pengguna')->with('success','Pengguna berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        if ($id === (int)session()->get('id')) {
            return redirect()->to('/admin/pengguna')->with('error','Tidak dapat menghapus akun sendiri.');
        }
        $this->model->delete($id);
        return redirect()->to('/admin/pengguna')->with('success','Pengguna berhasil dihapus.');
    }

    public function toggleStatus(int $id)
    {
        $pengguna = $this->model->find($id);
        if (!$pengguna) return redirect()->to('/admin/pengguna')->with('error','Data tidak ditemukan.');
        $newStatus = $pengguna['status'] === 'aktif' ? 'nonaktif' : 'aktif';
        $this->model->update($id, ['status' => $newStatus]);
        return redirect()->to('/admin/pengguna')->with('success',"Status pengguna diubah menjadi {$newStatus}.");
    }
}
