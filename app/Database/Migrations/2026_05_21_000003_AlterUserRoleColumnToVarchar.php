<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUserRoleColumnToVarchar extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ]
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'type' => "ENUM('admin','staff')",
                'null' => false,
            ]
        ]);
    }
}
