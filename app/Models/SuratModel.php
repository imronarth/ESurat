<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratModel extends Model
{
    protected $table                = 'surat';
    protected $primaryKey           = 'id_surat';
    protected $allowedFields        = ['nama_surat','kode_surat'];

    // Dates
    protected $useTimestamps        = true;
}
