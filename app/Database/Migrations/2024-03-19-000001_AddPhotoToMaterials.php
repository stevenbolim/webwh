<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhotoToMaterials extends Migration
{
    public function up()
    {
        $this->forge->addColumn('materials', [
            'photo' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'core_capacity'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('materials', 'photo');
    }
} 