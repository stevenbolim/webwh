<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNoteAndPriorityToMaterialRequests extends Migration
{
    public function up()
    {
        $this->forge->addColumn('material_requests', [
            'note' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'priority' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'default'    => 'Medium'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('material_requests', ['note', 'priority']);
    }
}
