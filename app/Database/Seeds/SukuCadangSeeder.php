<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SukuCadangSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $data = [
            [
                'kode'       => 'SC-001',
                'nama'       => 'RAM DDR4 8GB Kingston',
                'harga'      => 350000,
                'stok'       => 15,
                'created_at' => $now,
                'updated_at' => null,
            ],
            [
                'kode'       => 'SC-002',
                'nama'       => 'SSD NVMe 512GB WD Blue',
                'harga'      => 650000,
                'stok'       => 10,
                'created_at' => $now,
                'updated_at' => null,
            ],
            [
                'kode'       => 'SC-003',
                'nama'       => 'Thermal Paste Arctic MX-4',
                'harga'      => 85000,
                'stok'       => 25,
                'created_at' => $now,
                'updated_at' => null,
            ],
            [
                'kode'       => 'SC-004',
                'nama'       => 'Baterai Laptop ASUS Original',
                'harga'      => 450000,
                'stok'       => 5,
                'created_at' => $now,
                'updated_at' => null,
            ],
        ];

        $this->db->table('suku_cadang')->insertBatch($data);
    }
}
