<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class IsiJenisSurat extends Seeder
{
    public function run()
    {
        //
        $data = [
            [
                'jenis_surat' => 'Umum',
                'kode_jenis' => 'S0',
                'updated_at' => date("Y:m:d H:m:s"),
            ],
            [
                'jenis_surat' => 'Keuangan',
                'kode_jenis' => 'S4',
                'updated_at' => date("Y:m:d H:m:s"),
            ],
        ];
        $this->db->table('jenis_surat')->insertBatch($data);
    }
}
