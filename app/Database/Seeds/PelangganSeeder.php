<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $data = [
            [
                'nama'       => 'Siti Aminah',
                'no_telepon' => '085612345678',
                'alamat'     => 'Jl. Merdeka No. 12, Tangerang',
                'created_at' => $now,
                'updated_at' => null,
            ],
            [
                'nama'       => 'Ahmad Fauzi',
                'no_telepon' => '085723456789',
                'alamat'     => 'Jl. Sudirman No. 45, Cipondoh',
                'created_at' => $now,
                'updated_at' => null,
            ],
            [
                'nama'       => 'Dewi Lestari',
                'no_telepon' => '085834567890',
                'alamat'     => 'Jl. Ahmad Yani No. 8, Cimone',
                'created_at' => $now,
                'updated_at' => null,
            ],
        ];

        $this->db->table('pelanggan')->insertBatch($data);
    }
}
