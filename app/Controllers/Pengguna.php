<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Pengguna extends BaseController
{
    protected PenggunaModel $model;

    public function __construct()
    {
        $this->model = new PenggunaModel();
    }

    public function index()
    {
        return view('pengguna/index', [
            'title'    => 'Pengguna',
            'pengguna' => $this->model->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('pengguna/create', ['title' => 'Tambah Pengguna']);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|min_length[4]|max_length[50]|is_unique[pengguna.username]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,petugas,teknisi]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->save([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => (string) $this->request->getPost('role'),
        ]);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/pengguna')->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('pengguna/edit', [
            'title'    => 'Ubah Pengguna',
            'pengguna' => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/pengguna')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'username' => "required|min_length[4]|max_length[50]|is_unique[pengguna.username,id,{$id}]",
            'password' => 'permit_empty|min_length[6]',
            'role'     => 'required|in_list[admin,petugas,teknisi]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'role'     => (string) $this->request->getPost('role'),
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->model->update($id, $data);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/pengguna')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil dihapus.');
    }
}
