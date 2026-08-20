<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMaterialCatalogTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'catalog_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'material_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'material_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'unit' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'core_capacity' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => '0',
            ],
            'photo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('material_catalog');
    }

    public function down()
    {
        $this->forge->dropTable('material_catalog');
    }
}
