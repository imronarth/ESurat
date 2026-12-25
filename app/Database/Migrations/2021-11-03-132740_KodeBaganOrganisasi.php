<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class KodeBaganOrganisasi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_bo'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_bagan'       => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'kode_bagan' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_bo');
        $this->forge->createTable('bagan_org');
    }

    public function down()
    {
        //hapus
        $this->forge->dropTable('bagan_org');
    }
}
