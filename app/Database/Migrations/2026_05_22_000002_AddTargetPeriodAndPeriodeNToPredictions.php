<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTargetPeriodAndPeriodeNToPredictions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('predictions', [
            'target_period' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true
            ],
            'periode_n' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'default'    => 3
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('predictions', ['target_period', 'periode_n']);
    }
}
