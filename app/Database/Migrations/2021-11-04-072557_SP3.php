<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SP3 extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'no_sp3'          => [
                'type'           => 'VARCHAR',
                'constraint'     => 50,
            ],
            'id_surat'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned' => true,
            ],
            'id_bo'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned' => true,
            ],
            'id_jns_srt'          => [
                'type'           => 'INT',
                'constraint'     => 20,
                'unsigned' => true,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'gl_account'       => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'po'       => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'sa'       => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'cost_ctr'       => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'ditujukan' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'inf_byr' => [
                'type' => 'VARCHAR',
                'constraint' => '400',
            ],
            'user_sp3' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'tot_sp3' => [
                'type' => 'INT',
                'constraint' => '25',
            ],
            'lampiran' => [
                'type' => 'VARCHAR',
                'constraint' => '400',
                'null' => true,
            ],
            'hc_give' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'keterangan' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('no_sp3');
        $this->forge->addForeignKey('id_surat','surat','id_surat');
        $this->forge->addForeignKey('id_bo','bagan_org','id_bo');
        $this->forge->addForeignKey('id_jns_srt','jenis_surat','id_jns_srt');
        $this->forge->createTable('sp3');
    }

    public function down()
    {
        //hapus
        $this->forge->dropTable('sp3');
    }
}
