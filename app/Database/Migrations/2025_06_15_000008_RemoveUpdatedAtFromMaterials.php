<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveUpdatedAtFromMaterials extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        // Check if the column exists before attempting to drop it
        $fields = $db->getFieldNames('materials');

        if (in_array('updated_at', $fields)) {
            $forge->dropColumn('materials', 'updated_at');
        }
    }

    public function down()
    {
        $forge = \Config\Database::forge();

        // Add the column back if it was dropped
        $forge->addColumn('materials', [
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
    }
}
