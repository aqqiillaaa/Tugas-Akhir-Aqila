<?php

namespace App\Controllers\Admin;

use App\Models\StokModel;
use CodeIgniter\Controller;

class Stok extends Controller
{
    protected StokModel $model;

    public function __construct()
    {
        $this->model = new StokModel();
    }

    public function index()
    {
        $stoks = $this->model->orderBy('nama_barang','ASC')->findAll();
        return view('admin/master/stok/index', [
            'title' => 'Data Stok',
            'stoks' => $stoks,
        ]);
    }

    public function tambah()
    {
        return view('admin/master/stok/form', ['title' => 'Tambah Stok', 'stok' => null]);
    }

    public function simpan()
    {
        $rules = [
            'nama_barang'  => 'required|min_length[2]|max_length[100]',
            'jumlah'       => 'required|integer|greater_than_equal_to[0]',
            'stok_minimum' => 'required|integer|greater_than_equal_to[0]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->save([
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'satuan'       => $this->request->getPost('satuan') ?: 'pcs',
            'jumlah'       => $this->request->getPost('jumlah'),
            'stok_minimum' => $this->request->getPost('stok_minimum'),
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);
        return redirect()->to('/admin/stok')->with('success','Stok berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $stok = $this->model->find($id);
        if (!$stok) return redirect()->to('/admin/stok')->with('error','Data tidak ditemukan.');
        return view('admin/master/stok/form', ['title' => 'Edit Stok', 'stok' => $stok]);
    }

    public function update(int $id)
    {
        $rules = [
            'nama_barang'  => 'required|min_length[2]|max_length[100]',
            'jumlah'       => 'required|integer|greater_than_equal_to[0]',
            'stok_minimum' => 'required|integer|greater_than_equal_to[0]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, [
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'satuan'       => $this->request->getPost('satuan') ?: 'pcs',
            'jumlah'       => $this->request->getPost('jumlah'),
            'stok_minimum' => $this->request->getPost('stok_minimum'),
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);
        return redirect()->to('/admin/stok')->with('success','Stok berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/stok')->with('success','Stok berhasil dihapus.');
    }
}
