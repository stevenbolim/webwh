<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPredictionResultAndMadErrorToPredictions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('predictions', [
            'prediction_result' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true
            ],
            'mad_error' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('predictions', ['prediction_result', 'mad_error']);
    }
}
