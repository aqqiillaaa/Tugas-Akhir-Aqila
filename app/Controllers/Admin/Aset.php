<?php

namespace App\Controllers\Admin;

use App\Models\AsetModel;
use App\Models\LokasiModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;

class Aset extends Controller
{
    protected AsetModel $model;
    protected LokasiModel $lokasiModel;
    protected UnitModel $unitModel;

    public function __construct()
    {
        $this->model       = new AsetModel();
        $this->lokasiModel = new LokasiModel();
        $this->unitModel   = new UnitModel();
    }

    public function index()
    {
        return view('admin/master/aset/index', [
            'title' => 'Data Aset',
            'asets' => $this->model->getWithRelations(),
        ]);
    }

    public function monitoring()
    {
        return view('admin/master/aset/monitoring', [
            'title' => 'Monitoring Kondisi Aset',
            'asets' => $this->model->getWithRelations(),
        ]);
    }

    public function tambah()
    {
        return view('admin/master/aset/form', [
            'title'    => 'Tambah Aset',
            'aset'     => null,
            'lokasis'  => $this->lokasiModel->findAll(),
            'units'    => [],
        ]);
    }

    public function simpan()
    {
        $rules = [
            'nama_aset' => 'required|min_length[2]|max_length[100]',
            'id_lokasi' => 'required|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->model->save([
            'nama_aset' => $this->request->getPost('nama_aset'),
            'kode_aset' => $this->request->getPost('kode_aset'),
            'id_lokasi' => $this->request->getPost('id_lokasi'),
            'id_unit'   => $this->request->getPost('id_unit') ?: null,
            'kondisi'   => 'baik',
        ]);

        return redirect()->to('/admin/aset')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $aset = $this->model->find($id);

        if (!$aset) {
            return redirect()->to('/admin/aset')
                ->with('error', 'Data tidak ditemukan.');
        }

        $units = [];

        if (!empty($aset['id_lokasi'])) {
            $units = $this->unitModel
                ->where('id_lokasi', $aset['id_lokasi'])
                ->orderBy('nama_unit', 'ASC')
                ->findAll();
        }

        return view('admin/master/aset/form', [
            'title'    => 'Edit Aset',
            'aset'     => $aset,
            'lokasis'  => $this->lokasiModel->findAll(),
            'units'    => $units,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'nama_aset' => 'required|min_length[2]|max_length[100]',
            'id_lokasi' => 'required|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'nama_aset' => $this->request->getPost('nama_aset'),
            'kode_aset' => $this->request->getPost('kode_aset'),
            'id_lokasi' => $this->request->getPost('id_lokasi'),
            'id_unit'   => $this->request->getPost('id_unit') ?: null,
        ]);

        return redirect()->to('/admin/aset')
            ->with('success', 'Aset berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        if ($this->model->hasActiveLaporan($id)) {
            return redirect()->to('/admin/aset')
                ->with('error', 'Tidak dapat menghapus aset yang memiliki laporan aktif.');
        }

        $this->model->delete($id);

        return redirect()->to('/admin/aset')
            ->with('success', 'Aset berhasil dihapus.');
    }

    /**
     * Ajax: ambil unit berdasarkan lokasi
     */
    public function getUnitByLokasi(int $idLokasi): \CodeIgniter\HTTP\ResponseInterface
    {
        $units = $this->unitModel
            ->where('id_lokasi', $idLokasi)
            ->orderBy('nama_unit', 'ASC')
            ->findAll();

        return $this->response
            ->setContentType('application/json')
            ->setJSON($units);
    }
}