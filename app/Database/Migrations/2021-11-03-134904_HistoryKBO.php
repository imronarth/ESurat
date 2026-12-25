<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HistoryKBO extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_hkbo'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_bo'       => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned' => TRUE,
            ],
            'kode_bagan'       => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'start_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'end_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id_hkbo');
        $this->forge->addForeignKey('id_bo', 'bagan_org', 'id_bo');
        $this->forge->createTable('hst_kbo');
    }

    public function down()
    {
        //hapus
        $this->forge->dropTable('hst_kbo');
    }
}
