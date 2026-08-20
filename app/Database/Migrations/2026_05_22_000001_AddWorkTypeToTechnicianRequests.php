<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkTypeToTechnicianRequests extends Migration
{
    public function up()
    {
        $this->forge->addColumn('technician_requests', [
            'work_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => 'Rutin'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('technician_requests', ['work_type']);
    }
}
