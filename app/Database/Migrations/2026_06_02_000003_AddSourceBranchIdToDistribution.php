<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSourceBranchIdToDistribution extends Migration
{
    public function up()
    {
        $this->forge->addColumn('distribution', [
            'source_branch_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'after'      => 'branch_id'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('distribution', ['source_branch_id']);
    }
}
