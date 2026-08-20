<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtToInwhLog extends Migration
{
    public function up()
    {
        $this->forge->addColumn('inwh_log', [
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
        ]);

        // Initialize updated_at for existing rows
        $db = \Config\Database::connect();
        $db->query("UPDATE inwh_log SET updated_at = created_at WHERE updated_at IS NULL");
    }

    public function down()
    {
        $this->forge->dropColumn('inwh_log', ['updated_at']);
    }
}
