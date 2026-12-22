<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\PenggunaModel;
use App\Models\PerangkatModel;
use App\Models\SukuCadangModel;
use App\Models\TeknisiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $penggunaModel   = new PenggunaModel();
        $teknisiModel    = new TeknisiModel();
        $sukuCadangModel = new SukuCadangModel();
        $pelangganModel  = new PelangganModel();
        $perangkatModel  = new PerangkatModel();

        $data = [
            'title'          => 'Beranda',
            'totalPengguna'  => $penggunaModel->countAllResults(),
            'totalTeknisi'   => $teknisiModel->countAllResults(),
            'totalSukuCadang'=> $sukuCadangModel->countAllResults(),
            'totalPelanggan' => $pelangganModel->countAllResults(),
            'totalPerangkat' => $perangkatModel->countAllResults(),
            'stokMenipis'    => $sukuCadangModel->where('stok <=', 5)->findAll(),
            'perangkatTerbaru' => $perangkatModel
                ->select('perangkat.*, pelanggan.nama AS nama_pelanggan')
                ->join('pelanggan', 'pelanggan.id = perangkat.pelanggan_id', 'left')
                ->orderBy('perangkat.id', 'DESC')
                ->limit(5)
                ->findAll(),
        ];

        return view('dashboard/index', $data);
    }
}
