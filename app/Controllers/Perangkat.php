<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\PerangkatModel;

class Perangkat extends BaseController
{
    protected PerangkatModel $model;
    protected PelangganModel $pelangganModel;

    public function __construct()
    {
        $this->model          = new PerangkatModel();
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $rows = $this->model
            ->select('perangkat.*, pelanggan.nama AS nama_pelanggan')
            ->join('pelanggan', 'pelanggan.id = perangkat.pelanggan_id', 'left')
            ->orderBy('perangkat.id', 'DESC')
            ->findAll();

        return view('perangkat/index', [
            'title'     => 'Perangkat',
            'perangkat' => $rows,
        ]);
    }

    public function create()
    {
        return view('perangkat/create', [
            'title'     => 'Tambah Perangkat',
            'pelanggan' => $this->pelangganModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'pelanggan_id' => 'required|integer|is_not_unique[pelanggan.id]',
            'jenis'        => 'required|max_length[50]',
            'merek'        => 'required|max_length[50]',
            'tipe'         => 'required|max_length[80]',
            'nomor_seri'   => 'required|max_length[80]|is_unique[perangkat.nomor_seri]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->save([
            'pelanggan_id' => (int) $this->request->getPost('pelanggan_id'),
            'jenis'        => trim((string) $this->request->getPost('jenis')),
            'merek'        => trim((string) $this->request->getPost('merek')),
            'tipe'         => trim((string) $this->request->getPost('tipe')),
            'nomor_seri'   => strtoupper(trim((string) $this->request->getPost('nomor_seri'))),
        ]);

        return redirect()->to('/perangkat')->with('success', 'Data perangkat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/perangkat')->with('error', 'Data perangkat tidak ditemukan.');
        }

        return view('perangkat/edit', [
            'title'     => 'Ubah Perangkat',
            'perangkat' => $row,
            'pelanggan' => $this->pelangganModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/perangkat')->with('error', 'Data perangkat tidak ditemukan.');
        }

        $rules = [
            'pelanggan_id' => 'required|integer|is_not_unique[pelanggan.id]',
            'jenis'        => 'required|max_length[50]',
            'merek'        => 'required|max_length[50]',
            'tipe'         => 'required|max_length[80]',
            'nomor_seri'   => "required|max_length[80]|is_unique[perangkat.nomor_seri,id,{$id}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->model->update($id, [
            'pelanggan_id' => (int) $this->request->getPost('pelanggan_id'),
            'jenis'        => trim((string) $this->request->getPost('jenis')),
            'merek'        => trim((string) $this->request->getPost('merek')),
            'tipe'         => trim((string) $this->request->getPost('tipe')),
            'nomor_seri'   => strtoupper(trim((string) $this->request->getPost('nomor_seri'))),
        ]);

        return redirect()->to('/perangkat')->with('success', 'Data perangkat berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/perangkat')->with('error', 'Data perangkat tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to('/perangkat')->with('success', 'Data perangkat berhasil dihapus.');
    }
}
