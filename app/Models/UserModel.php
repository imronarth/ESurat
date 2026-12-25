<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['nama_user', 'username', 'password_user', 'hak_akses', 'foto'];

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $updatedField  = 'update_at';
}
