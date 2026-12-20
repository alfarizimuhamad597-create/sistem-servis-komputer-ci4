<?php

namespace App\Controllers;

use App\Models\SukuCadangModel;

class SukuCadang extends BaseController
{
    protected $sukuCadangModel;

    public function __construct()
    {
        $this->sukuCadangModel = new SukuCadangModel();
    }

    public function index()
    {
        $data = [
            'title'       => 'Pengelolaan Suku Cadang',
            'suku_cadang' => $this->sukuCadangModel->findAll(),
        ];
        return view('suku_cadang/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Suku Cadang'];
        return view('suku_cadang/create', $data);
    }

    public function store()
    {
        $this->sukuCadangModel->save([
            'kode'  => $this->request->getPost('kode'),
            'nama'  => $this->request->getPost('nama'),
            'harga' => $this->request->getPost('harga'),
            'stok'  => $this->request->getPost('stok'),
        ]);

        return redirect()->to('/suku-cadang')->with('success', 'Data suku cadang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'       => 'Edit Suku Cadang',
            'suku_cadang' => $this->sukuCadangModel->find($id),
        ];
        return view('suku_cadang/edit', $data);
    }

    public function update($id)
    {
        $this->sukuCadangModel->save([
            'id'    => $id,
            'kode'  => $this->request->getPost('kode'),
            'nama'  => $this->request->getPost('nama'),
            'harga' => $this->request->getPost('harga'),
            'stok'  => $this->request->getPost('stok'),
        ]);

        return redirect()->to('/suku-cadang')->with('success', 'Data suku cadang berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->sukuCadangModel->delete($id);
        return redirect()->to('/suku-cadang')->with('success', 'Data suku cadang berhasil dihapus.');
    }
}
