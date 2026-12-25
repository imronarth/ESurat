<?php

namespace App\Models;

use CodeIgniter\Model;

class HomeModel extends Model
{
    public function totalDataTabel($table)
    {
        return $this->db->table($table)->countAll();
    }
    public function TotalUsers()
    {
        return $this->db->table('users')->where('deleted_at', NULL)->countAllResults();
    }
    public function fileUp($table)
    {
        return $this->db->table($table)->where('dokumen !=', '')->countAllResults();
    }
}
