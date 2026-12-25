<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HistoryJenisSurat extends Migration
{
    public function up()
    {
        //add
        $this->forge->addField([
            'id_hjenis'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_jns_srt'       => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned' => TRUE,
            ],
            'kode_jenis'       => [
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
        $this->forge->addPrimaryKey('id_hjenis');
        $this->forge->addForeignKey('id_jns_srt', 'jenis_surat', 'id_jns_srt');
        $this->forge->createTable('hst_jenis');
    }

    public function down()
    {
        //erase
        $this->forge->dropTable('hst_jenis');
    }
}
