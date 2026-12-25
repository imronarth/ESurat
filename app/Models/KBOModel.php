<?php

namespace App\Models;

use CodeIgniter\Model;

class KBOModel extends Model
{
    protected $table                = 'bagan_org';
    protected $primaryKey           = 'id_bo';
    protected $allowedFields        = ['nama_bagan','kode_bagan'];

    // Dates
    protected $useTimestamps        = true;
}
