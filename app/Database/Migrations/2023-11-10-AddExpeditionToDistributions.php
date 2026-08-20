<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddExpeditionToDistributions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('distributions', [
            'expedition' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'shipping_cost' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('distributions', ['expedition', 'shipping_cost']);
    }
}
