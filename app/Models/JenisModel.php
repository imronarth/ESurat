<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisModel extends Model
{
    protected $table                = 'jenis_surat';
    protected $primaryKey           = 'id_jns_srt';
    protected $allowedFields        = ['nama_jenis','kode_jenis'];

    // Dates
    protected $useTimestamps        = true;


    public function getHistory()
    {
        
        $this->db->table('hst_jenis')->get()->getResultArray();
    }
}
