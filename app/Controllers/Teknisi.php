<?php

namespace App\Controllers;

use App\Models\TeknisiModel;

class Teknisi extends BaseController
{
    protected $teknisiModel;

    public function __construct()
    {
        $this->teknisiModel = new TeknisiModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Pengelolaan Teknisi',
            'teknisi' => $this->teknisiModel->findAll(),
        ];
        return view('teknisi/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Teknisi'];
        return view('teknisi/create', $data);
    }

    public function store()
    {
        $this->teknisiModel->save([
            'nama'         => $this->request->getPost('nama'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'spesialisasi' => $this->request->getPost('spesialisasi'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to('/teknisi')->with('success', 'Data teknisi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'   => 'Edit Teknisi',
            'teknisi' => $this->teknisiModel->find($id),
        ];
        return view('teknisi/edit', $data);
    }

    public function update($id)
    {
        $this->teknisiModel->save([
            'id'           => $id,
            'nama'         => $this->request->getPost('nama'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'spesialisasi' => $this->request->getPost('spesialisasi'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to('/teknisi')->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->teknisiModel->delete($id);
        return redirect()->to('/teknisi')->with('success', 'Data teknisi berhasil dihapus.');
    }
}
