<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected PelangganModel $model;

    public function __construct()
    {
        $this->model = new PelangganModel();
    }

    public function index()
    {
        return view('pelanggan/index', [
            'title'     => 'Pelanggan',
            'pelanggan' => $this->model->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('pelanggan/create', ['title' => 'Tambah Pelanggan']);
    }

    public function store()
    {
        $rules = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'no_telepon' => 'required|min_length[8]|max_length[20]',
            'alamat'     => 'required|min_length[5]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->save([
            'nama'       => trim((string) $this->request->getPost('nama')),
            'no_telepon' => trim((string) $this->request->getPost('no_telepon')),
            'alamat'     => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        return view('pelanggan/edit', [
            'title'     => 'Ubah Pelanggan',
            'pelanggan' => $row,
        ]);
    }

    public function update($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $rules = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'no_telepon' => 'required|min_length[8]|max_length[20]',
            'alamat'     => 'required|min_length[5]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->update($id, [
            'nama'       => trim((string) $this->request->getPost('nama')),
            'no_telepon' => trim((string) $this->request->getPost('no_telepon')),
            'alamat'     => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
