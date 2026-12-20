<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Pengguna extends BaseController
{
    protected $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Pengelolaan Pengguna',
            'pengguna' => $this->penggunaModel->findAll(),
        ];
        return view('pengguna/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Pengguna'];
        return view('pengguna/create', $data);
    }

    public function store()
    {
        $this->penggunaModel->save([
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'    => 'Edit Pengguna',
            'pengguna' => $this->penggunaModel->find($id),
        ];
        return view('pengguna/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'id'       => $id,
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'role'     => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->penggunaModel->save($data);
        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->penggunaModel->delete($id);
        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil dihapus.');
    }
}
