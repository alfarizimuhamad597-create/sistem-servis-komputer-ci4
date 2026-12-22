<?php

namespace App\Controllers;

use App\Models\SukuCadangModel;

class SukuCadang extends BaseController
{
    protected SukuCadangModel $model;

    public function __construct()
    {
        $this->model = new SukuCadangModel();
    }

    public function index()
    {
        return view('suku_cadang/index', [
            'title'       => 'Suku Cadang',
            'sukuCadang'  => $this->model->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('suku_cadang/create', ['title' => 'Tambah Suku Cadang']);
    }

    public function store()
    {
        $rules = [
            'kode'  => 'required|max_length[30]|is_unique[suku_cadang.kode]',
            'nama'  => 'required|min_length[3]|max_length[120]',
            'harga' => 'required|numeric|greater_than_equal_to[0]',
            'stok'  => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->save([
            'kode'  => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'  => trim((string) $this->request->getPost('nama')),
            'harga' => (float) $this->request->getPost('harga'),
            'stok'  => (int) $this->request->getPost('stok'),
        ]);

        return redirect()->to('/suku-cadang')->with('success', 'Data suku cadang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/suku-cadang')->with('error', 'Data suku cadang tidak ditemukan.');
        }

        return view('suku_cadang/edit', [
            'title'      => 'Ubah Suku Cadang',
            'sukuCadang' => $row,
        ]);
    }

    public function update($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/suku-cadang')->with('error', 'Data suku cadang tidak ditemukan.');
        }

        $rules = [
            'kode'  => "required|max_length[30]|is_unique[suku_cadang.kode,id,{$id}]",
            'nama'  => 'required|min_length[3]|max_length[120]',
            'harga' => 'required|numeric|greater_than_equal_to[0]',
            'stok'  => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->update($id, [
            'kode'  => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'  => trim((string) $this->request->getPost('nama')),
            'harga' => (float) $this->request->getPost('harga'),
            'stok'  => (int) $this->request->getPost('stok'),
        ]);

        return redirect()->to('/suku-cadang')->with('success', 'Data suku cadang berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/suku-cadang')->with('error', 'Data suku cadang tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to('/suku-cadang')->with('success', 'Data suku cadang berhasil dihapus.');
    }
}
