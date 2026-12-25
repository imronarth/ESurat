<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class KodeSurat extends Migration
{
    public function up()
    {
        // 
        $this->forge->addField([
            'id_surat'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_surat'       => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'kode_surat'       => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_surat');
        $this->forge->createTable('surat');
    }

    public function down()
    {
        //hapus
        $this->forge->dropTable('surat');
    }
}
