<?php

namespace App\Controllers;

use App\Models\TeknisiModel;

class Teknisi extends BaseController
{
    protected TeknisiModel $model;

    public function __construct()
    {
        $this->model = new TeknisiModel();
    }

    public function index()
    {
        return view('teknisi/index', [
            'title'   => 'Teknisi',
            'teknisi' => $this->model->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('teknisi/create', ['title' => 'Tambah Teknisi']);
    }

    public function store()
    {
        $rules = [
            'nama'         => 'required|min_length[3]|max_length[100]',
            'no_telepon'   => 'required|min_length[8]|max_length[20]',
            'spesialisasi' => 'required|min_length[3]|max_length[100]',
            'status'       => 'required|in_list[aktif,tidak aktif,Aktif,Tidak Aktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->save([
            'nama'         => trim((string) $this->request->getPost('nama')),
            'no_telepon'   => trim((string) $this->request->getPost('no_telepon')),
            'spesialisasi' => trim((string) $this->request->getPost('spesialisasi')),
            'status'       => strtolower((string) $this->request->getPost('status')),
        ]);

        return redirect()->to('/teknisi')->with('success', 'Data teknisi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/teknisi')->with('error', 'Data teknisi tidak ditemukan.');
        }

        return view('teknisi/edit', [
            'title'   => 'Ubah Teknisi',
            'teknisi' => $row,
        ]);
    }

    public function update($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/teknisi')->with('error', 'Data teknisi tidak ditemukan.');
        }

        $rules = [
            'nama'         => 'required|min_length[3]|max_length[100]',
            'no_telepon'   => 'required|min_length[8]|max_length[20]',
            'spesialisasi' => 'required|min_length[3]|max_length[100]',
            'status'       => 'required|in_list[aktif,tidak aktif,Aktif,Tidak Aktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->update($id, [
            'nama'         => trim((string) $this->request->getPost('nama')),
            'no_telepon'   => trim((string) $this->request->getPost('no_telepon')),
            'spesialisasi' => trim((string) $this->request->getPost('spesialisasi')),
            'status'       => strtolower((string) $this->request->getPost('status')),
        ]);

        return redirect()->to('/teknisi')->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/teknisi')->with('error', 'Data teknisi tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to('/teknisi')->with('success', 'Data teknisi berhasil dihapus.');
    }
}
