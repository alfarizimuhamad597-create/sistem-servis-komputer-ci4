<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PerangkatSeeder extends Seeder
{
    public function run()
    {
        $pelangganIds = array_column(
            $this->db->table('pelanggan')->select('id')->orderBy('id', 'ASC')->get()->getResultArray(),
            'id'
        );

        if (empty($pelangganIds)) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $samples = [
            ['jenis' => 'Laptop', 'merek' => 'ASUS', 'tipe' => 'VivoBook 14', 'nomor_seri' => 'SN-ASUS-001'],
            ['jenis' => 'PC Desktop', 'merek' => 'Custom', 'tipe' => 'Core i5-12400F', 'nomor_seri' => 'SN-PC-002'],
            ['jenis' => 'Laptop', 'merek' => 'Lenovo', 'tipe' => 'IdeaPad Slim 3', 'nomor_seri' => 'SN-LNV-003'],
        ];

        $data = [];
        foreach ($samples as $i => $item) {
            $data[] = [
                'pelanggan_id' => $pelangganIds[$i % count($pelangganIds)],
                'jenis'        => $item['jenis'],
                'merek'        => $item['merek'],
                'tipe'         => $item['tipe'],
                'nomor_seri'   => $item['nomor_seri'],
                'created_at'   => $now,
                'updated_at'   => null,
            ];
        }

        $this->db->table('perangkat')->insertBatch($data);
    }
}
