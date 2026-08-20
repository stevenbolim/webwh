<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePredictionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'material_type' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'branch' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'note' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('predictions');
    }

    public function down()
    {
        $this->forge->dropTable('predictions');
    }
}