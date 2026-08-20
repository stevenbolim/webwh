<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDefaultStatusToDistribution extends Migration
{
    public function up()
    {
        // Modify status column to have default value
        $this->forge->modifyColumn('distribution', [
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
                'default' => 'Pending'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('distribution', [
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true
            ]
        ]);
    }
}
