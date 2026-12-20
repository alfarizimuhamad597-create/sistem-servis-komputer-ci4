<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Pengelolaan Pelanggan',
            'pelanggan' => $this->pelangganModel->findAll(),
        ];
        return view('pelanggan/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Pelanggan'];
        return view('pelanggan/create', $data);
    }

    public function store()
    {
        $this->pelangganModel->save([
            'nama'       => $this->request->getPost('nama'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat'     => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Edit Pelanggan',
            'pelanggan' => $this->pelangganModel->find($id),
        ];
        return view('pelanggan/edit', $data);
    }

    public function update($id)
    {
        $this->pelangganModel->save([
            'id'         => $id,
            'nama'       => $this->request->getPost('nama'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat'     => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->pelangganModel->delete($id);
        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
