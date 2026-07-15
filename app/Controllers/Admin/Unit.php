<?php

namespace App\Controllers\Admin;

use App\Models\LokasiModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;

class Unit extends Controller
{
    protected UnitModel $model;

    public function __construct()
    {
        $this->model = new UnitModel();
    }

    public function index()
    {
        return view('admin/master/unit/index', [
            'title' => 'Data Unit',
            'units' => $this->model->getWithLokasi(),
        ]);
    }

    public function tambah()
    {
        return view('admin/master/unit/form', [
            'title'   => 'Tambah Unit',
            'unit'    => null,
            'lokasis' => (new LokasiModel())->orderBy('nama_lokasi','ASC')->findAll(),
        ]);
    }

    public function simpan()
    {
        $rules = [
            'id_lokasi' => 'required|integer',
            'nama_unit' => 'required|min_length[3]|max_length[100]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->save([
            'id_lokasi' => $this->request->getPost('id_lokasi'),
            'nama_unit' => $this->request->getPost('nama_unit'),
            'keterangan'=> $this->request->getPost('keterangan'),
        ]);
        return redirect()->to('/admin/unit')->with('success','Unit berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $unit = $this->model->find($id);
        if (!$unit) return redirect()->to('/admin/unit')->with('error','Data tidak ditemukan.');
        return view('admin/master/unit/form', [
            'title'   => 'Edit Unit',
            'unit'    => $unit,
            'lokasis' => (new LokasiModel())->orderBy('nama_lokasi','ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'id_lokasi' => 'required|integer',
            'nama_unit' => 'required|min_length[3]|max_length[100]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, [
            'id_lokasi' => $this->request->getPost('id_lokasi'),
            'nama_unit' => $this->request->getPost('nama_unit'),
            'keterangan'=> $this->request->getPost('keterangan'),
        ]);
        return redirect()->to('/admin/unit')->with('success','Unit berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        if ($this->model->hasAset($id)) {
            return redirect()->to('/admin/unit')->with('error','Tidak dapat menghapus unit yang masih memiliki aset.');
        }
        $this->model->delete($id);
        return redirect()->to('/admin/unit')->with('success','Unit berhasil dihapus.');
    }
}
