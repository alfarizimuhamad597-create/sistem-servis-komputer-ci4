<?php

namespace App\Controllers;

use App\Models\PerangkatModel;
use App\Models\PelangganModel;

class Perangkat extends BaseController
{
    protected $perangkatModel;
    protected $pelangganModel;

    public function __construct()
    {
        $this->perangkatModel = new PerangkatModel();
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Pengelolaan Perangkat',
            'perangkat' => $this->perangkatModel->getPerangkatWithPelanggan(),
        ];
        return view('perangkat/index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Tambah Perangkat',
            'pelanggan' => $this->pelangganModel->findAll(),
        ];
        return view('perangkat/create', $data);
    }

    public function store()
    {
        $this->perangkatModel->save([
            'pelanggan_id' => $this->request->getPost('pelanggan_id'),
            'jenis'        => $this->request->getPost('jenis'),
            'merek'        => $this->request->getPost('merek'),
            'tipe'         => $this->request->getPost('tipe'),
            'nomor_seri'   => $this->request->getPost('nomor_seri'),
        ]);

        return redirect()->to('/perangkat')->with('success', 'Data perangkat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Edit Perangkat',
            'perangkat' => $this->perangkatModel->find($id),
            'pelanggan' => $this->pelangganModel->findAll(),
        ];
        return view('perangkat/edit', $data);
    }

    public function update($id)
    {
        $this->perangkatModel->save([
            'id'           => $id,
            'pelanggan_id' => $this->request->getPost('pelanggan_id'),
            'jenis'        => $this->request->getPost('jenis'),
            'merek'        => $this->request->getPost('merek'),
            'tipe'         => $this->request->getPost('tipe'),
            'nomor_seri'   => $this->request->getPost('nomor_seri'),
        ]);

        return redirect()->to('/perangkat')->with('success', 'Data perangkat berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->perangkatModel->delete($id);
        return redirect()->to('/perangkat')->with('success', 'Data perangkat berhasil dihapus.');
    }
}
