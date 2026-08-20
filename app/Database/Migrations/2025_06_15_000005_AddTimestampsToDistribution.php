<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTimestampsToDistribution extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        // Check if the columns already exist
        $fields = $db->getFieldNames('distribution');

        if (!in_array('created_at', $fields)) {
            $forge->addColumn('distribution', [
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }

        if (!in_array('updated_at', $fields)) {
            $forge->addColumn('distribution', [
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }
    }

    public function down()
    {
        $forge = \Config\Database::forge();

        // Drop the columns if they exist
        $forge->dropColumn('distribution', 'created_at');
        $forge->dropColumn('distribution', 'updated_at');
    }
}
