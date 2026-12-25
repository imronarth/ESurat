<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class IsiSurat extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_surat' => 'Berita Acara',
                'kode_surat' => '',
                'updated_at' => date("Y:m:d H:m:s"),
            ],
            [
                'nama_surat' => 'Notulen Rapat',
                'kode_surat' => 'NR-IT',
                'updated_at' => date("Y:m:d H:m:s"),
            ],
            [
                'nama_surat' => 'Surat Permintaan Proses Pembayaran',
                'kode_surat' => '',
                'updated_at' => date("Y:m:d H:m:s"),
            ],
        ];
        $this->db->table('surat')->insertBatch($data);
    }
}
