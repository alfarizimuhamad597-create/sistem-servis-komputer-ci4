<?php

namespace App\Models;

use CodeIgniter\Model;

class SukuCadangModel extends Model
{
    protected $table            = 'suku_cadang';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['kode', 'nama', 'harga', 'stok'];
    protected $useTimestamps    = true;
}
