<?php

namespace App\Models;

use CodeIgniter\Model;

class PerangkatModel extends Model
{
    protected $table            = 'perangkat';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['pelanggan_id', 'jenis', 'merek', 'tipe', 'nomor_seri'];
    protected $useTimestamps    = true;

    public function getPerangkatWithPelanggan()
    {
        return $this->select('perangkat.*, pelanggan.nama as nama_pelanggan')
                    ->join('pelanggan', 'pelanggan.id = perangkat.pelanggan_id')
                    ->findAll();
    }
}
