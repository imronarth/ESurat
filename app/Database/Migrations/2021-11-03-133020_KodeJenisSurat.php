<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class KodeJenisSurat extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id_jns_srt'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'jenis_surat'       => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'kode_jenis'       => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_jns_srt');
        $this->forge->createTable('jenis_surat');
    }

    public function down()
    {
        //hapus
        $this->forge->dropTable('jenis_surat');
    }
}
