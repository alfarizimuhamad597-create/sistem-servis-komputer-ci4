<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'     => 'Administrator',
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Petugas Servis',
                'username' => 'petugas',
                'password' => password_hash('petugas123', PASSWORD_DEFAULT),
                'role'     => 'petugas',
            ],
        ];

        $this->db->table('pengguna')->insertBatch($data);
    }
}
