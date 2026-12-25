<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use DateTime;

class UsersSeeder extends Seeder
{
    public function run()
    {
        //data users
        $data = [
            [
                'nama_user' => 'Imron',
                'username' => 'admin1',
                'foto' => 'user.png',
                'password_user' => password_hash('admin1', PASSWORD_BCRYPT),
                'created_at' => date("Y-m-d H:i:s"),
                'hak_akses' => 'Admin',
            ],
            [
                'nama_user' => 'Athoriq',
                'username' => 'admin2',
                'foto' => 'user.png',
                'password_user' => password_hash('admin2', PASSWORD_BCRYPT),
                'created_at' => date("Y-m-d H:i:s"),
                'hak_akses' => 'Admin',
            ],
            [
                'nama_user' => 'Firjatulloh',
                'username' => 'user1',
                'foto' => 'user.png',
                'password_user' => password_hash('user1', PASSWORD_BCRYPT),
                'created_at' => date("Y-m-d H:i:s"),
                'hak_akses' => 'User',
            ],
        ];
        $this->db->table('users')->insertBatch($data);
    }
}
