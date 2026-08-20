<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateEmptyStatusToDistribution extends Migration
{
    public function up()
    {
        // Update existing NULL or empty status to 'Pending'
        $this->db->query("UPDATE distribution SET status = 'Pending' WHERE status IS NULL OR status = ''");

        // Modify status column to set default value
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
        // Remove default value
        $this->forge->modifyColumn('distribution', [
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ]
        ]);
    }
}