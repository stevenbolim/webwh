<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAddressAndCoordinatesToBranches extends Migration
{
    public function up()
    {
        $fields = [
            'address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'google_maps_link' => [
                'type' => 'VARCHAR',
                'constraint' => '512',
                'null' => true,
            ],
            'latitude' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'longitude' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
        ];
        $this->forge->addColumn('branches', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('branches', ['address', 'google_maps_link', 'latitude', 'longitude']);
    }
}
