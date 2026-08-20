<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeQuantityToInetTel extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('technician_requests', [
            'quantity' => [
                'name' => 'inet_tel',
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true
            ]
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('technician_requests', [
            'inet_tel' => [
                'name' => 'quantity',
                'type' => 'INT',
                'constraint' => 11,
            ]
        ]);
    }
}
