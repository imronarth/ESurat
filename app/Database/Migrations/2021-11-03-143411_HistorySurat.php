<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HistorySurat extends Migration
{
    public function up()
    {
        //add
        $this->forge->addField([
            'id_hsurat'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_surat'       => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned' => TRUE,
            ],
            'kode_surat'       => [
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
        $this->forge->addPrimaryKey('id_hsurat');
        $this->forge->addForeignKey('id_surat', 'surat', 'id_surat');
        $this->forge->createTable('hst_surat');
    }

    public function down()
    {
        //erase
        $this->forge->dropTable('hst_surat');
    }
}
