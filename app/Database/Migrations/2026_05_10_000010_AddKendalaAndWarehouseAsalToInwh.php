<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKendalaAndWarehouseAsalToInwh extends Migration
{
    public function up()
    {
        // Add kendala fields into inwh table for prediction feature
        $this->forge->addColumn('inwh', [
            'kendala_level' => [
                'type' => 'INT',
                'null' => true,
            ],
            'kendala_text' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'warehouse_asal' => [
                'type' => 'INT',
                'null' => true,
                'constraint' => 11,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('inwh', ['kendala_level', 'kendala_text', 'warehouse_asal']);
    }
}