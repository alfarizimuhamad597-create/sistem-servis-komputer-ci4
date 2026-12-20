<?php

namespace App\Models;

use CodeIgniter\Model;

class TeknisiModel extends Model
{
    protected $table            = 'teknisi';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama', 'no_telepon', 'spesialisasi', 'status'];
    protected $useTimestamps    = true;
}
