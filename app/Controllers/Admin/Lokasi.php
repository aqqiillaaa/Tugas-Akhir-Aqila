<?php

namespace App\Controllers\Admin;

use App\Models\LokasiModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;

class Lokasi extends Controller
{
    protected LokasiModel $model;

    public function __construct()
    {
        $this->model = new LokasiModel();
    }

    public function index()
    {
        return view('admin/master/lokasi/index', [
            'title'   => 'Data Lokasi',
            'lokasis' => $this->model->orderBy('nama_lokasi','ASC')->findAll(),
        ]);
    }

    public function tambah()
    {
        return view('admin/master/lokasi/form', ['title' => 'Tambah Lokasi', 'lokasi' => null]);
    }

    public function simpan()
    {
        $rules = ['nama_lokasi' => 'required|min_length[3]|max_length[100]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->save(['nama_lokasi' => $this->request->getPost('nama_lokasi'),
                            'keterangan'  => $this->request->getPost('keterangan')]);
        return redirect()->to('/admin/lokasi')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $lokasi = $this->model->find($id);
        if (!$lokasi) return redirect()->to('/admin/lokasi')->with('error','Data tidak ditemukan.');
        return view('admin/master/lokasi/form', ['title' => 'Edit Lokasi', 'lokasi' => $lokasi]);
    }

    public function update(int $id)
    {
        $rules = ['nama_lokasi' => 'required|min_length[3]|max_length[100]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, [
            'nama_lokasi' => $this->request->getPost('nama_lokasi'),
            'keterangan'  => $this->request->getPost('keterangan'),
        ]);
        return redirect()->to('/admin/lokasi')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        if ($this->model->hasUnit($id)) {
            return redirect()->to('/admin/lokasi')->with('error','Tidak dapat menghapus lokasi yang masih memiliki unit.');
        }
        $this->model->delete($id);
        return redirect()->to('/admin/lokasi')->with('success', 'Lokasi berhasil dihapus.');
    }
}
