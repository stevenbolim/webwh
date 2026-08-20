<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInwhLogTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ticket_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'material_id' => [
                'type'       => 'INT',
                'constraint'     => 11,
                'unsigned'   => true,
            ],
            'qr_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'material_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'material_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'unit' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'year_of_manufacture' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'length' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ],
            'core_capacity' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'photo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'kendala_level' => [
                'type' => 'INT',
                'null' => true,
            ],
            'kendala_text' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'warehouse_asal' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'branch_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'STAGING',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('inwh_log');
    }

    public function down()
    {
        $this->forge->dropTable('inwh_log');
    }
}
