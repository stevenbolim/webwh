<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMaintenanceTypeToPredictions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('predictions', [
            'maintenance_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => 'Maintenance Routine'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('predictions', ['maintenance_type']);
    }
}
