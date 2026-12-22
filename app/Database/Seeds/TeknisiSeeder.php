<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TeknisiSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $data = [
            [
                'nama'         => 'Andi Wijaya',
                'no_telepon'   => '081234567890',
                'spesialisasi' => 'Laptop & Motherboard',
                'status'       => 'aktif',
                'created_at'   => $now,
                'updated_at'   => null,
            ],
            [
                'nama'         => 'Rizky Pratama',
                'no_telepon'   => '081345678901',
                'spesialisasi' => 'PC Rakitan & Networking',
                'status'       => 'aktif',
                'created_at'   => $now,
                'updated_at'   => null,
            ],
            [
                'nama'         => 'Deni Kurniawan',
                'no_telepon'   => '081456789012',
                'spesialisasi' => 'Printer & Software',
                'status'       => 'tidak aktif',
                'created_at'   => $now,
                'updated_at'   => null,
            ],
        ];

        $this->db->table('teknisi')->insertBatch($data);
    }
}
