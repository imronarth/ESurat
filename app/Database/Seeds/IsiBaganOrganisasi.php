<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class IsiBaganOrganisasi extends Seeder
{
    public function run()
    {
        // 
        $data = [
            [
                'nama_bagan' => 'Senior Manager IT',
                'kode_bagan' => 'PHI53100',
                'update_at' => date("Y:m:d H:m:s"),
            ],
            [
                'nama_bagan' => 'Manager IT Planning, Rel., Gov. & Security',
                'kode_bagan' => 'PHI53110',
                'update_at' => date("Y:m:d H:m:s"),
            ],
            [
                'nama_bagan' => 'Manager IT Business Solutions',
                'kode_bagan' => 'PHI53120',
                'update_at' => date("Y:m:d H:m:s"),
            ],
        ];
        $this->db->table('bagan_org')->insertBatch($data);
    }
}
