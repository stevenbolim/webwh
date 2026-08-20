<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeLengthToInteger extends Migration
{
    public function up()
    {
        // 1. Alter materials table
        $this->forge->modifyColumn('materials', [
            'length' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ]
        ]);

        // 2. Alter inwh table
        $this->forge->modifyColumn('inwh', [
            'length' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ]
        ]);

        // 3. Alter inwh_log table
        $this->forge->modifyColumn('inwh_log', [
            'length' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ]
        ]);
    }

    public function down()
    {
        // 1. Revert materials table
        $this->forge->modifyColumn('materials', [
            'length' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ]
        ]);

        // 2. Revert inwh table
        $this->forge->modifyColumn('inwh', [
            'length' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ]
        ]);

        // 3. Revert inwh_log table
        $this->forge->modifyColumn('inwh_log', [
            'length' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ]
        ]);
    }
}
