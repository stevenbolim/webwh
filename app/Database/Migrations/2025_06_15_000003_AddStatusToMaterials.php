<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToMaterials extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['INSTOK', 'SCRAP'],
                'default' => 'INSTOK',
                'after' => 'core_capacity'
            ]
        ];

        $this->forge->addColumn('materials', $fields);

        // Update existing records to have INSTOK status
        $this->db->query("UPDATE materials SET status = 'INSTOK' WHERE status IS NULL");
    }

    public function down()
    {
        $this->forge->dropColumn('materials', 'status');
    }
}
